@extends('_voler.master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Daftar Batch Produksi</h4>
                <a href="{{ route('production-batches.create') }}" class="btn btn-success float-end">
                    <i data-feather="plus"></i> Tambah Batch
                </a>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <table class="table">
                    <thead>
                        <tr>
                            <th>Tanggal Produksi</th>
                            <th>Nomor Batch</th>
                            <th>Produk</th>
                            <th>Jumlah Stok yang diProduksi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($batches as $batch)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($batch->tanggal_produksi)->format('d-m-Y') }}</td>
                            <td>{{ $batch->nomor_batch }}</td>
                            <td>{{ $batch->product->nama_produk }}</td>
                            <td>{{ number_format($batch->jumlah_diproduksi) }}</td>
                            <td>
                                <a href="{{ route('production-batches.show', $batch->id) }}" 
                                class="btn btn-sm btn-info me-1">
                                    <i data-feather="eye"></i> Detail
                                </a>
                                <a href="{{ route('production-batches.qr', $batch->id) }}" 
                                class="btn btn-sm btn-primary">
                                    <i data-feather="grid"></i> QR Code
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-3 d-flex justify-content-between align-items-center">
                    <div>
                        <small>
                            Menampilkan {{ $batches->firstItem() }} sampai {{ $batches->lastItem() }} dari {{ $batches->total() }} data
                        </small>
                    </div>
                    <div>
                        {{ $batches->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection