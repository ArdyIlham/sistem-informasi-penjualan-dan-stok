@extends('_voler.master')

@section('content')
<div class="row" id="basic-table">
    <div class="col-12 col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Daftar Transaksi</h4>
                <div class="float-end">
                    <a class="btn btn-outline-success" href="{{ route('transactions.exportExcel') }}">
                        <i data-feather="file-text"></i> Export Excel
                    </a>
                    <a class="btn btn-success" href="{{ route('transactions.create') }}">
                        <i data-feather="plus" class="me-50"></i> Tambah
                    </a>
                </div>
            </div>

            <div class="card-content">
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <form method="GET" class="row mb-4 g-2">
                            <div class="col-md-2">
                                <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" class="form-control" placeholder="Dari Tanggal">
                            </div>
                            <div class="col-md-2">
                                <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" class="form-control" placeholder="Sampai Tanggal">
                            </div>
                            <div class="col-md-2">
                                <select name="metode_pembayaran" class="form-select">
                                    <option value="">Semua Metode</option>
                                    <option value="Tunai" {{ request('metode_pembayaran') == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                                    <option value="Transfer" {{ request('metode_pembayaran') == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                                    <option value="QRIS" {{ request('metode_pembayaran') == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="status_transaksi" class="form-select">
                                    <option value="">Semua Status</option>
                                    <option value="Selesai" {{ request('status_transaksi') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="Dibatalkan" {{ request('status_transaksi') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="nama_pelanggan" class="form-control" value="{{ request('nama_pelanggan') }}" placeholder="Nama Pelanggan">
                            </div>
                            <div class="col-md-2 d-flex">
                                <select name="sort_by" class="form-select me-1">
                                    <option value="tanggal_transaksi" {{ request('sort_by') == 'tanggal_transaksi' ? 'selected' : '' }}>Sort: Tanggal</option>
                                    <option value="total_harga" {{ request('sort_by') == 'total_harga' ? 'selected' : '' }}>Total Harga</option>
                                    <option value="nama_pelanggan" {{ request('sort_by') == 'nama_pelanggan' ? 'selected' : '' }}>Nama Pelanggan</option>
                                </select>
                                <select name="sort_dir" class="form-select">
                                    <option value="asc" {{ request('sort_dir') == 'asc' ? 'selected' : '' }}>Naik</option>
                                    <option value="desc" {{ request('sort_dir') == 'desc' ? 'selected' : '' }}>Turun</option>
                                </select>
                            </div>
                            <div class="col-md-12 mt-2 text-end">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i data-feather="filter"></i> Filter
                                </button>
                                <a href="{{ route('transactions.index') }}" class="btn btn-light btn-sm">
                                    Reset
                                </a>
                            </div>
                        </form>
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Tanggal</th>
                                    <th>Pelanggan</th>
                                    <th>Kasir</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Metode</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($transactions as $trx)
                                    <tr>
                                        <td>{{ $trx->kode_transaksi }}</td>
                                        <td>{{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->format('d/m/Y') }}</td>
                                        <td>{{ $trx->nama_pelanggan ?? '-' }}</td>
                                        <td>{{ $trx->user->name ?? '-' }}</td>
                                        <td>Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="badge bg-{{ $trx->status_transaksi == 'Selesai' ? 'success' : 'danger' }}">
                                                {{ $trx->status_transaksi }}
                                            </span>
                                        </td>
                                        <td>{{ $trx->metode_pembayaran }}</td>
                                        <td>
                                            <a href="{{ route('transactions.show', $trx->id) }}" class="btn btn-info btn-sm">
                                                <i data-feather="eye"></i>
                                            </a>
                                            <a href="{{ route('transactions.downloadReceipt', $trx->id) }}" class="btn btn-warning btn-sm" title="Download Struk">
                                                <i data-feather="download"></i>
                                            </a>
                                            <a href="{{ route('trace.show', $trx->kode_transaksi) }}" class="btn btn-secondary btn-sm" title="Trace Produk">
                                                <i data-feather="activity"></i>
                                            </a>
                                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $trx->id }}">
                                                <i data-feather="trash-2"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">Tidak ada data transaksi</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="mt-3">
                            {{ $transactions->links('pagination::bootstrap-5') }}
                        </div>

                        @foreach ($transactions as $trx)
                            <div class="modal fade" id="deleteModal{{ $trx->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $trx->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="{{ route('transactions.destroy', $trx->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Hapus Transaksi</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                Yakin ingin menghapus transaksi <strong>{{ $trx->kode_transaksi }}</strong>?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">Hapus</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
