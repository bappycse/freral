<?php

use App\Http\Controllers\PurchaseReturnController;
use App\Http\Controllers\PurchaseReturnItemController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::resource('purchase-return', PurchaseReturnController::class);
    Route::resource('purchase-return-item', PurchaseReturnItemController::class);

    

});