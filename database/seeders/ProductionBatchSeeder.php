<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductionBatch;
use App\Models\Product;
use App\Helpers\BatchHelper;

class ProductionBatchSeeder extends Seeder
{
    public function run(): void
    {
        // $product = Product::first();

        // ProductionBatch::create([
        //     'nomor_batch' => BatchHelper::generateBatchNumber(),
        //     'product_id' => $product->id,
        //     'jumlah_diproduksi' => 100,
        //     'tanggal_produksi' => now(),
        // ]);
    }
}
