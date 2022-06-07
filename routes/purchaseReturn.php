<?php

use App\Http\Controllers\PurchaseReturnController;
// use App\Http\Controllers\PurchaseReturnItemController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::resource('purchase-return', PurchaseReturnController::class);
    Route::get('purchase-return-search', [PurchaseReturnController::class, 'search_purchase_for_return'])
        ->name('purchase_return');

    Route::get('return-purchase-details', [PurchaseReturnController::class, 'return_purchase_details'])
        ->name('return_purchase_details');

    Route::get('purchase-return-modal/{id}', [PurchaseReturnController::class, 'purchase_return_modal'])
        ->name('purchasereturn.modal');

    Route::get('purchase-return-total-amount', [PurchaseReturnController::class, 'purchaseReturnTotalAmount'])
        ->name('purchase.total_return');

    Route::get('purchase-return-total-amount-update', [PurchaseReturnController::class, 'return_purchase_details_updated'])
        ->name('purchase.total_return_update');

    Route::get('purchase-return-total-amount-delete', [PurchaseReturnController::class, 'return_purchase_details_deleted'])
        ->name('purchase.total_return_delete');

    Route::get('add-purchase-return/{id}', [PurchaseReturnController::class, 'add_purchase_return_byId'])
        ->name('purchase-return.add.byId');

    Route::get('purchase-return-single-product', [PurchaseReturnController::class, 'add_purchase_return_by_single_product'])
        ->name('add.purchase_return_by_single_product');

    Route::post('return-purchase-product-store', [PurchaseReturnController::class, 'returnProductstore'])
        ->name('return_purchase_product_store');
});
