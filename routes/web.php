<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RawMaterialController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionBatchController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockPredictionController;
use App\Http\Controllers\TraceabilityController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dash', function () {
        return view('pages.dashboard');
    });

    Route::get('/log1n', function () {
        return view('pages.auth.login');
    });

    Route::middleware(['role:admin|owner'])->prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index'); // GET /users
        Route::get('/create', [UserController::class, 'create'])->name('create'); // GET /users/create
        Route::post('/', [UserController::class, 'store'])->name('store'); // POST /users
        Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit'); // GET /users/{id}/edit
        Route::put('/{id}', [UserController::class, 'update'])->name('update'); // PUT /users/{id}
        Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy'); // DELETE /users/{id}
    });

    Route::middleware(['role:admin|dapur|owner'])->prefix('raw-materials')->name('raw-materials.')->group(function () {
        Route::get('/', [RawMaterialController::class, 'index'])->name('index'); // GET /raw-materials
        Route::get('/create', [RawMaterialController::class, 'create'])->name('create'); // GET /raw-materials/create
        Route::post('/', [RawMaterialController::class, 'store'])->name('store'); // POST /raw-materials
        Route::get('/{id}/edit', [RawMaterialController::class, 'edit'])->name('edit'); // GET /raw-materials/{id}/edit
        Route::put('/{id}', [RawMaterialController::class, 'update'])->name('update'); // PUT /raw-materials/{id}
        Route::delete('/{id}', [RawMaterialController::class, 'destroy'])->name('destroy'); // DELETE /raw-materials/{id}
        // Route::resource('products', ProductController::class);
        Route::get('/report', [RawMaterialController::class, 'report'])->name('report');
        Route::get('/export-pdf', [RawMaterialController::class, 'exportPdf'])->name('export-pdf');
    });

    Route::middleware(['role:admin|dapur'])->prefix('products')->name('products.')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index'); // GET /products
        Route::get('/create', [ProductController::class, 'create'])->name('create'); // GET /products/create
        Route::post('/', [ProductController::class, 'store'])->name('store'); // POST /products
        Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit'); // GET /products/{id}/edit
        Route::put('/{product}', [ProductController::class, 'update'])->name('update'); // PUT /products/{id}
        Route::delete('/{id}', [ProductController::class, 'destroy'])->name('destroy'); // DELETE /products/{id}
        Route::post('/quick-store', [ProductController::class, 'quickStore'])->name('quickStore');
        Route::get('/{id}/info', [ProductController::class, 'getProductInformation'])->name('info');
    });
    
    Route::middleware(['auth', 'role:admin|dapur'])->prefix('production-batches')->name('production-batches.')->group(function () {
        Route::get('/', [ProductionBatchController::class, 'index'])->name('index');
        Route::get('/create', [ProductionBatchController::class, 'create'])->name('create');
        Route::post('/', [ProductionBatchController::class, 'store'])->name('store');
        Route::get('/{id}', [ProductionBatchController::class, 'show'])->name('show');
        Route::get('/{id}/qr', [ProductionBatchController::class, 'showQr'])->name('qr');
        Route::get('/trace/{nomor_batch}', [ProductionBatchController::class, 'trace'])->name('trace');
    });

    Route::middleware(['role:admin|kasir'])->prefix('transactions')->name('transactions.')->group(function () {
        Route::get('/', [TransactionController::class, 'index'])->name('index'); // GET /transactions
        Route::get('/create', [TransactionController::class, 'create'])->name('create'); // GET /transactions/create
        Route::post('/', [TransactionController::class, 'store'])->name('store'); // POST /transactions
        Route::get('/{id}', [TransactionController::class, 'show'])->name('show'); // GET /transactions/{id};
        Route::delete('/{id}', [TransactionController::class, 'destroy'])->name('destroy'); // DELETE /transactions/{id}
        Route::get('/{id}/receipt', [TransactionController::class, 'downloadReceipt'])->name('downloadReceipt');
        Route::get('/export/excel', [TransactionController::class, 'exportExcel'])->name('exportExcel');
    });

    Route::middleware(['role:admin|dapur|owner'])->prefix('stock-prediction')->name('stock-prediction.')->group(function () {
        Route::get('/', [StockPredictionController::class, 'index'])->name('index');
        Route::get('/product/{product}', [StockPredictionController::class, 'getProductPrediction'])->name('product');
        Route::get('/urgent-count', [StockPredictionController::class, 'getUrgentCount'])->name('urgent-count');
        Route::get('/export', [StockPredictionController::class, 'export'])->name('export');
    });
    
});
Route::middleware(['auth', 'role:admin|owner'])->prefix('reports')->name('reports.')->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('index');
    Route::get('/export-pdf', [ReportController::class, 'exportPdf'])->name('exportPdf');
    Route::get('/export/excel', [ReportController::class, 'exportExcel'])->name('exportExcel');
});

Route::get('/trace/{kode_transaksi}', [TraceabilityController::class, 'show'])->name('trace.show');
Route::get('/trace/{kode_transaksi}/print-qr', [TraceabilityController::class, 'printQr'])
    ->name('trace.print-qr');


require __DIR__.'/auth.php';
