<?php

use App\Http\Controllers\PurchaseController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::resource('purchase', PurchaseController::class);
    Route::post('purchase-payment', [PurchaseController::class, 'purchase_payment'])->name('purchase.payment');
    Route::get('purchase-modal/{id}', [PurchaseController::class, 'purchase_modal'])->name('purchase.modal');
    Route::get('payment-histroy/{id}', [PurchaseController::class, 'paymnent_histroy'])->name('payment.histroy');
    Route::get('get-payment-histroy/{id}', [PurchaseController::class, 'get_paymnent_histroy'])->name('purchase.get');
    Route::get('generate-pdf/{id}', [PurchaseController::class, 'generatePDF'])->name('purchase.generatePDF');
    Route::get('purchase-details/{id}', [PurchaseController::class, 'details'])->name('purchase.details');
    // Route::get('expenses', [PurchaseController::class, 'expenses'])->name('expenses');
    // Route::get('add_expenses', [PurchaseController::class, 'add_expenses'])->name('add_expenses');
    Route::get('/purchase-product-details', [PurchaseController::class, 'purchase_product_details'])->name('purchase_product_details');
    Route::get('/purchase-cart-product-delete', [PurchaseController::class, 'purchase_cart_product_delete'])->name('purchase_cart_product_delete');

    Route::get('/purchase-item-delete', [PurchaseController::class, 'purchase_item_delete'])->name('purchase_item_delete');
    
    Route::get('/get-total-amount-quantity', [PurchaseController::class, 'get_total_amount_quantity'])->name('get_total_amount_quantity');
    
    Route::get('add-purchase-by-quotation/{id}', [PurchaseController::class, 'add_purchase_by_quotation'])
    ->name('add_purchase_by_quotation');

    Route::get('/purchase/warehouse/{id}', [PurchaseController::class, 'getDataByWarehouse'])
    ->name('purchase.by_warehouse');

});