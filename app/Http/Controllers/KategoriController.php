<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategori = Kategori::orderBy('nama_kategori', 'asc')->get();
        return view('backend.v_kategori.index', [
            'judul' => 'Kategori',
            'index' => $kategori
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.v_kategori.create', [
            'judul' => 'Kategori',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_kategori' => 'required|max:255|unique:kategori',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:5120',
        ]);

        if ($request->hasFile('foto')) {
            $validatedData['foto'] = $this->storePhoto($request->file('foto'));
        }

        Kategori::create($validatedData);

        return redirect()->route('backend.kategori.index')->with('success', 'Data berhasil tersimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('backend.v_kategori.show', [
            'judul' => 'Detail Kategori',
            'show' => Kategori::findOrFail($id),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('backend.v_kategori.edit', [
            'judul' => 'Kategori',
            'edit' => $kategori
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kategori = Kategori::findOrFail($id);
        $validatedData = $request->validate([
            'nama_kategori' => 'required|max:255|unique:kategori,nama_kategori,' . $id,
            'foto' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:5120',
        ]);

        $oldPhoto = null;
        if ($request->hasFile('foto')) {
            $oldPhoto = $kategori->foto;
            $validatedData['foto'] = $this->storePhoto($request->file('foto'));
        }

        $kategori->update($validatedData);

        if ($oldPhoto && $oldPhoto !== $kategori->foto) {
            $this->deletePhoto($oldPhoto);
        }

        return redirect()->route('backend.kategori.index')->with('success', 'Data berhasil diperbaharui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kategori = Kategori::findOrFail($id);

        if (Produk::where('kategori_id', $kategori->id)->exists()) {
            return redirect()->route('backend.kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.');
        }

        $photo = $kategori->foto;
        $kategori->delete();

        if ($photo) {
            $this->deletePhoto($photo);
        }

        return redirect()->route('backend.kategori.index')->with('success', 'Data berhasil dihapus');
    }

    private function storePhoto(UploadedFile $photo): string
    {
        $fileName = Str::uuid() . '.' . $photo->extension();
        $storedPath = $photo->storeAs('img-kategori', $fileName, [
            'disk' => 'public',
            'throw' => true,
        ]);

        if ($storedPath === false) {
            throw new RuntimeException('Foto kategori gagal disimpan.');
        }

        return $fileName;
    }

    private function deletePhoto(string $fileName): void
    {
        $disk = Storage::disk('public');
        $path = 'img-kategori/' . $fileName;

        if ($disk->exists($path) && !$disk->delete($path)) {
            throw new RuntimeException('Foto kategori gagal dihapus.');
        }
    }
}