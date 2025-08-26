@extends('_voler.master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Laporan Bahan Baku</h4>
                <div class="float-end">
                    <button type="button" class="btn btn-success me-2" onclick="exportPdf()">
                        <i data-feather="download" class="me-50"></i> Export PDF
                    </button>
                    <a href="{{ route('raw-materials.index') }}" class="btn btn-secondary">
                        <i data-feather="arrow-left" class="me-50"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="card-content">
                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" action="{{ route('raw-materials.report') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-3">
                                <label class="form-label">Status Stok</label>
                                <select name="status_stok" class="form-control">
                                    <option value="">Semua Status</option>
                                    <option value="tersedia" {{ request('status_stok') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                    <option value="menipis" {{ request('status_stok') == 'menipis' ? 'selected' : '' }}>Menipis</option>
                                    <option value="habis" {{ request('status_stok') == 'habis' ? 'selected' : '' }}>Habis</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Status Aktif</label>
                                <select name="is_active" class="form-control">
                                    <option value="">Semua</option>
                                    <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Stok Menipis</label>
                                <select name="stok_menipis" class="form-control">
                                    <option value="">Tidak</option>
                                    <option value="1" {{ request('stok_menipis') == '1' ? 'selected' : '' }}>Ya</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Urutkan</label>
                                <select name="sort_by" class="form-control">
                                    <option value="nama_bahan_baku" {{ request('sort_by') == 'nama_bahan_baku' ? 'selected' : '' }}>Nama</option>
                                    <option value="jumlah" {{ request('sort_by') == 'jumlah' ? 'selected' : '' }}>Jumlah</option>
                                    <option value="harga_satuan" {{ request('sort_by') == 'harga_satuan' ? 'selected' : '' }}>Harga</option>
                                    <option value="status_stok" {{ request('sort_by') == 'status_stok' ? 'selected' : '' }}>Status</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Arah</label>
                                <select name="sort_order" class="form-control">
                                    <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>A-Z</option>
                                    <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Z-A</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i data-feather="filter" class="me-50"></i> Filter
                                </button>
                                <a href="{{ route('raw-materials.report') }}" class="btn btn-outline-secondary">
                                    <i data-feather="refresh-cw" class="me-50"></i> Reset
                                </a>
                            </div>
                        </div>
                    </form>

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-6 col-lg-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="text-muted">Total Item</h6>
                                            <h3>{{ $stats['total_items'] }}</h3>
                                        </div>
                                        <div class="avatar avatar-lg">
                                            <div class="avatar-content">
                                                <i class="bi bi-box fs-1"></i>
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
                                            <h6 class="text-muted">Total Nilai</h6>
                                            <h3>Rp {{ number_format($stats['total_value'], 2) }}</h3>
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
                                            <h6 class="text-muted">Stok Menipis</h6>
                                            <h3>{{ $stats['stock_running_out'] }}</h3>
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
                        <div class="col-md-6 col-lg-3">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="text-muted">Stok Habis</h6>
                                            <h3>{{ $stats['stock_empty'] }}</h3>
                                        </div>
                                        <div class="avatar avatar-lg">
                                            <div class="avatar-content">
                                                <i class="bi bi-x-circle fs-1"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Data Table -->
                    <div class="table-responsive">
                        <table class="table table-striped" id="reportTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama Bahan</th>
                                    <th>Jumlah</th>
                                    <th>Satuan</th>
                                    <th>Stok Min</th>
                                    <th>Status</th>
                                    <th>Harga Satuan</th>
                                    <th>Total Nilai</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($datas as $index => $data)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $data->kode_bahan }}</td>
                                    <td>{{ $data->nama_bahan_baku }}</td>
                                    <td>{{ number_format($data->jumlah, 2) }}</td>
                                    <td>{{ $data->satuan }}</td>
                                    <td>{{ $data->stok_minimum }}</td>
                                    <td>
                                        @if($data->status_stok == 'tersedia')
                                            <span class="badge bg-success">Tersedia</span>
                                        @elseif($data->status_stok == 'menipis')
                                            <span class="badge bg-warning">Menipis</span>
                                        @else
                                            <span class="badge bg-danger">Habis</span>
                                        @endif
                                    </td>
                                    <td>Rp {{ number_format($data->harga_satuan, 2) }}</td>
                                    <td>Rp {{ number_format($data->jumlah * $data->harga_satuan, 2) }}</td>
                                    <td>{{ $data->keterangan ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center">Tidak ada data yang ditemukan</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="mt-3 d-flex justify-content-between align-items-center">
                            <div>
                                <small>
                                    Menampilkan {{ $datas->firstItem() }} sampai {{ $datas->lastItem() }} dari {{ $datas->total() }} data
                                </small>
                            </div>
                            <div>
                                {{ $datas->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function exportPdf() {
    const urlParams = new URLSearchParams(window.location.search);
    const exportUrl = '{{ route("raw-materials.export-pdf") }}?' + urlParams.toString();
    
    window.open(exportUrl, '_blank');
}
</script>
@endsection