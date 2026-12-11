@extends('backend.v_layouts.app')

@section('content')
    @php
        $produkPublis = $index->where('status', 1)->count();
        $produkBlok = $index->where('status', 0)->count();
    @endphp

    <div class="admin-page-header">
        <div>
            <span class="admin-page-eyebrow">Katalog Toko</span>
            <h4 class="admin-page-title"><i class="fas fa-boxes theme-page-icon"></i>{{ $judul }}</h4>
            <p class="admin-page-description">Kelola katalog produk, harga, stok, dan status penjualan.</p>
        </div>
        <a href="{{ route('backend.produk.create') }}" class="btn btn-primary admin-add-button">
            <i class="fas fa-plus"></i> Tambah Produk
        </a>
    </div>

    <div class="row admin-stat-grid">
        <div class="col-sm-4">
            <div class="admin-stat-card">
                <span class="admin-stat-icon"><i class="fas fa-box-open"></i></span>
                <div><span>Total Produk</span><strong>{{ $index->count() }}</strong></div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="admin-stat-card admin-stat-card-success">
                <span class="admin-stat-icon"><i class="fas fa-check-circle"></i></span>
                <div><span>Produk Publis</span><strong>{{ $produkPublis }}</strong></div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="admin-stat-card admin-stat-card-muted">
                <span class="admin-stat-icon"><i class="fas fa-ban"></i></span>
                <div><span>Produk Diblokir</span><strong>{{ $produkBlok }}</strong></div>
            </div>
        </div>
    </div>

    <div class="card admin-table-card">
        <div class="card-body">
            <div class="admin-table-heading">
                <div>
                    <h5>Etalase Produk</h5>
                    <p>Tampilan katalog seperti toko online untuk melihat produk dengan cepat.</p>
                </div>
            </div>

            <div class="store-product-grid">
                @forelse ($index as $row)
                    <article class="store-product-card">
                        <div class="store-product-image-wrap">
                            @if ($row->foto)
                                <img
                                    class="store-product-image"
                                    src="{{ asset('storage/img-produk/' . $row->foto) }}"
                                    alt="Foto {{ $row->nama_produk }}"
                                >
                            @else
                                <span class="store-product-placeholder"><i class="fas fa-box-open"></i></span>
                            @endif

                            @if ($row->status == 1)
                                <span class="store-product-badge store-product-badge-active">Publis</span>
                            @else
                                <span class="store-product-badge store-product-badge-muted">Blok</span>
                            @endif
                        </div>

                        <div class="store-product-body">
                            <span class="store-product-category">
                                <i class="fas fa-tag"></i>
                                {{ $row->kategori->nama_kategori ?? 'Tanpa kategori' }}
                            </span>
                            <h5 class="store-product-name">{{ $row->nama_produk }}</h5>
                            <div class="store-product-price">Rp {{ number_format($row->harga, 0, ',', '.') }}</div>
                            <div class="store-product-meta">
                                <span>
                                    <i class="fas fa-box"></i>
                                    Stok {{ $row->stok }}
                                </span>
                                <span class="{{ $row->stok <= 0 ? 'store-stock-empty' : '' }}">
                                    {{ $row->stok > 0 ? 'Tersedia' : 'Habis' }}
                                </span>
                            </div>
                        </div>

                        <div class="store-product-actions">
                            <a href="{{ route('backend.produk.edit', $row->id) }}" class="btn btn-cyan" title="Ubah Produk">
                                <i class="far fa-edit"></i> Ubah
                            </a>
                            <a href="{{ route('backend.produk.show', $row->id) }}" class="btn btn-warning" title="Lihat Detail Produk">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            <form method="POST" action="{{ route('backend.produk.destroy', $row->id) }}" class="delete-form" data-konf-delete="{{ $row->nama_produk }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" title="Hapus Produk">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="store-empty-state">
                        <i class="fas fa-store"></i>
                        <h5>Etalase masih kosong</h5>
                        <p>Tambahkan produk pertama untuk menampilkan katalog toko.</p>
                        <a href="{{ route('backend.produk.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Produk
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection