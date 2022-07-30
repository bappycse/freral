<?php

namespace App\Http\Controllers\Report;

use App\Exports\SalesExport;
use App\Exports\SalesItemExport;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;

class SalesReportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $warehouse = Warehouse::orderBy('name', 'ASC')->get();
        return view('admin.pages.reports.sales.create', compact('warehouse'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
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

        $exl = Excel::download(new SalesExport($data), 'Sale Report.csv');
        ob_end_clean();
        return $exl;
    }

    public function pdf(Request $request)
    {
        $data = $request->session()->get('sale_data');
        return Excel::download(new SalesExport($data), 'Sale Report.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }

    public function getProductReport()
    {
        return view('admin.pages.reports.sales.search-by-product');
    }

    public function getReportByProduct(Request $request)
    {
        if ($request->ajax()) {
            $data = ProductOrderItem::with(['order', 'product' => function ($q) {
                $q->with('brand', 'productPrices', 'productColor');
            }])->where('product_id', $request->product_id)->get();

            $view = view('admin.pages.reports.sales.report-by-product', compact('data'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function getItem()
    {
        $warehouses = Warehouse::orderBy('id', 'ASC')->get();
        return view('admin.pages.reports.sales.item-create', compact('warehouses'));
    }

    public function getItemReport(Request $request)
    {
        $warehouse = $request->warehouse_id;
        $data = ProductOrderItem::with(['order', 'warehouse','product'=>function($q){
            $q->with('brand','productColor','productSize');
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
        return Excel::download(new SalesItemExport($data), 'SalesItem Report.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }
}
