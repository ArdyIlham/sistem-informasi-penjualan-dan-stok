<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_batch',
        'product_id',
        'jumlah_diproduksi',
        'tanggal_produksi',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function rawMaterials()
    {
        return $this->belongsToMany(RawMaterial::class, 'production_batch_materials')
                    ->withPivot('jumlah_pemakaian', 'satuan')
                    ->withTimestamps();
    }
    public function materials()
    {
        return $this->hasMany(ProductionBatchMaterial::class);
    }
}
