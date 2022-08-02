<?php

namespace App\Http\Controllers\Report;

use App\Exports\BrandReportExport;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\ProductOrderItem;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class BrandReportController extends Controller
{
    public function getBrandReport(Request $request)
    {
        $brand = Brand::orderby('brand_name', 'ASC')->get();
        $warehouse = Warehouse::orderby('name', 'ASC')->get();

        $data['brand_report'] = Brand::with(['product_order_item' => function ($q) {
            $q->groupBy('brand_id')
                ->selectRaw('brand_id,quantity,total_amount, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold');
        }, 'product_purchase_item' => function ($q) {
            $q->groupBy('brand_id')
                ->selectRaw('brand_id,quantity,total_cost, sum(total_cost) as total_purchased_amount, sum(quantity) as total_purchased');
        }])
            ->get(['id', 'brand_name']);

        return view('admin.pages.reports.brand.brand-report', compact('data', 'brand', 'warehouse'));
    }
    public function getBrandReportByFilter(Request $request)
    {
        // return $request->all();
        $brand = Brand::orderby('brand_name', 'ASC')->get();
        $warehouse = Warehouse::orderby('name', 'ASC')->get();

        $data['brand_report'] = Brand::with(['product_order_item' => function ($q) use ($request) {
            $q->groupBy('brand_id')
                ->selectRaw('brand_id,quantity,total_amount, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold')
                ->WithBrandFilters(
                    $request->start_date,
                    $request->end_date,
                    $request->warehouse_id,
                    $request->brand_id,
                );
        }, 'product_purchase_item' => function ($q) use ($request) {
            $q->groupBy('brand_id')
                ->selectRaw('brand_id,quantity,total_cost, sum(total_cost) as total_purchased_amount, sum(quantity) as total_purchased')
                ->WithBrandFilters(
                    $request->start_date,
                    $request->end_date,
                    $request->warehouse_id,
                    $request->brand_id,
                );
        }])
            ->get(['id', 'brand_name']);

        return view('admin.pages.reports.brand.brand-report', compact('data', 'brand', 'warehouse'));
    }

    public function brandExcel()
    {
        $data['brand_report'] = Brand::with(['product_order_item' => function ($q) {
            $q->groupBy('brand_id')
                ->selectRaw('brand_id,quantity,total_amount, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold');
        }, 'product_purchase_item' => function ($q) {
            $q->groupBy('brand_id')
                ->selectRaw('brand_id,quantity,total_cost, sum(total_cost) as total_purchased_amount, sum(quantity) as total_purchased');
        }])
            ->get(['id', 'brand_name']);
            $exl = Excel::download(new BrandReportExport($data), 'Brand-Report.xlsx');
            ob_end_clean();
            return $exl;
    }
    public function brandPdf(Request $request)
    {
        $data['brand_report'] = Brand::with(['product_order_item' => function ($q) use ($request) {
            $q->groupBy('brand_id')
                ->selectRaw('brand_id,quantity,total_amount, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold')
                ->WithBrandFilters(
                    $request->start_date,
                    $request->end_date,
                    $request->warehouse_id,
                    $request->brand_id,
                );
        }, 'product_purchase_item' => function ($q) use ($request) {
            $q->groupBy('brand_id')
                ->selectRaw('brand_id,quantity,total_cost, sum(total_cost) as total_purchased_amount, sum(quantity) as total_purchased')
                ->WithBrandFilters(
                    $request->start_date,
                    $request->end_date,
                    $request->warehouse_id,
                    $request->brand_id,
                );
        }])
            ->get(['id', 'brand_name']);
            view()->share('data', $data);
            $pdf = PDF::loadView('admin.pages.reports.brand.brandReportPdf', $data);
            return $pdf->download('Brand-Report.pdf');
    }
}
