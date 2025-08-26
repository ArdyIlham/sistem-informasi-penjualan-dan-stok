<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_transaksi',
        'tanggal_transaksi',
        'nama_pelanggan',
        'metode_pembayaran',
        'status_transaksi',
        'catatan',
        'diskon',
        'uang_diberikan',
        'kembalian',
        'total_harga',
        'user_id',
    ];

    // Relasi ke User (Kasir)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Items
    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }
}
