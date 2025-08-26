<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\RawMaterial;

class RawMaterialSeeder extends Seeder
{
    public function run(): void
    {
        $materials = [
            [
                'kode_bahan' => 'BB-' . strtoupper(Str::random(5)),
                'nama_bahan_baku' => 'Gula Pasir',
                'jumlah' => 500.000,
                'stok_minimum' => 50,
                'satuan' => 'kg',
                'status_stok' => 'tersedia',
                'harga_satuan' => 12000.00,
                'keterangan' => 'Bahan manis untuk roti',
                'is_active' => true,
            ],
            [
                'kode_bahan' => 'BB-' . strtoupper(Str::random(5)),
                'nama_bahan_baku' => 'Tepung Terigu',
                'jumlah' => 800.000,
                'stok_minimum' => 100,
                'satuan' => 'kg',
                'status_stok' => 'tersedia',
                'harga_satuan' => 8500.00,
                'keterangan' => 'Tepung utama produksi',
                'is_active' => true,
            ],
            [
                'kode_bahan' => 'BB-' . strtoupper(Str::random(5)),
                'nama_bahan_baku' => 'Mentega',
                'jumlah' => 200.000,
                'stok_minimum' => 20,
                'satuan' => 'kg',
                'status_stok' => 'menipis',
                'harga_satuan' => 30000.00,
                'keterangan' => 'Mentega premium',
                'is_active' => true,
            ],
            [
                'kode_bahan' => 'BB-' . strtoupper(Str::random(5)),
                'nama_bahan_baku' => 'Susu Bubuk',
                'jumlah' => 50.000,
                'stok_minimum' => 25,
                'satuan' => 'kg',
                'status_stok' => 'habis',
                'harga_satuan' => 40000.00,
                'keterangan' => 'Susu untuk campuran roti',
                'is_active' => false,
            ],
        ];

        foreach ($materials as $material) {
            RawMaterial::create($material);
        }
    }
}
