<?php

namespace App\Http\Controllers\Report;

use App\Exports\AllInventoryReportExport;
use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use App\Exports\InventoryExport;
use App\Exports\LowInventoryExport;
use App\Exports\LowInventoryReportExport;
use App\Models\Brand;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:inventory-summary', ['only' => ['index']]);
        $this->middleware('permission:low-inventory', ['only' => ['low_inventory']]);
    }
    public function index(Request $request)
    {
        $per_page = $request->par_page ?? 100;
        $warehouse = Warehouse::all();
        $brands = Brand::select('id', 'brand_name')->get();
        // return $brands;
        $products = DB::table('products')
            ->select([
                'products.id',
                'products.name',
                'products.sku',
                'products.cost_price',
                'product_prices.price',
                'product_prices.price_2',
                'product_prices.quantity',
                'warehouses.name as warehouse_name',
                'brands.brand_name',
                'product_colors.name as color_name',
                'product_sizes.name as size_name',
                'products.wholesale_price',
            ])
            ->join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->join('warehouses', 'warehouses.id', '=', 'product_prices.warehouse_id')
            ->join('brands', 'brands.id', '=', 'products.brand_id')
            ->leftJoin('product_colors', 'product_colors.id', '=', 'products.product_color_id')
            ->leftJoin('product_sizes', 'product_sizes.id', '=', 'products.product_size_id');


        if ($request->warehoue_id) {
            $products->where('product_prices.warehouse_id', $request->warehoue_id);
        }

        if ($request->brand_id) {
            $products->where('products.brand_id', $request->brand_id);
        }


        $products = $products->where('products.publish', 1)->where('product_prices.quantity', '>', '0')->paginate($per_page)->withQueryString();

        $all_products = DB::table('products')
            ->select('products.name', 'products.sku', 'products.cost_price', 'product_prices.price', 'product_prices.price_2', 'product_prices.quantity', 'warehouses.name as warehouse_name', 'brands.brand_name', )
            ->join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->join('warehouses', 'warehouses.id', '=', 'product_prices.warehouse_id')
            ->join('brands', 'brands.id', '=', 'products.brand_id');

        if ($request->warehoue_id) {
            $all_products->where('product_prices.warehouse_id', $request->warehoue_id);
        }

        if ($request->brand_id) {
            $all_products->where('products.brand_id', $request->brand_id);
        }

        $all_products = $all_products->where('products.publish', 1)
            ->where('product_prices.quantity', '>', 0)
            ->get();

        $products_search = [];
        $products_search['warehoue_id'] = $request->warehoue_id ?? '';
        $products_search['brand_id'] = $request->brand_id ?? '';

        $request->session()->put('products_search', $products_search);
        // return $products;

        return view('admin.pages.reports.inventory.inventory', compact('warehouse', 'products', 'brands', 'all_products'));
    }



    public function allInventoryExcel(Request $request)
    {
        $products_search = $request->session()->get('products_search');

        $products = DB::table('products')
            ->select('products.name', 'products.sku', 'products.cost_price', 'product_prices.price', 'product_prices.price_2', 'product_prices.quantity', 'warehouses.name as warehouse_name', 'brands.brand_name', 'product_colors.name as color_name', 'product_sizes.name as size_name')
            ->join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->join('warehouses', 'warehouses.id', '=', 'product_prices.warehouse_id')
            ->join('brands', 'brands.id', '=', 'products.brand_id')
            ->leftJoin('product_colors', 'product_colors.id', '=', 'products.product_color_id')
            ->leftJoin('product_sizes', 'product_sizes.id', '=', 'products.product_size_id');

        if ($products_search['warehoue_id']) {
            $products_search['warehoue_id'];
            $products->where('product_prices.warehouse_id', $products_search['warehoue_id']);
        }

        if ($products_search['brand_id']) {
            $products->where('products.brand_id', $products_search['brand_id']);
        }


        $data = $products->where('products.publish', 1)->where('product_prices.quantity', '>', '0')->get();

        $exl = Excel::download(new AllInventoryReportExport($data), 'All Inventory Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function allInventoryPdf(Request $request)
    {
        $products_search = $request->session()->get('products_search');

        $products = DB::table('products')
            ->select('products.name', 'products.sku', 'products.cost_price', 'product_prices.price', 'product_prices.price_2', 'product_prices.quantity', 'warehouses.name as warehouse_name', 'brands.brand_name', 'product_colors.name as color_name', 'product_sizes.name as size_name')
            ->join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->join('warehouses', 'warehouses.id', '=', 'product_prices.warehouse_id')
            ->join('brands', 'brands.id', '=', 'products.brand_id')
            ->leftJoin('product_colors', 'product_colors.id', '=', 'products.product_color_id')
            ->leftJoin('product_sizes', 'product_sizes.id', '=', 'products.product_size_id');


        if ($products_search['warehoue_id']) {
            $products->where('product_prices.warehouse_id', $products_search['warehoue_id']);
        }

        if ($products_search['brand_id']) {
            $products->where('products.brand_id', $products_search['brand_id']);
        }


        $data = $products->where('products.publish', 1)->where('product_prices.quantity', '>', '0')->get();

        view()->share('data', $data);
        $data = $data->toArray();
        $pdf = PDF::loadView('admin.pages.reports.inventory.allInventoryPdf', $data);

        return $pdf->download('All Inventory Report.pdf');
    }
    public function inventory_details(Request $request)
    {
        $warehouseId = $request->warehoue_id;

        if ($warehouseId != 'all') {
            $warehouse = Warehouse::find($warehouseId);
        } else {
            $warehouse = 'All';
        }

        if ($warehouseId == 'all') {
            $products = ProductPrice::with([
                'product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                },
                'warehouse'
            ])->orderBy('product_id', 'ASC')->get();
        } else {
            $products = ProductPrice::where('warehouse_id', $warehouseId)
                ->with([
                    'product' => function ($query) {
                        $query->with('brand', 'productColor', 'productSize');
                    },
                    'warehouse'
                ])->orderBy('product_id', 'ASC')->get();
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
            $data['products'] = ProductPrice::with([
                'product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                },
                'warehouse'
            ])->orderBy('product_id', 'ASC')->get();
        } else {
            $data['products'] = ProductPrice::where('warehouse_id', $warehouse)
                ->with([
                    'product' => function ($query) {
                        $query->with('brand', 'productColor', 'productSize');
                    },
                    'warehouse'
                ])->orderBy('product_id', 'ASC')->get();
        }
        $exl = Excel::download(new InventoryExport($data), 'Inventory.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function pdf($warehouse)
    {
        if ($warehouse != 'all') {
            $data['warehouse'] = Warehouse::find($warehouse);
        } else {
            $data['warehouse'] = 'All';
        }

        if ($warehouse == 'all') {
            $data['products'] = ProductPrice::with([
                'product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                },
                'warehouse'
            ])->orderBy('product_id', 'ASC')->get();
        } else {
            $data['products'] = ProductPrice::where('warehouse_id', $warehouse)
                ->with([
                    'product' => function ($query) {
                        $query->with('brand', 'productColor', 'productSize');
                    },
                    'warehouse'
                ])->orderBy('product_id', 'ASC')->get();
        }
        // return Excel::download(new InventoryExport($data), 'Inventory.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.inventory.pdf', $data);

        return $pdf->download('Inventory.pdf');
    }

    public function low_inventory(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 100;
        $keyword = $request->keyword;
        $warehouse = Warehouse::orderBy('name', 'DESC')->get();
        $brands = Brand::get();
        $products = DB::table('products')
            ->select('products.id', 'products.name', 'products.sku', 'products.cost_price', 'product_prices.price', 'product_prices.price_2', 'product_prices.quantity', 'warehouses.name as warehouse_name', 'brands.brand_name', 'product_colors.name as color_name', 'product_sizes.name as size_name')
            ->join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->join('warehouses', 'warehouses.id', '=', 'product_prices.warehouse_id')
            ->join('brands', 'brands.id', '=', 'products.brand_id')
            ->leftJoin('product_colors', 'product_colors.id', '=', 'products.product_color_id')
            ->leftJoin('product_sizes', 'product_sizes.id', '=', 'products.product_size_id');

        if ($request->warehoue_id) {
            $products->where('product_prices.warehouse_id', $request->warehoue_id);
        }

        if ($request->brand_id) {
            $products->where('products.brand_id', $request->brand_id);
        }
        $products = $products->where('products.publish', 1)
            ->where('product_prices.quantity', '<', '5')
            ->paginate($per_page)
            ->withQueryString();

        $low_inventory_search = [];
        $low_inventory_search['warehoue_id'] = $request->warehoue_id ?? '';
        $low_inventory_search['brand_id'] = $request->brand_id ?? '';

        $request->session()->put('low_inventory_search', $low_inventory_search);
        return view('admin.pages.reports.inventory.low-inventory', compact('warehouse', 'products', 'brands'));
    }
    public function lowInventoryExcel(Request $request)
    {
        $products_search = $request->session()->get('low_inventory_search');

        $products = DB::table('products')
            ->select('products.name', 'products.sku', 'products.cost_price', 'product_prices.price', 'product_prices.price_2', 'product_prices.quantity', 'warehouses.name as warehouse_name', 'brands.brand_name', 'product_colors.name as color_name', 'product_sizes.name as size_name')
            ->join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->join('warehouses', 'warehouses.id', '=', 'product_prices.warehouse_id')
            ->join('brands', 'brands.id', '=', 'products.brand_id')
            ->leftJoin('product_colors', 'product_colors.id', '=', 'products.product_color_id')
            ->leftJoin('product_sizes', 'product_sizes.id', '=', 'products.product_size_id');
        if ($products_search['warehoue_id']) {
            $products->where('product_prices.warehouse_id', $products_search['warehoue_id']);
        }

        if ($products_search['brand_id']) {
            $products->where('products.brand_id', $products_search['brand_id']);
        }
        $data = $products->where('products.publish', 1)
            ->where('product_prices.quantity', '<', '5')
            ->get();
        $exl = Excel::download(new LowInventoryReportExport($data), 'Low Inventory Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function lowInventoryPdf(Request $request)
    {
        $products_search = $request->session()->get('low_inventory_search');

        $products = DB::table('products')
            ->select('products.name', 'products.sku', 'products.cost_price', 'product_prices.price', 'product_prices.price_2', 'product_prices.quantity', 'warehouses.name as warehouse_name', 'brands.brand_name', 'product_colors.name as color_name', 'product_sizes.name as size_name')
            ->join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->join('warehouses', 'warehouses.id', '=', 'product_prices.warehouse_id')
            ->join('brands', 'brands.id', '=', 'products.brand_id')
            ->leftJoin('product_colors', 'product_colors.id', '=', 'products.product_color_id')
            ->leftJoin('product_sizes', 'product_sizes.id', '=', 'products.product_size_id');
        if ($products_search['warehoue_id']) {
            $products->where('product_prices.warehouse_id', $products_search['warehoue_id']);
        }

        if ($products_search['brand_id']) {
            $products->where('products.brand_id', $products_search['brand_id']);
        }
        $data = $products->where('products.publish', 1)
            ->where('product_prices.quantity', '<', '5')
            ->get();
        view()->share('data', $data);
        $data = $data->toArray();

        $pdf = PDF::loadView('admin.pages.reports.inventory.lowInventoryPdf', $data);

        return $pdf->download('Low Inventory Report.pdf');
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
            $products = ProductPrice::where('quantity', '<=', 5)->with([
                'product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                },
                'warehouse'
            ])->orderBy('product_id', 'ASC')->get();
        } else {
            $products = ProductPrice::where('warehouse_id', $warehouseId)->where('quantity', '<=', 5)
                ->with([
                    'product' => function ($query) {
                        $query->with('brand', 'productColor', 'productSize');
                    },
                    'warehouse'
                ])->orderBy('product_id', 'ASC')->get();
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
            $data['products'] = ProductPrice::where('quantity', '<=', 2)->with([
                'product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                },
                'warehouse'
            ])->orderBy('product_id', 'ASC')->get();
        } else {
            $data['products'] = ProductPrice::where('warehouse_id', $warehouse)->where('quantity', '<=', 2)
                ->with([
                    'product' => function ($query) {
                        $query->with('brand', 'productColor', 'productSize');
                    },
                    'warehouse'
                ])->orderBy('product_id', 'ASC')->get();
        }
        $exl = Excel::download(new LowInventoryExport($data), 'Low-Inventory.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function low_pdf($warehouse)
    {
        if ($warehouse != 'all') {
            $data['warehouse'] = Warehouse::find($warehouse);
        } else {
            $data['warehouse'] = 'All';
        }

        if ($warehouse == 'all') {
            $data['products'] = ProductPrice::where('quantity', '<=', 5)->with([
                'product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                },
                'warehouse'
            ])->orderBy('product_id', 'ASC')->get();
        } else {
            $data['products'] = ProductPrice::where('warehouse_id', $warehouse)->where('quantity', '<=', 5)
                ->with([
                    'product' => function ($query) {
                        $query->with('brand', 'productColor', 'productSize');
                    },
                    'warehouse'
                ])->orderBy('product_id', 'ASC')->get();
        }
        // return Excel::download(new LowInventoryExport($data), 'Low-Inventory.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.inventory.low-pdf', $data);

        return $pdf->download('Low-Inventory.pdf');
    }
}
