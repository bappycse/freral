<?php

use App\Http\Controllers\SaleController;
use App\Http\Controllers\RedxController;
use App\Http\Controllers\Sales\CancelOrderController;
use App\Http\Controllers\Sales\InvoiceReturnController;
use App\Http\Controllers\Sales\NewSalesUpdateController;
use App\Http\Controllers\Sales\RemoveProductFromCart;
use App\Http\Controllers\Sales\SaleDeleteController;
use App\Http\Controllers\Sales\SalesCreateController;
use App\Http\Controllers\Sales\SalesEditController;
use App\Http\Controllers\Sales\SalesEditNewController;
use App\Http\Controllers\Sales\SalesNewEditController;
use App\Http\Controllers\Sales\SalesStoreController;
use App\Http\Controllers\Sales\SalesUpdateController;
use App\Http\Controllers\Sales\StoreInvoiceReturnController;
use App\Http\Controllers\Sales\UpdatedSalesTotalCalculation;
use App\Http\Controllers\Sales\UpdateSaleCacheRemove;
use App\Http\Controllers\Sales\UpdateSalePrice;
use App\Http\Controllers\Sales\UpdateSearchProductDetails;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin/sales', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::get('list', [SaleController::class, 'index'])
        ->name('sales.index');
    Route::get('view/{id}', [SaleController::class, 'show'])
        ->name('sales.view');
    Route::get('sales-modal/{id}', [SaleController::class, 'sales_modal'])
        ->name('sales.modal');
	Route::get('send_parcel/{id}', [RedxController::class, 'create_new_parcel'])
    ->name('sales.sendParcel');
    Route::get('generate-pdf/{id}', [SaleController::class, 'generatePDF'])
        ->name('sales.generatePDF');

    Route::get('print-invoice/{id}', [SaleController::class, 'printInvoice'])
        ->name('sales.printInvoice');

	Route::get('print-store-invoice/{id}', [SaleController::class, 'printStoreInvoice'])
        ->name('sales.printStoreInvoice');

	Route::get('print-reseller-invoice/{id}', [SaleController::class, 'printResellerInvoice'])
        ->name('sales.printResellerInvoice');

	Route::get('print-customer-invoice/{id}', [SaleController::class, 'printCustomerInvoice'])
        ->name('sales.printCustomerInvoice');

    Route::get('add', [SaleController::class, 'create'])
        ->name('sales.add');
    Route::post('store', [SaleController::class, 'store'])
        ->name('sales.store');
    Route::get('edit/{id}', [SaleController::class, 'edit'])
        ->name('sales.edit');
    Route::patch('update/{id}', [SaleController::class, 'update'])
        ->name('sales.update');

	Route::get('sales-orderaddressmodal/{id}', [SaleController::class, 'sales_orderaddressmodal'])
        ->name('sales.orderaddressmodal');

	Route::post('orderaddressupdate/{id}', [SaleController::class, 'orderaddressupdate'])
        ->name('sales.orderaddressupdate');



    Route::get('add-sale-by-quotation/{id}', [SaleController::class, 'add_sale_by_quotation'])
        ->name('add_sale_by_quotation');
    Route::get('sale-return/{id}', [SaleController::class, 'sale_return'])
        ->name('sales.return');
    Route::get('giftcard', [SaleController::class, 'giftCard'])
        ->name('sales.giftcard');

    Route::post('sales-payment', [SaleController::class, 'sales_payment'])
        ->name('sales.payment');
    Route::get('sales-histroy/{id}', [SaleController::class, 'sales_histroy'])
        ->name('sales.histroy');
    Route::get('get-sales-histroy/{id}', [SaleController::class, 'get_sales_histroy'])
        ->name('sales.get');

    Route::get('sales-search/{id}', [SaleController::class, 'salesSearch'])
        ->name('sales.sales_search');
    Route::get('sales-search-excel', [SaleController::class, 'salesSearchExcel'])
        ->name('sales.sales_search_excel');
    Route::get('sales-search-pdf', [SaleController::class, 'salesSerachPdf'])
        ->name('sales.sales-search_pdf');

    Route::post('sales-details', [SaleController::class, 'saleDetails'])
        ->name('sales.sales_details');

    Route::get('/sales-get-total-amount-quantity', [SaleController::class, 'sales_get_total_amount_quantity'])
        ->name('sales_get_total_amount_quantity');
    Route::get('/update-sales-get-total-amount-quantity', [SaleController::class, 'update_sales_get_total_amount_quantity'])
        ->name('update_sales_get_total_amount_quantity');

    Route::get('/sales-cart-product-delete', [SaleController::class, 'sales_cart_product_delete'])
        ->name('sales_cart_product_delete');
    Route::get('/update-sales-cart-product-delete', [SaleController::class, 'update_sales_cart_product_delete'])
        ->name('update_sales_cart_product_delete');
    Route::get('/update-search-product-details', [SaleController::class, 'update_search_product_details'])
        ->name('update_search_product_details');

    Route::get('sales-excel', [SaleController::class, 'salesDetailsExcel'])
        ->name('sales.sales_excel');
    Route::get('sales-pdf', [SaleController::class, 'salesDetailsPdf'])
        ->name('sales.sales_pdf');
    Route::get('/filtered-sales', [SaleController::class, 'byFilter'])
        ->name('sale.filter');
    Route::put('customer-update/{id}', [SaleController::class, 'customerUpdate'])
        ->name('customer.update');
    Route::get('get-district', [SaleController::class, 'getCustomerArea'])
        ->name('customer.getArea');
    Route::get('customer-view', [SaleController::class, 'customerShow'])
        ->name('customer.view');
    Route::get('/session-destroy', [SaleController::class, 'sale_session_destroy'])
        ->name('sale_session_destroy');
    Route::get('/update-session-destroy', [SaleController::class, 'update_sale_session_destroy'])
        ->name('update_sale_session_destroy');

    Route::get('/change-order-status', [SaleController::class, 'change_order_status'])
        ->name('change.order_status');

    Route::get('/warehouse/{id}', [SaleController::class, 'getDataByWarehouse'])
        ->name('sale.by_warehouse');

	Route::get('/resellersales/{id}', [SaleController::class, 'getDataByReseller'])
        ->name('sale.by_reseller');

    Route::get('create', SalesCreateController::class)->name('sales.create');
    Route::post('/', SalesStoreController::class)->name('sales.store');



    Route::get('/cancel-order', CancelOrderController::class)->name('sales.cancel-order');
    Route::get('/return/invoice', InvoiceReturnController::class)->name('sales.return.invoice');
    Route::post('/return/invoice', StoreInvoiceReturnController::class)->name('sales.return.invoice.store');
    Route::delete('/{sales}', SaleDeleteController::class)
        ->name('sales.destroy');

    Route::get('/update-cash-destroy/{id}', UpdateSaleCacheRemove::class)
        ->name('update-sale-cash-remove');

    Route::get('/update-search-product-details-new', UpdateSearchProductDetails::class)
        ->name('update-search-product-details-new');

    Route::get('/update-sale-price', UpdateSalePrice::class)
        ->name('update-sale-price');

    Route::put('/{sales}', SalesUpdateController::class)->name('sales.update');
    Route::put('/{sales}/new', NewSalesUpdateController::class)->name('sales.update.new');
    Route::get('/{sales}/edit-old', SalesEditController::class)->name('sales.edit-old');
    Route::get('/{sales}/edit', SalesEditNewController::class)->name('sales.edit');

    Route::get('/update-sales-total-amount-quantity', UpdatedSalesTotalCalculation::class)
        ->name('update-sales-total-amount-quantity');

    Route::get('/remove-product-from-cart', RemoveProductFromCart::class)
        ->name('remove-product-from-cart');
});
