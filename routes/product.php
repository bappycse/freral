<?php

use App\Http\Controllers\GroupProductController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductSearchController;
use App\Http\Controllers\StockCountController;
use App\Http\Controllers\QuantityAdjustmentController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::resource('products', ProductController::class);
    Route::resource('group-products', GroupProductController::class);
    Route::get('group-products-modal/{id}', [GroupProductController::class, 'group_products_modal'])->name('group.modal');
    Route::post('/product/receive', [ProductController::class, 'receiveData'])->name('product.receive');
    Route::post('/group-product/receive', [GroupProductController::class, 'receiveData'])->name('group-product.receive');
    Route::get('/product/getsubcate', [ProductController::class, 'getSubCategories'])->name('product.getsubcate');
    Route::get('/product/import_csv', [ProductController::class, 'import_csv'])->name('product.import_csv');
    Route::get('/product/print_barcodes', [ProductController::class, 'print_barcodes'])->name('product.print_barcodes');
    Route::get('/filtered-products', [ProductController::class, 'byFilter'])->name('product.filter');
    Route::get('/get-single-products', [GroupProductController::class, 'getSingleProducts'])->name('single.products');
    Route::post('/remove-product-image', [ProductController::class, 'remove_product_image'])->name('remove.product.image');

    Route::get('/product/all-details/{id}', [ProductController::class, 'all_details'])->name('product.all_details');

    Route::get('/product-sales-pdf/{id}', [ProductController::class, 'sales_pdf_by_product'])->name('product.sales_pdf');
    Route::get('/product/publish/{id}', [ProductController::class, 'productPublish'])->name('product.publish');
    Route::get('/product/unpublish/{id}', [ProductController::class, 'productUnPublish'])->name('product.unpublish');


    Route::group(['prefix' => 'product'], function () {
        Route::resource('/quantity_adjustments', QuantityAdjustmentController::class);
        Route::get('/adjustment-details', [QuantityAdjustmentController::class, 'adjustment_details'])->name('adjustment_details');
        Route::get('/adjustment-details-session-forget', [QuantityAdjustmentController::class, 'adjustment_details_session_forget'])->name('adjustment_details_session_forget');
        Route::get('/count-adjustment-quantity', [QuantityAdjustmentController::class, 'count_adjustment_quantity'])->name('count_adjustment_quantity');
        Route::get('/quantity-adjustment-product-delete', [QuantityAdjustmentController::class, 'quantity_adjustment_product_delete'])
            ->name('quantity_adjustment_product_delete');

        Route::get('/product/update-adjustment-details', [QuantityAdjustmentController::class, 'update_adjustment_details'])
            ->name('update_adjustment_details');
        Route::get('/update-quantity-adjustment-product-delete', [QuantityAdjustmentController::class, 'update_quantity_adjustment_product_delete'])
            ->name('update_quantity_adjustment_product_delete');
        Route::get('/update-adjustment-details-session-forget', [QuantityAdjustmentController::class, 'update_adjustment_details_session_forget'])
            ->name('update_adjustment_details_session_forget');
    });

    Route::get('/product/stock_counts', [StockCountController::class, 'index'])->name('product.stock_counts');
    Route::get('/product/count_stock', [StockCountController::class, 'create'])->name('product.count_stock');

    Route::get('/product/search', [ProductController::class, 'search_product'])
        ->name('product.search_product');
    Route::get('/product/search-for-purchase', [ProductController::class, 'search_product_for_purchase'])
        ->name('product.search_product_for_purchase');

    Route::get('/product/search-product-details', [ProductController::class, 'search_product_details'])
        ->name('product.search_product_details');
    Route::get('/product/warehouse/{id}', [ProductController::class, 'getDataByWarehouse'])
        ->name('product.by_warehouse');

    // ---testing routes--- for product search api.
    Route::get('/search-products', [ProductSearchController::class, 'searchProducts'])
        ->name('search.products');
    Route::get('/result-search-products', [ProductSearchController::class, 'getDataBySearch'])
        ->name('result.search.products');
});
