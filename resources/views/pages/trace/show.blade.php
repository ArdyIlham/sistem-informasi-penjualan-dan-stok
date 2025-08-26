@extends('_voler.master')

@section('content')
<section id="traceability-info">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Traceability: {{ $transaksi->kode_transaksi }}</h4>
                    <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Kode Transaksi</strong></div>
                        <div class="col-md-8">{{ $transaksi->kode_transaksi }}</div>

                        <div class="col-md-4"><strong>Tanggal Transaksi</strong></div>
                        <div class="col-md-8">{{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->translatedFormat('d F Y') }}</div>

                        <div class="col-md-4"><strong>Kasir</strong></div>
                        <div class="col-md-8">{{ $transaksi->user->name ?? '-' }}</div>
                    </div>

                    <hr>

                    @foreach ($transaksi->items as $item)
                        <div class="mb-5">
                            <h5 class="mb-3">Produk: {{ $item->product->nama_produk ?? '-' }}</h5>
                            <div class="row mb-2">
                                <div class="col-md-4"><strong>Dibuat oleh</strong></div>
                                <div class="col-md-8">{{ $item->product->user->name ?? '-' }}</div>

                                <div class="col-md-4"><strong>Nomor Batch</strong></div>
                                <div class="col-md-8">{{ optional($item->productionBatch)->nomor_batch ?? '-' }}</div>

                                <div class="col-md-4"><strong>Tanggal Produksi</strong></div>
                                <div class="col-md-8">
                                    {{ optional($item->productionBatch)?->tanggal_produksi 
                                        ? \Carbon\Carbon::parse($item->productionBatch->tanggal_produksi)->translatedFormat('d F Y')
                                        : '-' }}
                                </div>
                            </div>

                            <h6 class="mt-3">Bahan Baku:</h6>
                            @php
                                $materials = optional($item->productionBatch)?->rawMaterials ?? collect();
                            @endphp

                            @if ($materials->count())
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered mb-0">
                                    <thead>
                                        <tr>
                                            <th>Nama Bahan Baku</th>
                                            <th>Jumlah Pemakaian</th>
                                            <th>Satuan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($materials as $material)
                                            <tr>
                                                <td>{{ $material->nama_bahan_baku }}</td>
                                                <td>{{ $material->pivot->jumlah_pemakaian }}</td>
                                                <td>{{ $material->satuan }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted">Tidak ada data bahan baku.</p>
                        @endif
                        </div>
                        <hr>
                    @endforeach

                    {{-- QR Code --}}
                    <div class="text-center mt-4">
                        <h6>QR Code Traceability</h6>
                        <div>
                            {!! QrCode::size(200)->generate(url('/trace/' . $transaksi->kode_transaksi)) !!}
                        </div>
                        <!-- <a href="{{ route('trace.print-qr', $transaksi->kode_transaksi) }}" target="_blank" class="btn btn-primary">
                            <i data-feather="printer"></i> Cetak QR Code
                        </a> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
