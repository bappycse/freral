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
    public function index()
    {
        $warehouse = Warehouse::all();
        return view('admin.pages.reports.inventory.inventory', compact('warehouse'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(Inventory $inventory)
    {
        //
    }

    public function edit(Inventory $inventory)
    {
        //
    }

    public function update(Request $request, Inventory $inventory)
    {
        //
    }

    public function destroy(Inventory $inventory)
    {
        //
    }

    public function inventory_details(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 15;

        $warehouseId = $request->warehoue_id;

        if ($warehouseId != 'all') {
            $warehouse = Warehouse::find($warehouseId);
        } else {
            $warehouse = 'All';
        }

        if ($warehouseId == 'all') {
            $products = ProductPrice::with(['product' => function ($query) {
                $query->with('brand', 'productColor', 'productSize');
            }, 'warehouse'])->orderBy('product_id', 'ASC')->paginate($per_page);
        } else {
            $products = ProductPrice::where('warehouse_id', $warehouseId)
                ->with(['product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                }, 'warehouse'])->orderBy('product_id', 'ASC')->paginate($per_page);
        }
        return view('admin.pages.reports.inventory.inventory-report', compact('products', 'warehouseId', 'warehouse'));
    }

    public function export($warehouse)
    {
        // return "ok";
        if ($warehouse != 'all') {
            $data['warehouse'] = Warehouse::find($warehouse);
        } else {
            $data['warehouse'] = 'All';
        }

        if ($warehouse == 'all') {
            $data['products'] = ProductPrice::with(['product' => function ($query) {
                $query->with('brand', 'productColor', 'productSize');
            }, 'warehouse'])->orderBy('product_id', 'ASC')->get();
        } else {
            $data['products'] = ProductPrice::where('warehouse_id', $warehouse)
                ->with(['product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                }, 'warehouse'])->orderBy('product_id', 'ASC')->get();
        }
        return Excel::download(new InventoryExport($data), 'Inventory.xlsx');
    }

    public function pdf($warehouse)
    {
        if ($warehouse != 'all') {
            $data['warehouse'] = Warehouse::find($warehouse);
        } else {
            $data['warehouse'] = 'All';
        }

        if ($warehouse == 'all') {
            $data['products'] = ProductPrice::with(['product' => function ($query) {
                $query->with('brand', 'productColor', 'productSize');
            }, 'warehouse'])->orderBy('product_id', 'ASC')->get();
        } else {
            $data['products'] = ProductPrice::where('warehouse_id', $warehouse)
                ->with(['product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                }, 'warehouse'])->orderBy('product_id', 'ASC')->get();
        }
        return Excel::download(new InventoryExport($data), 'Inventory.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }

    public function low_inventory()
    {
        $warehouse = Warehouse::orderBy('name', 'DESC')->get();
        return view('admin.pages.reports.inventory.low-inventory', compact('warehouse'));
    }

    public function low_inventory_details(Request $request)
    {
        $warehouseId = $request->warehoue_id;

        if ($warehouseId != 'all') {
            $warehouse = Warehouse::find($warehouseId);
        } else {
            $warehouse = 'All';
        }

        if ($warehouseId == 'all') {
             $products = ProductPrice::where('quantity', '<=', 5)->with(['product' => function ($query) {
                $query->with('brand', 'productColor', 'productSize');
            }, 'warehouse'])->orderBy('product_id', 'ASC')->get();
        } else {
             $products = ProductPrice::where('warehouse_id', $warehouseId)->where('quantity', '<=', 5)
                ->with(['product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                }, 'warehouse'])->orderBy('product_id', 'ASC')->get();
        }
        return view('admin.pages.reports.inventory.low-inventory-report', compact('products', 'warehouseId', 'warehouse'));
    }
    public function excel($warehouse)
    {
        if ($warehouse != 'all') {
            $data['warehouse'] = Warehouse::find($warehouse);
        } else {
            $data['warehouse'] = 'All';
        }

        if ($warehouse == 'all') {
           $data['products'] = ProductPrice::where('quantity', '<=', 2)->with(['product' => function ($query) {
                $query->with('brand', 'productColor', 'productSize');
            }, 'warehouse'])->orderBy('product_id', 'ASC')->get();
        } else {
           $data['products'] = ProductPrice::where('warehouse_id', $warehouse)->where('quantity', '<=', 2)
                ->with(['product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                }, 'warehouse'])->orderBy('product_id', 'ASC')->get();
        }
        return Excel::download(new LowInventoryExport($data), 'Low-Inventory.xlsx');
    }

    public function low_pdf($warehouse)
    {
        if ($warehouse != 'all') {
            $data['warehouse'] = Warehouse::find($warehouse);
        } else {
            $data['warehouse'] = 'All';
        }

        if ($warehouse == 'all') {
            $data['products'] = ProductPrice::where('quantity', '<=', 5)->with(['product' => function ($query) {
                $query->with('brand', 'productColor', 'productSize');
            }, 'warehouse'])->orderBy('product_id', 'ASC')->get();
        } else {
            $data['products'] = ProductPrice::where('warehouse_id', $warehouse)->where('quantity', '<=', 5)
                ->with(['product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                }, 'warehouse'])->orderBy('product_id', 'ASC')->get();
        }
        return Excel::download(new LowInventoryExport($data), 'Low-Inventory.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }
}
