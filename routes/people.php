<?php

use App\Http\Controllers\PeopleController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

Route::resource('peoples', PeopleController::class);
    Route::get('/people/billers', [PeopleController::class, 'billers'])->name('people.billers');
    Route::get('/people/customers', [PeopleController::class, 'customers'])->name('people.customers');
    Route::get('/people/customers', [PeopleController::class, 'customers'])->name('people.customers');
    Route::get('/people/suppliers', [PeopleController::class, 'suppliers'])->name('people.suppliers');
});