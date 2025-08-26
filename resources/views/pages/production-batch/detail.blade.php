@extends('_voler.master')

@section('content')
<div class="row">
    <div class="col-12 col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4>Detail Batch Produksi</h4>
                <a href="{{ route('production-batches.index') }}" class="btn btn-secondary float-end">Kembali</a>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Nomor Batch</dt>
                    <dd class="col-sm-8">{{ $batch->nomor_batch }}</dd>

                    <dt class="col-sm-4">Produk</dt>
                    <dd class="col-sm-8">{{ $batch->product->nama_produk }}</dd>

                    <dt class="col-sm-4">Jumlah Diproduksi</dt>
                    <dd class="col-sm-8">{{ number_format($batch->jumlah_diproduksi) }} stok</dd>

                    <dt class="col-sm-4">Tanggal Produksi</dt>
                    <dd class="col-sm-8">{{ \Carbon\Carbon::parse($batch->tanggal_produksi)->format('d-m-Y') }}</dd>
                </dl>

                <hr>
                <h5>Bahan Baku yang Digunakan</h5>
                @if($batch->rawMaterials->isEmpty())
                    <p class="text-muted">Tidak ada bahan baku yang tercatat.</p>
                @else
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Nama Bahan Baku</th>
                                <th>Jumlah Pemakaian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($batch->rawMaterials as $material)
                                <tr>
                                    <td>{{ $material->nama_bahan_baku }}</td>
                                    <td>{{ number_format($material->pivot->jumlah_pemakaian) }} {{ $material->pivot->satuan }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
