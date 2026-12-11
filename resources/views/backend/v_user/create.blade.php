@extends('backend.v_layouts.app')

@section('content')
    <div class="admin-page-header">
        <div>
            <span class="admin-page-eyebrow">Pengaturan Akses</span>
            <h4 class="admin-page-title"><i class="fas fa-user-plus theme-page-icon"></i>{{ $judul }}</h4>
            <p class="admin-page-description">Buat akun baru dan tentukan hak aksesnya ke panel pengelolaan.</p>
        </div>
        <a href="{{ route('backend.user.index') }}" class="btn btn-secondary admin-add-button">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card admin-form-card">
        <form class="form-horizontal" action="{{ route('backend.user.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-photo-panel">
                            <label>Foto Profil</label>
                            <img src="{{ asset('storage/img-user/siganteng.jpg') }}" class="foto-preview admin-image-preview mb-2" alt="Pratinjau foto">
                            <input type="file" name="foto" accept="image/jpeg,image/png,image/gif" class="form-control @error('foto') is-invalid @enderror" onchange="previewFoto(this)">
                            <small class="form-text d-block mt-2">Foto opsional, gunakan gambar persegi agar rapi.</small>
                            @error('foto')
                                <div class="invalid-feedback alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-8">
                        <h6 class="form-section-title"><i class="fas fa-user-shield"></i> Data Akun</h6>

                        <div class="form-group">
                            <label>Hak Akses</label>
                            <select name="role" class="form-control @error('role') is-invalid @enderror">
                                <option value="" {{ old('role') == '' ? 'selected' : '' }}>Pilih Hak Akses</option>
                                <option value="1" {{ old('role') == '1' ? 'selected' : '' }}>Super Admin</option>
                                <option value="0" {{ old('role') == '0' ? 'selected' : '' }}>Admin</option>
                            </select>
                            @error('role')
                                <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Masukkan Nama">
                                    @error('name')
                                        <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Masukkan Email">
                                    @error('email')
                                        <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Nomor HP</label>
                            <input type="text" onkeypress="return hanyaAngka(event)" name="hp" value="{{ old('hp') }}" class="form-control @error('hp') is-invalid @enderror" placeholder="Masukkan Nomor HP">
                            @error('hp')
                                <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                            @enderror
                        </div>

                        <h6 class="form-section-title"><i class="fas fa-lock"></i> Keamanan</h6>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan Password">
                                    <small class="form-text">Gunakan huruf besar, huruf kecil, angka, dan simbol.</small>
                                    @error('password')
                                        <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Konfirmasi Password</label>
                                    <input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi Password">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-top">
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="{{ route('backend.user.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </form>
    </div>
@endsection
