@extends('backend.v_layouts.app')

@section('content')
    <div class="row">
        <div class="col-12">
            <a href="{{ route('backend.kategori.create') }}" class="btn btn-primary mb-3">
                <i class="fas fa-plus"></i> Tambah
            </a>

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-tags theme-page-icon"></i>{{ $judul }}</h5>

                    <div class="table-responsive">
                        <table id="zero_config" class="table table-striped table-bordered">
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
                                        <td>{{ $row->nama_kategori }}</td>
                                        <td>
                                            <a href="{{ route('backend.kategori.show', $row->id) }}" class="btn btn-info btn-sm" title="Lihat Kategori">
                                                <i class="fas fa-eye"></i> Lihat
                                            </a>
                                            <a href="{{ route('backend.kategori.edit', $row->id) }}" class="btn btn-cyan btn-sm" title="Ubah Data">
                                                <i class="far fa-edit"></i> Ubah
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
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
