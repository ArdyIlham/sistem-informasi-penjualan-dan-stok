<?php

namespace App\Http\Controllers;

use App\Helpers\CodeGeneratorHelper;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)
        ->latest()
        ->paginate(10);

        return view('pages.product.index', compact('products'));
    }

    public function create()
    {
        return view('page.product.create');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama_produk' => 'required|string',
                'deskripsi' => 'nullable|string',
                'tanggal_produksi' => 'nullable|date',
                'tanggal_kadaluarsa' => 'nullable|date',
                'harga_satuan' => 'required|numeric|min:0',
                'stok_minimum' => 'required|numeric|min:0',
            ]);
    
            $kode = CodeGeneratorHelper::generateProductCode($request->nama_produk);
    
            while (Product::where('kode_produk', $kode)->exists()) {
                $kode = CodeGeneratorHelper::generateProductCode($request->nama_produk);
            }
    
            $validated['kode_produk'] = $kode;
            $validated['jumlah'] = 0;
            $validated['status_stok'] = 'tersedia';
            $validated['is_ready_for_sale'] = false;
            $validated['user_id'] = Auth::id();
    
            Product::create($validated);
    
            return redirect()->back()->with('success', 'Produk berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan produk: ' . $e->getMessage());
        }
    }    

    public function show(Product $product)
    {
        return view('page.product.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('page.product.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            // 'kode_produk' => ['required', Rule::unique('products')->ignore($product->id)],
            'nama_produk' => 'required|string',
            'deskripsi' => 'nullable|string',
            'status_stok' => ['required', Rule::in(['tersedia', 'habis'])],
            'jumlah' => 'required|numeric',
            'is_ready_for_sale' => 'required|boolean',
            'harga_satuan' => 'required|numeric',
            'tanggal_produksi' => 'nullable|date',
            'tanggal_kadaluarsa' => 'nullable|date|after_or_equal:tanggal_produksi',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['is_ready_for_sale'] = $request->boolean('is_ready_for_sale');

        Log::info('Updating product', [
            'product_id' => $product->id,
            'old_kode_produk' => $product->kode_produk,
            'new_kode_produk' => $validated['kode_produk'] ?? $product->kode_produk,
            'user_id' => Auth::id(),
            'data' => $validated
        ]);

        $wasChanged = $product->fill($validated)->isDirty();
    
        if ($wasChanged) {
            $product->save();
            return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
        } else {
            return redirect()->route('products.index')->with('info', 'Tidak ada perubahan data yang disimpan.');
        }
    }
    
    

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->is_active = false;
        $product->save();
        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }


    public function getProductInformation($id)
    {
        $product = Product::findOrFail($id);

        return response()->json([
            'id' => $product->id,
            'kode_produk' => $product->kode_produk,
            'nama_produk' => $product->nama_produk,
            'deskripsi' => $product->deskripsi,
            'jumlah' => $product->jumlah,
            'harga_satuan' => $product->harga_satuan,
            'status_stok' => $product->status_stok,
            'is_ready_for_sale' => $product->is_ready_for_sale,
            'tanggal_produksi' => $product->tanggal_produksi,
            'tanggal_kadaluarsa' => $product->tanggal_kadaluarsa,
        ]);
    }


    public function quickStore(Request $request)
{
    $validated = $request->validate([
        'kode_produk' => 'required|unique:products,kode_produk',
        'nama_produk' => 'required',
        'deskripsi' => 'nullable|string'
    ]);

    $product = Product::create([
        'kode_produk' => $validated['kode_produk'],
        'nama_produk' => $validated['nama_produk'],
        'deskripsi' => $validated['deskripsi'],
        'jumlah' => 0,
        'harga_satuan' => 0,
        'user_id' => 1,
    ]);

    return redirect()->back()->with('success', 'Produk berhasil ditambahkan. Silakan pilih di dropdown.');
}

}
