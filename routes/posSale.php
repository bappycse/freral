<?php

use App\Http\Controllers\posSaleController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin/pos', 'as' => 'admin.pos.', 'middleware' => ['auth']], function () {
    Route::resource('sale', posSaleController::class);
    Route::get('/get-pos-product', [posSaleController::class, 'getPosProduct'])
        ->name('get_pos_product');
    Route::get('/warehouse/{id}', [posSaleController::class, 'getDataByWarehouse'])
        ->name('by_warehouse');
    Route::get('print-invoice/{id}', [posSaleController::class, 'printInvoice'])
        ->name('printReciept');
});
