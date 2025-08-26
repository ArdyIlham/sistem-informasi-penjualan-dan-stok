<?php

namespace App\Helpers;

use App\Models\Product;
use App\Models\RawMaterial;

class InventoryNotifier
{
    public static function getCriticalProducts()
    {
        return Product::where('jumlah', '<=', 'minimum_stok')
            ->where(function ($query) {
                $query->whereNull('updated_at')
                    ->orWhere('updated_at', '<=', now()->subDays(2));
            })
            ->get();
    }

    public static function getCriticalRawMaterials()
    {
        return RawMaterial::whereColumn('jumlah', '<=', 'stok_minimum')->get();
    }
}
