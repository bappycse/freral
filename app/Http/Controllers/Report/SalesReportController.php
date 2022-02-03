<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\Warehouse;
use Illuminate\Http\Request;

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
        $warehouse = Warehouse::orderBy('name','ASC')->get();
        return view('admin.pages.reports.sales.create',compact('warehouse'));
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
        $data = ProductOrder::where('warehouse_id',$request->warehouse_id)
        ->where('order_status',$request->sale_type)
            ->withFilters(
                $request->start_date,
                $request->end_date
            )
            ->get();
        return view('admin.pages.reports.sales.report-by-date', compact('data'));
    }

    public function getProductReport()
    {
        return view('admin.pages.reports.sales.search-by-product');
    }

    public function getReportByProduct(Request $request)
    {
        $product_id = 20;
        return  $product = ProductOrderItem::with('order')->where('product_id', $product_id)->get();
        return view('admin.pages.reports.sales.report-by-product');
    }

    public function getItem()
    {
        $warehouses = Warehouse::orderBy('id', 'ASC')->get();
        return view('admin.pages.reports.sales.item-create', compact('warehouses'));
    }

    public function getItemReport(Request $request)
    {
        return $data = ProductOrder::with('order_items')
            ->withFilters(
                $request->start_date,
                $request->end_date
            )
            ->get();
        return view('admin.pages.reports.sales.report-by-item', compact('data'));
    }
}
