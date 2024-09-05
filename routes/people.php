<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerPaymentController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SupplierPaymentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin/people', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::resource('roles', RoleController::class); /// for role
    Route::resource('users', UserController::class); /// for  user
    /// for change user status...
    Route::post('/user-status', [UserController::class, 'activeInactive'])
        ->name('user.status');

    Route::resource('suppliers', SupplierController::class);
    Route::get('store-from-purchase', [SupplierController::class, 'storeFromPurchase'])
        ->name('supplier.store_from_purchase');
    Route::get('edit-store-from-purchase/{id}', [SupplierController::class, 'editStoreFromPurchase'])
        ->name('purchase.edit_store_from_purchase');
    Route::post('update-store-from-purchase', [SupplierController::class, 'updateStoreFromPurchase'])
        ->name('purchase.update_store_from_purchase');

    Route::post('/supplier-status', [SupplierController::class, 'activeInactive'])
        ->name('supplier.status');

    Route::resource('supplier-payment', SupplierPaymentController::class);
    Route::get('supplier/all-details/{id}', [SupplierController::class, 'getAllDetails'])
        ->name('supplier.details');
    Route::post('supplier/purchase-report', [SupplierController::class, 'purchaseReport'])
        ->name('supplier.purchase_report');
    Route::post('supplier/purchase-return-report', [SupplierController::class, 'purchaseReturnReport'])
        ->name('supplier.purchase_return_report');

    Route::get('supplier/purchase_report_pdf/{id}', [SupplierController::class, 'purchasePDF'])
        ->name('supplier_purchase_report_pdf.purchasePDF');
    Route::get('supplier/purchase_report_xlxs/{id}', [SupplierController::class, 'purchaseXLXS'])
        ->name('supplier_purchase_report_xlxs.purchasesXLXS');

    Route::get('supplier/return_report_pdf/{id}', [SupplierController::class, 'returnPDF'])
        ->name('supplier_return_report_pdf.returnPDF');
    Route::get('supplier/return_report_xlxs/{id}', [SupplierController::class, 'returnXLXS'])
        ->name('supplier_return_report_xlxs.returnXLXS');

    Route::get('supplier/balance_report_pdf/{id}', [SupplierController::class, 'balancePDF'])
        ->name('supplier_balance_report_pdf.returnPDF');
    Route::get('supplier/balance_report_xlxs/{id}', [SupplierController::class, 'balanceXLXS'])
        ->name('supplier_balance_report_xlxs.balanceXLXS');

    Route::resource('customers', CustomerController::class);
    Route::get('customer-points', [CustomerController::class, 'getAllCustomersPoints'])
        ->name('customers.points');
    Route::post('/customer-status', [CustomerController::class, 'activeInactive'])
        ->name('customer.status');

    Route::get('store-from-sale', [CustomerController::class, 'storeFromSale'])
        ->name('customer.store_from_sale');
    Route::get('edit-store-from-sale/{id}', [CustomerController::class, 'editStoreFromSale'])
        ->name('customer.edit_store_from_sale');
    Route::post('update-store-from-sale', [CustomerController::class, 'updateStoreFromSale'])
        ->name('customer.update_store_from_sale');

    Route::get('store-from-pos', [CustomerController::class, 'storeFromPos'])
        ->name('customer.store_from_pos');
    Route::get('edit-store-from-pos/{id}', [CustomerController::class, 'editStoreFromPos'])
        ->name('customer.edit_store_from_pos');

    Route::resource('customers-payment', CustomerPaymentController::class);
    Route::get('customer/all-details/{id}', [CustomerController::class, 'getAllDetails'])
        ->name('customer.details');
    Route::post('customer/sales_report', [CustomerController::class, 'salesReport'])
        ->name('customer.sales_report');
    Route::post('customer/return_report', [CustomerController::class, 'returnReport'])
        ->name('customer.return_report');

    Route::get('customer/sales_report_pdf/{id}', [CustomerController::class, 'salesPDF'])
        ->name('customer_sales_report_pdf.salesPDF');
    Route::get('customer/sales_report_xlxs/{id}', [CustomerController::class, 'salesXLXS'])
        ->name('customer_sales_report_xlxs.salesXLXS');

    Route::get('customer/return_report_pdf/{id}', [CustomerController::class, 'returnPDF'])
        ->name('customer_return_report_pdf.returnPDF');
    Route::get('customer/return_report_xlxs/{id}', [CustomerController::class, 'returnXLXS'])
        ->name('customer_return_report_xlxs.returnXLXS');

    Route::get('customer/balance_report_pdf/{id}', [CustomerController::class, 'balancePDF'])
        ->name('customer_balance_report_pdf.balancePDF');
    Route::get('customer/balance_report_xlxs/{id}', [CustomerController::class, 'balanceXLXS'])
        ->name('customer_balance_report_xlxs.balanceXLXS');

    Route::get('get-district', [CustomerController::class, 'getDistrict'])
        ->name('people.getDistrict');
    Route::get('get-alldistrict', [CustomerController::class, 'getallDistrict'])
        ->name('people.getallDistrict');
    Route::get('get-area', [CustomerController::class, 'getArea'])
        ->name('people.getArea');

    Route::get('/customer/search-for-people', [CustomerController::class, 'search_people_for_customer'])
        ->name('customer.search_product_for_people');

    Route::get('/supplier/search-for-people', [SupplierController::class, 'search_people_for_supplier'])
        ->name('supplier.search_people_for_supplier');
});
