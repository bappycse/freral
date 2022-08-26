<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\TaxRate;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class posSaleController extends Controller
{

    public function index()
    {
        return view('admin.pages.pos_sale.index');
    }

    public function create()
    {
        $data['taxes'] = TaxRate::where('status', 1)->orderBy('name','ASC')->get();
        $data['customers'] = Customer::where('status', 1)->orderBy('name','ASC')->get();
        $data['warehouses'] = Warehouse::where('status', 1)->orderBy('name','ASC')->get();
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

    public function search_product_details(Request $request)
    {

        $product_id = $request->id;
        $warehouse_id = $request->warehouse_id;
        $sale_quantity = $request->sale_quantity;
        $customer_id = $request->customer_id;
        $sale_price = $request->sale_price;
        $type = $request->type;

        $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->where('products.id', $product_id)
            ->where('product_prices.warehouse_id', $warehouse_id)
            ->where('product_prices.quantity', '>', 0)
            ->where('product_prices.deleted_at', NULL)
            ->first();

        if ($product_details) {
            $pos_warehouse_customer = $request->session()->get('pos_warehouse_customer');
            if (!$pos_warehouse_customer) {
                $pos_warehouse_customers = array(

                    "warehouse_id" => $warehouse_id,
                    "customer_id" => $customer_id,

                );
                $request->session()->put('pos_warehouse_customer', $pos_warehouse_customers);
            }
            $pos_list = $request->session()->get('pos_product_list');
            if (!$pos_list) {
                // return strtotime($product_details->offer_end_date);
                if (strtotime($product_details->offer_start_date)  <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date) >= strtotime(date('Y-m-d'))) {
                    $offer_price = $product_details->offer_price;
                    $sale_price = $product_details->offer_price;
                } else {
                    $sale_price = $product_details->price;
                    $offer_price = 0;
                }
                $pos_product_list[] = array(
                    "product_id" => $product_details->product_id,
                    "warehouse_id" => $product_details->warehouse_id,
                    "brand_id" => $product_details->brand_id,
                    "product_size_id" => $product_details->product_size_id,
                    "product_color_id" => $product_details->product_color_id,
                    "name" => $product_details->name,
                    "sku" => $product_details->sku,
                    "product_type" => $product_details->product_type,
                    "cost_price" => $product_details->cost_price,
                    "price" => $product_details->price,
                    "sale_price" => $sale_price,
                    "offer_price" => $offer_price,
                    "quantity" => $product_details->quantity,
                    "sale_quantity" => $sale_quantity,
                    "tax_rate" => $product_details->tax_rate,
                    "offer_start_date" => $product_details->offer_start_date,
                    "offer_end_date" => $product_details->offer_end_date,

                    "customer_id" => $customer_id,
                );
                $request->session()->put('pos_product_list', $pos_product_list);
            } else {

                $product_has = 0;
                foreach ($pos_list as $key => $value) {

                    if ($value['product_id'] == $product_id && $value['warehouse_id'] == $warehouse_id) {
                        if ($type == 1) {
                            $sale_quantity = $value['sale_quantity'] + $sale_quantity;
                        } else {
                            $sale_quantity = $sale_quantity;
                        }
                        if ($type != 3) {

                            if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
                                $sale_price = $product_details->tier_price_three;
                            } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
                                $sale_price = $product_details->tier_price_two;
                            } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
                                $sale_price = $product_details->tier_price_one;
                            } elseif ($product_details->offer_price > 0) {
                                if ($type == 2) {
                                    $sale_price = $sale_price;
                                } else {
                                    if (strtotime($product_details->offer_start_date)  <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date) >= strtotime(date('Y-m-d'))) {
                                        $offer_price = $product_details->offer_price;
                                    } else {
                                        $offer_price = $product_details->price;
                                    }
                                    $sale_price = $offer_price;
                                }
                            } else {
                                $sale_price = $product_details->price;
                            }
                        }

                        $pos_product_list_ar = array(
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
                            "sale_price" => $sale_price,
                            "offer_price" => $sale_price,
                            "quantity" => $product_details->quantity,
                            "sale_quantity" => $sale_quantity,
                            "tax_rate" => $product_details->tax_rate,
                            "offer_start_date" => $product_details->offer_start_date,
                            "offer_end_date" => $product_details->offer_end_date,

                            "customer_id" => $customer_id,
                        );

                        $product_has = 1;
                    } else {

                        $pos_product_list_ar = array(
                            "product_id" => $value['product_id'],
                            "warehouse_id" => $value['warehouse_id'],
                            "brand_id" => $value['brand_id'],
                            "sku" => $value['sku'],
                            "product_type" => $value['product_type'],
                            "product_size_id" => $value['product_size_id'],
                            "product_color_id" => $value['product_color_id'],
                            "cost_price" => $value['cost_price'],
                            "name" => $value['name'],
                            "price" => $value['price'],
                            "sale_price" => $value['sale_price'],
                            "offer_price" => $value['offer_price'],
                            "quantity" => $value['quantity'],
                            "sale_quantity" => $value['sale_quantity'],
                            "tax_rate" => $value['tax_rate'],
                            "offer_start_date" => $value['offer_start_date'],
                            "offer_end_date" => $value['offer_end_date'],

                            "customer_id" => $customer_id,
                        );
                    }
                    $pos_product_list[] = $pos_product_list_ar;
                }

                $request->session()->forget('pos_product_list');

                $request->session()->put('pos_product_list', $pos_product_list);

                if ($product_has == 0) {
                    $pos_product_list = array(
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
                        "sale_price" => $product_details->price,
                        "offer_price" => $product_details->offer_price,
                        "quantity" => $product_details->quantity,
                        "sale_quantity" => $sale_quantity,
                        "tax_rate" => $product_details->tax_rate,
                        "offer_start_date" => $product_details->offer_start_date,
                        "offer_end_date" => $product_details->offer_end_date,

                        "customer_id" => $customer_id,
                    );
                    $request->session()->push('pos_product_list', $pos_product_list);
                }
            }
            //$request->session()->forget('pos_product_list');

            //return $pos_product_list;

            return response()->json($product_details);
        } else {
            // $request->session()->forget('order_warehouse_customer');
            // $request->session()->forget('pos_product_list');

            $msg = ['msg' => "Quantity not found!", 'data' => 0];
            return response()->json($msg);
        }
    }

    public function pos_product_delete(Request $request)
    {
        $product_id = $request->product_id;
        $customer_id = $request->customer_id;
        $pos_list = $request->session()->get('pos_product_list');
        if (!$pos_list) {
            $request->session()->forget('pos_product_list');
            return 0;
        } else {
            foreach ($pos_list as $key => $value) {

                if ($value['product_id'] == $product_id) {
                } else {

                    $pos_product_list_ar = array(
                        "product_id" => $value['product_id'],
                        "warehouse_id" => $value['warehouse_id'],
                        "brand_id" => $value['brand_id'],
                        "sku" => $value['sku'],
                        "product_type" => $value['product_type'],
                        "product_size_id" => $value['product_size_id'],
                        "product_color_id" => $value['product_color_id'],
                        "cost_price" => $value['cost_price'],
                        "name" => $value['name'],
                        "price" => $value['price'],
                        "sale_price" => $value['sale_price'],
                        "offer_price" => $value['offer_price'],
                        "quantity" => $value['quantity'],
                        "sale_quantity" => $value['sale_quantity'],
                        "tax_rate" => $value['tax_rate'],
                        "offer_start_date" => $value['offer_start_date'],
                        "offer_end_date" => $value['offer_end_date'],

                        "customer_id" => $customer_id,
                    );
                    $pos_product_list[] = $pos_product_list_ar;
                }
            }
            $request->session()->forget('pos_product_list');

            $request->session()->put('pos_product_list', $pos_product_list);
            return response()->json($pos_product_list);
        }
    }

    public function pos_get_total_amount_quantity(Request $request)
    {
        $pos_list = $request->session()->get('pos_product_list');
        $data['sale_quantity'] = 0;
        $data['sale_amount'] = 0;
        $data['unit_price'] = 0;
        $data['offer_price'] = 0;
        $data['discount'] = 0;
        foreach ($pos_list as $key => $value) {

            $data['unit_price'] +=  $value['price'];
            $data['offer_price'] +=  $value['offer_price'];
            $data['discount'] += $value['offer_price'] > 0 ? ($value['price'] - $value['offer_price']) * $value['sale_quantity'] : 0;
            $data['sale_quantity'] +=  $value['sale_quantity'];
            // if($value['offer_price']>0){
            //     $data['sale_amount'] +=  $value['sale_quantity'] * $value['offer_price'];
            // }else{
            $data['sale_amount'] +=  $value['sale_quantity'] * $value['sale_price'];
            // }

        }
        return response()->json($data);
        // return $amount;
    }





    public function pos_session_destroy(Request $request)
    {
        $request->session()->forget('pos_warehouse_customer');
        $request->session()->forget('pos_product_list');
        return back()->with('info', 'Session Clear Successfully!');
    }


}
