@extends('_voler.master')

@section('content')
<section id="detail-transaction">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Detail Transaksi: {{ $transaction->kode_transaksi }}</h4>
                    <div>
                        <a href="{{ route('transactions.downloadReceipt', $transaction->id) }}" class="btn btn-sm btn-warning me-1">
                            <i data-feather="download"></i> Download Struk
                        </a>
                        <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i data-feather="arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Kode Transaksi</strong></div>
                        <div class="col-md-8">{{ $transaction->kode_transaksi }}</div>

                        <div class="col-md-4"><strong>Tanggal Transaksi</strong></div>
                        <div class="col-md-8">{{ \Carbon\Carbon::parse($transaction->tanggal_transaksi)->format('d-m-Y') }}</div>

                        <div class="col-md-4"><strong>Nama Pelanggan</strong></div>
                        <div class="col-md-8">{{ $transaction->nama_pelanggan ?? '-' }}</div>

                        <div class="col-md-4"><strong>Kasir</strong></div>
                        <div class="col-md-8">{{ $transaction->user->name ?? '-' }}</div>

                        <div class="col-md-4"><strong>Metode Pembayaran</strong></div>
                        <div class="col-md-8">{{ $transaction->metode_pembayaran }}</div>

                        <div class="col-md-4"><strong>Status Transaksi</strong></div>
                        <div class="col-md-8">
                            <span class="badge bg-{{ $transaction->status_transaksi === 'Selesai' ? 'success' : 'danger' }}">
                                {{ $transaction->status_transaksi }}
                            </span>
                        </div>

                        <div class="col-md-4"><strong>Catatan</strong></div>
                        <div class="col-md-8">{{ $transaction->catatan ?? '-' }}</div>
                    </div>

                    <hr>

                    <h5 class="mt-3">Item Produk</h5>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>Kode Produk</th>
                                    <th>Nama Produk</th>
                                    <th>Qty</th>
                                    <th>Harga Satuan</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transaction->items as $item)
                                    <tr>
                                        <td>{{ $item->product->kode_produk ?? '-' }}</td>
                                        <td>{{ $item->product->nama_produk ?? '-' }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>Rp {{ number_format($item->harga_satuan, 2, ',', '.') }}</td>
                                        <td>Rp {{ number_format($item->subtotal, 2, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <hr>

                    {{-- Payment Summary --}}
                    <h5 class="mt-4">Ringkasan Pembayaran</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row mb-2">
                                        <div class="col-6"><strong>Subtotal:</strong></div>
                                        <div class="col-6 text-end">
                                            Rp {{ number_format($transaction->items->sum('subtotal'), 2, ',', '.') }}
                                        </div>
                                    </div>
                                    
                                    @if($transaction->diskon > 0)
                                    <div class="row mb-2">
                                        <div class="col-6"><strong>Diskon:</strong></div>
                                        <div class="col-6 text-end">
                                            - Rp {{ number_format($transaction->diskon, 2, ',', '.') }}
                                        </div>
                                    </div>
                                    @endif

                                    <hr class="my-2">
                                    
                                    <div class="row mb-2">
                                        <div class="col-6"><strong>Total Harga:</strong></div>
                                        <div class="col-6 text-end">
                                            <strong>Rp {{ number_format($transaction->total_harga, 2, ',', '.') }}</strong>
                                        </div>
                                    </div>

                                    @if($transaction->uang_diberikan !== null)
                                    <div class="row mb-2">
                                        <div class="col-6"><strong>Uang Diberikan:</strong></div>
                                        <div class="col-6 text-end">
                                            Rp {{ number_format($transaction->uang_diberikan, 2, ',', '.') }}
                                        </div>
                                    </div>
                                    @endif

                                    @if($transaction->kembalian !== null && $transaction->kembalian > 0)
                                    <div class="row mb-2">
                                        <div class="col-6"><strong>Kembalian:</strong></div>
                                        <div class="col-6 text-end">
                                            Rp {{ number_format($transaction->kembalian, 2, ',', '.') }}
                                        </div>
                                    </div>
                                    @endif

                                    @if($transaction->metode_pembayaran !== 'Tunai')
                                    <div class="row">
                                        <div class="col-12">
                                            <small class="text-muted">
                                                <i data-feather="info" width="14" height="14"></i>
                                                Pembayaran {{ $transaction->metode_pembayaran }} - Tidak ada kembalian
                                            </small>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">
                                        <i data-feather="check-circle" width="16" height="16"></i>
                                        Status Pembayaran
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="text-center">
                                        <div class="mb-2">
                                            <span class="badge bg-{{ $transaction->status_transaksi === 'Selesai' ? 'success' : 'danger' }} fs-6 px-3 py-2">
                                                {{ $transaction->status_transaksi }}
                                            </span>
                                        </div>
                                        <p class="text-muted mb-0">
                                            Transaksi telah {{ strtolower($transaction->status_transaksi) }} 
                                            pada {{ \Carbon\Carbon::parse($transaction->created_at)->format('d/m/Y H:i') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection