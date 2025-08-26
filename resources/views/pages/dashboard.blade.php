@extends('_voler.master')

@section('content')
<div class="page-heading">
    <h3>Dashboard</h3>
</div>
<div class="page-content">
    <section class="row">
        <div class="col-12 col-lg-12">
            <div class="row">
                <!-- Total Produk -->
                <div class="col-12 col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="stats-icon purple">
                                        <i data-feather="box"></i>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold mb-0">Produk Aktif</h6>
                                    <h6 class="font-extrabold mb-0">{{ $totalProduk }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Transaksi -->
                <div class="col-12 col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="stats-icon blue">
                                        <i data-feather="shopping-cart"></i>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold mb-0">Total Transaksi</h6>
                                    <h6 class="font-extrabold mb-0">{{ $totalTransaksi }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Pendapatan -->
                <div class="col-12 col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="stats-icon green">
                                        <i data-feather="credit-card"></i>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold mb-0">Total Pendapatan</h6>
                                    <h6 class="font-extrabold mb-0">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    @if($produkWarning->count() > 0)
<section class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white border-bottom">
                <strong class="text-dark">⚠️ Produk Stok Menipis / Habis</strong>
            </div>
            <div class="card-body p-3">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead class="bg-white text-dark">
                            <tr>
                                <th>Kode</th>
                                <th>Nama Produk</th>
                                <th>Jumlah</th>
                                <th>Status Stok</th>
                                <th>Tanggal Kadaluarsa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($produkWarning as $produk)
                            <tr>
                                <td>{{ $produk->kode_produk }}</td>
                                <td>{{ $produk->nama_produk }}</td>
                                <td>{{ number_format($produk->jumlah) }}</td>
                                <td>
                                    <span class="badge 
                                        {{ $produk->status_stok == 'habis' ? 'bg-danger' : 'bg-warning text-white' }}">
                                        {{ ucfirst($produk->status_stok) }}
                                    </span>
                                </td>
                                <td>
                                    {{ $produk->tanggal_kadaluarsa ? \Carbon\Carbon::parse($produk->tanggal_kadaluarsa)->format('d M Y') : '-' }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<div class="col-12 col-md-12">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                <i data-feather="trending-down" class="me-2"></i>
                Alert Stok
            </h5>
            <a href="{{ route('stock-prediction.index') }}" class="btn btn-sm btn-outline-primary">
                Lihat Semua
            </a>
        </div>
        <div class="card-body">
            @php
                $stockService = app(\App\Services\StockPredictionService::class);
                $urgentProducts = $stockService->getUrgentProducts();
                $summaryStats = $stockService->getSummaryStats();
            @endphp

            @if(count($urgentProducts) > 0)
                {{-- Mini stats --}}
                <div class="row mb-3">
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon red me-2" style="width: 30px; height: 30px;">
                                <i data-feather="alert-triangle" style="width: 16px; height: 16px;"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">{{ $summaryStats['critical_count'] }}</h6>
                                <small class="text-muted">Kritis</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="stats-icon yellow me-2" style="width: 30px; height: 30px;">
                                <i data-feather="alert-circle" style="width: 16px; height: 16px;"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">{{ $summaryStats['warning_count'] }}</h6>
                                <small class="text-muted">Perhatian</small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Urgent products list --}}
                <div class="urgent-products-list" style="max-height: 200px; overflow-y: auto;">
                    @foreach(array_slice($urgentProducts, 0, 5) as $prediction)
                        @php
                            $badgeClass = $prediction['level'] === 'critical' ? 'bg-danger' : 'bg-warning';
                            $iconColor = $prediction['level'] === 'critical' ? 'text-danger' : 'text-warning';
                        @endphp
                        <div class="d-flex justify-content-between align-items-center mb-2 p-2 border rounded">
                            <div class="d-flex align-items-center">
                                <i data-feather="package" class="me-2 {{ $iconColor }}" style="width: 16px; height: 16px;"></i>
                                <div>
                                    <div class="fw-bold" style="font-size: 0.9rem;">
                                        {{ $prediction['product']->nama_produk }}
                                    </div>
                                    <small class="text-muted">
                                        Stok: {{ number_format($prediction['current_stock'], 0) }} |
                                        @if($prediction['days_remaining'])
                                            {{ $prediction['days_remaining'] }} hari tersisa
                                        @else
                                            Tidak ada data penjualan
                                        @endif
                                    </small>
                                </div>
                            </div>
                            <span class="badge {{ $badgeClass }}" style="font-size: 0.7rem;">
                                {{ $prediction['level'] === 'critical' ? 'KRITIS' : 'PERHATIAN' }}
                            </span>
                        </div>
                    @endforeach

                    @if(count($urgentProducts) > 5)
                        <div class="text-center">
                            <small class="text-muted">
                                Dan {{ count($urgentProducts) - 5 }} produk lainnya...
                            </small>
                        </div>
                    @endif
                </div>

                {{-- Quick actions --}}
                <div class="mt-3 pt-3 border-top">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i data-feather="eye" style="width: 14px; height: 14px;"></i>
                            Lihat Stok
                        </a>
                        <a href="{{ route('stock-prediction.export') }}" class="btn btn-sm btn-outline-success">
                            <i data-feather="download" style="width: 14px; height: 14px;"></i>
                            Export
                        </a>
                    </div>
                </div>
            @else
                {{-- No urgent products --}}
                <div class="text-center py-3">
                    <i data-feather="check-circle" class="text-success mb-2" style="width: 48px; height: 48px;"></i>
                    <h6 class="text-success">Semua Stok Aman</h6>
                    <small class="text-muted">
                        {{ $summaryStats['total_products'] }} produk dipantau
                    </small>
                </div>
                
                <div class="mt-3">
                    <a href="{{ route('stock-prediction.index') }}" class="btn btn-sm btn-outline-primary w-100">
                        <i data-feather="trending-down" style="width: 14px; height: 14px;"></i>
                        Lihat Detail Prediksi
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>



</div>

<style>
.stats-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.stats-icon i {
    width: 24px;
    height: 24px;
}

.stats-icon.purple {
    background-color: rgba(102, 16, 242, 0.1);
    color: #6610f2;
}

.stats-icon.blue {
    background-color: rgba(13, 110, 253, 0.1);
    color: #0d6efd;
}

.stats-icon.green {
    background-color: rgba(25, 135, 84, 0.1);
    color: #198754;
}

@media (max-width: 768px) {
    .stats-icon {
        width: 50px;
        height: 50px;
    }
    .stats-icon i {
        width: 20px;
        height: 20px;
    }
}
</style>
@endsection
