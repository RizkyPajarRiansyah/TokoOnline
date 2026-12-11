@extends('backend.v_layouts.app')

@section('content')
    <!-- contentAwal -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <form class="form-horizontal" action="{{ route('backend.produk.update', $edit->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="card-body">
                            <h4 class="card-title"><i class="fas fa-edit theme-page-icon"></i>{{ $judul }}</h4>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Foto</label>
                                        @if ($edit->foto)
                                            <img
                                                src="{{ asset('storage/img-produk/' . $edit->foto) }}"
                                                alt="Foto {{ $edit->nama_produk }}"
                                                class="foto-preview img-fluid w-100 mb-2"
                                            >
                                        @else
                                            <img
                                                src="{{ asset('storage/img-produk/img-default.jpg') }}"
                                                alt="Foto Default"
                                                class="foto-preview img-fluid w-100 mb-2"
                                            >
                                        @endif
                                        <input
                                            type="file"
                                            name="foto"
                                            accept="image/jpeg,image/png,image/gif,image/webp"
                                            class="form-control @error('foto') is-invalid @enderror"
                                            onchange="previewFoto(this)"
                                        >
                                        @error('foto')
                                            <div class="invalid-feedback alert-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>Status</label>
                                        <select name="status" class="form-control @error('status') is-invalid @enderror">
                                            <option value="1" {{ old('status', (string) $edit->status) === '1' ? 'selected' : '' }}>Public</option>
                                            <option value="0" {{ old('status', (string) $edit->status) === '0' ? 'selected' : '' }}>Blok</option>
                                        </select>
                                        @error('status')
                                            <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Kategori</label>
                                        <select class="form-control @error('kategori_id') is-invalid @enderror" name="kategori_id">
                                            <option value="">--Pilih Kategori--</option>
                                            @foreach ($kategori as $row)
                                                <option value="{{ $row->id }}" {{ old('kategori_id', $edit->kategori_id) == $row->id ? 'selected' : '' }}>
                                                    {{ $row->nama_kategori }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('kategori_id')
                                            <span class="invalid-feedback alert-danger" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Nama Produk</label>
                                        <input
                                            type="text"
                                            name="nama_produk"
                                            value="{{ old('nama_produk', $edit->nama_produk) }}"
                                            class="form-control @error('nama_produk') is-invalid @enderror"
                                            placeholder="Masukkan Nama Produk"
                                        >
                                        @error('nama_produk')
                                            <span class="invalid-feedback alert-danger" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Detail</label>
                                        <textarea
                                            name="detail"
                                            class="form-control @error('detail') is-invalid @enderror"
                                            id="ckeditor"
                                        >{{ old('detail', $edit->detail) }}</textarea>
                                        @error('detail')
                                            <span class="invalid-feedback alert-danger" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Harga</label>
                                        <input
                                            type="text"
                                            onkeypress="return hanyaAngka(event)"
                                            name="harga"
                                            value="{{ old('harga', $edit->harga) }}"
                                            class="form-control @error('harga') is-invalid @enderror"
                                            placeholder="Masukkan Harga Produk"
                                        >
                                        @error('harga')
                                            <span class="invalid-feedback alert-danger" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Berat</label>
                                        <input
                                            type="text"
                                            onkeypress="return hanyaAngka(event)"
                                            name="berat"
                                            value="{{ old('berat', $edit->berat) }}"
                                            class="form-control @error('berat') is-invalid @enderror"
                                            placeholder="Masukkan Berat Produk"
                                        >
                                        @error('berat')
                                            <span class="invalid-feedback alert-danger" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label>Stok</label>
                                        <input
                                            type="text"
                                            onkeypress="return hanyaAngka(event)"
                                            name="stok"
                                            value="{{ old('stok', $edit->stok) }}"
                                            class="form-control @error('stok') is-invalid @enderror"
                                            placeholder="Masukkan Stok Produk"
                                        >
                                        @error('stok')
                                            <span class="invalid-feedback alert-danger" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="border-top">
                            <div class="card-body">
                                <button type="submit" class="btn btn-primary">Perbaharui</button>
                                <a href="{{ route('backend.produk.index') }}" class="btn btn-secondary">Kembali</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- contentAkhir -->
@endsection