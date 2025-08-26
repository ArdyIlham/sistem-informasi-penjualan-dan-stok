<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\StockPredictionService;
use Illuminate\Support\Facades\Log;

class CheckStockAlert extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-stock-alert';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for products that need stock attention';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $stockService = app(StockPredictionService::class);
        $urgentProducts = $stockService->getUrgentProducts();
        
        if (count($urgentProducts) > 0) {
            $this->info("Found " . count($urgentProducts) . " products needing attention:");
            
            foreach ($urgentProducts as $product) {
                $level = strtoupper($product['level']);
                $name = $product['product']->nama_produk;
                $days = $product['days_remaining'];
                $stock = $product['current_stock'];
                
                $this->line("- [{$level}] {$name}: {$stock} pcs left, ~{$days} days remaining");
                
                Log::warning("Stock Alert: {$name} ({$level}) - {$stock} pcs left, ~{$days} days remaining");
            }
            
            // Kirim notifikasi (email, Slack, dll) jika diperlukan
            // $this->sendNotification($urgentProducts);
        } else {
            $this->info("All products have sufficient stock.");
        }
        
        return 0;

    }
}
