<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\TaxRate;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ReturnController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.pages.returns.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        if ($request->session()->has('product')) {
            $product = $request->session()->get('product');
        } else {
            $product = NULL;
        }

        $billers = Auth::user();
        $warehouses = Warehouse::orderBy('name','ASC')->get();
        $customers = Customer::orderBy('name','ASC')->get();
        $products = Product::orderBy('name','ASC')->get();
        $taxes = TaxRate::orderBy('name','ASC')->get();
        return view('admin.pages.returns.add',compact('billers','warehouses','customers','products','taxes'));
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


    public function search_order(Request $request)
    {
        $products = [];
        $search_result = $request->term;

        $products = Product::select("id", "name")
            ->where('name', 'LIKE', "%$search_result%")
            ->get();

        // $products = ProductOrder::select("id", "order_no")
        //     ->where('order_no', 'LIKE', "%$search_result%")
        //     ->orWhere('id', 'LIKE', "%$search_result%")
        //     ->get();
        // return ($products);

        foreach ($products as $product) {
            $results[] = array('value' => $product->name, 'data' => $product->id);
        }
        return  response()->json($results);
    }

    public function search_order_details(Request $request)
    {
        $product_id = $request->id;
        $warehouse_id = $request->warehouse_id;
        $sale_quantity = $request->sale_quantity;
        $customer_id = $request->customer_id;
        $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')->where('products.id', $product_id)->where('product_prices.warehouse_id', $warehouse_id)->where('product_prices.quantity', '>', 0)->first();

        if ($product_details) {
            $order_warehouse_customer=$request->session()->get('order_warehouse_customer');
            if(!$order_warehouse_customer){
                $order_warehouse_customers = array(

                    "warehouse_id" => $warehouse_id,
                    "customer_id" => $customer_id,

                );
                $request->session()->put('order_warehouse_customer', $order_warehouse_customers);
            }
            $cart_list=$request->session()->get('cart_product_list');
            if (!$cart_list) {

                $cart_product_list[] = array(
                    "product_id" => $product_details->product_id,
                    "warehouse_id" => $product_details->warehouse_id,
                    "brand_id" => $product_details->brand_id,
                    "sku" => $product_details->sku,
                    "product_type" => $product_details->product_type,
                    "product_size_id" => $product_details->product_size_id,
                    "product_color_id" => $product_details->product_color_id,
                    "cost_price" => $product_details->cost_price,
                    "name" => $product_details->name,
                    "price" => $product_details->price,
                    "offer_price" => $product_details->offer_price,
                    "quantity" => $product_details->quantity,
                    "sale_quantity" => $sale_quantity,
                    "tax_rate" => $product_details->tax_rate,
                    "offer_start_date" => $product_details->offer_start_date,
                    "offer_end_date" => $product_details->offer_end_date,

                    "customer_id" => $customer_id,
                );
                $request->session()->put('cart_product_list', $cart_product_list);

            } else {
               
                $product_has=0;
                $cart_product_list_pp=Session::get('cart_product_list');
                foreach ($cart_list as $key=>$value) {
                    
                    if ($cart_product_list_pp[$key]['product_id'] == $product_id && $cart_product_list_pp[$key]['warehouse_id'] == $warehouse_id) {
                        if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
                            $sale_price = $product_details->tier_price_three;
                        } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
                            $sale_price = $product_details->tier_price_two;
                        } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
                            $sale_price = $product_details->tier_price_one;
                        } elseif ($product_details->offer_price > 0) {
                            $sale_price = $product_details->offer_price;
                        } else {
                            $sale_price = $product_details->price;
                        }
                        $cart_product_list_ar = array(
                            "product_id" => $product_details->product_id,
                            "warehouse_id" => $product_details->warehouse_id,
                            "brand_id" => $product_details->brand_id,
                            "sku" => $product_details->sku,
                            "product_type" => $product_details->product_type,
                            "product_size_id" => $product_details->product_size_id,
                            "product_color_id" => $product_details->product_color_id,
                            "cost_price" => $product_details->cost_price,
                            "name" => $product_details->name,
                            "price" => $product_details->price,
                            "offer_price" => $sale_price,
                            "quantity" => $product_details->quantity,
                            "sale_quantity" => $sale_quantity,
                            "tax_rate" => $product_details->tax_rate,
                            "offer_start_date" => $product_details->offer_start_date,
                            "offer_end_date" => $product_details->offer_end_date,

                            "customer_id" => $customer_id,
                        );

                        
                        $product_has=1;
                    } else {

                        $cart_product_list_ar = array(
                            "product_id" => $cart_product_list_pp[$key]['product_id'],
                            "warehouse_id" => $cart_product_list_pp[$key]['warehouse_id'],
                            "brand_id" => $cart_product_list_pp[$key]['brand_id'],
                            "sku" => $cart_product_list_pp[$key]['sku'],
                            "product_type" => $cart_product_list_pp[$key]['product_type'],
                            "product_size_id" => $cart_product_list_pp[$key]['product_size_id'],
                            "product_color_id" => $cart_product_list_pp[$key]['product_color_id'],
                            "cost_price" => $cart_product_list_pp[$key]['cost_price'],
                            "name" => $cart_product_list_pp[$key]['name'],
                            "price" => $cart_product_list_pp[$key]['price'],
                            "offer_price" => $cart_product_list_pp[$key]['offer_price'],
                            "quantity" => $cart_product_list_pp[$key]['quantity'],
                            "sale_quantity" =>$cart_product_list_pp[$key]['sale_quantity'],
                            "tax_rate" => $cart_product_list_pp[$key]['tax_rate'],
                            "offer_start_date" => $cart_product_list_pp[$key]['offer_start_date'],
                            "offer_end_date" => $cart_product_list_pp[$key]['offer_end_date'],

                            "customer_id" => $customer_id,
                        );
                        
                    }
                    $cart_product_list[]=$cart_product_list_ar;
                  
                }
                
                $request->session()->forget('cart_product_list');

                $request->session()->put('cart_product_list', $cart_product_list);
               
                if($product_has==0){
                    $cart_product_list = array(
                        "product_id" => $product_details->product_id,
                        "warehouse_id" => $product_details->warehouse_id,
                        "name" => $product_details->name,
                        "brand_id" => $product_details->brand_id,
                        "sku" => $product_details->sku,
                        "product_type" => $product_details->product_type,
                        "product_size_id" => $product_details->product_size_id,
                        "product_color_id" => $product_details->product_color_id,
                        "cost_price" => $product_details->cost_price,
                        "price" => $product_details->price,
                        "offer_price" => $product_details->offer_price,
                        "quantity" => $product_details->quantity,
                        "sale_quantity" =>$sale_quantity,
                        "tax_rate" => $product_details->tax_rate,
                        "offer_start_date" => $product_details->offer_start_date,
                        "offer_end_date" => $product_details->offer_end_date,

                        "customer_id" => $customer_id,
                    );
                    $request->session()->push('cart_product_list', $cart_product_list);
                }
               
            }
            //$request->session()->forget('cart_product_list');
           
           //return $cart_product_list;
           
            return response()->json($product_details);
        } else {
            $request->session()->forget('order_warehouse_customer');
            $request->session()->forget('cart_product_list');
            return 'Session Destroy Successfully!!!';

            
        }
    }
    
}
