<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode_produk' => 'PRD-' . strtoupper(Str::random(5)),
            'nama_produk' => $this->faker->words(2, true),
            'deskripsi' => $this->faker->sentence(),
            'status_stok' => 'tersedia',
            'jumlah' => $this->faker->randomFloat(2, 10, 500),
            'harga_satuan' => $this->faker->randomFloat(2, 1000, 50000),
            'is_active' => true,
            'user_id' => User::factory(), // auto generate user
            'tanggal_produksi' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'tanggal_kadaluarsa' => $this->faker->dateTimeBetween('now', '+6 months'),
        ];
    }
}
