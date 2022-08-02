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

        $data = Category::with(['products' => function ($q) {
            $q->with([
                'prs_item' => function ($q) {
                    $q->groupBy('product_id')
                        ->selectRaw('product_id,quantity,total_cost, sum(total_cost) as total_purchased_amount, sum(quantity) as total_purchased');
                }, 'ord_item' => function ($q) {
                    $q->groupBy('product_id')
                        ->selectRaw('product_id,quantity,total_amount, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold');
                }
            ]);
        }])->orderby('name', 'ASC')->get(['id', 'name']);

        // $result =Category::join('categories', 'products.categories', '=', 'categories.id')
        // ->leftJoin('category', 'product.category', '=', 'category.id');

        return view('admin.pages.reports.category.category-report', compact('categories', 'warehouse', 'data'));
    }

    public function getCategoryReportFilter(Request $request)
    {
        $categories = Category::orderby('name', 'ASC')->get();
        $warehouse = Warehouse::orderby('name', 'ASC')->get();

        if ($request->category_id) {
            $data = Category::with(['products' => function ($q) use ($request) {
                $q->with([
                    'prs_item' => function ($q) use ($request) {
                        $q->groupBy('product_id')
                            ->selectRaw('product_id,quantity,total_cost, sum(total_cost) as total_purchased_amount, sum(quantity) as total_purchased')
                            ->withBrandFilters(
                                $request->start_date,
                                $request->end_date,
                                $request->warehouse_id,
                                $request->brand_id,
                            );
                    }, 'ord_item' => function ($q)  use ($request) {
                        $q->groupBy('product_id')
                            ->selectRaw('product_id,quantity,total_amount, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold')->withBrandFilters(
                                $request->start_date,
                                $request->end_date,
                                $request->warehouse_id,
                                $request->brand_id,
                            );
                    }
                ]);
            }])->orderby('name', 'ASC')
                ->where('id', $request->category_id)
                ->get(['id', 'name']);
        } else {
            $data = Category::with(['products' => function ($q) use ($request) {
                $q->with([
                    'prs_item' => function ($q) use ($request) {
                        $q->groupBy('product_id')
                            ->selectRaw('product_id,quantity,total_cost, sum(total_cost) as total_purchased_amount, sum(quantity) as total_purchased')
                            ->withBrandFilters(
                                $request->start_date,
                                $request->end_date,
                                $request->warehouse_id,
                                $request->brand_id,
                            );
                    }, 'ord_item' => function ($q)  use ($request) {
                        $q->groupBy('product_id')
                            ->selectRaw('product_id,quantity,total_amount, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold')->withBrandFilters(
                                $request->start_date,
                                $request->end_date,
                                $request->warehouse_id,
                                $request->brand_id,
                            );
                    }
                ]);
            }])->orderby('name', 'ASC')
                ->get(['id', 'name']);
        }



        // $result =Category::join('categories', 'products.categories', '=', 'categories.id')
        // ->leftJoin('category', 'product.category', '=', 'category.id');

        return view('admin.pages.reports.category.category-report', compact('categories', 'warehouse', 'data'));
    }
}
