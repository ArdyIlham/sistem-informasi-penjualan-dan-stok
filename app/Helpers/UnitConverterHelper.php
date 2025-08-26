<?php

namespace App\Helpers;

class UnitConverterHelper
{
    public static function convertToBaseUnit($jumlah, $fromUnit, $toUnit = 'g') {
        $conversion = [
            'kg' => 1000,
            'g' => 1,
            'mg' => 0.001,
            'liter' => 1000,
            'ml' => 1,
            'pcs' => 1,
            'lembar' => 1,
            'meter' => 1,
            'roll' => 1,
        ];
    
        if (!isset($conversion[$fromUnit]) || !isset($conversion[$toUnit])) {
            throw new \Exception("Konversi satuan tidak dikenali: {$fromUnit} ke {$toUnit}");
        }
    
        return $jumlah * ($conversion[$fromUnit] / $conversion[$toUnit]);
    }
}