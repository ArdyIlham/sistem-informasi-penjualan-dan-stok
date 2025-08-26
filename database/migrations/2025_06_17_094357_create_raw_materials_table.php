<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('raw_materials', function (Blueprint $table) {
            $table->id();
            $table->string('kode_bahan')->unique();
            $table->string('nama_bahan_baku');
            $table->decimal('jumlah', 10, 3)->default(0); // for tracking stock amount
            $table->integer('stok_minimum')->default(10); // for minimum stock alert
            $table->string('satuan'); // kg, liter, gram, dll
            $table->enum('status_stok', ['tersedia', 'menipis', 'habis'])->default('tersedia');
            $table->decimal('harga_satuan', 10, 2)->nullable(); // maybe for tracking cost
            $table->text('keterangan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('raw_materials');
    }
};
