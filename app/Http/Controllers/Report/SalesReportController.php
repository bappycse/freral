<?php

namespace App\Http\Controllers\Report;

use App\Exports\AllItemExport;
use App\Exports\AllProductReportExport;
use App\Exports\AllSalesReportExport;
use App\Exports\SalesExport;
use App\Exports\SalesItemExport;
use App\Exports\SalesReportProductExport;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class SalesReportController extends Controller
{
    public function index()
    {
        //
    }
    public function create()
    {
        $warehouse = Warehouse::orderBy('name', 'ASC')->get();
        $data = ProductOrder::with('order_items', 'warehouse', 'customer', 'user')
            ->get();
        return view('admin.pages.reports.sales.create', compact('warehouse', 'data'));
    }
    public function salesPdf(Request $request)
    {
        $data = ProductOrder::with('order_items', 'warehouse', 'customer', 'user')
            ->get();
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.sales.salesPdf', $data);
        return $pdf->download('All Sale Report.pdf');
        // return Excel::download(new SalesExport($data), 'Sale Report.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }
    public function salesExcel(Request $request)
    {
        $data = ProductOrder::with('order_items', 'warehouse', 'customer', 'user')
            ->get();

        $exl = Excel::download(new AllSalesReportExport($data), 'All Sale Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }
    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }

    public function getSalesReport(Request $request)
    {
        $warehouse = $request->warehouse_id;
        $data = ProductOrder::with('order_items', 'warehouse', 'customer', 'user')
            ->withFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->order_status
            )
            ->get();
        $request->session()->put('sale_data',  $data);

        return view('admin.pages.reports.sales.report-by-date', compact('data', 'warehouse'));
    }

    public function excel(Request $request)
    {
        $data = $request->session()->get('sale_data');

        $exl = Excel::download(new SalesExport($data), 'Sale Report.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function pdf(Request $request)
    {
        $data = $request->session()->get('sale_data');
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.sales.pdf', $data);
        return $pdf->download('Sale Report.pdf');
        // return Excel::download(new SalesExport($data), 'Sale Report.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }

    public function getProductReport()
    {
        $data = ProductOrderItem::with(['order', 'product' => function ($q) {
            $q->with('brand', 'productPrices', 'productColor');
        }])->get();
        return view('admin.pages.reports.sales.search-by-product', compact('data'));
    }
    public function getReportAllProductPdf()
    {
        $data = ProductOrderItem::with(['order', 'product' => function ($q) {
            $q->with('brand', 'productPrices', 'productColor');
        }])->get();
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.sales.getReportAllProductPdf', $data);
        return $pdf->download('Sales Report All Product.pdf');
    }
    public function getReportAllProductExcel(Request $request)
    {
        $data = ProductOrderItem::with(['order', 'product' => function ($q) {
            $q->with('brand', 'productPrices', 'productColor');
        }])->get();

        $exl = Excel::download(new AllProductReportExport($data), 'Sale All Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function getReportByProduct(Request $request)
    {
        if ($request->ajax()) {
            $product_id = $request->product_id;
            $data = ProductOrderItem::with(['order', 'product' => function ($q) {
                $q->with('brand', 'productPrices', 'productColor');
            }])->where('product_id', $request->product_id)->get();

            $view = view('admin.pages.reports.sales.report-by-product', compact('data', 'product_id'))->render();
            return response()->json(['html' => $view]);
        }
    }
    public function getReportByProductPdf(Request $request, $id)
    {
        $data = ProductOrderItem::with(['order', 'product' => function ($q) {
            $q->with('brand', 'productPrices', 'productColor');
        }])->where('product_id', $id)->get();
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.sales.getReportByProductPdf', $data);
        return $pdf->download('Sales Report By Product.pdf');
    }

    public function getReportByProductExcel(Request $request, $id)
    {
        $data = ProductOrderItem::with(['order', 'product' => function ($q) {
            $q->with('brand', 'productPrices', 'productColor');
        }])->where('product_id', $id)->get();

        $exl = Excel::download(new SalesReportProductExport($data), 'Sales Report By Product.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function getItem()
    {
        $warehouses = Warehouse::orderBy('id', 'ASC')->get();
        $data = ProductOrderItem::with(['order', 'warehouse', 'product' => function ($q) {
            $q->with('brand', 'productColor', 'productSize');
        }]) ->get();
        return view('admin.pages.reports.sales.item-create', compact('warehouses','data'));
    }

    public function getItemReport(Request $request)
    {
        $warehouse = $request->warehouse_id;
        $data = ProductOrderItem::with(['order', 'warehouse', 'product' => function ($q) {
            $q->with('brand', 'productColor', 'productSize');
        }])
            ->withFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->order_status,
            )
            ->get();
        $request->session()->put('sales_item_data',  $data);
        return view('admin.pages.reports.sales.report-by-item', compact('data', 'warehouse'));
    }

    public function itemExcel(Request $request)
    {
        $data = $request->session()->get('sales_item_data');

        $exl = Excel::download(new SalesItemExport($data), 'Sales-Item Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    
    public function itemPdf(Request $request)
    {
        $data = $request->session()->get('sales_item_data');
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.sales.item-pdf', $data);
        return $pdf->download('Sales Item Report.pdf');
    }

    public function allItemExcel(Request $request)
    {
        $data = ProductOrderItem::with(['order', 'warehouse', 'product' => function ($q) {
            $q->with('brand', 'productColor', 'productSize');
        }]) ->get();

        $exl = Excel::download(new AllItemExport($data), 'Sales All Item Report.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function allItemPdf()
    {
        $data = ProductOrderItem::with(['order', 'warehouse', 'product' => function ($q) {
            $q->with('brand', 'productColor', 'productSize');
        }]) ->get();
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.sales.all-item-pdf', $data);
        return $pdf->download('Sales All Item Report.pdf');
    }
}
