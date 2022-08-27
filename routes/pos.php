<?php

use App\Http\Controllers\PosController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::resource('pos', PosController::class);

    Route::get('/pos-search-product-details', [PosController::class, 'search_product_details'])
        ->name('pos.search_product_details');

    Route::get('/pos-product-delete', [PosController::class, 'product_delete'])
        ->name('pos.product_delete');

    Route::get('/pos-get-total-amount-quantity', [PosController::class, 'get_total_amount_quantity'])
        ->name('pos.get_total_amount_quantity');

    Route::get('/pos-session-destroy', [PosController::class, 'pos_session_destroy'])
        ->name('pos.session_destroy');

    Route::get('/get-pos-product', [PosController::class, 'getPosProduct'])
        ->name('pos.get_pos_product');

    Route::get('/warehouse/{id}', [PosController::class, 'getDataByWarehouse'])
        ->name('pos.by_warehouse');

    Route::get('/pos-print-invoice/{id}', [PosController::class, 'printInvoice'])
        ->name('pos.printReciept');
});
