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

    Route::resource('suppliers', SupplierController::class);
    Route::resource('supplier-payment', SupplierPaymentController::class);
    Route::get('supplier/all-details/{id}', [SupplierController::class, 'getAllDetails'])->name('supplier.details');

    Route::resource('customers', CustomerController::class);
    Route::resource('customers-payment', CustomerPaymentController::class);
    Route::get('customer/all-details/{id}', [CustomerController::class, 'getAllDetails'])->name('customer.details');
    Route::post('customer/sales_report', [CustomerController::class, 'salesReport'])->name('customer.sales_report');
    Route::get('get-district', [CustomerController::class, 'getDistrict'])->name('people.getDistrict');
    Route::get('get-area', [CustomerController::class, 'getArea'])->name('people.getArea');
});
