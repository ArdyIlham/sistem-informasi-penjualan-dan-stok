<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransactionsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Transaction::with('user')->get();
    }

    public function map($transaction): array
    {
        return [
            $transaction->kode_transaksi,
            $transaction->tanggal_transaksi,
            $transaction->nama_pelanggan,
            $transaction->metode_pembayaran,
            $transaction->status_transaksi,
            $transaction->diskon,
            $transaction->total_harga,
            $transaction->user->name ?? '-',
            $transaction->created_at->format('d-m-Y H:i:s'),
        ];
    }

    public function headings(): array
    {
        return [
            'Kode Transaksi',
            'Tanggal',
            'Nama Pelanggan',
            'Metode Pembayaran',
            'Status',
            'Diskon',
            'Total Harga',
            'Kasir',
            'Tanggal Dibuat',
        ];
    }
}
