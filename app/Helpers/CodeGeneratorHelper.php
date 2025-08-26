<?php

namespace App\Helpers;

use Illuminate\Support\Str;

class CodeGeneratorHelper
{
    public static function generateRawMaterialCode($nama)
    {
        $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $nama), 0, 3));
        $tanggal = now()->format('dmy');
        $random = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 2)) .
                rand(10, 99);

        return "{$prefix}-{$tanggal}{$random}";
    }
    public static function generateProductCode($namaProduk)
    {
        $prefix = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $namaProduk), 0, 3));
        $tanggal = now()->format('dmy');
        $random = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 2)) . rand(10, 99);

        return "{$prefix}-{$tanggal}{$random}";
    }
}
