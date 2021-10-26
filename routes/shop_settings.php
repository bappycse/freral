<?php

use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

Route::resource('shop_settings', FrontendController::class);
    Route::get('/shop_setting/slider', [FrontendController::class, 'slider'])->name('shop_setting.slider');
    Route::get('/shop_setting/pages', [FrontendController::class, 'pages'])->name('shop_setting.pages');
    Route::get('/shop_setting/add_page', [FrontendController::class, 'add_page'])->name('shop_setting.add_page');
    Route::get('/shop_setting/sms_settings', [FrontendController::class, 'sms_settings'])->name('shop_setting.sms_settings');
    Route::get('/shop_setting/send_sms', [FrontendController::class, 'send_sms'])->name('shop_setting.send_sms');
    Route::get('/shop_setting/sms_log', [FrontendController::class, 'sms_log'])->name('shop_setting.sms_log');

});