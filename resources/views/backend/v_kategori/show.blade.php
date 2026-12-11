@extends('backend.v_layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title"><i class="fas fa-tag theme-page-icon"></i>{{ $judul }}</h4>

                        <div class="row align-items-center">
                            <div class="col-md-4 mb-3">
                                @if ($show->foto)
                                    <img
                                        class="img-fluid rounded"
                                        src="{{ asset('storage/img-kategori/' . $show->foto) }}"
                                        alt="Foto {{ $show->nama_kategori }}"
                                    >
                                @else
                                    <div class="admin-image-placeholder"><i class="fas fa-tag"></i></div>
                                @endif
                            </div>
                            <div class="col-md-8">
                                <h5>Nama Kategori</h5>
                                <p>{{ $show->nama_kategori }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="border-top">
                        <div class="card-body">
                            <a href="{{ route('backend.kategori.edit', $show->id) }}" class="btn btn-primary">
                                <i class="fas fa-edit"></i> Ubah
                            </a>
                            <a href="{{ route('backend.kategori.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
