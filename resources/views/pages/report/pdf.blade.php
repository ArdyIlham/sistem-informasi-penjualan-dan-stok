<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            color: #2c3e50;
        }
        .header p {
            margin: 5px 0;
            color: #7f8c8d;
        }
        .summary-box {
            background: #ecf0f1;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .summary-item {
            display: inline-block;
            width: 48%;
            margin-bottom: 10px;
        }
        .summary-item strong {
            color: #2c3e50;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #bdc3c7;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #34495e;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .section-title {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 5px;
            margin-top: 25px;
            margin-bottom: 15px;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .page-break {
            page-break-before: always;
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #7f8c8d;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PENJUALAN</h1>
        <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</p>
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y H:i:s') }}</p>
    </div>

    <!-- Summary Section -->
    <div class="summary-box">
        <h3 style="margin-top: 0; color: #2c3e50;">Ringkasan</h3>
        <div class="summary-item">
            <strong>Total Pendapatan:</strong><br>
            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
        </div>
        <div class="summary-item">
            <strong>Total Transaksi:</strong><br>
            {{ number_format($totalTransaksi) }}
        </div>
        <div class="summary-item">
            <strong>Rata-rata per Transaksi:</strong><br>
            Rp {{ number_format($rata2Transaksi, 0, ',', '.') }}
        </div>
        <div class="summary-item">
            <strong>Jumlah Hari:</strong><br>
            {{ \Carbon\Carbon::parse($startDate)->diffInDays(\Carbon\Carbon::parse($endDate)) + 1 }} hari
        </div>
    </div>

    <!-- Top Products Section -->
    <h3 class="section-title">Top 10 Produk Terlaris</h3>
    @if($produkTerlaris->count() > 0)
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="50%">Nama Produk</th>
                <th width="20%">Harga Satuan</th>
                <th width="15%">Total Terjual</th>
                <th width="10%">Persentase</th>
            </tr>
        </thead>
        <tbody>
            @php $totalTerjualSemua = $produkTerlaris->sum('total_terjual'); @endphp
            @foreach($produkTerlaris as $index => $produk)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $produk->nama_produk }}</td>
                <td class="text-right">Rp {{ number_format($produk->harga_satuan, 0, ',', '.') }}</td>
                <td class="text-right">{{ $produk->total_terjual }} pcs</td>
                <td class="text-right">{{ $totalTerjualSemua > 0 ? number_format(($produk->total_terjual / $totalTerjualSemua) * 100, 1) : 0 }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p style="text-align: center; color: #7f8c8d;">Tidak ada data produk terlaris pada periode ini</p>
    @endif

    <!-- Daily Sales Section -->
    <h3 class="section-title">Penjualan Harian</h3>
    @if($harian->count() > 0)
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Tanggal</th>
                <th width="30%">Total Pendapatan</th>
                <th width="20%">Jumlah Transaksi</th>
                <th width="20%">Rata-rata per Transaksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($harian as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d F Y') }}</td>
                <td class="text-right">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                <td class="text-center">{{ $item->jumlah_transaksi }}</td>
                <td class="text-right">Rp {{ $item->jumlah_transaksi > 0 ? number_format($item->total / $item->jumlah_transaksi, 0, ',', '.') : 0 }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="font-weight: bold; background-color: #34495e; color: white;">
                <td colspan="2" class="text-center">TOTAL</td>
                <td class="text-right">Rp {{ number_format($harian->sum('total'), 0, ',', '.') }}</td>
                <td class="text-center">{{ $harian->sum('jumlah_transaksi') }}</td>
                <td class="text-right">Rp {{ $harian->sum('jumlah_transaksi') > 0 ? number_format($harian->sum('total') / $harian->sum('jumlah_transaksi'), 0, ',', '.') : 0 }}</td>
            </tr>
        </tfoot>
    </table>
    @else
    <p style="text-align: center; color: #7f8c8d;">Tidak ada data penjualan harian pada periode ini</p>
    @endif

    <!-- Transaction Details Section (New Page) -->
    <div class="page-break">
        <h3 class="section-title">Detail Transaksi</h3>
        @if($transaksiDetail->count() > 0)
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Kode Transaksi</th>
                    <th width="12%">Tanggal</th>
                    <th width="20%">Pelanggan</th>
                    <th width="15%">Metode Pembayaran</th>
                    <th width="18%">Total</th>
                    <th width="15%">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksiDetail as $index => $transaksi)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $transaksi->kode_transaksi }}</td>
                    <td>{{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('d/m/Y') }}</td>
                    <td>{{ $transaksi->nama_pelanggan ?? '-' }}</td>
                    <td>{{ $transaksi->metode_pembayaran }}</td>
                    <td class="text-right">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                    <td class="text-center">
                        <span style="
                            padding: 2px 8px; 
                            border-radius: 3px; 
                            font-size: 10px;
                            background-color: {{ $transaksi->status_transaksi == 'Selesai' ? '#27ae60' : '#e74c3c' }};
                            color: white;
                        ">
                            {{ $transaksi->status_transaksi }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p style="text-align: center; color: #7f8c8d;">Tidak ada data transaksi pada periode ini</p>
        @endif
    </div>

    <div class="footer">
        <p>Laporan ini digenerate otomatis oleh sistem pada {{ \Carbon\Carbon::now()->format('d F Y H:i:s') }}</p>
    </div>
</body>
</html>