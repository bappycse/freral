<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class CategoryReportController extends Controller
{
    public function getCategoryReport()
    {
        $categories = Category::orderby('name', 'ASC')->get();
        $warehouse = Warehouse::orderby('name', 'ASC')->get();

       return $da = Category::with(['products'=>function ($q){
        $q->get(['id','id']);
       }])->orderby('name', 'ASC')->get(['id','name']);

        $category_ids = $categories->pluck('id')->toArray();
        return $data['category_report'] = Product::with(['categories'=>function($q) use($category_ids){
            $q->whereIn('category_id',$category_ids);
        }])->pluck('id')->toArray();

        // with(['product_order_item' => function ($q) {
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
