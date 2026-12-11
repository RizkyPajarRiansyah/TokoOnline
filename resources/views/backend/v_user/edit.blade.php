@extends('backend.v_layouts.app')

@section('content')
    <div class="admin-page-header">
        <div>
            <span class="admin-page-eyebrow">Pengaturan Akses</span>
            <h4 class="admin-page-title"><i class="fas fa-user-edit theme-page-icon"></i>{{ $judul }}</h4>
            <p class="admin-page-description">Perbarui profil, hak akses, atau status akun pengguna.</p>
        </div>
        <a href="{{ route('backend.user.index') }}" class="btn btn-secondary admin-add-button">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card admin-form-card">
        <form action="{{ route('backend.user.update', $edit->id) }}" method="post" enctype="multipart/form-data">
            @method('put')
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-photo-panel">
                            <label>Foto Profil</label>
                            <img src="{{ asset('storage/img-user/' . ($edit->foto ?: 'siganteng.jpg')) }}" class="foto-preview admin-image-preview mb-2" alt="Foto {{ $edit->name }}">
                            <input type="file" name="foto" accept="image/jpeg,image/png,image/gif" class="form-control @error('foto') is-invalid @enderror" onchange="previewFoto(this)">
                            <small class="form-text d-block mt-2">Biarkan kosong bila tidak ingin mengganti foto.</small>
                            @error('foto')
                                <div class="invalid-feedback alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-8">
                        <h6 class="form-section-title"><i class="fas fa-user-shield"></i> Data Akun</h6>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Hak Akses</label>
                                    @if (Auth::id() === $edit->id)
                                        <input type="text" class="form-control" value="{{ $edit->role == 1 ? 'Super Admin' : 'Admin' }}" readonly>
                                    @else
                                        <select name="role" class="form-control @error('role') is-invalid @enderror">
                                            <option value="" {{ old('role', $edit->role) == '' ? 'selected' : '' }}>- Pilih Hak Akses -</option>
                                            <option value="1" {{ old('role', $edit->role) == '1' ? 'selected' : '' }}>Super Admin</option>
                                            <option value="0" {{ old('role', $edit->role) == '0' ? 'selected' : '' }}>Admin</option>
                                        </select>
                                        @error('role')
                                            <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                                        @enderror
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Status</label>
                                    @if (Auth::id() === $edit->id)
                                        <input type="text" class="form-control" value="{{ $edit->status == 1 ? 'Aktif' : 'Nonaktif' }}" readonly>
                                    @else
                                        <select name="status" class="form-control @error('status') is-invalid @enderror">
                                            <option value="" {{ old('status', $edit->status) == '' ? 'selected' : '' }}>- Pilih Status -</option>
                                            <option value="1" {{ old('status', $edit->status) == '1' ? 'selected' : '' }}>Aktif</option>
                                            <option value="0" {{ old('status', $edit->status) == '0' ? 'selected' : '' }}>NonAktif</option>
                                        </select>
                                        @error('status')
                                            <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                                        @enderror
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text" name="name" value="{{ old('name', $edit->name) }}" class="form-control @error('name') is-invalid @enderror" placeholder="Masukkan Nama">
                                    @error('name')
                                        <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" value="{{ old('email', $edit->email) }}" class="form-control @error('email') is-invalid @enderror" placeholder="Masukkan Email">
                                    @error('email')
                                        <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Nomor HP</label>
                            <input type="text" onkeypress="return hanyaAngka(event)" name="hp" value="{{ old('hp', $edit->hp) }}" class="form-control @error('hp') is-invalid @enderror" placeholder="Masukkan Nomor HP">
                            @error('hp')
                                <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-top">
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Perbaharui
                    </button>
                    <a href="{{ route('backend.user.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </form>
    </div>
@endsection
