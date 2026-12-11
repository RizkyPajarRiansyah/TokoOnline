<?php

namespace App\Http\Controllers;

use App\Models\FotoProduk;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::orderBy('updated_at', 'desc')->get();

        return view('backend.v_produk.index', [
            'judul' => 'Data Produk',
            'index' => $produk,
        ]);
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori', 'asc')->get();

        return view('backend.v_produk.create', [
            'judul' => 'Tambah Produk',
            'kategori' => $kategori,
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama_produk' => 'required|max:255|unique:produk',
            'detail' => 'required',
            'harga' => 'required|numeric',
            'berat' => 'required|numeric',
            'stok' => 'required|integer',
            'foto' => 'required|image|mimes:jpeg,jpg,png,gif,webp|max:5120',
        ], [
            'foto.image' => 'Format gambar gunakan file dengan ekstensi jpeg, jpg, png, atau gif.',
            'foto.max' => 'Ukuran file gambar Maksimal adalah 1024 KB.',
        ]);

        $validatedData['user_id'] = auth()->id();
        $validatedData['status'] = 0;

        if ($request->hasFile('foto')) {
            $validatedData['foto'] = $this->storePhoto($request->file('foto'));
        }

        Produk::create($validatedData);

        return redirect()
            ->route('backend.produk.index')
            ->with('success', 'Data berhasil tersimpan');
    }

    public function show(string $id)
    {
        $produk = Produk::with('fotoProduk')->findOrFail($id);
        $kategori = Kategori::orderBy('nama_kategori', 'asc')->get();

        return view('backend.v_produk.show', [
            'judul' => 'Detail Produk',
            'show' => $produk,
            'kategori' => $kategori,
        ]);
    }

    public function edit(string $id)
    {
        $produk = Produk::findOrFail($id);
        $kategori = Kategori::orderBy('nama_kategori', 'asc')->get();

        return view('backend.v_produk.edit', [
            'judul' => 'Ubah Produk',
            'edit' => $produk,
            'kategori' => $kategori,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $produk = Produk::findOrFail($id);

        $validatedData = $request->validate([
            'nama_produk' => 'required|max:255|unique:produk,nama_produk,' . $id,
            'kategori_id' => 'required|exists:kategori,id',
            'status' => 'required|in:0,1',
            'detail' => 'required',
            'harga' => 'required|numeric',
            'berat' => 'required|numeric',
            'stok' => 'required|integer',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:5120',
        ], [
            'foto.image' => 'Format gambar gunakan file dengan ekstensi jpeg, jpg, png, atau gif.',
            'foto.max' => 'Ukuran file gambar Maksimal adalah 1024 KB.',
        ]);

        $validatedData['user_id'] = auth()->id();

        $oldPhoto = null;
        if ($request->hasFile('foto')) {
            $oldPhoto = $produk->foto;
            $validatedData['foto'] = $this->storePhoto($request->file('foto'));
        }

        $produk->update($validatedData);

        if ($oldPhoto && $oldPhoto !== $produk->foto) {
            $this->deleteProductImages($oldPhoto);
        }

        return redirect()
            ->route('backend.produk.index')
            ->with('success', 'Data berhasil diperbaharui');
    }

    public function destroy(string $id)
    {
        $produk = Produk::findOrFail($id);
        $fotoProduks = FotoProduk::where('produk_id', $id)->get();
        $photoNames = $fotoProduks->pluck('foto');

        $produkPhoto = $produk->foto;
        $produk->delete();

        if ($produkPhoto) {
            $this->deleteProductImages($produkPhoto);
        }

        foreach ($fotoProduks as $fotoProduk) {
            $this->deleteStoredPhoto('img-produk/' . $fotoProduk->foto);
        }

        return redirect()
            ->route('backend.produk.index')
            ->with('success', 'Data berhasil dihapus');
    }

    public function storeFoto(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'foto_produk' => 'required|array|min:1',
            'foto_produk.*' => 'required|image|mimes:jpeg,jpg,png,gif,webp|max:5120',
        ]);

        foreach ($request->file('foto_produk') as $file) {
            $filename = $this->storePhoto($file);

            FotoProduk::create([
                'produk_id' => $request->produk_id,
                'foto' => $filename,
            ]);
        }

        return redirect()
            ->route('backend.produk.show', $request->produk_id)
            ->with('success', 'Foto berhasil ditambahkan.');
    }

    public function destroyFoto(string $id)
    {
        $foto = FotoProduk::findOrFail($id);
        $produkId = $foto->produk_id;

        $imagePath = 'img-produk/' . $foto->foto;
        $foto->delete();
        $this->deleteStoredPhoto($imagePath);

        return redirect()
            ->route('backend.produk.show', $produkId)
            ->with('success', 'Foto berhasil dihapus.');
    }

    private function storePhoto(UploadedFile $photo): string
    {
        $fileName = Str::uuid() . '.' . $photo->extension();
        $storedPath = $photo->storeAs('img-produk', $fileName, [
            'disk' => 'public',
            'throw' => true,
        ]);

        if ($storedPath === false) {
            throw new RuntimeException('Foto produk gagal disimpan.');
        }

        return $fileName;
    }

    private function deleteProductImages(string $fileName): void
    {
        $photos = [
            'img-produk/' . $fileName,
            'img-produk/thumb_lg_' . $fileName,
            'img-produk/thumb_md_' . $fileName,
            'img-produk/thumb_sm_' . $fileName,
        ];

        foreach ($photos as $photo) {
            $this->deleteStoredPhoto($photo);
        }
    }

    private function deleteStoredPhoto(string $path): void
    {
        $disk = Storage::disk('public');

        if ($disk->exists($path) && !$disk->delete($path)) {
            throw new RuntimeException('Foto gagal dihapus dari penyimpanan.');
        }
    }
}
