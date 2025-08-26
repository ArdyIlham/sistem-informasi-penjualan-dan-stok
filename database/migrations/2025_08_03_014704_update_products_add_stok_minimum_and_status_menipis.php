<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->integer('stok_minimum')->default(2)->after('jumlah');
        });

        DB::statement("ALTER TABLE products MODIFY COLUMN status_stok ENUM('tersedia', 'menipis', 'habis') DEFAULT 'tersedia'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('stok_minimum');
        });

        DB::statement("ALTER TABLE products MODIFY COLUMN status_stok ENUM('tersedia', 'habis') DEFAULT 'tersedia'");
    }
};
