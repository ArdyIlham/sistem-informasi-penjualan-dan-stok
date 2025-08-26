<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->decimal('uang_diberikan', 12, 2)->nullable()->after('total_harga');
            $table->decimal('kembalian', 12, 2)->nullable()->after('uang_diberikan');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['uang_diberikan', 'kembalian']);
        });
    }
};
