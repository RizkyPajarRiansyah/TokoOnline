<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class BerandaController extends Controller
{
    public function index()
    {
        $produk = Produk::with('kategori')->get();
        $kategoriProduk = $produk
            ->groupBy(fn ($item) => $item->kategori->nama_kategori ?? 'Tanpa kategori')
            ->map->count()
            ->sortDesc()
            ->take(6);

        return view('backend.v_beranda.index', [
            'judul' => 'Halaman Beranda',
            'user' => auth()->user(),
            'totalProduk' => $produk->count(),
            'produkPublis' => $produk->where('status', 1)->count(),
            'produkBlok' => $produk->where('status', 0)->count(),
            'stokHabis' => $produk->where('stok', 0)->count(),
            'totalStok' => $produk->sum('stok'),
            'nilaiStok' => $produk->sum(fn ($item) => $item->harga * $item->stok),
            'kategoriProduk' => $kategoriProduk,
            'maksimumKategori' => max($kategoriProduk->max() ?? 1, 1),
            'produkTerbaru' => Produk::with('kategori')->latest('updated_at')->take(5)->get(),
        ]);
    }
}
