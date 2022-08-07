<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class PurchaseReportController extends Controller
{
    public function getPurchaseReport(Request $request)
    {
        $warehouse = Warehouse::orderBy('name', 'ASC')->get();
        $data = Purchase::with('purchase_items', 'warehouse', 'supplier', 'user')
            ->withPurchaseFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->status
            )
            ->get();
        $request->session()->put('purchase_data',  $data);

        return view('admin.pages.reports.purchase.purchase-report', compact('data', 'warehouse'));
    }
    public function getPurchaseReportByItem()
    {
        return view('admin.pages.reports.purchase.purchase-report-by-item');
    }
    public function getPurchaseReportByProduct()
    {
        return view('admin.pages.reports.purchase.purchase-report-by-product');
    }
}
