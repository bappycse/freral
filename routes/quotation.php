<?php

use App\Http\Controllers\QuotationController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {


    //Quotations
    Route::resource('quotations', QuotationController::class);

});
