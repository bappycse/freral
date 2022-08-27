<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductPrice;
use App\Models\TaxRate;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class posSaleController extends Controller
{

    public function index()
    {
        $warehouses = Warehouse::all();
        $pos_orders =  ProductOrder::orderBy('id', 'DESC')
            ->with(['order_items', 'user', 'customer'])
            ->where('pos', 1)
            ->get();
        return view('admin.pages.pos_sale.index', compact('pos_orders', 'warehouses'));
    }
    public function getDataByWarehouse($warehouse_id)
    {
        $warehouses = Warehouse::all();
        $pos_orders = ProductOrder::orderBy('id', 'DESC')
            ->with(['order_items', 'user', 'customer'])
            ->where('pos', 1)
            ->where('warehouse_id', $warehouse_id)
            ->get();
        return view('admin.pages.pos_sale.index', compact('pos_orders', 'warehouses'));
    }
    public function create()
    {
        $data['taxes'] = TaxRate::where('status', 1)->orderBy('name', 'ASC')->get();
        $data['customers'] = Customer::where('status', 1)->orderBy('name', 'ASC')->get();
        $data['warehouses'] = Warehouse::where('status', 1)->orderBy('name', 'ASC')->get();
        $data['brands'] = Brand::where('status', 1)->latest()->get();
        $data['catgories'] = Category::where('status', 1)->where('parent_id', NULL)->latest()->get();
        $data['sub_catgories'] = Category::where('status', 1)->whereNotNull('parent_id')->latest()->get();

        if (Auth::user()->warehouse_id) {
            $warehouse_id = Auth::user()->warehouse_id;
        } else {
            $warehouse_id = 1;
        }

        $product_ids = ProductPrice::where('warehouse_id', $warehouse_id)->where('quantity', '>', 0)->get('product_id');
        $data['products'] = Product::with('productImage')->whereIn('id', $product_ids)->where('status', 1)->latest()->get();
        return view('admin.pages.pos_sale.create', compact('data'));
    }


    public function store(Request $request)
    {
        //
    }


    public function show(Request $request, $id)
    {
        $result = ProductOrder::with(['order_items' => function ($query) {
            $query->orderBy('id', 'DESC');
        }, 'user', 'area', 'district', 'warehouse', 'customer'])
            ->where('pos', 1)
            ->findOrFail($request->id);


        // $sales_return = ProductReturn::with(['customer', 'user', 'warehouse', 'product_return_item' => function ($q) {
        //     $q->with(['product' => function ($q) {
        //         $q->with('brand');
        //     }]);
        // }])->where('order_id', $request->id)->get();

        $view = view('admin.pages.pos_sale.show', compact('result'))->render();
        return response()->json(['html' => $view]);
    }
    public function printInvoice(Request $request, $id)
    {
        $result = ProductOrder::with(['order_items' => function ($query) {
            $query->orderBy('id', 'DESC');
        }, 'user', 'area', 'district', 'warehouse', 'customer'])
            ->where('pos', 1)
            ->findOrFail($request->id);
            return view('admin.pages.pos_sale.printInvoice', compact('result'));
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

    public function getPosProduct(Request $request)
    {
        if ($request->ajax()) {
            if (Auth::user()->warehouse_id) {
                $warehouse_id = Auth::user()->warehouse_id;
            } else {
                $warehouse_id = 1;
            }
            $product_ids = ProductPrice::where('warehouse_id', $warehouse_id)
                ->where('quantity', '>', 0)
                ->get('product_id');
            if ($request->type == 2) {
                $data = Product::with('productImage')
                    ->where('brand_id', $request->id)
                    ->whereIn('id', $product_ids)
                    ->where('status', 1)
                    ->latest()
                    ->get();
            } else {
                $products_by_category = Category::with(['products' => function ($q) use ($product_ids) {
                    $q->with('productImage')
                        ->whereIn('product_id', $product_ids)
                        ->where('status', 1)
                        ->latest()
                        ->get();
                }])->find($request->id);
                $data = $products_by_category->products;
            }
            // return $data;
            $view = view('admin.pages.pos_sale.pos-sale-product', compact('data'))->render();
            return response()->json(['html' => $view]);
        }
    }
}
