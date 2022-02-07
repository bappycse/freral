<?php

use App\Http\Controllers\Report\BalanceReportController;
use App\Http\Controllers\Report\SalesReportController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Report\InventoryController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin/report', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::get('/income', [BalanceReportController::class, 'incomeReport'])->name('report.income');
    Route::get('/get_income', [BalanceReportController::class, 'getIncomeReport'])->name('report.get_income');
    Route::get('/income_excel', [BalanceReportController::class, 'excel_income'])->name('report.income.excel');
    Route::get('/income_pdf', [BalanceReportController::class, 'pdf_income'])->name('report.income.pdf');
    
    Route::get('/expense', [BalanceReportController::class, 'expenseReport'])->name('report.expense');
    Route::get('/get_expense', [BalanceReportController::class, 'getExpenseReport'])->name('report.get_expense');
    Route::get('/expense_excel', [BalanceReportController::class, 'excel_expense'])->name('report.expense.excel');
    Route::get('/expense_pdf', [BalanceReportController::class, 'pdf_expense'])->name('report.expense.pdf');

    // Inventory Report
    Route::resource('inventory', InventoryController::class);
    Route::get('/export/{warehouse}', [InventoryController::class, 'export'])->name('report.inventory.export');
    Route::get('/pdf/{warehouse}', [InventoryController::class, 'pdf'])->name('report.inventory.pdf');
    Route::post('/inventory_details', [InventoryController::class, 'inventory_details'])->name('report.inventory.details');
    // Low Inventory Report
    Route::get('/low_inventory', [InventoryController::class, 'low_inventory'])->name('report.low.inventory');
    Route::post('/low_inventory_details', [InventoryController::class, 'low_inventory_details'])->name('report.low.details');
    Route::get('/excel/{warehouse}', [InventoryController::class, 'excel'])->name('report.low.excel');
    Route::get('/low_pdf/{warehouse}', [InventoryController::class, 'low_pdf'])->name('report.low.pdf');
<<<<<<< HEAD
    // Sale Report
    Route::resource('sales-report', SalesReportController::class);
    Route::post('/get_sales', [SalesReportController::class, 'getSalesReport'])->name('report.get_sales');
    Route::get('/excel', [SalesReportController::class, 'excel'])->name('report.excel');
    Route::get('/pdf', [SalesReportController::class, 'pdf'])->name('report.pdf');
    Route::get('/report_product', [SalesReportController::class, 'getProductReport'])->name('report.report_product');
    Route::post('/report_by_product', [SalesReportController::class, 'getReportByProduct'])->name('report.report_by_product');
=======
// Sale Report
Route::resource('sales-report', SalesReportController::class);
Route::post('/get_sales', [SalesReportController::class, 'getSalesReport'])->name('report.get_sales');
Route::get('/excel', [SalesReportController::class, 'excel'])->name('report.excel');
Route::get('/pdf', [SalesReportController::class, 'pdf'])->name('report.pdf');
Route::get('/report_product', [SalesReportController::class, 'getProductReport'])->name('report.report_product');
Route::post('/report_by_product', [SalesReportController::class, 'getReportByProduct'])->name('report.report_by_product');
Route::get('/item-report', [SalesReportController::class, 'getItem'])->name('report.item_report');
Route::post('/get_item', [SalesReportController::class, 'getItemReport'])->name('report.get_item');
Route::get('/item-excel', [SalesReportController::class, 'itemExcel'])->name('report.item_excel');
Route::get('/item-pdf', [SalesReportController::class, 'itemPdf'])->name('report.item_pdf');
>>>>>>> 1d04d3746f2b0865fc918284e3cefadf4aea90c7

    //     Route::resource('reports', ReportController::class);
    //     Route::get('/report/warehouse_stock', [ReportController::class, 'warehouse_stock'])->name('report.warehouse_stock');
    //     Route::get('/report/best_sellers', [ReportController::class, 'best_sellers'])->name('report.best_sellers');
    //     Route::get('/report/register', [ReportController::class, 'register'])->name('report.register');
    //     Route::get('/report/quantity_alerts', [ReportController::class, 'quantity_alerts'])->name('report.quantity_alerts');
    //     Route::get('/report/products', [ReportController::class, 'products'])->name('report.products');
    //     Route::get('/report/adjustments', [ReportController::class, 'adjustments'])->name('report.adjustments');
    //     Route::get('/report/categories', [ReportController::class, 'categories'])->name('report.categories');
    //     Route::get('/report/brands', [ReportController::class, 'brands'])->name('report.brands');
    //     Route::get('/report/daily_sales', [ReportController::class, 'daily_sales'])->name('report.daily_sales');
    //     Route::get('/report/monthly_sales', [ReportController::class, 'monthly_sales'])->name('report.monthly_sales');
    //     Route::get('/report/sales', [ReportController::class, 'sales'])->name('report.sales');
    //     Route::get('/report/payments', [ReportController::class, 'payments'])->name('report.payments');
    //     Route::get('/report/tax', [ReportController::class, 'tax'])->name('report.tax');
    //     Route::get('/report/profit_loss', [ReportController::class, 'profit_loss'])->name('report.profit_loss');
    //     Route::get('/report/daily_purchases', [ReportController::class, 'daily_purchases'])->name('report.daily_purchases');
    //     Route::get('/report/monthly_purchases', [ReportController::class, 'monthly_purchases'])->name('report.monthly_purchases');
    //     Route::get('/report/purchases', [ReportController::class, 'purchases'])->name('report.purchases');
    //     Route::get('/report/expenses', [ReportController::class, 'expenses'])->name('report.expenses');
    //     Route::get('/report/customers', [ReportController::class, 'customers'])->name('report.customers');
    //     Route::get('/report/suppliers', [ReportController::class, 'suppliers'])->name('report.suppliers');
    //     Route::get('/report/users', [ReportController::class, 'users'])->name('report.users');

});
