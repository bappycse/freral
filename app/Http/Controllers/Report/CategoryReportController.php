<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class CategoryReportController extends Controller
{
    public function getCategoryReport()
    {
        $categories = Category::orderby('name', 'ASC')->get();
        $warehouse = Warehouse::orderby('name', 'ASC')->get();

        // $data['brand_report'] = Category::with(['product_order_item' => function ($q) {
        //     $q->groupBy('brand_id')
        //         ->selectRaw('brand_id,quantity,total_amount, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold');
        // }, 'product_purchase_item' => function ($q) {
        //     $q->groupBy('brand_id')
        //         ->selectRaw('brand_id,quantity,total_cost, sum(total_cost) as total_purchased_amount, sum(quantity) as total_purchased');
        // }])
        //     ->get(['id', 'name']);
        return view('admin.pages.reports.category.category-report', compact('categories', 'warehouse'));
    }
}
