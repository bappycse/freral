<?php

use App\Http\Controllers\BrandController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CatagoryController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\SiteSettingDetailsController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

require __DIR__ . '/auth.php';

// Products
require __DIR__ . '/product.php';
// Sales
require __DIR__ . '/product.php';
// People
require __DIR__ . '/people.php';
// Settings
require __DIR__ . '/system_settings.php';
// Reports 
require __DIR__ . '/reports.php';
// Frontend
require __DIR__ . '/shop_settings.php';


Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    // Quotations
    Route::resource('quotes', QuoteController::class);

    // Purchases
    Route::resource('purchases', PurchaseController::class);
    Route::get('/purchase/purchase_by_csv', [PurchaseController::class, 'purchase_by_csv'])->name('purchase.purchase_by_csv');
    Route::get('/purchase/expenses', [PurchaseController::class, 'expenses'])->name('purchase.expenses');
    // Route::get('/add_expenses', [PurchaseController::class, 'add_expenses'])->name('add_expenses'); [Pop Up Form]

    // Transfers
    Route::resource('transfers', TransferController::class);

    // Returns
    Route::resource('returns', ReturnController::class);

    // Notifications
    Route::resource('notifications', NotificationController::class);

    // Calender
    Route::resource('calendar', CalendarController::class);

    // Pos
    Route::resource('pos', PosController::class);
    Route::get('/printers', [PosController::class, 'printers'])->name('printers');
    Route::get('/add_printer', [PosController::class, 'add_printer'])->name('add_printer');
    Route::get('/add_printer', [PosController::class, 'add_printer'])->name('add_printer');

    // System Settings
    Route::resource('brands', BrandController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('siteSettings', SiteSettingDetailsController::class);
    Route::get('siteSettings_details/{id}', [SiteSettingDetailsController::class,'siteSettingsDetails'])->name('site-settings.details');
    Route::get('site', [SiteSettingDetailsController::class,'site'])->name('site');
    Route::post('siteupdate/{id}', [SiteSettingDetailsController::class,'siteupdate'])->name('siteupdate');

    //People 
    Route::resource('suppliers', SupplierController::class);
    Route::get('product_list', [SupplierController::class,'product_list'])->name('product_list');
});
