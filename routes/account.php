<?php

use App\Http\Controllers\ChartOfAccountController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\IncomeController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::resource('chart-of-acounts', ChartOfAccountController::class);
    Route::resource('income', IncomeController::class);
    Route::resource('expense', ExpenseController::class);
    
    // Route::get('/', [ProductController::class, ''])->name('');
});