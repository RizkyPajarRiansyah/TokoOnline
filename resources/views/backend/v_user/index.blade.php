@extends('backend.v_layouts.app')

@section('content')
@php
    $userAktif = $index->where('status', 1)->count();
    $admin = $index->where('role', 0)->count();
    $superAdmin = $index->where('role', 1)->count();
@endphp

<div class="admin-page-header">
    <div>
        <span class="admin-page-eyebrow">Pengaturan Akses</span>
        <h4 class="admin-page-title"><i class="fas fa-users theme-page-icon"></i>{{ $judul }}</h4>
        <p class="admin-page-description">Tambah, kelola, dan hapus akun pengguna yang memiliki akses ke aplikasi.</p>
    </div>
    <a href="{{ route('backend.user.create') }}" class="btn btn-primary admin-add-button">
        <i class="fas fa-user-plus"></i> Tambah User
    </a>
</div>

<div class="row admin-stat-grid">
    <div class="col-sm-4">
        <div class="admin-stat-card">
            <span class="admin-stat-icon"><i class="fas fa-users"></i></span>
            <div><span>Total User</span><strong>{{ $index->count() }}</strong></div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="admin-stat-card admin-stat-card-success">
            <span class="admin-stat-icon"><i class="fas fa-user-check"></i></span>
            <div><span>User Aktif</span><strong>{{ $userAktif }}</strong></div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="admin-stat-card admin-stat-card-muted">
            <span class="admin-stat-icon"><i class="fas fa-user-shield"></i></span>
            <div><span>Admin / Super Admin</span><strong>{{ $admin }} / {{ $superAdmin }}</strong></div>
        </div>
    </div>
</div>

<div class="card admin-table-card">
    <div class="card-body">
        <div class="admin-table-heading">
            <div>
                <h5>Daftar User</h5>
                <p>Akun yang sedang digunakan tidak dapat dihapus.</p>
            </div>
        </div>
        <div class="table-responsive">
            <table id="zero_config" class="table table-hover table-bordered admin-data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Pengguna</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($index as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="admin-user-info">
                                        @if ($row->foto)
                                            <img src="{{ asset('storage/img-user/' . $row->foto) }}" alt="Foto {{ $row->name }}" class="admin-thumb" style="width: 2.7rem; height: 2.7rem; border-radius: 50%; object-fit: cover;">
                                        @else
                                            <span class="admin-user-avatar">{{ strtoupper(substr($row->name, 0, 1)) }}</span>
                                        @endif
                                        <div>
                                            <strong>{{ $row->name }}</strong>
                                            <span>{{ $row->email }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if ($row->role == 1)
                                    <span class="admin-role admin-role-super"><i class="fas fa-shield-alt"></i> Super Admin</span>
                                    @elseif($row->role == 0)
                                    <span class="admin-role"><i class="fas fa-user-cog"></i> Admin</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($row->status == 1)
                                    <span class="admin-status admin-status-active"><i class="fas fa-circle"></i> Aktif</span>
                                    @elseif($row->status == 0)
                                    <span class="admin-status admin-status-muted"><i class="fas fa-circle"></i> Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="admin-action-group">
                                    <a href="{{ route('backend.user.edit', $row->id) }}" class="btn btn-cyan btn-sm" title="Ubah User">
                                        <i class="far fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('backend.user.destroy', $row->id) }}" class="delete-form d-inline-block" data-konf-delete="{{ $row->name }}">
                                        @method('delete')
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm show_confirm" title="Hapus Data" @disabled(Auth::id() === $row->id)>
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="admin-empty-state">
                                    <i class="fas fa-user-plus"></i>
                                    <strong>Belum ada user</strong>
                                    <span>Tambahkan user pertama untuk mengelola akses aplikasi.</span>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
        </div>
    </div>
</div>
@endsection