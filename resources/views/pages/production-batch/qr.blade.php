@extends('_voler.master')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">QR Code - {{ $batch->product->nama_produk }}</h4>
                <a href="{{ route('production-batches.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i data-feather="arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body text-center">
                <div class="mb-4">
                    <h5>{{ $batch->product->nama_produk }}</h5>
                    <p class="text-muted mb-1">Batch: <strong>{{ $batch->nomor_batch }}</strong></p>
                    <p class="text-muted">Jumlah: {{ number_format($batch->jumlah_diproduksi, 2) }} unit</p>
                </div>

                {{-- QR Code --}}
                <div class="mb-4">
                    {!! QrCode::size(300)->generate(route('production-batches.trace', $batch->nomor_batch)) !!}
                </div>

                {{-- Buttons --}}
                <div class="d-flex gap-2 justify-content-center">
                    <a href="{{ route('production-batches.trace', $batch->nomor_batch) }}" 
                       target="_blank" 
                       class="btn btn-info">
                        <i data-feather="external-link"></i> Preview
                    </a>
                    <button onclick="window.print()" class="btn btn-primary">
                        <i data-feather="printer"></i> Cetak
                    </button>
                </div>

                {{-- Info --}}
                <div class="mt-4 p-3 bg-light rounded">
                    <small class="text-muted">
                        <i data-feather="info" width="16" height="16"></i>
                        Scan QR Code ini untuk melihat informasi lengkap produk
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Print Styles --}}
<style>
@media print {
    body * {
        visibility: hidden;
    }
    .card, .card * {
        visibility: visible;
    }
    .card {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .btn, .card-header a {
        display: none !important;
    }
}
</style>
@endsection