<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Stok Bahan Baku</title>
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
        .filter-info {
            background: #e8f4f8;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            border-left: 4px solid #3498db;
        }
        .filter-info h3 {
            margin-top: 0;
            color: #2c3e50;
        }
        .filter-info ul {
            margin: 0;
            padding-left: 20px;
            color: #34495e;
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
        .status-badge {
            padding: 2px 8px;
            border-radius: 3px;
            color: white;
            font-size: 10px;
            font-weight: bold;
        }
        .status-tersedia {
            background-color: #27ae60;
        }
        .status-menipis {
            background-color: #f39c12;
        }
        .status-habis {
            background-color: #e74c3c;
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
        tfoot tr {
            font-weight: bold;
            background-color: #34495e !important;
            color: white;
        }
        @page {
            margin: 1cm;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN STOK BAHAN BAKU</h1>
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y H:i:s') }}</p>
    </div>

    <!-- Summary Section -->
    <div class="summary-box">
        <h3 style="margin-top: 0; color: #2c3e50;">Ringkasan</h3>
        <div class="summary-item">
            <strong>Total Item Bahan Baku:</strong><br>
            {{ number_format($stats['total_items']) }} item
        </div>
        <div class="summary-item">
            <strong>Total Nilai Persediaan:</strong><br>
            Rp {{ number_format($stats['total_value'], 0, ',', '.') }}
        </div>
        <div class="summary-item">
            <strong>Stok Menipis:</strong><br>
            {{ number_format($stats['stock_running_out']) }} item
        </div>
        <div class="summary-item">
            <strong>Stok Habis:</strong><br>
            {{ number_format($stats['stock_empty']) }} item
        </div>
    </div>

    <!-- Filter Information -->
    @if(!empty(array_filter($filters)))
    <div class="filter-info">
        <h3>Filter yang Diterapkan:</h3>
        <ul>
            @if(isset($filters['status_stok']) && $filters['status_stok'])
                <li>Status Stok: {{ ucfirst($filters['status_stok']) }}</li>
            @endif
            @if(isset($filters['is_active']) && $filters['is_active'] !== '')
                <li>Status Aktif: {{ $filters['is_active'] == '1' ? 'Aktif' : 'Tidak Aktif' }}</li>
            @endif
            @if(isset($filters['stok_menipis']) && $filters['stok_menipis'] == '1')
                <li>Hanya stok yang menipis (jumlah ≤ stok minimum)</li>
            @endif
            @if(isset($filters['sort_by']) && $filters['sort_by'])
                <li>Diurutkan berdasarkan: {{ ucfirst(str_replace('_', ' ', $filters['sort_by'])) }} 
                    ({{ $filters['sort_order'] == 'desc' ? 'Z-A' : 'A-Z' }})</li>
            @endif
        </ul>
    </div>
    @endif

    <!-- Data Table -->
    <h3 class="section-title">Detail Bahan Baku</h3>
    @if($datas->count() > 0)
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="10%">Kode</th>
                <th width="20%">Nama Bahan</th>
                <th width="8%">Jumlah</th>
                <th width="8%">Satuan</th>
                <th width="8%">Stok Min</th>
                <th width="10%">Status</th>
                <th width="12%">Harga Satuan</th>
                <th width="12%">Total Nilai</th>
                <th width="7%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($datas as $index => $data)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $data->kode_bahan }}</td>
                <td>{{ $data->nama_bahan_baku }}</td>
                <td class="text-right">{{ number_format($data->jumlah, 2) }}</td>
                <td class="text-center">{{ $data->satuan }}</td>
                <td class="text-center">{{ $data->stok_minimum }}</td>
                <td class="text-center">
                    <span class="status-badge status-{{ $data->status_stok }}">
                        {{ ucfirst($data->status_stok) }}
                    </span>
                </td>
                <td class="text-right">Rp {{ number_format($data->harga_satuan, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($data->jumlah * $data->harga_satuan, 0, ',', '.') }}</td>
                <td>{{ $data->keterangan ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="8" class="text-right">TOTAL NILAI PERSEDIAAN:</td>
                <td class="text-right">Rp {{ number_format($stats['total_value'], 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
    @else
    <p style="text-align: center; color: #7f8c8d;">Tidak ada data bahan baku yang ditemukan</p>
    @endif

    <!-- Critical Stock Alert Section (if applicable) -->
    @if($stats['stock_running_out'] > 0 || $stats['stock_empty'] > 0)
    <div class="page-break">
        <h3 class="section-title">Peringatan Stok Kritis</h3>
        
        @if($datas->where('status_stok', 'menipis')->count() > 0)
        <h4 style="color: #f39c12; margin-bottom: 10px;">⚠️ Stok Menipis</h4>
        <table style="margin-bottom: 20px;">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Kode</th>
                    <th width="30%">Nama Bahan</th>
                    <th width="12%">Stok Saat Ini</th>
                    <th width="12%">Stok Minimum</th>
                    <th width="13%">Selisih</th>
                    <th width="13%">Perlu Ditambah</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @foreach($datas->where('status_stok', 'menipis') as $data)
                <tr>
                    <td class="text-center">{{ $no++ }}</td>
                    <td>{{ $data->kode_bahan }}</td>
                    <td>{{ $data->nama_bahan_baku }}</td>
                    <td class="text-right">{{ number_format($data->jumlah, 2) }} {{ $data->satuan }}</td>
                    <td class="text-right">{{ $data->stok_minimum }} {{ $data->satuan }}</td>
                    <td class="text-right" style="color: #f39c12;">{{ number_format($data->stok_minimum - $data->jumlah, 2) }}</td>
                    <td class="text-right" style="color: #e74c3c; font-weight: bold;">{{ number_format($data->stok_minimum * 2 - $data->jumlah, 2) }} {{ $data->satuan }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        @if($datas->where('status_stok', 'habis')->count() > 0)
        <h4 style="color: #e74c3c; margin-bottom: 10px;">🚨 Stok Habis</h4>
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Kode</th>
                    <th width="35%">Nama Bahan</th>
                    <th width="15%">Stok Minimum</th>
                    <th width="15%">Harga Satuan</th>
                    <th width="15%">Estimasi Biaya</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @foreach($datas->where('status_stok', 'habis') as $data)
                <tr>
                    <td class="text-center">{{ $no++ }}</td>
                    <td>{{ $data->kode_bahan }}</td>
                    <td>{{ $data->nama_bahan_baku }}</td>
                    <td class="text-right">{{ $data->stok_minimum }} {{ $data->satuan }}</td>
                    <td class="text-right">Rp {{ number_format($data->harga_satuan, 0, ',', '.') }}</td>
                    <td class="text-right" style="color: #e74c3c; font-weight: bold;">Rp {{ number_format($data->stok_minimum * $data->harga_satuan, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
    @endif

    <div class="footer">
        <p>Laporan ini digenerate otomatis oleh sistem pada {{ \Carbon\Carbon::now()->format('d F Y H:i:s') }}</p>
    </div>
</body>
</html>