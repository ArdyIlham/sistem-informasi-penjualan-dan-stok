<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\TransactionArchive;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use App\Exports\TransactionsExport;
use Maatwebsite\Excel\Facades\Excel;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('user');

        // Filter
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->tanggal_dari);
        }
    
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->tanggal_sampai);
        }
    
        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->metode_pembayaran);
        }
    
        if ($request->filled('status_transaksi')) {
            $query->where('status_transaksi', $request->status_transaksi);
        }
    
        if ($request->filled('nama_pelanggan')) {
            $query->where('nama_pelanggan', 'like', '%' . $request->nama_pelanggan . '%');
        }
    
        // Sorting
        $sortBy = $request->get('sort_by', 'tanggal_transaksi');
        $sortDir = $request->get('sort_dir', 'desc');
        $query->orderBy($sortBy, $sortDir);
    
        $transactions = $query->paginate(10)->withQueryString();
    
        return view('pages.transaction.index', compact('transactions'));
    }

    public function show($id)
    {
        $transaction = Transaction::with(['user', 'items.product'])->findOrFail($id);
        return view('pages.transaction.detail', compact('transaction'));
    }

    public function create()
    {
        $products = Product::where('is_active', true)->get();
        return view('pages.transaction.create', compact('products'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'tanggal_transaksi' => 'required|date',
            'nama_pelanggan' => 'nullable|string',
            'metode_pembayaran' => 'required|string|in:Tunai,Transfer,QRIS',
            'status_transaksi' => 'in:Selesai,Dibatalkan',
            'diskon' => 'numeric|min:0',
            'total_harga' => 'required|numeric|min:0',
            'uang_diberikan' => 'nullable|numeric|min:0',
            'kembalian' => 'nullable|numeric|min:0',
            'user_id' => 'required|exists:users,id',
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.harga_satuan' => 'required|numeric|min:0',
            'items.*.subtotal' => 'required|numeric|min:0',
        ]);

        if ($request->metode_pembayaran === 'Tunai') {
            $request->validate([
                'uang_diberikan' => 'required|numeric|min:0',
            ], [
                'uang_diberikan.required' => 'Uang diberikan wajib diisi untuk pembayaran tunai.',
                'uang_diberikan.min' => 'Uang diberikan harus lebih dari 0.',
            ]);

            if ($request->uang_diberikan < $request->total_harga) {
                return redirect()->back()
                                ->with('error', 'Uang yang diberikan tidak mencukupi!')
                                ->withInput();
            }
        }

        DB::beginTransaction();

        try {
            $totalHarga = $request->total_harga;
            $uangDiberikan = null;
            $kembalian = null;

            // kalau metode pembayaran Tunai, hitung uang_diberikan dan kembalian
            if ($request->metode_pembayaran === 'Tunai') {
                $uangDiberikan = $request->uang_diberikan;
                $kembalian = max($uangDiberikan - $totalHarga, 0);
            } else {
                // untuk metode pembayaran lain, uang_diberikan dan kembalian tidak diperlukan
                $uangDiberikan = $totalHarga;
                $kembalian = 0;
            }

            $transaction = Transaction::create([
                'kode_transaksi' => 'TRX-' . strtoupper(Str::random(8)),
                'tanggal_transaksi' => $request->tanggal_transaksi,
                'nama_pelanggan' => $request->nama_pelanggan,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status_transaksi' => $request->status_transaksi ?? 'Selesai',
                'catatan' => $request->catatan,
                'diskon' => $request->diskon ?? 0,
                'total_harga' => $totalHarga,
                'uang_diberikan' => $uangDiberikan,
                'kembalian' => $kembalian,
                'user_id' => $request->user_id,
            ]);

            foreach ($request->items as $item) {
                $product = Product::with('productionBatches')->find($item['product_id']);
                $batch = $product->productionBatches()->orderBy('created_at')->first();

                if ($product->jumlah < $item['quantity']) {
                    throw new \Exception("Stok produk '{$product->nama_produk}' tidak mencukupi. Stok tersedia: {$product->jumlah}");
                }

                $transaction->items()->create([
                    'product_id' => $item['product_id'],
                    'production_batch_id' => $batch?->id,
                    'quantity' => $item['quantity'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $item['subtotal'],
                ]);

                $product->jumlah -= $item['quantity'];
                if ($product->jumlah <= 0) {
                    $product->status_stok = 'habis';
                } elseif ($product->jumlah == $product->stok_minimum) {
                    $product->status_stok = 'menipis';
                } else {
                    $product->status_stok = 'tersedia';
                }
                $product->save();
            }

            // Create transaction archive with JSON data
            $transaction->load(['items.product', 'user']);
            
            $transactionData = $transaction->toArray();
            
            TransactionArchive::create([
                'kode_transaksi' => $transaction->kode_transaksi,
                'tanggal_transaksi' => $transaction->tanggal_transaksi,
                'data_json' => $transactionData,
            ]);
            // end
            
            DB::commit();

            $transaction->load(['items.product']);
            $pdf = Pdf::loadView('pdf.receipt', ['transaction' => $transaction]);
            $filename = 'struk-' . $transaction->kode_transaksi . '.pdf';
            Storage::disk('public')->makeDirectory('struks');
            Storage::disk('public')->put("struks/$filename", $pdf->output());

            return redirect()->route('transactions.index')
                            ->with('success', 'Transaksi berhasil disimpan. Struk telah dibuat.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                            ->with('error', 'Gagal menyimpan transaksi: ' . $e->getMessage())
                            ->withInput();
        }
    }

    public function downloadReceipt($id)
    {
        $transaction = Transaction::with(['items.product'])->findOrFail($id);
        $pdf = Pdf::loadView('pdf.receipt', ['transaction' => $transaction]);
        $filename = 'struk-' . $transaction->kode_transaksi . '.pdf';

        return $pdf->download($filename);
    }
    public function exportExcel()
    {
        $filename = 'daftar-transaksi-' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(new TransactionsExport, $filename);
    }
}
