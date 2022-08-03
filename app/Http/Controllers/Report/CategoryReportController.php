<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class CategoryReportController extends Controller
{
    public function getSupplierReport()
    {
        $brand = Brand::orderby('brand_name', 'ASC')->get();
        $warehouse = Warehouse::orderby('name', 'ASC')->get();
    //   return  $data['category_report'] = Category::with(['products' => function ($query){
    //         $query->with('purchase_item','order_item')->groupBy('product_id')
    //         ->selectRaw('total_amount, sum(total_amount) as grand_total_amount');
    //     }])
    //         ->get();
        return view('admin.pages.reports.category.category-report',compact('brand','warehouse'));
    }
}
