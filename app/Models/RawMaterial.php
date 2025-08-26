<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RawMaterial extends Model
{
    protected $fillable = [
        'kode_bahan',
        'nama_bahan_baku',
        'jumlah',
        'stok_minimum',
        'satuan',
        'status_stok',
        'harga_satuan',
        'keterangan',
        'is_active',
    ];
}
