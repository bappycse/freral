<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockCountController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::resource('products', ProductController::class);
    Route::post('/product/receive', [ProductController::class, 'receiveData'])->name('product.receive');
    Route::get('/product/getsubcate', [ProductController::class, 'getSubCategories'])->name('product.getsubcate');
    Route::get('/product/import_csv', [ProductController::class, 'import_csv'])->name('product.import_csv');
    Route::get('/product/print_barcodes', [ProductController::class, 'print_barcodes'])->name('product.print_barcodes');
    Route::get('/product/quantity_adjustments', [ProductController::class, 'quantity_adjustments'])->name('product.quantity_adjustments');
    Route::get('/product/add_adjustment', [ProductController::class, 'add_adjustment'])->name('product.add_adjustment');
    
    Route::get('/product/stock_counts', [StockCountController::class, 'index'])->name('product.index');
    Route::get('/product/count_stock', [StockCountController::class, 'create'])->name('product.count_stock');
    
});