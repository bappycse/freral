<?php

use App\Http\Controllers\PurchaseReturnController;
use App\Http\Controllers\PurchaseReturnItemController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::resource('purchase-return', PurchaseReturnController::class);
    Route::get('purchase-return-search', [PurchaseReturnController::class, 'search_purchase_for_return'])->name('purchase_return');
    Route::get('return-purchase-details', [PurchaseReturnController::class, 'return_purchase_details'])->name('return_purchase_details');
    Route::resource('purchase-return-item', PurchaseReturnItemController::class);

    

});