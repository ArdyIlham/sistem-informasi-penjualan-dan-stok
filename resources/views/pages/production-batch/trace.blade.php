<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Traceability - {{ $batch->product->nama_produk }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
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
        .section-title {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 5px;
            margin-top: 25px;
            margin-bottom: 15px;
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
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #7f8c8d;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>TRACEABILITY PRODUK</h1>
        <p>Dicetak pada: {{ now()->translatedFormat('d F Y H:i:s') }}</p>
    </div>

    <div class="summary-box">
        <h3 style="margin-top: 0; color: #2c3e50;">Ringkasan Produk</h3>
        <div class="summary-item">
            <strong>Nama Produk:</strong><br>
            {{ $batch->product->nama_produk }}
        </div>
        <div class="summary-item">
            <strong>Kode Produk:</strong><br>
            {{ $batch->product->kode_produk }}
        </div>
        <div class="summary-item">
            <strong>Jumlah Diproduksi:</strong><br>
            {{ number_format($batch->jumlah_diproduksi, 2) }} unit
        </div>
        <div class="summary-item">
            <strong>Tanggal Produksi:</strong><br>
            {{ \Carbon\Carbon::parse($batch->tanggal_produksi)->translatedFormat('d F Y') }}
        </div>
        <div class="summary-item">
            <strong>Batch Number:</strong><br>
            {{ $batch->nomor_batch }}
        </div>
        <div class="summary-item">
            <strong>Penanggung Jawab:</strong><br>
            {{ $batch->product->user->name ?? 'Tidak tersedia' }}
        </div>
    </div>

    <h3 class="section-title">Deskripsi Produk</h3>
    <p>{{ $batch->product->deskripsi ?? 'Tidak ada deskripsi.' }}</p>

    <h3 class="section-title">Bahan Baku yang Digunakan</h3>
    @if($batch->rawMaterials->count() > 0)
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Nama Bahan</th>
                <th width="10%">Kode</th>
                <th width="10%">Jumlah</th>
                <th width="10%">Satuan</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($batch->rawMaterials as $i => $material)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $material->nama_bahan_baku }}</td>
                <td>{{ $material->kode_bahan }}</td>
                <td class="text-right">{{ number_format($material->pivot->jumlah_pemakaian, 3) }}</td>
                <td class="text-center">{{ $material->pivot->satuan }}</td>
                <td>{{ $material->keterangan ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
        <p style="text-align: center; color: #7f8c8d;">Tidak ada bahan baku yang tercatat.</p>
    @endif

    <div style="background: #e8f4f8; padding: 15px; border-left: 4px solid #3498db; border-radius: 5px;">
        <strong>Catatan:</strong><br>
        Informasi traceability ini bersumber langsung dari sistem produksi dan dapat dipertanggungjawabkan.
    </div>

    <div class="footer">
        <p>Laporan ini digenerate otomatis oleh sistem pada {{ now()->translatedFormat('d F Y H:i:s') }}</p>
    </div>
</body>
</html>
