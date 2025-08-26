<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique();
            $table->date('tanggal_transaksi');
            $table->string('nama_pelanggan')->nullable();
            // $table->string('metode_pembayaran', ['Tunai', 'Transfer', 'QRIS'])->default('Tunai');
            $table->string('metode_pembayaran');
            $table->enum('status_transaksi', ['Selesai', 'Dibatalkan'])->default('Selesai');
            $table->text('catatan')->nullable();
            $table->decimal('diskon', 15, 2)->default(0.00);
            $table->decimal('total_harga', 15, 2);
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // kasir
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
