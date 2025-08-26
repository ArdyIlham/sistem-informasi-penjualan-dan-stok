<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk Transaksi</title>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            font-size: 14px; 
            line-height: 1.5;
            max-width: 400px;
            margin: 0 auto;
            padding: 20px;
            color: #333;
        }
        .receipt-header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px dashed #ccc;
        }
        .receipt-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
            color: #2c3e50;
        }
        .transaction-info {
            margin-bottom: 20px;
        }
        .info-row {
            display: flex;
            margin-bottom: 5px;
        }
        .info-label {
            font-weight: bold;
            min-width: 140px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        th {
            background-color: #3498db;
            color: white;
            font-weight: bold;
            padding: 8px;
            text-align: left;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .text-right { 
            text-align: right; 
        }
        .total-section {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px dashed #ccc;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 15px;
        }
        .total-label {
            font-weight: bold;
        }
        .grand-total {
            font-size: 16px;
            font-weight: bold;
            color: #e74c3c;
        }
        .payment-section {
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #7f8c8d;
        }
    </style>
</head>
<body>
    <div class="receipt-header">
        <div class="receipt-title">Struk Transaksi</div>
        <div>{{ $transaction->kode_transaksi }}</div>
    </div>

    <div class="transaction-info">
        <div class="info-row">
            <span class="info-label">Tanggal:</span>
            <span>{{ $transaction->tanggal_transaksi }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Pelanggan:</span>
            <span>{{ $transaction->nama_pelanggan ?? '-' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Metode Pembayaran:</span>
            <span>{{ $transaction->metode_pembayaran }}</span>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Qty</th>
                <th class="text-right">Harga</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaction->items as $item)
                <tr>
                    <td>{{ $item->product->nama_produk ?? 'Produk' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td class="text-right">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-section">
        <div class="total-row">
            <span class="total-label">Subtotal:</span>
            <span>Rp {{ number_format($transaction->total_harga + $transaction->diskon, 0, ',', '.') }}</span>
        </div>
        @if($transaction->diskon > 0)
        <div class="total-row">
            <span class="total-label">Diskon:</span>
            <span>- Rp {{ number_format($transaction->diskon, 0, ',', '.') }}</span>
        </div>
        @endif
        <div class="total-row grand-total">
            <span>Total:</span>
            <span>Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</span>
        </div>
        
        @if($transaction->uang_diberikan !== null || $transaction->kembalian !== null)
        <div class="payment-section">
            @if($transaction->uang_diberikan !== null)
            <div class="total-row">
                <span class="total-label">Uang Diberikan:</span>
                <span>Rp {{ number_format($transaction->uang_diberikan, 0, ',', '.') }}</span>
            </div>
            @endif
            
            @if($transaction->kembalian !== null && $transaction->kembalian > 0)
            <div class="total-row">
                <span class="total-label">Kembalian:</span>
                <span>Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}</span>
            </div>
            @endif
        </div>
        @endif
    </div>

    <div class="footer">
        Terima kasih atas kunjungan Anda
    </div>
</body>
</html>