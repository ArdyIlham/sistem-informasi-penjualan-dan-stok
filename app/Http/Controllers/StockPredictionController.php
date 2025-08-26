<?php

namespace App\Http\Controllers;

use App\Services\StockPredictionService;
use App\Models\Product;
use Illuminate\Http\Request;

class StockPredictionController extends Controller
{
    protected $stockPredictionService;

    public function __construct(StockPredictionService $stockPredictionService)
    {
        $this->stockPredictionService = $stockPredictionService;
    }

    public function index()
    {
        $predictions = $this->stockPredictionService->getAllStockPredictions();
        $summaryStats = $this->stockPredictionService->getSummaryStats();
        $urgentProducts = $this->stockPredictionService->getUrgentProducts();

        return view('pages.stock-prediction.index', compact(
            'predictions', 
            'summaryStats', 
            'urgentProducts'
        ));
    }

    public function getProductPrediction($productId)
    {
        $product = Product::findOrFail($productId);
        $prediction = $this->stockPredictionService->calculateStockPrediction($product);

        return response()->json($prediction);
    }

    public function getUrgentCount()
    {
        $urgentProducts = $this->stockPredictionService->getUrgentProducts();
        
        return response()->json([
            'count' => count($urgentProducts),
            'critical' => count(array_filter($urgentProducts, fn($p) => $p['level'] === 'critical')),
            'warning' => count(array_filter($urgentProducts, fn($p) => $p['level'] === 'warning')),
        ]);
    }

    public function export(Request $request)
    {
        $predictions = $this->stockPredictionService->getAllStockPredictions();
        
        $filename = 'stock-prediction-' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($predictions) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, [
                'Kode Produk',
                'Nama Produk', 
                'Stok Saat Ini',
                'Stok Minimum',
                'Rata-rata Penjualan/Hari',
                'Hari Tersisa',
                'Level Warning',
                'Rekomendasi Produksi',
                'Tanggal Penjualan Terakhir'
            ]);

            foreach ($predictions as $prediction) {
                fputcsv($file, [
                    $prediction['product']->kode_produk,
                    $prediction['product']->nama_produk,
                    $prediction['current_stock'],
                    $prediction['minimum_stock'],
                    $prediction['average_daily_sales'],
                    $prediction['days_remaining'] ?? 'N/A',
                    strtoupper($prediction['level']),
                    $prediction['recommended_production'],
                    $prediction['last_sales_date'] ?? 'Tidak ada data'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}