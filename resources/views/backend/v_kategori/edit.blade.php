@extends('backend.v_layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <form action="{{ route('backend.kategori.update', $edit->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <h4 class="card-title"><i class="fas fa-edit theme-page-icon"></i>{{ $judul }}</h4>

                            <div class="form-group">
                                <label for="nama_kategori">Nama Kategori</label>
                                <input
                                    id="nama_kategori"
                                    type="text"
                                    name="nama_kategori"
                                    value="{{ old('nama_kategori', $edit->nama_kategori) }}"
                                    class="form-control @error('nama_kategori') is-invalid @enderror"
                                    placeholder="Masukkan Nama Kategori"
                                >
                                @error('nama_kategori')
                                    <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="foto">Foto Kategori</label>
                                @if ($edit->foto)
                                    <img
                                        src="{{ asset('storage/img-kategori/' . $edit->foto) }}"
                                        class="foto-preview admin-image-preview mb-2"
                                        alt="Foto {{ $edit->nama_kategori }}"
                                    >
                                @else
                                    <img class="foto-preview admin-image-preview mb-2" alt="Pratinjau foto kategori" style="display: none">
                                @endif
                                <input
                                    id="foto"
                                    type="file"
                                    name="foto"
                                    accept="image/jpeg,image/png,image/gif,image/webp"
                                    class="form-control @error('foto') is-invalid @enderror"
                                    onchange="previewFoto(this)"
                                >
                                @error('foto')
                                    <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="border-top">
                            <div class="card-body">
                                <button type="submit" class="btn btn-primary">Perbaharui</button>
                                <a href="{{ route('backend.kategori.index') }}" class="btn btn-secondary">Kembali</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
