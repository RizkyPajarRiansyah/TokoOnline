@extends('backend.v_layouts.app')

@section('content')
    <div class="admin-page-header">
        <div>
            <span class="admin-page-eyebrow">Katalog Toko</span>
            <h4 class="admin-page-title"><i class="fas fa-tags theme-page-icon"></i>{{ $judul }}</h4>
            <p class="admin-page-description">Kelompokkan produk ke dalam kategori agar katalog lebih terstruktur.</p>
        </div>
        <a href="{{ route('backend.kategori.create') }}" class="btn btn-primary admin-add-button">
            <i class="fas fa-plus"></i> Tambah Kategori
        </a>
    </div>

    <div class="row admin-stat-grid">
        <div class="col-sm-4">
            <div class="admin-stat-card">
                <span class="admin-stat-icon"><i class="fas fa-tags"></i></span>
                <div><span>Total Kategori</span><strong>{{ $index->count() }}</strong></div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="admin-stat-card admin-stat-card-success">
                <span class="admin-stat-icon"><i class="fas fa-image"></i></span>
                <div><span>Kategori Berfoto</span><strong>{{ $index->whereNotNull('foto')->count() }}</strong></div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="admin-stat-card admin-stat-card-muted">
                <span class="admin-stat-icon"><i class="fas fa-tag"></i></span>
                <div><span>Tanpa Foto</span><strong>{{ $index->whereNull('foto')->count() }}</strong></div>
            </div>
        </div>
    </div>

    <div class="card admin-table-card">
        <div class="card-body">
            <div class="admin-table-heading">
                <div>
                    <h5>Daftar Kategori</h5>
                    <p>Klik lihat untuk memeriksa detail, atau ubah untuk memperbarui data kategori.</p>
                </div>
            </div>

            <div class="table-responsive">
                <table id="zero_config" class="table table-hover table-bordered admin-data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($index as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if ($row->foto)
                                        <img class="admin-thumb" src="{{ asset('storage/img-kategori/' . $row->foto) }}" alt="Foto {{ $row->nama_kategori }}">
                                    @else
                                        <span class="admin-thumb-placeholder"><i class="fas fa-tag"></i></span>
                                    @endif
                                </td>
                                <td>
                                    <span class="admin-product-name">{{ $row->nama_kategori }}</span>
                                </td>
                                <td>
                                    <div class="admin-action-group">
                                        <a href="{{ route('backend.kategori.show', $row->id) }}" class="btn btn-info btn-sm" title="Lihat Kategori">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('backend.kategori.edit', $row->id) }}" class="btn btn-cyan btn-sm" title="Ubah Data">
                                            <i class="far fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('backend.kategori.destroy', $row->id) }}" class="delete-form d-inline-block" data-konf-delete="{{ $row->nama_kategori }}">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-sm show_confirm"
                                                data-konf-delete="{{ $row->nama_kategori }}"
                                                title="Hapus Data"
                                            >
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
