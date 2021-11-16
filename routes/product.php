<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::resource('products', ProductController::class);
    Route::post('/product/receive', [ProductController::class, 'receiveData'])->name('product.receive');
    Route::get('/product/getsubcate', [ProductController::class, 'getSubCategories'])->name('product.getsubcate');
    Route::get('/product/import_csv', [ProductController::class, 'import_csv'])->name('product.import_csv');
    Route::get('/product/print_barcodes', [ProductController::class, 'print_barcodes'])->name('product.print_barcodes');
    Route::get('/product/stock_counts', [ProductController::class, 'stock_counts'])->name('product.stock_counts');
    Route::get('/product/count_stock', [ProductController::class, 'count_stock'])->name('product.count_stock');

});