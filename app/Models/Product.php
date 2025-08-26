<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_produk',
        'nama_produk',
        'deskripsi',
        'status_stok',
        'jumlah',
        'stok_minimum',
        'harga_satuan',
        'is_active',
        'is_ready_for_sale',
        'user_id',
        'tanggal_produksi',
        'tanggal_kadaluarsa',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function productionBatches()
    {
        return $this->hasMany(ProductionBatch::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function transactionItems()
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function getSalesInPeriod($days = 30)
    {
        $startDate = \Carbon\Carbon::now()->subDays($days);
        
        return $this->transactionItems()
            ->whereHas('transaction', function ($query) use ($startDate) {
                $query->where('tanggal_transaksi', '>=', $startDate)
                    ->where('status_transaksi', 'Selesai');
            })
            ->with(['transaction' => function ($query) {
                $query->select('id', 'tanggal_transaksi', 'status_transaksi');
            }])
            ->get();
    }

    /**
     * Check apakah produk memerlukan perhatian stok
     */
    public function needsStockAttention()
    {
        $prediction = app(\App\Services\StockPredictionService::class)
            ->calculateStockPrediction($this);
        
        return $prediction && in_array($prediction['level'], ['critical', 'warning']);
    }
}
