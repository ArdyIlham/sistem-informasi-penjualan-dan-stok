<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;

class TraceabilityController extends Controller
{
   
public function printQr($kode_transaksi)
    {
        $transaksi = Transaction::where('kode_transaksi', $kode_transaksi)->firstOrFail();

        $qrUrl = url('/trace/' . $transaksi->kode_transaksi);

        $pdf = Pdf::loadView('pages.trace.print-qr', [
            'kode_transaksi' => $transaksi->kode_transaksi,
            'qrUrl' => $qrUrl,
        ]);

        return $pdf->stream('qr-code-traceability-' . $transaksi->kode_transaksi . '.pdf');
    }
      public function show($kode_transaksi)
    {
        $transaksi = Transaction::with([
            'user',
            'items.product.user',
            'items.productionBatch.materials.rawMaterial'
        ])->where('kode_transaksi', $kode_transaksi)->firstOrFail();
        

        $data = $transaksi->items->map(function ($item) {
            $bahanBaku = collect();
        
            if ($item->productionBatch) {
                $bahanBaku = $item->productionBatch->rawMaterials;
            }            
        
            return [
                'produk' => $item->product->nama_produk,
                'dibuat_oleh' => $item->product->user->name,
                'tanggal_produksi' => $item->productionBatch->tanggal_produksi ?? 'N/A',
                'bahan_baku' => $bahanBaku->map(fn($b) => [
                    'nama' => $b->nama_bahan_baku,
                    'jumlah' => $b->pivot->jumlah_pemakaian,
                    'satuan' => $b->satuan,
                ]),
            ];
        });
              

        return view('pages.trace.show', [
            'transaksi' => $transaksi,
            'data' => $data,
        ]);
    }

}