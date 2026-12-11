@extends('backend.v_layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="admin-page-header">
                    <div>
                        <span class="admin-page-eyebrow">Informasi Produk</span>
                        <h4 class="admin-page-title"><i class="fas fa-eye theme-page-icon"></i>{{ $judul }}</h4>
                        <p class="admin-page-description">Lihat informasi lengkap dan kelola foto produk.</p>
                    </div>
                    <a href="{{ route('backend.produk.index') }}" class="btn btn-secondary admin-add-button">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

                <div class="card admin-table-card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="product-detail-image-wrap">
                                    @if ($show->foto)
                                        <img
                                            src="{{ asset('storage/img-produk/' . $show->foto) }}"
                                            alt="Foto Utama {{ $show->nama_produk }}"
                                            class="product-detail-image"
                                        >
                                    @else
                                        <span class="product-detail-placeholder"><i class="fas fa-box-open"></i></span>
                                    @endif
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="product-detail-content">
                                    <span class="store-product-category">
                                        <i class="fas fa-tag"></i>
                                        {{ $show->kategori->nama_kategori ?? 'Tanpa kategori' }}
                                    </span>
                                    <h3>{{ $show->nama_produk }}</h3>
                                    <div class="product-detail-price">Rp {{ number_format($show->harga, 0, ',', '.') }}</div>

                                    <div class="product-detail-meta">
                                        <div>
                                            <span>Stok</span>
                                            <strong>{{ $show->stok }}</strong>
                                        </div>
                                        <div>
                                            <span>Berat</span>
                                            <strong>{{ number_format($show->berat, 0, ',', '.') }} gram</strong>
                                        </div>
                                        <div>
                                            <span>Status</span>
                                            <strong class="{{ $show->status == 1 ? 'text-success' : 'text-muted' }}">
                                                {{ $show->status == 1 ? 'Publis' : 'Blok' }}
                                            </strong>
                                        </div>
                                    </div>

                                    <div class="product-detail-description">
                                        <h5>Deskripsi Produk</h5>
                                        <p>{{ $show->detail }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card admin-table-card mt-3">
                    <div class="card-body">
                        <h5 class="product-gallery-title"><i class="fas fa-images theme-page-icon"></i>Galeri Foto Produk</h5>
                        <div id="foto-container" class="product-gallery-grid">
                            @foreach ($show->fotoProduk as $gambar)
                                <div class="product-gallery-item">
                                    <img src="{{ asset('storage/img-produk/' . $gambar->foto) }}" alt="Foto Tambahan {{ $show->nama_produk }}">
                                    <form action="{{ route('backend.foto_produk.destroy', $gambar->id) }}" method="POST" class="delete-form" data-konf-delete="foto produk ini">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus Foto">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>

                        <form action="{{ route('backend.foto_produk.store') }}" method="POST" enctype="multipart/form-data" class="product-upload-form">
                            @csrf
                            <input type="hidden" name="produk_id" value="{{ $show->id }}">
                            <label for="foto_produk">Tambah Foto Produk</label>
                            <input
                                id="foto_produk"
                                type="file"
                                name="foto_produk[]"
                                accept="image/jpeg,image/png,image/gif,image/webp"
                                class="form-control @error('foto_produk') is-invalid @enderror"
                                multiple
                                required
                            >
                            @error('foto_produk')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                            <button type="submit" class="btn btn-primary mt-2">
                                <i class="fas fa-upload"></i> Unggah Foto
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
