<?php

namespace App\Services;

use App\Models\Product;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StockPredictionService
{
    private $analysisPeriod = 30; // 30 hari terakhir

    private $warningThresholds = [
        'critical' => 1,
        'warning' => 2,
        'info' => 5,
    ];

    public function getAllStockPredictions()
    {
        $products = Product::active()
            ->where('is_ready_for_sale', true)
            ->get();

        $predictions = [];

        foreach ($products as $product) {
            $prediction = $this->calculateStockPrediction($product);
            if ($prediction) {
                $predictions[] = $prediction;
            }
        }

        // Sort berdasarkan urgency (critical dulu)
        usort($predictions, function ($a, $b) {
            $urgencyOrder = ['critical' => 1, 'warning' => 2, 'info' => 3, 'safe' => 4];
            return $urgencyOrder[$a['level']] <=> $urgencyOrder[$b['level']];
        });

        return $predictions;
    }

    public function calculateStockPrediction(Product $product)
    {
        // Skip jika stok sudah habis
        if ($product->jumlah <= 0) {
            return null;
        }

        // Hitung rata-rata penjualan harian
        $averageDailySales = $this->getAverageDailySales($product->id);

        // Jika tidak ada penjualan dalam periode analisis
        if ($averageDailySales <= 0) {
            return [
                'product' => $product,
                'current_stock' => $product->jumlah,
                'minimum_stock' => $product->stok_minimum,
                'average_daily_sales' => 0,
                'days_remaining' => null,
                'level' => 'safe',
                'message' => 'Tidak ada data penjualan',
                'recommended_production' => 0,
                'last_sales_date' => $this->getLastSalesDate($product->id),
            ];
        }

        // kalkulasi hari tersisa
        $daysRemaining = $product->jumlah / $averageDailySales;

        // menentukan level warning
        $level = $this->determineWarningLevel($daysRemaining);

        // hitung rekomendasi produksi
        $recommendedProduction = $this->calculateRecommendedProduction(
            $product,
            $averageDailySales,
            $daysRemaining
        );

        return [
            'product' => $product,
            'current_stock' => $product->jumlah,
            'minimum_stock' => $product->stok_minimum,
            'average_daily_sales' => round($averageDailySales, 2),
            'days_remaining' => round($daysRemaining, 1),
            'level' => $level,
            'message' => $this->generateMessage($level, $daysRemaining),
            'recommended_production' => $recommendedProduction,
            'last_sales_date' => $this->getLastSalesDate($product->id),
        ];
    }

    private function getAverageDailySales($productId)
    {
        $startDate = Carbon::now()->subDays($this->analysisPeriod);

        // total quantity terjual dalam periode analisis
        $totalSales = TransactionItem::whereHas('transaction', function ($query) use ($startDate) {
                $query->where('tanggal_transaksi', '>=', $startDate)
                      ->where('status_transaksi', 'Selesai');
            })
            ->where('product_id', $productId)
            ->sum('quantity');

        // hitung jumlah hari yang ada di transaksi
        $activeDays = TransactionItem::whereHas('transaction', function ($query) use ($startDate) {
                $query->where('tanggal_transaksi', '>=', $startDate)
                      ->where('status_transaksi', 'Selesai');
            })
            ->where('product_id', $productId)
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->distinct('transactions.tanggal_transaksi')
            ->count();

        // jika tidak ada hari aktif, gunakan periode penuh
        if ($activeDays == 0) {
            return 0;
        }

        // gunakan hari aktif atau minimum 7 hari untuk rata-rata yang lebih realistis
        $divisor = max($activeDays, min(7, $this->analysisPeriod));

        return $totalSales / $divisor;
    }

    private function determineWarningLevel($daysRemaining)
    {
        if ($daysRemaining <= $this->warningThresholds['critical']) {
            return 'critical';
        } elseif ($daysRemaining <= $this->warningThresholds['warning']) {
            return 'warning';
        } elseif ($daysRemaining <= $this->warningThresholds['info']) {
            return 'info';
        } else {
            return 'safe';
        }
    }

    private function generateMessage($level, $daysRemaining)
    {
        switch ($level) {
            case 'critical':
                return "KRITIS! Stok akan habis dalam {$daysRemaining} hari. Produksi SEGERA!";
            case 'warning':
                return "PERHATIAN! Stok akan habis dalam {$daysRemaining} hari. Perlu produksi.";
            case 'info':
                return "Info: Stok akan habis dalam {$daysRemaining} hari. Pertimbangkan produksi.";
            default:
                return "Stok aman untuk {$daysRemaining} hari ke depan.";
        }
    }

    // func kalkulasi rekomendasi
    private function calculateRecommendedProduction($product, $averageDailySales, $daysRemaining)
    {
        // target stok aman: 7 hari
        $targetDays = 7;
        $targetStock = $averageDailySales * $targetDays;

        // jika current stock + stok minimum masih kurang dari target
        $currentPlusMinimum = $product->jumlah + $product->stok_minimum;
        
        if ($currentPlusMinimum < $targetStock) {
            return ceil($targetStock - $product->jumlah);
        }

        // jika dalam warning level, minimal produksi untuk 3 hari ke depan
        if ($daysRemaining <= $this->warningThresholds['warning']) {
            return ceil($averageDailySales * 3);
        }

        return 0;
    }

    private function getLastSalesDate($productId)
    {
        $lastSale = TransactionItem::whereHas('transaction', function ($query) {
                $query->where('status_transaksi', 'Selesai');
            })
            ->where('product_id', $productId)
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->orderBy('transactions.tanggal_transaksi', 'desc')
            ->first();

        return $lastSale ? $lastSale->transaction->tanggal_transaksi : null;
    }


    public function getSummaryStats()
    {
        $predictions = $this->getAllStockPredictions();

        return [
            'total_products' => count($predictions),
            'critical_count' => count(array_filter($predictions, fn($p) => $p['level'] === 'critical')),
            'warning_count' => count(array_filter($predictions, fn($p) => $p['level'] === 'warning')),
            'info_count' => count(array_filter($predictions, fn($p) => $p['level'] === 'info')),
            'safe_count' => count(array_filter($predictions, fn($p) => $p['level'] === 'safe')),
        ];
    }

    public function getUrgentProducts()
    {
        $predictions = $this->getAllStockPredictions();
        
        return array_filter($predictions, function ($prediction) {
            return in_array($prediction['level'], ['critical', 'warning']);
        });
    }
}