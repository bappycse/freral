<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use App\Exports\InventoryExport;
use App\Exports\LowInventoryExport;
use Maatwebsite\Excel\Facades\Excel;

class InventoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $warehouse = Warehouse::orderBy('name', 'DESC')->get();
        return view('admin.pages.reports.inventory.inventory', compact('warehouse'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
     * @param  \App\Models\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function show(Inventory $inventory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function edit(Inventory $inventory)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Inventory $inventory)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Inventory  $inventory
     * @return \Illuminate\Http\Response
     */
    public function destroy(Inventory $inventory)
    {
        //
    }

    public function inventory_details(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 15;

        $warehouse = $request->warehoue_id;

        if ($warehouse == 'all') {
            $products = ProductPrice::with(['product' => function ($query) {
                $query->with('brand', 'productColor', 'productSize');
            }])->orderBy('product_id', 'ASC')->paginate($per_page);
        } else {
            $products = ProductPrice::where('warehouse_id', $warehouse)
            ->with(['product' => function ($query) {
                $query->with('brand', 'productColor', 'productSize');
            }])->orderBy('product_id', 'ASC')->paginate($per_page);
        }
        return view('admin.pages.reports.inventory.inventory-report', compact('products', 'warehouse'));
    }

    public function export($warehouse)
    {
        if ($warehouse == 'all') {
            $products = ProductPrice::with(['product' => function ($query) {
                $query->with('brand', 'productColor', 'productSize');
            }])->orderBy('product_id', 'ASC')->get();
        } else {
            $products = ProductPrice::where('warehouse_id', $warehouse)
                ->with(['product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                }])->orderBy('product_id', 'ASC')->get();
        }
        return Excel::download(new InventoryExport($products), 'Inventory.xlsx');
    }

    public function pdf($warehouse)
    {
        if ($warehouse == 'all') {
            $products = ProductPrice::with(['product' => function ($query) {
                $query->with('brand', 'productColor', 'productSize');
            }])->orderBy('product_id', 'ASC')->get();
        } else {
            $products = ProductPrice::where('warehouse_id', $warehouse)
                ->with(['product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                }])->orderBy('product_id', 'ASC')->get();
        }
        return Excel::download(new InventoryExport($products), 'Inventory.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }

    public function low_inventory()
    {
        $warehouse = Warehouse::orderBy('name', 'DESC')->get();
        return view('admin.pages.reports.inventory.low-inventory', compact('warehouse'));
    }

    public function low_inventory_details(Request $request)
    {
        $warehouse = $request->warehoue_id;
        if ($warehouse == 'all') {
            $products = ProductPrice::where('quantity', '<=', 2)->with(['product' => function ($query) {
                $query->with('brand', 'productColor', 'productSize');
            }])->orderBy('product_id', 'ASC')->get();
        } else {
            $products = ProductPrice::where('warehouse_id', $warehouse)->where('quantity', '<=', 2)
                ->with(['product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                }])->orderBy('product_id', 'ASC')->get();
        }
        return view('admin.pages.reports.inventory.low-inventory-report', compact('products', 'warehouse'));
    }
    public function excel($warehouse)
    {
        if ($warehouse == 'all') {
            $products = ProductPrice::where('quantity', '<=', 2)->with(['product' => function ($query) {
                $query->with('brand', 'productColor', 'productSize');
            }])->orderBy('product_id', 'ASC')->get();
        } else {
            $products = ProductPrice::where('warehouse_id', $warehouse)->where('quantity', '<=', 2)
                ->with(['product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                }])->orderBy('product_id', 'ASC')->get();
        }
        return Excel::download(new LowInventoryExport($products), 'Low Inventory.xlsx');
    }

    public function low_pdf($warehouse)
    {
        if ($warehouse == 'all') {
            $products = ProductPrice::where('quantity', '<=', 2)->with(['product' => function ($query) {
                $query->with('brand', 'productColor', 'productSize');
            }])->orderBy('product_id', 'ASC')->get();
        } else {
            $products = ProductPrice::where('warehouse_id', $warehouse)->where('quantity', '<=', 2)
                ->with(['product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                }])->orderBy('product_id', 'ASC')->get();
        }
        return Excel::download(new LowInventoryExport($products), 'Low Inventory.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }
}
