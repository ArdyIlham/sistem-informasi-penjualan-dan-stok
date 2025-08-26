@extends('_voler.master')

@section('content')
<div class="row">
    <!-- Summary Cards -->
    <div class="col-12">
        <div class="row">
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon red mb-2">
                                    <i data-feather="alert-triangle"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Kritis</h6>
                                <h6 class="font-extrabold mb-0">{{ $summaryStats['critical_count'] }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon yellow mb-2">
                                    <i data-feather="alert-circle"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Perhatian</h6>
                                <h6 class="font-extrabold mb-0">{{ $summaryStats['warning_count'] }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon blue mb-2">
                                    <i data-feather="info"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Info</h6>
                                <h6 class="font-extrabold mb-0">{{ $summaryStats['info_count'] }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-4 py-4-5">
                        <div class="row">
                            <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                <div class="stats-icon green mb-2">
                                    <i data-feather="check-circle"></i>
                                </div>
                            </div>
                            <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                <h6 class="text-muted font-semibold">Aman</h6>
                                <h6 class="font-extrabold mb-0">{{ $summaryStats['safe_count'] }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">Prediksi Stok Produk</h4>
                <div>
                    <a href="{{ route('stock-prediction.export') }}" class="btn btn-success btn-sm">
                        <i data-feather="download" class="me-50"></i> Export
                    </a>
                    <button type="button" class="btn btn-primary btn-sm" onclick="refreshData()">
                        <i data-feather="refresh-cw" class="me-50"></i> Refresh
                    </button>
                </div>
            </div>
            <div class="card-content">
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <!-- Filter -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <select id="levelFilter" class="form-control">
                                <option value="">Semua Level</option>
                                <option value="critical">Kritis</option>
                                <option value="warning">Perhatian</option>
                                <option value="info">Info</option>
                                <option value="safe">Aman</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="text" id="searchProduct" class="form-control" placeholder="Cari produk...">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped" id="predictionTable">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Stok Saat Ini</th>
                                    <th>Stok Min</th>
                                    <th>Rata-rata Penjualan/Hari</th>
                                    <th>Prediksi Hari Tersisa</th>
                                    <th>Status</th>
                                    <th>Rekomendasi Produksi</th>
                                    <th>Penjualan Terakhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($predictions as $prediction)
                                <tr data-level="{{ $prediction['level'] }}" data-product="{{ strtolower($prediction['product']->nama_produk) }}">
                                    <td>
                                        <div>
                                            <strong>{{ $prediction['product']->nama_produk }}</strong><br>
                                            <small class="text-muted">{{ $prediction['product']->kode_produk }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-bold">{{ number_format($prediction['current_stock'], 0) }}</span>
                                    </td>
                                    <td>{{ $prediction['minimum_stock'] }}</td>
                                    <td>{{ $prediction['average_daily_sales'] }}</td>
                                    <td>
                                        @if ($prediction['days_remaining'])
                                            <span class="fw-bold">{{ $prediction['days_remaining'] }} hari</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $badgeClass = match($prediction['level']) {
                                                'critical' => 'bg-danger',
                                                'warning' => 'bg-warning',
                                                'info' => 'bg-info',
                                                default => 'bg-success'
                                            };
                                            $levelText = match($prediction['level']) {
                                                'critical' => 'KRITIS',
                                                'warning' => 'PERHATIAN',
                                                'info' => 'INFO',
                                                default => 'AMAN'
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ $levelText }}</span>
                                        <br><small class="text-muted">{{ $prediction['message'] }}</small>
                                    </td>
                                    <td>
                                        @if ($prediction['recommended_production'] > 0)
                                            <span class="fw-bold text-primary">{{ number_format($prediction['recommended_production'], 0) }} pcs</span>
                                        @else
                                            <span class="text-muted">Tidak perlu</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($prediction['last_sales_date'])
                                            {{ \Carbon\Carbon::parse($prediction['last_sales_date'])->format('d/m/Y') }}
                                        @else
                                            <span class="text-muted">Tidak ada data</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if (count($predictions) === 0)
                        <div class="text-center py-4">
                            <i data-feather="inbox" class="mb-3" style="width: 48px; height: 48px;"></i>
                            <h5>Tidak ada data prediksi</h5>
                            <p class="text-muted">Pastikan ada produk aktif dan data transaksi</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Urgent Products Alert (jika ada) -->
@if (count($urgentProducts) > 0)
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1050">
    <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header bg-danger text-white">
            <i data-feather="alert-triangle" class="me-2"></i>
            <strong class="me-auto">Peringatan Stok!</strong>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            Ada {{ count($urgentProducts) }} produk yang memerlukan perhatian segera!
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
// Filter table
document.getElementById('levelFilter').addEventListener('change', filterTable);
document.getElementById('searchProduct').addEventListener('input', filterTable);

function filterTable() {
    const levelFilter = document.getElementById('levelFilter').value;
    const searchFilter = document.getElementById('searchProduct').value.toLowerCase();
    const rows = document.querySelectorAll('#predictionTable tbody tr');

    rows.forEach(row => {
        const level = row.getAttribute('data-level');
        const product = row.getAttribute('data-product');
        
        const levelMatch = !levelFilter || level === levelFilter;
        const productMatch = !searchFilter || product.includes(searchFilter);
        
        if (levelMatch && productMatch) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function refreshData() {
    location.reload();
}

// Auto refresh setiap 5 menit
setInterval(() => {
    console.log('Auto refreshing stock prediction data...');
    // Bisa ganti dengan AJAX call jika tidak mau reload page
}, 300000); // 5 menit
</script>
@endpush