<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Helpers\InventoryNotifier;
use App\Services\StockPredictionService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $view->with('criticalProducts', InventoryNotifier::getCriticalProducts());
            $view->with('criticalMaterials', InventoryNotifier::getCriticalRawMaterials());
            $stockService = app(StockPredictionService::class);
            $urgentProducts = $stockService->getUrgentProducts();
            $view->with('urgentStockCount', count($urgentProducts));
        });
    }
}
