
<?php

use App\Http\Controllers\Transfer\TransferComplete;
use App\Http\Controllers\Transfer\TransferCreateController;
use App\Http\Controllers\Transfer\TransferEditController;
use App\Http\Controllers\Transfer\TransferPending;
use App\Http\Controllers\Transfer\TransferStoreController;
use App\Http\Controllers\Transfer\TransferUpdateController;
use App\Http\Controllers\TransferController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {
    // Transfer
    Route::resource('transfer', TransferController::class);
    Route::get('transfer-modal/{id}', [TransferController::class, 'transfer_modal'])
        ->name('transfer.modal');

    Route::get('transfer-towarehouse', [TransferController::class, 'transfer_towarehouse'])
        ->name('transfer.towarehouse');

    Route::get('transfer-change-status/{id}', [TransferController::class, 'changeStatus'])
        ->name('transfer.change.status');

    Route::get('transfer-details', [TransferController::class, 'transfer_details'])
        ->name('transfer.details');

    Route::get('update-transfer-details', [TransferController::class, 'update_transfer_details'])
        ->name('update.transfer.details');

    Route::get('/get-total-quantity', [TransferController::class, 'get_total_quantity'])
        ->name('get_total_quantity');

    Route::get('/update-get-total-quantity', [TransferController::class, 'update_get_total_quantity'])
        ->name('update.get_total_quantity');

    Route::get('/transfer-cart-product-delete', [TransferController::class, 'transfer_cart_product_delete'])
        ->name('transfer_cart_product_delete');

    Route::get('/update-transfer-cart-product-delete', [TransferController::class, 'update_transfer_cart_product_delete'])
        ->name('update.transfer_cart_product_delete');

    Route::get('/transfer-session-forget', [TransferController::class, 'transfer_session_forget'])
        ->name('transfer_session_forget');

    Route::get('/update-transfer-session-forget', [TransferController::class, 'update_transfer_session_forget'])
        ->name('update_transfer_session_forget');

    Route::get('/transfer-generate-pdf/{id}', [TransferController::class, 'generatePDF'])
        ->name('transfer.generatePDF');
    Route::get('/transfer/create', TransferCreateController::class)->name('transfer.create');
    Route::post('/transfer', TransferStoreController::class)->name('transfer.store');
    Route::get('/transfer/{transfer}/edit', TransferEditController::class)->name('transfer.edit');
    Route::put('/transfer/{transfer}', TransferUpdateController::class)->name('transfer.update');
    Route::get('/transfer/complete/{id}', TransferComplete::class)->name('transfer.complete');
    Route::get('/transfer/pending/{id}', TransferPending::class)->name('transfer.pending');
});
