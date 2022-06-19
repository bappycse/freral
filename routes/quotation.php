<?php

use App\Http\Controllers\QuotationController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {


    //Quotations
    Route::resource('quotations', QuotationController::class);

    Route::get('/quotation/search-product-details', [QuotationController::class, 'search_product_details'])
    ->name('quotation.search_product_details');

    Route::get('/quotation-get-total-amount-quantity', [QuotationController::class, 'quotation_get_total_amount_quantity'])
    ->name('quotation_get_total_amount_quantity');

    Route::get('/quotation-product-delete', [QuotationController::class, 'quotation_product_delete'])
    ->name('quotation_product_delete');

    Route::get('/quotation-session-destroy', [QuotationController::class, 'quotation_session_destroy'])
        ->name('quotation_session_destroy');
});
