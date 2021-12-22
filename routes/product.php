<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\StockCountController;
use App\Http\Controllers\QuantityAdjustmentController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::resource('products', ProductController::class);
    Route::post('/product/receive', [ProductController::class, 'receiveData'])->name('product.receive');
    Route::get('/product/getsubcate', [ProductController::class, 'getSubCategories'])->name('product.getsubcate');
    Route::get('/product/import_csv', [ProductController::class, 'import_csv'])->name('product.import_csv');
    Route::get('/product/print_barcodes', [ProductController::class, 'print_barcodes'])->name('product.print_barcodes');

    Route::get('/product/quantity_adjustments', [QuantityAdjustmentController::class, 'index'])->name('product.quantity_adjustments');
    Route::get('/product/add_adjustment', [QuantityAdjustmentController::class, 'create'])->name('product.add_adjustment');
    
    Route::get('/product/stock_counts', [StockCountController::class, 'index'])->name('product.stock_counts');
    Route::get('/product/count_stock', [StockCountController::class, 'create'])->name('product.count_stock');

    Route::get('/product/search', [ProductController::class, 'search_product'])->name('product.search_product');

    Route::get('/product/search-product-details', [ProductController::class, 'search_product_details'])->name('product.search_product_details');
    Route::get('/product/search-purchase-product-details', [ProductController::class, 'search_purchase_product_details'])->name('product.search_purchase_product_details');
    Route::get('purchase/purchase-product-details', [PurchaseController::class, 'purchase_product_details'])->name('purchase.purchase_product_details');
});