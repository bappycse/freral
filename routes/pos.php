<?php

use App\Http\Controllers\PosController;
use App\Http\Controllers\SuspendPosController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin/pos', 'as' => 'admin.pos.', 'middleware' => ['auth']], function () {

    Route::get('/list', [PosController::class, 'index'])
        ->name('index');
    Route::get('/create', [PosController::class, 'create'])
        ->name('create');
    Route::post('/store', [PosController::class, 'store'])
        ->name('store');
    Route::get('/show/{id}', [PosController::class, 'show'])
        ->name('show');
    Route::get('/edit/{id}', [PosController::class, 'edit'])
        ->name('edit');
    Route::put('/update/{id}', [PosController::class, 'update'])
        ->name('update');
    Route::delete('/delete/{id}', [PosController::class, 'destroy'])
        ->name('delete');

    Route::get('/suspend-store/', [SuspendPosController::class, 'store'])
        ->name('suspend_store');
    Route::get('/suspend-show/', [SuspendPosController::class, 'show'])
        ->name('suspend_show');
    Route::get('/suspend-edit/{id}', [SuspendPosController::class, 'edit'])
        ->name('suspend_edit');
	
	Route::get('/suspend-listed/{id}', [SuspendPosController::class, 'suspend_item_listed'])
        ->name('suspend_item_list');

    Route::get('/pos/search-product-details', [PosController::class, 'search_product_details'])
        ->name('search_product_details');

    Route::get('/pos/product-delete', [PosController::class, 'product_delete'])
        ->name('product_delete');

    Route::get('/pos/get-total-amount-quantity', [PosController::class, 'get_total_amount_quantity'])
        ->name('get_total_amount_quantity');

    Route::get('/pos/session-destroy', [PosController::class, 'pos_session_destroy'])
        ->name('session_destroy');

    Route::get('/pos/get-products', [PosController::class, 'getPosProduct'])
        ->name('get_products');

    Route::get('/warehouse/{id}', [PosController::class, 'getDataByWarehouse'])
        ->name('by_warehouse');

    Route::get('/pos/print-invoice/{id}', [PosController::class, 'printInvoice'])
        ->name('printReciept');
});
