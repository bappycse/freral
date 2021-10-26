<?php

use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

Route::resource('system_settings', SettingController::class);
    Route::get('/system_setting/suppliers', [SettingController::class, 'suppliers'])->name('system_setting.suppliers');
    Route::get('/system_setting/promos', [SettingController::class, 'promos'])->name('system_setting.promos');
    Route::get('/system_setting/currencies', [SettingController::class, 'currencies'])->name('system_setting.currencies');
    Route::get('/system_setting/price_groups', [SettingController::class, 'price_groups'])->name('system_setting.price_groups');
    Route::get('/system_setting/categories', [SettingController::class, 'categories'])->name('system_setting.categories');
    Route::get('/system_setting/expense_categories', [SettingController::class, 'expense_categories'])->name('system_setting.expense_categories');
    Route::get('/system_setting/expense_categories', [SettingController::class, 'expense_categories'])->name('system_setting.expense_categories');
    Route::get('/system_setting/units', [SettingController::class, 'units'])->name('system_setting.units');
    Route::get('/system_setting/brands', [SettingController::class, 'brands'])->name('system_setting.brands');
    Route::get('/system_setting/variants', [SettingController::class, 'variants'])->name('system_setting.variants');
    Route::get('/system_setting/tax_rates', [SettingController::class, 'tax_rates'])->name('system_setting.tax_rates');
    Route::get('/system_setting/warehouses', [SettingController::class, 'warehouses'])->name('system_setting.warehouses');
    Route::get('/system_setting/email_templates', [SettingController::class, 'email_templates'])->name('system_setting.email_templates');
    Route::get('/system_setting/user_groups', [SettingController::class, 'user_groups'])->name('system_setting.user_groups');
    Route::get('/system_setting/site_logs', [SettingController::class, 'site_logs'])->name('system_setting.site_logs');

});