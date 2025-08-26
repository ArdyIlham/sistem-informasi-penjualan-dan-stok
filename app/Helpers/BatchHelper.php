<?php

namespace App\Helpers;

use Illuminate\Support\Str;

class BatchHelper
{
    public static function generateBatchNumber($prefix = 'PR')
    {
        $date = date('Ymd');
        $random = strtoupper(Str::random(4));
        return $prefix . '-' . $date . '-' . $random;
    }
}
