<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class ProductReportController extends Controller
{
    public function getProductReport(Request $request)
    {
        $categories = Category::orderby('name', 'ASC')->get();
        $warehouse = Warehouse::orderby('name', 'ASC')->get();
        $brand = Brand::orderby('brand_name', 'ASC')->get();
        if ($request->category_id) {
            $data['product_report'] = Product::with(['categories' => function ($query) use ($request) {
                $query->where('catgory_id', $request->category_id);
            }, 'prs_item' => function ($query) {
                $query->groupBy('product_id')
                    ->selectRaw('total_cost,product_id,quantity, sum(total_cost) as total_purchase_amount, sum(quantity) as total_purchase');
            }, 'ord_item' => function ($query) {
                $query->groupBy('product_id')
                    ->selectRaw('total_amount,product_id,quantity, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold');
            }, 'productPrice' => function ($query) {
                $query->groupBy('product_id')
                    ->selectRaw('price,product_id,quantity, sum(price) as total_prooduct_price, sum(quantity) as total_product_quantity');
            }])->get(['id', 'sku', 'name']);
        } else {
            $data['product_report'] = Product::with(['prs_item' => function ($query) {
                $query->groupBy('product_id')
                    ->selectRaw('total_cost,product_id,quantity, sum(total_cost) as total_purchase_amount, sum(quantity) as total_purchase');
            }, 'ord_item' => function ($query) {
                $query->groupBy('product_id')
                    ->selectRaw('total_amount,product_id,quantity, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold');
            }, 'productPrice' => function ($query) {
                $query->groupBy('product_id')
                    ->selectRaw('price,product_id,quantity, sum(price) as total_prooduct_price, sum(quantity) as total_product_quantity');
            }])->get(['id', 'sku', 'name']);
        }


        $request->session()->put('brand_report',  $data['product_report']);
        return view('admin.pages.reports.product.product-report', compact('data', 'categories', 'warehouse', 'brand'));
    }
    public function getProductReportFilter(Request $request)
    {
        return $request->all();
        $data['product_report'] = Product::with(['prs_item' => function ($query) {
            $query->groupBy('product_id')
                ->selectRaw('total_cost,product_id,quantity, sum(total_cost) as total_purchase_amount, sum(quantity) as total_purchase');
        }, 'ord_item' => function ($query) {
            $query->groupBy('product_id')
                ->selectRaw('total_amount,product_id,quantity, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold');
        }, 'productPrice' => function ($query) {
            $query->groupBy('product_id')
                ->selectRaw('price,product_id,quantity, sum(price) as total_prooduct_price, sum(quantity) as total_product_quantity');
        }])->get(['id', 'sku', 'name']);
        $request->session()->put('brand_report',  $data['product_report']);
        return view('admin.pages.reports.product.product-report', compact('data', 'categories', 'warehouse', 'brand'));
    }
}
