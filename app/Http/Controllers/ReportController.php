<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        
        $totalPendapatan = Transaction::whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->sum('total_harga');
        
        $totalTransaksi = Transaction::whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->count();
            
        $rata2Transaksi = $totalTransaksi > 0 ? $totalPendapatan / $totalTransaksi : 0;

        $previousStart = Carbon::parse($startDate)->subDays(Carbon::parse($endDate)->diffInDays(Carbon::parse($startDate)) + 1);
        $previousEnd = Carbon::parse($startDate)->subDay();
        
        $previousPendapatan = Transaction::whereBetween('tanggal_transaksi', [$previousStart, $previousEnd])
            ->sum('total_harga');
            
        $trendPendapatan = $previousPendapatan > 0 ? 
            (($totalPendapatan - $previousPendapatan) / $previousPendapatan) * 100 : 0;

        $produkTerlaris = Product::select('products.nama_produk', 'products.harga_satuan', DB::raw('SUM(transaction_items.quantity) as total_terjual'))
            ->join('transaction_items', 'products.id', '=', 'transaction_items.product_id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->whereBetween('transactions.tanggal_transaksi', [$startDate, $endDate])
            ->groupBy('products.id', 'products.nama_produk', 'products.harga_satuan')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        $produkPendapatanTertinggi = Product::select('products.nama_produk', 'products.harga_satuan', 
                DB::raw('SUM(transaction_items.quantity) as total_terjual'),
                DB::raw('SUM(transaction_items.quantity * transaction_items.harga_satuan) as total_pendapatan'))
            ->join('transaction_items', 'products.id', '=', 'transaction_items.product_id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->whereBetween('transactions.tanggal_transaksi', [$startDate, $endDate])
            ->groupBy('products.id', 'products.nama_produk', 'products.harga_satuan')
            ->orderByDesc('total_pendapatan')
            ->limit(5)
            ->get();

        // last 30 days
        $harian = Transaction::selectRaw('DATE(tanggal_transaksi) as tanggal, 
                                         SUM(total_harga) as total, 
                                         COUNT(*) as jumlah_transaksi')
            ->where('tanggal_transaksi', '>=', Carbon::now()->subDays(29))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        // last 12 weeks
        $mingguan = Transaction::selectRaw('CONCAT(YEAR(tanggal_transaksi), "-W", LPAD(WEEK(tanggal_transaksi), 2, "0")) as minggu,
                                           SUM(total_harga) as total,
                                           COUNT(*) as jumlah_transaksi')
            ->where('tanggal_transaksi', '>=', Carbon::now()->subWeeks(11))
            ->groupBy('minggu')
            ->orderBy('minggu')
            ->get();

        // last 12 months
        $bulanan = Transaction::selectRaw('DATE_FORMAT(tanggal_transaksi, "%Y-%m") as bulan, 
                                          SUM(total_harga) as total,
                                          COUNT(*) as jumlah_transaksi')
            ->where('tanggal_transaksi', '>=', Carbon::now()->subMonths(11))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $jamSibuk = Transaction::selectRaw('HOUR(tanggal_transaksi) as jam, 
                                           COUNT(*) as jumlah_transaksi,
                                           SUM(total_harga) as total')
            ->whereDate('tanggal_transaksi', Carbon::today())
            ->groupBy('jam')
            ->orderBy('jam')
            ->get();

        // Low stock products (stok < 5)
        $produkStokRendah = Product::where('jumlah', '<', 5)
            ->where('jumlah', '>', 0)
            ->orderBy('jumlah', 'asc')
            ->limit(5)
            ->get();

            $produkHabis = Product::where('jumlah', '=', 0)
            ->orderBy('nama_produk')
            ->get();
        
            $jumlahProdukHabis = $produkHabis->count();

        return view('pages.report.index', compact(
            'totalPendapatan',
            'totalTransaksi',
            'rata2Transaksi',
            'trendPendapatan',
            'produkTerlaris',
            'produkPendapatanTertinggi',
            'harian',
            'mingguan',
            'bulanan',
            'jamSibuk',
            'produkStokRendah',
            'produkHabis',       // now a list of products
            'jumlahProdukHabis', // cozunt
            'startDate',
            'endDate'
        ));            
    }


    public function exportPdf(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        
        // Ambil data yang sama seperti di index
        $totalPendapatan = Transaction::whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->sum('total_harga');
        
        $totalTransaksi = Transaction::whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->count();
            
        $rata2Transaksi = $totalTransaksi > 0 ? $totalPendapatan / $totalTransaksi : 0;

        $produkTerlaris = Product::select('products.nama_produk', 'products.harga_satuan', DB::raw('SUM(transaction_items.quantity) as total_terjual'))
            ->join('transaction_items', 'products.id', '=', 'transaction_items.product_id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->whereBetween('transactions.tanggal_transaksi', [$startDate, $endDate])
            ->groupBy('products.id', 'products.nama_produk', 'products.harga_satuan')
            ->orderByDesc('total_terjual')
            ->limit(10)
            ->get();

        $harian = Transaction::selectRaw('DATE(tanggal_transaksi) as tanggal, 
                                         SUM(total_harga) as total, 
                                         COUNT(*) as jumlah_transaksi')
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $transaksiDetail = Transaction::with(['items.product'])
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('pages.report.pdf', compact(
            'startDate', 
            'endDate', 
            'totalPendapatan', 
            'totalTransaksi', 
            'rata2Transaksi', 
            'produkTerlaris', 
            'harian',
            'transaksiDetail'
        ));
        
        $filename = 'laporan-penjualan-' . $startDate . '-to-' . $endDate . '.pdf';
        
        return $pdf->download($filename);
    }


    public function exportExcel(Request $request)
    {

    }

    public function getRealTimeStats()
    {
        $today = Carbon::today();
        
        $todayStats = [
            'pendapatan_hari_ini' => Transaction::whereDate('tanggal_transaksi', $today)->sum('total_harga'),
            'transaksi_hari_ini' => Transaction::whereDate('tanggal_transaksi', $today)->count(),
            'jam_terakhir' => Transaction::where('tanggal_transaksi', '>=', Carbon::now()->subHour())->count()
        ];

        return response()->json($todayStats);
    }
}