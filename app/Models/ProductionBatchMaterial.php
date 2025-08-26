<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionBatchMaterial extends Model {

    protected $fillable = [
        'production_batch_id',
        'raw_material_id',
        'jumlah_pemakaian',
        'satuan',
    ];
    public function rawMaterial()
{
    return $this->belongsTo(RawMaterial::class);
}
    public function productionBatch()
    {
        return $this->belongsTo(ProductionBatch::class);
    }
}
