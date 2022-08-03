<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductReportController extends Controller
{
    public function getProductReport()
    {
        return   $data['product_report'] = Product::with(['prs_item' => function ($query){
            $query->groupBy('product_id')
            ->selectRaw('total_cost,product_id,quantity, sum(total_cost) as total_purchase_amount, sum(quantity) as total_purchase');
        },'ord_item' => function ($query){
            $query->groupBy('product_id')
            ->selectRaw('total_amount,product_id,quantity, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold');
        } ])
            ->get();
        return view('admin.pages.reports.product.product-report');
    }
}
