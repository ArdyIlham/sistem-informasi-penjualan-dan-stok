<?php

namespace App\Http\Controllers;

use App\Models\ProductionBatch;
use App\Models\Product;
use App\Models\RawMaterial;
use Illuminate\Http\Request;
use App\Helpers\BatchHelper;
use App\Helpers\UnitConverterHelper;

class ProductionBatchController extends Controller
{
    public function index()
    {
        $batches = ProductionBatch::with('product')->latest()->paginate(10);
        return view('pages.production-batch.index', compact('batches'));
    }

    public function create()
    {
        $products = Product::active()->get();
        $rawMaterials = RawMaterial::where('is_active', true)->get();

        return view('pages.production-batch.create', compact('products', 'rawMaterials'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'jumlah_diproduksi' => 'required|numeric|min:1',
            'tanggal_produksi' => 'required|date',
            'raw_materials' => 'nullable|array',
            'raw_materials.*.id' => 'required|exists:raw_materials,id',
            'raw_materials.*.jumlah_pemakaian' => 'required|numeric|min:0.001',
            'raw_materials.*.satuan' => 'required|string|max:10', // Tambahan validasi satuan
        ]);
    
        $nomorBatch = BatchHelper::generateBatchNumber();
    
        $batch = ProductionBatch::create([
            'nomor_batch' => $nomorBatch,
            'product_id' => $validated['product_id'],
            'jumlah_diproduksi' => $validated['jumlah_diproduksi'],
            'tanggal_produksi' => $validated['tanggal_produksi'],
        ]);
    
        if (!empty($validated['raw_materials'])) {
            foreach ($validated['raw_materials'] as $material) {
                $rawMaterial = RawMaterial::find($material['id']);
                $stok_dalam_satuan_input = UnitConverterHelper::convertToBaseUnit($rawMaterial->jumlah, $rawMaterial->satuan ?? 'g', $material['satuan']);

                if ($stok_dalam_satuan_input < $material['jumlah_pemakaian']) {
                    return back()->withErrors([
                        'msg' => "Stok bahan baku '{$rawMaterial->nama}' tidak mencukupi. Stok: {$rawMaterial->jumlah}{$rawMaterial->satuan}, dibutuhkan: {$material['jumlah_pemakaian']}{$material['satuan']}"
                    ])->withInput();
                }
    
                $batch->rawMaterials()->attach($material['id'], [
                    'jumlah_pemakaian' => $material['jumlah_pemakaian'],
                    'satuan' => $material['satuan'],
                ]);
    
                $jumlah_dikurangkan = UnitConverterHelper::convertToBaseUnit($material['jumlah_pemakaian'], $material['satuan'], $rawMaterial->satuan ?? 'g');
                $rawMaterial->jumlah -= $jumlah_dikurangkan;
                $rawMaterial->save();
            }
        }
    
        $product = $batch->product;
        $product->jumlah += $validated['jumlah_diproduksi'];
        if ($product->jumlah <= 0) {
            $product->status_stok = 'habis';
        } elseif ($product->jumlah == $product->stok_minimum) {
            $product->status_stok = 'menipis';
        } else {
            $product->status_stok = 'tersedia';
        }
        $product->is_ready_for_sale = true;
        $product->save();
    
        return redirect()->route('production-batches.index')->with('success', 'Batch produksi berhasil dibuat.');
    }
    

    public function show($id)
    {
        $batch = ProductionBatch::with(['product.user', 'rawMaterials'])->findOrFail($id);
        return view('pages.production-batch.detail', compact('batch'));
    }

    public function showQr($id)
    {
        $batch = ProductionBatch::with(['product.user', 'rawMaterials'])->findOrFail($id);
        return view('pages.production-batch.qr', compact('batch'));
    }

    public function trace($nomor_batch)
    {
        $batch = ProductionBatch::with(['product.user', 'rawMaterials'])
                    ->where('nomor_batch', $nomor_batch)
                    ->firstOrFail();
        
        return view('pages.production-batch.trace', compact('batch'));
    }
}