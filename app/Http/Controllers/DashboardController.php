<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Product::where('is_active', true)->count();
        $totalTransaksi = Transaction::count();
        $totalPendapatan = Transaction::sum('total_harga');
        $totalUser = User::count();

        $produkWarning = Product::whereIn('status_stok', ['menipis', 'habis'])
        ->orderBy('jumlah', 'asc')
        ->get();

        return view('pages.dashboard', compact(
            'totalProduk',
            'totalTransaksi',
            'totalPendapatan',
            'totalUser',
            'produkWarning'
        ));
    }
}
