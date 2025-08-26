@extends('_voler.master')

@section('content')
<div class="page-title">
    <div class="row">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>Laporan Penjualan</h3>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first">
            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                <button class="btn btn-primary btn-sm" onclick="exportPdf()">
                    <i class="bi bi-file-earmark-pdf"></i> Export PDF
                </button>
                <!-- <button class="btn btn-success btn-sm" onclick="exportExcel()">
                    <i class="bi bi-file-earmark-excel"></i> Export Excel
                </button> -->
            </nav>
        </div>
    </div>
</div>

<section class="section">
    {{-- Filter Tanggal --}}
    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('reports.index') }}">
                <div class="row">
                    <div class="col-md-4">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                    </div>
                    <div class="col-md-4">
                        <label>Tanggal Akhir</label>
                        <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                    </div>
                    <div class="col-md-4">
                        <label>&nbsp;</label><br>
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <button type="button" class="btn btn-secondary" onclick="resetFilter()">Reset</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        {{-- Statistik Ringkasan --}}
        <div class="col-md-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted">Total Transaksi</h6>
                            <h3 id="totalTransaksi">{{ $totalTransaksi }}</h3>
                        </div>
                        <div class="avatar avatar-lg">
                            <div class="avatar-content">
                                <i class="bi bi-receipt fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted">Total Pendapatan</h6>
                            <h3 id="totalPendapatan">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                            @if($trendPendapatan != 0)
                                <small class="{{ $trendPendapatan > 0 ? 'text-success' : 'text-danger' }}">
                                    <i class="bi bi-arrow-{{ $trendPendapatan > 0 ? 'up' : 'down' }}"></i>
                                    {{ number_format(abs($trendPendapatan), 1) }}%
                                </small>
                            @endif
                        </div>
                        <div class="avatar avatar-lg">
                            <div class="avatar-content">
                                <i class="bi bi-currency-dollar fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted">Rata-rata per Transaksi</h6>
                            <h3>Rp {{ number_format($rata2Transaksi, 0, ',', '.') }}</h3>
                        </div>
                        <div class="avatar avatar-lg">
                            <div class="avatar-content">
                                <i class="bi bi-graph-up fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-muted">Produk Habis</h6>
                            <h3 class="text-danger">{{ $jumlahProdukHabis }}</h3>
                        </div>
                        <div class="avatar avatar-lg">
                            <div class="avatar-content">
                                <i class="bi bi-exclamation-triangle fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Produk Habis --}}
            @if($produkHabis->count() > 0)
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h6>Produk Habis ({{ $jumlahProdukHabis }} Produk)</h6>
                    </div>
                    <div class="card-body">
                        @foreach($produkHabis as $index => $produk)
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-secondary me-2">{{ $index + 1 }}</span>
                                    <div>
                                        <strong>{{ $produk->nama_produk }}</strong><br>
                                        <small class="text-muted">Rp {{ number_format($produk->harga_satuan, 0, ',', '.') }}</small>
                                    </div>
                                </div>
                                <span class="badge bg-danger">Stok Habis</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        {{-- Produk Terlaris --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6>Top 5 Produk Terlaris (Quantity)</h6>
                </div>
                <div class="card-body">
                    @if($produkTerlaris->count() > 0)
                        @foreach($produkTerlaris as $index => $produk)
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-primary me-2">{{ $index + 1 }}</span>
                                    <div>
                                        <strong>{{ $produk->nama_produk }}</strong><br>
                                        <small class="text-muted">Rp {{ number_format($produk->harga_satuan, 0, ',', '.') }}</small>
                                    </div>
                                </div>
                                <span class="badge bg-success">{{ $produk->total_terjual }} pcs</span>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">Tidak ada data produk terlaris</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Produk Pendapatan Tertinggi --}}
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6>Top 5 Produk Pendapatan Tertinggi</h6>
                </div>
                <div class="card-body">
                    @if($produkPendapatanTertinggi->count() > 0)
                        @foreach($produkPendapatanTertinggi as $index => $produk)
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-warning me-2">{{ $index + 1 }}</span>
                                    <div>
                                        <strong>{{ $produk->nama_produk }}</strong><br>
                                        <small class="text-muted">{{ $produk->total_terjual }} pcs</small>
                                    </div>
                                </div>
                                <span class="badge bg-success">Rp {{ number_format($produk->total_pendapatan, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted">Tidak ada data pendapatan produk</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Alert Stok Rendah --}}
        @if($produkStokRendah->count() > 0)
        <div class="col-12">
            <div class="alert alert-warning">
                <h6><i class="bi bi-exclamation-triangle"></i> Peringatan Stok Rendah</h6>
                <div class="row">
                    @foreach($produkStokRendah as $produk)
                        <div class="col-md-2">
                            <small><strong>{{ $produk->nama_produk }}</strong><br>Sisa: {{ $produk->jumlah }} pcs</small>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        {{-- Tab untuk berbagai grafik --}}
        <div class="col-12 mt-4">
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs" id="chartTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="penjualan-tab" data-bs-toggle="tab" data-bs-target="#penjualan" type="button">
                                Grafik Penjualan
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="jam-sibuk-tab" data-bs-toggle="tab" data-bs-target="#jam-sibuk" type="button">
                                Analisis Jam Sibuk
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="chartTabsContent">
                        <div class="tab-pane fade show active" id="penjualan">
                            <div class="row mb-3">
                                <div class="col-12">
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-outline-primary active" onclick="showChart('harian')">Harian</button>
                                        <button type="button" class="btn btn-outline-primary" onclick="showChart('mingguan')">Mingguan</button>
                                        <button type="button" class="btn btn-outline-primary" onclick="showChart('bulanan')">Bulanan</button>
                                    </div>
                                </div>
                            </div>
                            <div id="chart-penjualan"></div>
                        </div>
                        <div class="tab-pane fade" id="jam-sibuk">
                            <div id="chart-jam-sibuk"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('assets/vendors/apexcharts/apexcharts.min.js') }}"></script>
<script>
    const harianData = {!! json_encode($harian) !!};
    const mingguanData = {!! json_encode($mingguan) !!};
    const bulananData = {!! json_encode($bulanan) !!};
    const jamSibukData = {!! json_encode($jamSibuk) !!};

    let currentChart = null;
    let jamSibukChart = null;

    // Inisialisasi chart penjualan
    function showChart(period) {
        if (currentChart) {
            currentChart.destroy();
        }

        // Update active button
        document.querySelectorAll('.btn-group .btn').forEach(btn => btn.classList.remove('active'));
        event.target.classList.add('active');

        let data, categories, title;

        switch(period) {
            case 'harian':
                data = harianData.map(e => e.total);
                categories = harianData.map(e => e.tanggal);
                title = 'Penjualan Harian (30 Hari Terakhir)';
                break;
            case 'mingguan':
                data = mingguanData.map(e => e.total);
                categories = mingguanData.map(e => 'Minggu ' + e.minggu);
                title = 'Penjualan Mingguan (12 Minggu Terakhir)';
                break;
            case 'bulanan':
                data = bulananData.map(e => e.total);
                categories = bulananData.map(e => e.bulan);
                title = 'Penjualan Bulanan (12 Bulan Terakhir)';
                break;
        }

        const options = {
            chart: {
                height: 400,
                type: 'area',
                toolbar: {
                    show: true
                }
            },
            series: [{
                name: 'Pendapatan',
                data: data
            }],
            xaxis: {
                categories: categories,
                labels: {
                    rotate: -45
                }
            },
            yaxis: {
                labels: {
                    formatter: function (value) {
                        return "Rp " + value.toLocaleString('id-ID');
                    }
                }
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.7,
                    opacityTo: 0.3,
                }
            },
            title: {
                text: title,
                align: 'center'
            },
            tooltip: {
                y: {
                    formatter: function (value) {
                        return "Rp " + value.toLocaleString('id-ID');
                    }
                }
            }
        };

        currentChart = new ApexCharts(document.querySelector("#chart-penjualan"), options);
        currentChart.render();
    }

    // Inisialisasi chart jam sibuk
    function initJamSibukChart() {
        const options = {
            chart: {
                height: 350,
                type: 'bar'
            },
            series: [{
                name: 'Jumlah Transaksi',
                data: jamSibukData.map(e => e.jumlah_transaksi)
            }],
            xaxis: {
                categories: jamSibukData.map(e => e.jam + ':00'),
                title: {
                    text: 'Jam'
                }
            },
            yaxis: {
                title: {
                    text: 'Jumlah Transaksi'
                }
            },
            title: {
                text: 'Analisis Transaksi per Jam (Hari Ini)',
                align: 'center'
            },
            colors: ['#435ebe']
        };

        jamSibukChart = new ApexCharts(document.querySelector("#chart-jam-sibuk"), options);
        jamSibukChart.render();
    }

    // Load data real-time setiap 5 menit
    function loadRealTimeData() {
        fetch('/reports/realtime-stats')
            .then(response => response.json())
            .then(data => {
                // Update data real-time di dashboard
                console.log('Real-time data:', data);
            })
            .catch(error => console.error('Error:', error));
    }

    // Export functions
    function exportPdf() {
        window.open('/reports/export-pdf?start_date={{ $startDate }}&end_date={{ $endDate }}', '_blank');
    }

    function exportExcel() {
        window.open('/reports/export-excel?start_date={{ $startDate }}&end_date={{ $endDate }}', '_blank');
    }

    function resetFilter() {
        window.location.href = '{{ route("reports.index") }}';
    }

    // Inisialisasi saat halaman load
    document.addEventListener('DOMContentLoaded', function() {
        showChart('harian');
        
        // Event listener untuk tab
        document.getElementById('jam-sibuk-tab').addEventListener('shown.bs.tab', function() {
            if (!jamSibukChart) {
                initJamSibukChart();
            }
        });

        // Load real-time data setiap 5 menit
        loadRealTimeData();
        setInterval(loadRealTimeData, 300000);
    });
</script>
@endpush