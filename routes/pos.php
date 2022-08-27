<?php

use App\Http\Controllers\posSaleController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin/pos', 'as' => 'admin.pos.', 'middleware' => ['auth']], function () {
    Route::resource('sale', posSaleController::class);
    Route::get('/get-pos-product', [posSaleController::class, 'getPosProduct'])->name('get_pos_product');

    Route::get('/search-product-details', [posSaleController::class, 'search_product_details'])
        ->name('search_product_details');

    Route::get('/pos-product-delete', [posSaleController::class, 'pos_product_delete'])
        ->name('pos_product_delete');

    Route::get('/pos-get-total-amount-quantity', [posSaleController::class, 'pos_get_total_amount_quantity'])
        ->name('pos_get_total_amount_quantity');
    Route::get('/session-destroy', [posSaleController::class, 'pos_session_destroy'])
        ->name('session_destroy');
});
