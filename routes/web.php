<?php

use App\Http\Controllers\CatagoryController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PeopleController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TransferController;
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

require __DIR__.'/auth.php';

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function() {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::resource('category', CatagoryController::class);
    Route::resource('products', ProductController::class);
    Route::get('/import_csv', [ProductController::class, 'import_csv'])->name('import_csv');
    Route::get('/print_barcodes', [ProductController::class, 'print_barcodes'])->name('print_barcodes');
    Route::get('/quantity_adjustments', [ProductController::class, 'quantity_adjustments'])->name('quantity_adjustments');
    Route::get('/add_adjustment', [ProductController::class, 'add_adjustment'])->name('add_adjustment');
    Route::get('/stock_counts', [ProductController::class, 'stock_counts'])->name('stock_counts');
    Route::get('/count_stock', [ProductController::class, 'count_stock'])->name('count_stock');

    // Sales
    //Pos Sale Add hobe
    // Route::resource('pos', PosController::class);
    Route::resource('sales', SaleController::class);
    Route::get('/sale_by_csv', [SaleController::class, 'sale_by_csv'])->name('sale_by_csv');
    Route::get('/deliveries', [SaleController::class, 'deliveries'])->name('deliveries');
    Route::get('/gift_cards', [SaleController::class, 'gift_cards'])->name('gift_cards');

    // Quotations
    Route::resource('quotes', QuoteController::class);

    // Purchases
    Route::resource('purchases', PurchaseController::class);
    Route::get('/purchase_by_csv', [PurchaseController::class, 'purchase_by_csv'])->name('purchase_by_csv');
    Route::get('/expenses', [PurchaseController::class, 'expenses'])->name('expenses');
    // Route::get('/add_expenses', [PurchaseController::class, 'add_expenses'])->name('add_expenses'); [Pop Up Form]

    // Transfers
    Route::resource('transfers', TransferController::class);

    // Returns
    Route::resource('returns', ReturnController::class);

    // People
    Route::resource('people', PeopleController::class);
    Route::get('/billers', [PeopleController::class, 'billers'])->name('billers');
    Route::get('/customers', [PeopleController::class, 'customers'])->name('customers');
    Route::get('/customers', [PeopleController::class, 'customers'])->name('customers');
    Route::get('/suppliers', [PeopleController::class, 'suppliers'])->name('suppliers');
    Route::get('/suppliers', [PeopleController::class, 'suppliers'])->name('suppliers');
    
    // Notifications
    Route::resource('notifications', NotificationController::class);

    // Calender
    Route::resource('calendar', CalendarController::class);

    // Settings
    Route::resource('system_settings', SettingController::class);
    Route::get('/suppliers', [SettingController::class, 'suppliers'])->name('suppliers');
    Route::get('/promos', [SettingController::class, 'promos'])->name('promos');
    Route::get('/currencies', [SettingController::class, 'currencies'])->name('currencies');
    Route::get('/price_groups', [SettingController::class, 'price_groups'])->name('price_groups');
    Route::get('/categories', [SettingController::class, 'categories'])->name('categories');
    Route::get('/expense_categories', [SettingController::class, 'expense_categories'])->name('expense_categories');
    Route::get('/expense_categories', [SettingController::class, 'expense_categories'])->name('expense_categories');
    Route::get('/units', [SettingController::class, 'units'])->name('units');
    Route::get('/brands', [SettingController::class, 'brands'])->name('brands');
    Route::get('/variants', [SettingController::class, 'variants'])->name('variants');
    Route::get('/tax_rates', [SettingController::class, 'tax_rates'])->name('tax_rates');
    Route::get('/warehouses', [SettingController::class, 'warehouses'])->name('warehouses');
    Route::get('/email_templates', [SettingController::class, 'email_templates'])->name('email_templates');
    Route::get('/user_groups', [SettingController::class, 'user_groups'])->name('user_groups');
    Route::get('/site_logs', [SettingController::class, 'site_logs'])->name('site_logs');

    // Pos
    Route::resource('pos', PosController::class);
    Route::get('/printers', [PosController::class, 'printers'])->name('printers');
    Route::get('/add_printer', [PosController::class, 'add_printer'])->name('add_printer');
    Route::get('/add_printer', [PosController::class, 'add_printer'])->name('add_printer');

    // Reports 
    Route::resource('reports', ReportController::class);
    Route::get('/warehouse_stock', [ReportController::class, 'warehouse_stock'])->name('warehouse_stock');
    Route::get('/best_sellers', [ReportController::class, 'best_sellers'])->name('best_sellers');
    Route::get('/register', [ReportController::class, 'register'])->name('register');
    Route::get('/quantity_alerts', [ReportController::class, 'quantity_alerts'])->name('quantity_alerts');
    Route::get('/products', [ReportController::class, 'products'])->name('products');
    Route::get('/adjustments', [ReportController::class, 'adjustments'])->name('adjustments');
    Route::get('/categories', [ReportController::class, 'categories'])->name('categories');
    Route::get('/brands', [ReportController::class, 'brands'])->name('brands');
    Route::get('/daily_sales', [ReportController::class, 'daily_sales'])->name('daily_sales');
    Route::get('/monthly_sales', [ReportController::class, 'monthly_sales'])->name('monthly_sales');
    Route::get('/sales', [ReportController::class, 'sales'])->name('sales');
    Route::get('/payments', [ReportController::class, 'payments'])->name('payments');
    Route::get('/tax', [ReportController::class, 'tax'])->name('tax');
    Route::get('/profit_loss', [ReportController::class, 'profit_loss'])->name('profit_loss');
    Route::get('/daily_purchases', [ReportController::class, 'daily_purchases'])->name('daily_purchases');
    Route::get('/monthly_purchases', [ReportController::class, 'monthly_purchases'])->name('monthly_purchases');
    Route::get('/purchases', [ReportController::class, 'purchases'])->name('purchases');
    Route::get('/expenses', [ReportController::class, 'expenses'])->name('expenses');
    Route::get('/customers', [ReportController::class, 'customers'])->name('customers');
    Route::get('/suppliers', [ReportController::class, 'suppliers'])->name('suppliers');
    Route::get('/users', [ReportController::class, 'users'])->name('users');

    // Frontend
    Route::resource('shop_settings', FrontendController::class);
    Route::get('/slider', [ReportController::class, 'slider'])->name('slider');
    Route::get('/pages', [ReportController::class, 'pages'])->name('pages');
    Route::get('/add_page', [ReportController::class, 'add_page'])->name('add_page');
    Route::get('/sms_settings', [ReportController::class, 'sms_settings'])->name('sms_settings');
    Route::get('/send_sms', [ReportController::class, 'send_sms'])->name('send_sms');
    Route::get('/sms_log', [ReportController::class, 'sms_log'])->name('sms_log');
});


