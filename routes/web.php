<?php

use App\Http\Controllers\AreaController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckDataController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerGroupController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistrictController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\DivisonController;
use App\Http\Controllers\EuTubeController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\LogoController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductUnitController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\SiteSettingDetailsController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\SocialEventController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PromoadsController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SystemSettingController;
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

Route::get('/test', function () {
    return view('admin.pages.purchases.expenses');
});

Route::get('/pos-sales', function () {
    return view('admin.pages.pos.pos_sales');
});

Route::get('/pos-sale-details-view', function () {
    return view('admin.pages.pos.pos_sale_view');
});

Route::get('/pos-sale-modal-view', function () {
    return view('admin.pages.pos.sale_modal_view');
});

Route::get('/view-receipt', function () {
    return view('admin.pages.pos.view_receipt');
});

Route::get('/purchase-details', function () {
    return view('admin.pages.purchases.purchase_details');
});

Route::get('/transfer-details', function () {
    return view('admin.pages.transfers.transfer_details');
});

Route::get('/system-settings', function () {
    return view('admin.pages.settings.system_settings.index');
});

Route::get('/pos-settings', function () {
    return view('admin.pages.pos.pos_settings');
});

Route::get('/list-printers', function () {
    return view('admin.pages.pos.list_printers');
});

Route::get('/add-printers', function () {
    return view('admin.pages.pos.add_printers');
});

Route::get('/customer-group', function () {
    return view('admin.pages.settings.customer_group.index');
});

Route::get('/price-group', function () {
    return view('admin.pages.settings.price_group.index');
});

Route::get('/shop-settings', function () {
    return view('admin.pages.frontend.shop_settings.index');
});

Route::get('/list-page', function () {
    return view('admin.pages.frontend.pages.list_page');
});

Route::get('/add-page', function () {
    return view('admin.pages.frontend.pages.add_page');
});



require __DIR__ . '/auth.php';

// Products
require __DIR__ . '/product.php';
// Reports 

// require __DIR__ . '/reports.php';
// Frontend


Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    // check data for any table and colum
    Route::post('/check-data', [CheckDataController::class, 'checkData'])->name('check.data');
    
    // Calender
    Route::resource('calendar', CalendarController::class);

    // Quotation
    Route::resource('quotes', QuotationController::class);
    
    // Purchase
    Route::resource('purchase', PurchaseController::class);
    Route::get('view/{id}', [PurchaseController::class, 'show'])->name('purchase.view');
    Route::get('expenses', [PurchaseController::class, 'expenses'])->name('expenses');
    Route::get('add_expenses', [PurchaseController::class, 'add_expenses'])->name('add_expenses');
    Route::get('/purchase/search-purchase-details', [PurchaseController::class, 'search_purchase_details'])->name('product.search_purchase_details');

    // Quotation
    Route::resource('transfer', TransferController::class);

    // System Settings
    Route::group(['prefix' => 'settings'], function () {

        Route::resource('brands', BrandController::class);
        Route::resource('categories', CategoryController::class);
        Route::get('special', [CategoryController::class, 'special'])->name('special');
        Route::get('special_edit/{id}', [CategoryController::class, 'special_edit'])->name('special_edit');
        Route::put('special_update/{id}', [CategoryController::class, 'special_update'])->name('special_update');

        Route::resource('warehouses', WarehouseController::class);

        Route::resource('sitesettings', SiteSettingDetailsController::class);
        Route::get('sitesettings_details/{id}', [SiteSettingDetailsController::class, 'sitesettingsDetails'])->name('site-settings.details');
        Route::get('site', [SiteSettingDetailsController::class, 'site'])->name('site');
        Route::post('siteupdate/{id}', [SiteSettingDetailsController::class, 'siteupdate'])->name('siteupdate');

        Route::resource('logo', LogoController::class);
        Route::resource('promo', PromoadsController::class);
        Route::resource('expense_categories', ExpenseCategoryController::class);
        Route::resource('units', ProductUnitController::class);

        Route::resource('currencies', CurrencyController::class);
        Route::resource('customer_groups', CustomerGroupController::class);

        Route::resource('coupon', CouponController::class);
        Route::resource('divisions', DivisionController::class);
        Route::resource('districts', DistrictController::class);
        Route::resource('areas', AreaController::class);

        Route::get('system_settings', [SystemSettingController::class, 'index'])->name('system_settings');
        Route::put('system_settings/update/{id}', [SystemSettingController::class, 'update'])->name('system_settings.update');

    });


    
    // People
    Route::group(['prefix' => 'people'], function () {

        Route::resource('roles', RoleController::class); /// for role 
        Route::resource('users', UserController::class); /// for  user
        Route::resource('customers', CustomerController::class);
        Route::resource('suppliers', SupplierController::class);
    });


    //Sales
    Route::group(['prefix' => 'sales'], function () {

        Route::get('list', [SaleController::class, 'index'])->name('sales.index');
        Route::get('view/{id}', [SaleController::class, 'show'])->name('sales.view');
        Route::get('add', [SaleController::class, 'salesAdd'])->name('sales.add');
        Route::post('store', [SaleController::class, 'store'])->name('sales.store');
        Route::get('deliveries', [SaleController::class, 'deliveries'])->name('sales.deliveries');
        Route::get('giftcard', [SaleController::class, 'giftCard'])->name('sales.giftcard');
        Route::get('get-district', [SaleController::class, 'getDistrict'])->name('sales.getDistrict');
        Route::get('get-area', [SaleController::class, 'getArea'])->name('sales.getArea');
    });

    //Quotations
    Route::resource('quotations', QuotationController::class);
        // return view('admin.pages.quotation.quotes');
   
    // Returns
        Route::resource('returns', ReturnController::class);
        Route::get('add', [ReturnController::class, 'returnAdd'])->name('returns.add');
        Route::get('search-order', [ReturnController::class, 'search_order'])->name('product.search_order');
        Route::get('search-order-details', [ReturnController::class, 'search_order_details'])->name('product.search_order_details');
    // Frontend
    Route::group(['prefix' => 'frontend'], function () {

        Route::resource('sliders', SliderController::class);
        Route::resource('blogs', BlogController::class);
        Route::resource('eutube', EuTubeController::class);
        Route::resource('social_events', SocialEventController::class);
    });

    // Pos
    Route::resource('poses', PosController::class);
    Route::get('settings', [PosController::class, 'settings'])->name('settings.add');

    // Notifications
    Route::resource('notifications', NotificationController::class);

    
});
