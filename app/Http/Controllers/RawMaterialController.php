<?php
namespace App\Http\Controllers;

use App\Helpers\CodeGeneratorHelper;
use App\Models\RawMaterial;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Carbon\Carbon;

class RawMaterialController extends Controller
{
    public function index()
    {
        // $datas = RawMaterial::all()->latest()->paginate(10);
        $datas = RawMaterial::query()
            ->orderBy('created_at', 'asc')
            ->paginate(10);
        return view('pages.raw-material.index', compact('datas'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama_bahan_baku' => 'required|string',
                'jumlah' => 'numeric|min:0',
                'stok_minimum' => 'integer|min:0',
                'satuan' => 'required|string',
                'status_stok' => 'in:tersedia,menipis,habis',
                'harga_satuan' => 'nullable|numeric|min:0',
                'keterangan' => 'nullable|string',
                'is_active' => 'boolean',
            ]);
    
            $kode = CodeGeneratorHelper::generateRawMaterialCode($request->nama_bahan_baku);
    
            while (RawMaterial::where('kode_bahan', $kode)->exists()) {
                $kode = CodeGeneratorHelper::generateRawMaterialCode($request->nama_bahan_baku);
            }
    
            $validated['kode_bahan'] = $kode;
    
            RawMaterial::create($validated);
            return redirect()->back()->with('success', 'Bahan baku berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }    

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'kode_bahan' => 'required|string|unique:raw_materials,kode_bahan,' . $id,
                'nama_bahan_baku' => 'required|string',
                'jumlah' => 'numeric|min:0',
                'stok_minimum' => 'integer|min:0',
                'satuan' => 'required|string',
                'status_stok' => 'in:tersedia,menipis,habis',
                'harga_satuan' => 'nullable|numeric|min:0',
                'keterangan' => 'nullable|string',
                'is_active' => 'boolean',
            ]);
            $validated['is_active'] = $request->has('is_active'); // checkbox handling
            $material = RawMaterial::findOrFail($id);
            $material->update($validated);
            return redirect()->back()->with('success', 'Bahan baku berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        RawMaterial::destroy($id);
        return redirect()->back()->with('danger', 'Bahan baku berhasil dihapus.');
    }

    public function report(Request $request)
    {
        $query = RawMaterial::query();

        if ($request->filled('status_stok')) {
            $query->where('status_stok', $request->status_stok);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active == '1');
        }

        // Filter berdasarkan stok menipis (jumlah <= stok_minimum)
        if ($request->filled('stok_menipis') && $request->stok_menipis == '1') {
            $query->whereRaw('jumlah <= stok_minimum');
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'nama_bahan_baku');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $perPage = $request->get('perPage', 10);
        $datas = $query->paginate($perPage)->withQueryString();

        $totalItems = $datas->count();
        $totalValue = $datas->sum(function($item) {
            return $item->jumlah * $item->harga_satuan;
        });
        $stockRunningOut = $datas->where('status_stok', 'menipis')->count();
        $stockEmpty = $datas->where('status_stok', 'habis')->count();

        $stats = [
            'total_items' => $totalItems,
            'total_value' => $totalValue,
            'stock_running_out' => $stockRunningOut,
            'stock_empty' => $stockEmpty,
        ];

        return view('pages.raw-material.report', compact('datas', 'stats'));
    }

    public function exportPdf(Request $request)
    {
        $query = RawMaterial::query();

        if ($request->filled('status_stok')) {
            $query->where('status_stok', $request->status_stok);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active == '1');
        }

        if ($request->filled('stok_menipis') && $request->stok_menipis == '1') {
            $query->whereRaw('jumlah <= stok_minimum');
        }

        $sortBy = $request->get('sort_by', 'nama_bahan_baku');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $datas = $query->get();

        $totalItems = $datas->count();
        $totalValue = $datas->sum(function($item) {
            return $item->jumlah * $item->harga_satuan;
        });
        $stockRunningOut = $datas->where('status_stok', 'menipis')->count();
        $stockEmpty = $datas->where('status_stok', 'habis')->count();

        $stats = [
            'total_items' => $totalItems,
            'total_value' => $totalValue,
            'stock_running_out' => $stockRunningOut,
            'stock_empty' => $stockEmpty,
        ];

        $data = [
            'title' => 'Laporan Bahan Baku',
            'date' => Carbon::now()->format('d/m/Y H:i:s'),
            'datas' => $datas,
            'stats' => $stats,
            'filters' => $request->all()
        ];

        $pdf = PDF::loadView('pages.raw-material.pdf', $data);
        $pdf->setPaper('A4', 'landscape');
        
        $filename = 'laporan-bahan-baku-' . Carbon::now()->format('Y-m-d-H-i-s') . '.pdf';
        
        return $pdf->download($filename);
    }
}