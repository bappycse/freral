<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\Product;
use App\Models\ProductOrder;
use Illuminate\Support\Str;
use App\Models\ProductReturn;
use App\Models\TaxRate;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ReturnController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:returns-list|returns-create|returns-edit|returns-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:returns-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:returns-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:returns-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $returns = ProductReturn::all();
        return view('admin.pages.returns.index', compact('returns'));
    }


    public function create(Request $request)
    {
        if ($request->session()->has('product')) {
            $product = $request->session()->get('product');
        } else {
            $product = NULL;
        }

        $billers = Auth::user();
        $warehouses = Warehouse::orderBy('name', 'ASC')->get();
        $customers = Customer::orderBy('name', 'ASC')->get();
        $products = Product::orderBy('name', 'ASC')->get();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();
        return view('admin.pages.returns.add', compact('billers', 'warehouses', 'customers', 'products', 'taxes'));
    }


    public function store(Request $request)
    {


        $created_order = ProductReturn::create();
        $created_order->product_return_item()->createMany();
        return redirect()->back()->with('success', 'Product Return Successfully!!!');
    }

    public function show($id)
    {
        $return_details = ProductReturn::with(['product_return_item' => function ($query) {
            $query->with('product');
        }, 'warehouse'])->find($id);
        return view('admin.pages.returns.details', compact('return_details'));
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


    // public function return_order(Request $request)
    // {
    //     $products = [];
    //     $search_result = $request->term;

    //     $products = Product::select("id", "name")
    //         ->where('name', 'LIKE', "%$search_result%")
    //         ->get();

    //     // $products = ProductOrder::select("id", "order_no")
    //     //     ->where('order_no', 'LIKE', "%$search_result%")
    //     //     ->orWhere('id', 'LIKE', "%$search_result%")
    //     //     ->get();
    //     // return ($products);

    //     foreach ($products as $product) {
    //         $results[] = array('value' => $product->name, 'data' => $product->id);
    //     }
    //     return  response()->json($results);
    // }

    public function search_order_for_return(Request $request)
    {
        $product_orders = [];
        $search_result = $request->term;

        $product_orders = ProductOrder::select("id")
            ->where('id', 'LIKE', "%$search_result%")
            ->get();

        // return ($orders);


        foreach ($product_orders as $product_order) {
            $extrastr = $product_order->id;

            if (strlen($product_order->id) < 6) {
                $extrastr = substr('000000', 0, floor(6 - strlen($product_order->id)));
            }

            $order =  'ORD' . '-' . date('Ymd', strtotime($product_order->order_date)) . '-' . $extrastr . $product_order->id;
            $results[] = array('value' =>  $order, 'data' => $product_order->id);
        }
        return  response()->json($results);
    }


    public function return_order_details(Request $request)
    {
        $order_id = $request->id;
        $order_details = ProductOrder::with('order_items')->find($order_id);

        if ($order_details) {

            $view = view('admin.pages.returns.return-list', compact('order_details'))->render();
            return response()->json(['html' => $view]);
        } else {
            return 'Order Not Found!!!';
        }
    }

    public function return_details()
    {
        return view('admin.pages.returns.details');
    }
}
