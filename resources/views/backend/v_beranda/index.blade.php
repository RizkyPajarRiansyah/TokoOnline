@extends('backend.v_layouts.app')

@section('content')
<div class="dashboard-welcome">
    <div>
        <span class="admin-page-eyebrow">Dashboard Produk</span>
        <h4>Selamat datang, {{ $user->name }}!</h4>
        <p>Pantau performa katalog dan ketersediaan produk dari satu halaman.</p>
    </div>
    <a href="{{ route('backend.produk.index') }}" class="btn btn-primary">
        <i class="fas fa-store"></i> Lihat Etalase
    </a>
</div>

<div class="row dashboard-stat-grid">
    <div class="col-sm-6 col-xl-3">
        <div class="dashboard-stat-card">
            <span class="dashboard-stat-icon"><i class="fas fa-box-open"></i></span>
            <div><span>Total Produk</span><strong>{{ $totalProduk }}</strong></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="dashboard-stat-card dashboard-stat-success">
            <span class="dashboard-stat-icon"><i class="fas fa-check-circle"></i></span>
            <div><span>Produk Publis</span><strong>{{ $produkPublis }}</strong></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="dashboard-stat-card dashboard-stat-warning">
            <span class="dashboard-stat-icon"><i class="fas fa-boxes"></i></span>
            <div><span>Total Stok</span><strong>{{ number_format($totalStok, 0, ',', '.') }}</strong></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="dashboard-stat-card dashboard-stat-danger">
            <span class="dashboard-stat-icon"><i class="fas fa-exclamation-circle"></i></span>
            <div><span>Stok Habis</span><strong>{{ $stokHabis }}</strong></div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card dashboard-chart-card">
            <div class="card-body">
                <div class="dashboard-card-heading">
                    <div>
                        <h5>Grafik Produk per Kategori</h5>
                        <p>Jumlah produk yang tersedia pada setiap kategori.</p>
                    </div>
                    <i class="fas fa-chart-bar"></i>
                </div>

                @forelse ($kategoriProduk as $namaKategori => $jumlah)
                    <div class="dashboard-bar-row">
                        <div class="dashboard-bar-label">
                            <span>{{ $namaKategori }}</span>
                            <strong>{{ $jumlah }}</strong>
                        </div>
                        <div class="dashboard-bar-track">
                            <span style="width: {{ ($jumlah / $maksimumKategori) * 100 }}%"></span>
                        </div>
                    </div>
                @empty
                    <div class="dashboard-empty-chart">
                        <i class="fas fa-chart-bar"></i>
                        <span>Belum ada data produk untuk grafik.</span>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card dashboard-chart-card">
            <div class="card-body">
                <div class="dashboard-card-heading">
                    <div>
                        <h5>Status Produk</h5>
                        <p>Perbandingan produk publis dan diblokir.</p>
                    </div>
                    <i class="fas fa-chart-pie"></i>
                </div>

                @php
                    $statusTotal = max($totalProduk, 1);
                    $publisPersen = round(($produkPublis / $statusTotal) * 100);
                    $blokPersen = round(($produkBlok / $statusTotal) * 100);
                @endphp
                <div class="dashboard-status-chart">
                    <div class="dashboard-donut" style="--publis: {{ $publisPersen }}%;">
                        <div>
                            <strong>{{ $totalProduk }}</strong>
                            <span>Total Produk</span>
                        </div>
                    </div>
                    <div class="dashboard-status-list">
                        <div><span class="dashboard-status-dot dashboard-status-publis"></span><p>Publis <strong>{{ $produkPublis }}</strong></p></div>
                        <div><span class="dashboard-status-dot dashboard-status-blok"></span><p>Blok <strong>{{ $produkBlok }}</strong></p></div>
                        <div><span class="dashboard-status-dot dashboard-status-value"></span><p>Nilai Stok <strong>Rp {{ number_format($nilaiStok, 0, ',', '.') }}</strong></p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card dashboard-chart-card dashboard-product-card">
    <div class="card-body">
        <div class="dashboard-card-heading">
            <div>
                <h5>Produk Terbaru</h5>
                <p>Produk yang terakhir ditambahkan atau diperbarui.</p>
            </div>
            <a href="{{ route('backend.produk.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
        </div>

        <div class="table-responsive">
            <table class="table dashboard-product-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produkTerbaru as $produk)
                        <tr>
                            <td>
                                <div class="dashboard-product-name">
                                    @if ($produk->foto)
                                        <img src="{{ asset('storage/img-produk/' . $produk->foto) }}" alt="{{ $produk->nama_produk }}">
                                    @else
                                        <span><i class="fas fa-box"></i></span>
                                    @endif
                                    <strong>{{ $produk->nama_produk }}</strong>
                                </div>
                            </td>
                            <td>{{ $produk->kategori->nama_kategori ?? '-' }}</td>
                            <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                            <td>{{ $produk->stok }}</td>
                            <td>
                                <span class="dashboard-product-status {{ $produk->status == 1 ? 'dashboard-product-publish' : 'dashboard-product-block' }}">
                                    {{ $produk->status == 1 ? 'Publis' : 'Blok' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="dashboard-empty-table">Belum ada produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection