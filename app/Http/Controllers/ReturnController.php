<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\Product;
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
         $this->middleware('permission:returns-list|returns-create|returns-edit|returns-delete', ['only' => ['index','store']]);
         $this->middleware('permission:returns-create', ['only' => ['create','store']]);
         $this->middleware('permission:returns-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:returns-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $returns = ProductReturn::all();
        return view('admin.pages.returns.index', compact('returns'));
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
       // return $request->all();
       $total = $request->sub_total_amount;
       $order_discount = $request->discounts;
       $shipping = $request->shipping_charge;
       $tax_id = $request->taxes_id;
       $tax = TaxRate::where('id', $tax_id)->pluck('rate')->first();
       $grand_total = $total - $order_discount;
       $taxes_value = ceil(($total * $tax) / 100);
       $grand_total_2 = ceil(($grand_total * $tax) / 100 + $grand_total) + $shipping;

       $customer_id = $request->customer_id;
       // $customer_details = Customer::where('id', $customer_id)->with('customer_address')->first();
       $customer_details = CustomerAddress::where('customer_id', $customer_id)->first();
       // $customer_address = CustomerAddress::where('id', $customer_id)->first();


       $products = Session::get('cart_product_list');
    //    return $products;
            $product_items = [];
       foreach ($products as $product) {
           $product_item = [
               'product_id' => $product['product_id'],
               'product_name' => $product['name'],
               'product_sku' => $product['sku'],
               'cost_price' => $product['cost_price'],
               'warehouse_id' => intval($product['warehouse_id']),
               'brand_id' => $product['brand_id'],
               'product_size_id' => $product['product_size_id'],
               'product_color_id' => $product['product_color_id'],
               'unit_price' => $product['price'],
               'unit_discount' => $product['price'] - $product['offer_price'],
               'price' => $product['offer_price'],
               'quantity' => $product['sale_quantity'],
               'total_discount' => $request->discounts,
               'tax_rate_id' => $request->tax_rate_id,
               'taxes_value' => ceil(($product['offer_price'] / 100) * $product['tax_rate']),
               'total_amount' => ($product['price'] - $product['offer_price']) * $product['quantity'],
               'product_type' => $product['product_type'],

               'customer_id' => intval($product['customer_id']),
           ];
           array_push($product_items, $product_item);
       }
   
       // if ($request->hasfile('attachment')) {
       //     $attachment = $request->file('attachment');
       //     $folder = 'files';
       //     $data['attachment'] = $this->uploadLocal($attachment, null, $folder);
       // }

        $product_order = [
           'customer_id' => $request->customer_id,
           'biller_id' => Auth::user()->id,
           'warehouse_id' => $request->warehouse_id,
           'order_no' => Str::random(10),

        //    'division_id' => $customer_details->division_id,
        //    'district_id' => $customer_details->district_id,
        //    'area_id' => $customer_details->area_id,

        //    'billing_division_id' => $customer_details->division_id,
        //    'billing_district_id' => $customer_details->district_id,
        //    'billing_area_id' => $customer_details->area_id,

           'customer_type' => 'register',

        //    'name' => $customer_details->name,
        //    'phone' => $customer_details->phone,
        //    'email' => $customer_details->email,
        //    'address' => $customer_details->address,

        //    'company' => 'ABCD',

        //    'billing_name' => $customer_details->name,
        //    'billing_phone' => $customer_details->phone,
        //    'billing_email' => $customer_details->email,
        //    'billing_address' => $customer_details->address,
        //    'billing_company' => 'ABCD',

           'tax_rate_id' => $request->taxes_id,
           'taxes_value' => $taxes_value,

           'reference_no' => $request->reference_no,
           'total_amount' => $request->total_price,
           'taxes_value' => $request->taxes_id,
           'sub_total' => $total,
           'grand_total' => $grand_total_2,
           'shipping_charge' => $request->shipping_charge,
           'shipping_charge' => $request->shipping_charge,

           'order_status' => $request->sale_status,
           'payment_term' => $request->payment_term,
           'payment_status' => $request->payment_status,
           'payment_status' => $request->payment_status,
           // 'attachment' => $attachment,

           'order_date' => $request->order_date,
           'sale_note' => $request->sale_note,
           'staff_note' => $request->staff_note,

        //    'product_items' =>$product_items
           

       ];
        
        $created_order = ProductReturn::create($product_order);
        $created_order->product_return_item()->createMany($product_items);
        $request->session()->forget('cart_product_list');
        $request->session()->forget('order_warehouse_customer');
        return redirect()->back()->with('success','Product Return Successfully!!!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $return_details = ProductReturn::with(['product_return_item'=>function ($query)
        {
           $query->with('product');
        },'warehouse'])->find($id);
        return view('admin.pages.returns.details', compact('return_details'));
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


    public function return_order(Request $request)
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

    public function return_order_details(Request $request)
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

    public function return_details()
    {
        return view('admin.pages.returns.details');
    }

    
    
}
