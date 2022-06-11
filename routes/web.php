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
use App\Http\Controllers\CustomerPaymentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistrictController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\EuTubeController;
use App\Http\Controllers\ExpenseCategoryController;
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
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SystemSettingController;
use App\Http\Controllers\TaxRateController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\DeliveryManController;
use App\Http\Controllers\ProductColorController;
use App\Http\Controllers\ProductDeliveryController;
use App\Http\Controllers\ProductSizeController;
use App\Http\Controllers\SupplierPaymentController;
use App\Http\Controllers\TestController;
use App\Models\SupplierPayment;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    // return view('welcome');
    return redirect()->route('login');
});

// Route::get('/test-query', [TestJoinQueryController::class, 'index'])->name('test.query');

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

// Accounts
require __DIR__ . '/account.php';

// Purchase
require __DIR__ . '/purchase.php';

// Purchase Return
require __DIR__ . '/purchaseReturn.php';

// Reports 
require __DIR__ . '/reports.php';

//Sales
require __DIR__ . '/sales.php';


// TestRoute
Route::post('/getData', [TestController::class, 'getData'])->name('get.data');


Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {
    
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    
    // check data for any table and colum
    Route::post('/check-data', [CheckDataController::class, 'checkData'])->name('check.data');

    
    // Calender
    Route::resource('calendar', CalendarController::class);

    // Quotation
    Route::resource('quotes', QuotationController::class);


    // Transfer
    Route::resource('transfer', TransferController::class);
    Route::get('transfer-modal/{id}', [TransferController::class, 'transfer_modal'])->name('transfer.modal');
    Route::get('transfer-towarehouse', [TransferController::class, 'transfer_towarehouse'])->name('transfer.towarehouse');
    Route::get('transfer-change-status/{id}', [TransferController::class, 'changeStatus'])->name('transfer.change.status');

    Route::get('transfer-details', [TransferController::class, 'transfer_details'])->name('transfer.details');
    Route::get('update-transfer-details', [TransferController::class, 'update_transfer_details'])->name('update.transfer.details');
    
    Route::get('/get-total-quantity', [TransferController::class, 'get_total_quantity'])->name('get_total_quantity');
    Route::get('/update-get-total-quantity', [TransferController::class, 'update_get_total_quantity'])->name('update.get_total_quantity');

    Route::get('/transfer-cart-product-delete', [TransferController::class, 'transfer_cart_product_delete'])->name('transfer_cart_product_delete');
    Route::get('/update-transfer-cart-product-delete', [TransferController::class, 'update_transfer_cart_product_delete'])->name('update.transfer_cart_product_delete');

    // System Settings
    Route::group(['prefix' => 'settings'], function () {

        
        Route::resource('tax', TaxRateController::class);
        Route::resource('brands', BrandController::class);
        Route::resource('categories', CategoryController::class);
        Route::get('special', [CategoryController::class, 'special'])->name('special');
        Route::get('special_edit/{id}', [CategoryController::class, 'special_edit'])->name('special_edit');
        Route::put('special_update/{id}', [CategoryController::class, 'special_update'])->name('special_update');

        Route::get('home', [CategoryController::class, 'home'])->name('home');
        Route::get('home_edit/{id}', [CategoryController::class, 'home_edit'])->name('home_edit');
        Route::put('home_update/{id}', [CategoryController::class, 'home_update'])->name('home_update');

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
        Route::patch('system_settings/update/{id}', [SystemSettingController::class, 'update'])->name('system_settings.update');

        Route::resource('productcolor', ProductColorController::class);
        Route::get('productcolor-status/{id}', [ProductColorController::class, 'status'])->name('productcolor.status');
        Route::resource('productsize', ProductSizeController::class);
        Route::get('productsize-status/{id}', [ProductSizeController::class, 'status'])->name('productsize.status');
    });



    // People
    Route::group(['prefix' => 'people'], function () {

        Route::resource('roles', RoleController::class); /// for role 
        Route::resource('users', UserController::class); /// for  user

        Route::resource('suppliers', SupplierController::class);
        Route::resource('supplier-payment', SupplierPaymentController::class);
        Route::get('supplier/all-details/{id}', [SupplierController::class, 'getAllDetails'])->name('supplier.details');

        Route::resource('customers', CustomerController::class);
        Route::resource('customers-payment', CustomerPaymentController::class);
        Route::get('customer/all-details/{id}', [CustomerController::class, 'getAllDetails'])->name('customer.details');
        Route::get('get-district', [CustomerController::class, 'getDistrict'])->name('people.getDistrict');
        Route::get('get-area', [CustomerController::class, 'getArea'])->name('people.getArea');
    });



    Route::resource('delivery', ProductDeliveryController::class);
    Route::get('delivery-order', [ProductDeliveryController::class, 'search_delivery'])->name('delivery.order');
    Route::get('delivery-details', [ProductDeliveryController::class, 'details'])->name('delivery.details');
    Route::post('status/{id}', [ProductDeliveryController::class, 'status'])->name('delivery.status');


    Route::resource('delivery_man', DeliveryManController::class);
    Route::get('profile', [DeliveryManController::class, 'profile'])->name('delivery-man.profile');
    Route::post('deliveryman/{id}', [DeliveryManController::class, 'deliverymanStatus'])->name('deliveryman.status');

    //Quotations
    Route::resource('quotations', QuotationController::class);
    // return view('admin.pages.quotation.quotes');

    // Returns
    Route::resource('returns', ReturnController::class);
    Route::get('return-order', [ReturnController::class, 'search_order_for_return'])
    ->name('product.return_order');

    Route::get('return-product', [ReturnController::class, 'return_product'])
    ->name('product.return');
    
    Route::post('store-return-product', [ReturnController::class, 'store_return_product'])
    ->name('product.return.store');

    Route::get('return-products-modal/{id}', [ReturnController::class, 'return_products_modal'])
    ->name('return.modal');

    Route::get('return-order-details', [ReturnController::class, 'return_order_details'])
    ->name('product.return_order_details');

    Route::get('return-total-amount', [ReturnController::class, 'returnTotalAmount'])
    ->name('product.total_return');

    Route::get('return-total-amount-update', [ReturnController::class, 'return_order_details_updated'])
    ->name('product.total_return_update');

    Route::get('return-total-amount-delete', [ReturnController::class, 'return_order_details_deleted'])
    ->name('product.total_return_delete');

    Route::get('get-return-order-item', [ReturnController::class, 'search_order_item_details'])
    ->name('search_order_item_details');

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
