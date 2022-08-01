<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\ProductOrderItem;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class BrandReportController extends Controller
{
    public function getBrandReport(Request $request)
    {
        $brand = Brand::orderby('brand_name', 'ASC')->get();
        $warehouse = Warehouse::orderby('name', 'ASC')->get();
        $data['brand_report'] = ProductOrderItem::groupBy('brand_id')
        ->selectRaw('total_amount,brand_id, sum(total_amount) as total_sold_amount, count(brand_id) as total_sales')
        ->with('brand')
        ->get();
        return view('admin.pages.reports.brand.brand-report', compact('data','brand','warehouse'));
    }
}
