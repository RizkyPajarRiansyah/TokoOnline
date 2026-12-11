@extends('backend.v_layouts.app')

@section('content')
    <div class="admin-page-header">
        <div>
            <span class="admin-page-eyebrow">Katalog Toko</span>
            <h4 class="admin-page-title"><i class="fas fa-tag theme-page-icon"></i>{{ $judul }}</h4>
            <p class="admin-page-description">Detail kategori yang digunakan pada katalog produk.</p>
        </div>
        <a href="{{ route('backend.kategori.index') }}" class="btn btn-secondary admin-add-button">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card admin-table-card">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-5 mb-3 mb-md-0">
                    @if ($show->foto)
                        <img
                            class="admin-image-preview"
                            src="{{ asset('storage/img-kategori/' . $show->foto) }}"
                            alt="Foto {{ $show->nama_kategori }}"
                        >
                    @else
                        <div class="admin-image-placeholder"><i class="fas fa-tag"></i></div>
                    @endif
                </div>
                <div class="col-md-7">
                    <span class="admin-page-eyebrow">Nama Kategori</span>
                    <h3 class="admin-page-title mb-3">{{ $show->nama_kategori }}</h3>
                    <p class="admin-page-description">Kategori ini digunakan untuk mengelompokkan produk pada etalase toko.</p>
                </div>
            </div>
        </div>

        <div class="border-top">
            <div class="form-actions">
                <a href="{{ route('backend.kategori.edit', $show->id) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Ubah
                </a>
                <a href="{{ route('backend.kategori.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
@endsection
