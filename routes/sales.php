<?php

use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::resource('sales', SaleController::class);
    Route::get('/sale/sale_by_csv', [SaleController::class, 'sale_by_csv'])->name('sale.sale_by_csv');
    Route::get('/sale/deliveries', [SaleController::class, 'deliveries'])->name('sale.deliveries');
    Route::get('/sale/gift_cards', [SaleController::class, 'gift_cards'])->name('sale.gift_cards');
});