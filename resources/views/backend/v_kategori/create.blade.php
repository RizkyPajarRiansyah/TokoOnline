@extends('backend.v_layouts.app')

@section('content')
    <div class="admin-page-header">
        <div>
            <span class="admin-page-eyebrow">Katalog Toko</span>
            <h4 class="admin-page-title"><i class="fas fa-tag theme-page-icon"></i>{{ $judul }}</h4>
            <p class="admin-page-description">Lengkapi nama dan foto kategori agar mudah dikenali.</p>
        </div>
        <a href="{{ route('backend.kategori.index') }}" class="btn btn-secondary admin-add-button">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card admin-form-card">
        <form action="{{ route('backend.kategori.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-photo-panel">
                            <label for="foto">Foto Kategori</label>
                            <img class="foto-preview admin-image-preview mb-2" alt="Pratinjau foto kategori" style="display: none">
                            <input
                                id="foto"
                                type="file"
                                name="foto"
                                accept="image/jpeg,image/png,image/gif,image/webp"
                                class="form-control @error('foto') is-invalid @enderror"
                                onchange="previewFoto(this)"
                            >
                            <small class="form-text d-block mt-2">Format JPG, PNG, GIF, atau WEBP.</small>
                            @error('foto')
                                <span class="invalid-feedback alert-danger d-block" role="alert">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-8">
                        <h6 class="form-section-title"><i class="fas fa-tag"></i> Informasi Kategori</h6>
                        <div class="form-group">
                            <label for="nama_kategori">Nama Kategori</label>
                            <input
                                id="nama_kategori"
                                type="text"
                                name="nama_kategori"
                                value="{{ old('nama_kategori') }}"
                                class="form-control @error('nama_kategori') is-invalid @enderror"
                                placeholder="Contoh: Sparepart Mesin"
                            >
                            @error('nama_kategori')
                                <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-top">
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="{{ route('backend.kategori.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </form>
    </div>
@endsection
