<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\ProductPrice;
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
    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 10;
        $keyword = $request->keyword;
        $warehouse_id = $request->warehouse_id;
        $customer_id = $request->customer_id;
        $warehouses = Warehouse::orderBy('name', 'ASC')->get();
        $customers = Customer::orderBy('name', 'ASC')->get();

        $returns = ProductReturn::with('product_return_item', 'order', 'customer', 'warehouse', 'user')
            ->orderBy('id', 'DESC')
            ->WithFilters($request->keyword, $warehouse_id, $customer_id)
            ->paginate($per_page)
            ->withQueryString();

        return view('admin.pages.returns.index', compact(
            'returns',
            'per_page',
            'keyword',
            'customers',
            'warehouses',
            'warehouse_id',
            'customer_id'
        ));
    }


    public function create(Request $request)
    {

        $request->session()->forget('product_order_data');

        $billers = Auth::user();

        // $warehouses = Warehouse::orderBy('name', 'ASC')->get();
        // $customers = Customer::orderBy('name', 'ASC')->get();


        return view('admin.pages.returns.add', compact('billers'));
    }
    public function return_product(Request $request)
    {

        $request->session()->forget('cart_product_list');
        $request->session()->forget('order_warehouse_customer');

        $billers = Auth::user();
        $warehouses = Warehouse::orderBy('name', 'ASC')->get();
        $customers = Customer::orderBy('name', 'ASC')->get();
        $products = Product::orderBy('name', 'ASC')->get();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();

        return view('admin.pages.returns.add_return_product', compact('billers', 'warehouses', 'customers', 'products'));
    }


    public function store(Request $request)
    {
        // return $request->all();
        if ($request->product_id) {

            $product_order_data = $request->session()->get('product_order_data');
            $total_qty = 0;
            $grand_total_amount = 0;
            $return_items = [];
            foreach ($request->product_id as $key => $value) {
                $return_item = [
                    'warehouse_id' => $product_order_data[0]['warehouse_id'],
                    'customer_id' => $product_order_data[0]['customer_id'],
                    'product_id' => $request->product_id[$key],
                    'product_name' => $request->product_name[$key],
                    'product_sku' => $request->product_sku[$key],
                    'product_type' => $request->product_type[$key],
                    'brand_id' => $request->brand_id[$key],
                    'product_size_id' => $request->product_size_id[$key],
                    'product_color_id' => $request->product_color_id[$key],
                    // 'cost_price' => $request->cost_price[$key],
                    'unit_price' => $request->unit_price[$key],
                    // 'unit_discount' => $request->unit_discount[$key],
                    'price' => $request->price[$key],
                    'quantity' => $request->quantity[$key],
                    // 'total_discount' => $request->total_discount[$key],
                    'total_amount' => $request->total_amount[$key],
                ];
                array_push($return_items, $return_item);
                $grand_total_amount += $request->total_amount[$key];
                $total_qty += $request->quantity[$key];
            }

            $product_return = [
                'order_id' => $product_order_data[0]['product_order_id'],
                'biller_id' => $request->biller_id,
                'warehouse_id' => $product_order_data[0]['warehouse_id'],
                'customer_id' => $product_order_data[0]['customer_id'],
                'product_return_publish' => 1,
                'total_qty' => $total_qty,
                'total_amount' => $grand_total_amount,
                'return_date' => $request->return_date,
                'return_note' => $request->return_note,
                'reson_for_cancellation' => $request->reson_for_cancellation,
                'created_by' => Auth::user()->id,
                // 'return_items'=>$return_items,
            ];
        }

        $created_order = ProductReturn::create($product_return);
        $created_order->product_return_item()->createMany($return_items);

        foreach ($return_items as $item) {
            // return  $item['product_id'];
            $ord_item = ProductOrderItem::where('product_id', $item['product_id'])
                ->where('product_order_id', $product_return['order_id'])
                ->where('warehouse_id', $item['warehouse_id'])->first();

            ProductPrice::where('product_id', $item['product_id'])
                ->where('warehouse_id', $item['warehouse_id'])
                ->increment('quantity', $item['quantity']);

            ProductOrderItem::where('product_id', $item['product_id'])
                ->where('product_order_id', $product_return['order_id'])
                ->where('warehouse_id', $item['warehouse_id'])
                ->decrement('quantity', $item['quantity']);

            ProductOrderItem::where('product_id', $item['product_id'])
                ->where('product_order_id', $product_return['order_id'])
                ->where('warehouse_id', $item['warehouse_id'])
                ->decrement('total_amount', $item['total_amount']);

            ProductOrderItem::where('product_id', $item['product_id'])
                ->where('product_order_id', $product_return['order_id'])
                ->where('warehouse_id', $item['warehouse_id'])
                ->increment('return_quantity', $item['quantity']);

            if ($ord_item->sale_quantity == $item['quantity']) {
                ProductOrderItem::where('product_order_id', $product_return['order_id'])
                    ->where('product_id', $item['product_id'])
                    ->update(array('status' => 0));
            }
            if ($ord_item->sale_quantity > $item['quantity']) {
                ProductOrderItem::where('product_order_id', $product_return['order_id'])
                    ->where('product_id', $item['product_id'])
                    ->update(array('status' => 2));
            }
        }

        $ord = ProductOrder::find($product_return['order_id']);
        if ($ord->total_qty == $product_return['total_qty']) {
            ProductOrder::where('id', $product_return['order_id'])
                ->update(array('order_status' => 0));
        }
        if ($ord->total_qty > $product_return['total_qty']) {
            ProductOrder::where('id', $product_return['order_id'])
                ->update(array('order_status' => 6));
        }

        ProductOrder::where('id', $product_return['order_id'])
            ->decrement('total_qty', $product_return['total_qty']);

        ProductOrder::where('id', $product_return['order_id'])
            ->decrement('total_amount', $product_return['total_amount']);

        ProductOrder::where('id', $product_return['order_id'])
            ->decrement('sub_total', $product_return['total_amount']);

        ProductOrder::where('id', $product_return['order_id'])
            ->decrement('grand_total', $product_return['total_amount']);

        ProductOrder::where('id', $product_return['order_id'])
            ->decrement('due', $product_return['total_amount']);


        $request->session()->forget('product_order_data');
        return redirect()->route('admin.sales.index')->with('success', 'Product Return Successfully!!!');
    }

    public function store_return_product(Request $request)
    {

        $products = Session::get('cart_product_list');
        // return $products;
        $total_qty = 0;
        $grand_total_amount = 0;

        $product_return_items = [];
        foreach ($products as $product) {
            $product_item = [
                'product_id' => $product['product_id'],
                'warehouse_id' => intval($product['warehouse_id']),
                'customer_id' => $request->customer_id,
                'brand_id' => $product['brand_id'],
                'product_size_id' => $product['product_size_id'],
                'product_color_id' => $product['product_color_id'],
                'product_name' => $product['name'],
                'product_sku' => $product['sku'],
                'product_type' => $product['product_type'],
                'cost_price' => $product['cost_price'],
                'unit_price' => $product['price'],
                // 'unit_discount' => $product['price'] - $product['offer_price'],
                'price' => $product['sale_price'],
                'quantity' => $product['sale_quantity'],
                // 'total_discount' => $request->discounts,
                // 'tax_rate_id' => $request->tax_rate_id,
                // 'taxes_value' => ceil(($product['offer_price'] / 100) * $product['tax_rate']),
                'total_amount' => $product['sale_price'] * $product['sale_quantity']
            ];
            array_push($product_return_items, $product_item);

            $grand_total_amount += $product['sale_price'] * $product['sale_quantity'];
            $total_qty += $product['sale_quantity'];
        }

        // if ($request->hasfile('attachment')) {
        //     $attachment = $request->file('attachment');
        //     $folder = 'files';
        //     $data['attachment'] = $this->uploadLocal($attachment, null, $folder);
        // }

        $product_return = [
            'customer_id' => $request->customer_id,
            'biller_id' => Auth::user()->id,
            'warehouse_id' => $request->warehouse_id,
            'total_qty' => $total_qty,
            'total_amount' => $grand_total_amount,

            'reference_no' => $request->reference_no,
            'return_date' => $request->return_date,
            'return_note' => $request->return_note,
            'reson_for_cancellation' => $request->reson_for_cancellation,

            // 'product_items' => $product_items


        ];

        $request->session()->forget('cart_product_list');
        $request->session()->forget('order_warehouse_customer');

        $created_order = ProductReturn::create($product_return);
        $created_order->product_return_item()->createMany($product_return_items);

        foreach ($product_return_items as $item) {
            // return  $item['product_id'];
            ProductPrice::where('product_id', $item['product_id'])
                ->where('warehouse_id', $item['warehouse_id'])
                ->increment('quantity', $item['quantity']);
        }

        return redirect()->route('admin.returns.index')->with('success', 'Product Return Successfully!!!');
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
        $returnItems = ProductReturn::with('product_return_item')->find($id);

        foreach ($returnItems->product_return_item as $item) {
            ProductPrice::where('product_id', $item->product_id)
                ->where('warehouse_id', $item->warehouse_id)
                ->decrement('quantity', $item->quantity);
        }
        ProductReturn::destroy($id);
        return redirect()->back()->with('error', ' Return Product Deleted successfully!');
    }



    public function search_order_for_return(Request $request)
    {
        $product_orders = [];
        $search_result = $request->term;

        $product_return = ProductReturn::where('order_id', $search_result)->first();

        if ($product_return) {
            $order = "Already added this order";
            $results[] = array('value' =>  $order, 'data' => 0);
            return response()->json($results);
        } else {
            $product_orders = ProductOrder::select("id")
                ->where('id', 'LIKE', "%$search_result%")
                ->get();

            if ($product_orders->isEmpty()) {
                $order = "Order Not Found";
                $results[] = array('value' =>  $order, 'data' => 0);
                return response()->json($results);
            } else {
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
        }
    }


    public function return_order_details(Request $request)
    {
        if ($request->id != 0) {
            $order_details = ProductOrder::with(['warehouse', 'order_items'])->find($request->id);


            foreach ($order_details->order_items as $item) {


                $return_item_list[] = array(
                    "product_order_id" => $request->id,
                    "warehouse_id" => $item->warehouse_id,
                    "customer_id" => $order_details->customer_id,
                    "product_id" => $item->product_id,

                    "product_name" => $item->product_name,
                    "product_sku" => $item->product_sku,
                    "product_type" => $item->product_type,

                    "brand_id" => $item->brand_id,
                    "product_size_id" => $item->product_size_id,
                    "product_color_id" => $item->product_color_id,

                    "cost_price" => $item->cost_price,
                    "unit_price" => $item->unit_price,
                    "unit_discount" => $item->unit_discount,
                    "price" => $item->price,
                    "quantity" => $item->quantity,
                    "old_quantity" => $item->quantity,
                    "total_discount" => $item->total_discount,
                    "total_amount" => $item->total_amount,
                );
            }

            $data['warehouseId'] = $order_details->warehouse_id;
            $data['warehouseName'] = $order_details->warehouse->name;
            $data['customerId'] = $order_details->customer_id;
            $data['customerName'] = $order_details->name;

            $request->session()->put('product_order_data', $return_item_list);
            // return $order_details;

            $order_details =  $request->session()->get('product_order_data');



            $view = view('admin.pages.returns.return-list', compact('order_details'))->render();
            return response()->json(['html' => $view, 'data' => $data]);
        } else {
            $request->session()->forget('product_order_data');
            return 'Order Not Found!!!';
        }
    }

    function return_order_details_updated(Request $request)
    {
        $product_id = $request->product_id;
        $quantity = $request->return_quantity;

        $order_details =  $request->session()->get('product_order_data');
        $cart_return_lists = [];
        foreach ($order_details as $key => $returnItem) {

            $oldPrOrdItem = ProductOrderItem::where('product_order_id', $returnItem['product_order_id'])
                ->where('product_id', $returnItem['product_id'])->first();

            if ($returnItem['product_id'] == $product_id) {
                $return_total_amount = $quantity * $returnItem['price'];
                $cart_return_list = array(
                    "product_order_id" => $returnItem['product_order_id'],
                    "warehouse_id" => $returnItem['warehouse_id'],
                    "customer_id" => $returnItem['customer_id'],
                    "product_id" => $returnItem['product_id'],

                    "product_name" => $returnItem['product_name'],
                    "product_sku" => $returnItem['product_sku'],
                    "product_type" => $returnItem['product_type'],

                    "brand_id" => $returnItem['brand_id'],
                    "product_size_id" => $returnItem['product_size_id'],
                    "product_color_id" => $returnItem['product_color_id'],

                    "cost_price" => $returnItem['cost_price'],
                    "unit_price" => $returnItem['unit_price'],
                    "unit_discount" => $returnItem['unit_discount'],
                    "price" => $returnItem['price'],
                    "quantity" => $quantity,
                    "old_quantity" => $oldPrOrdItem->quantity,
                    "total_discount" => $returnItem['unit_discount'] * $quantity,
                    "total_amount" => $return_total_amount,
                );
            } else {
                $cart_return_list = array(
                    "product_order_id" => $returnItem['product_order_id'],
                    "warehouse_id" => $returnItem['warehouse_id'],
                    "customer_id" => $returnItem['customer_id'],
                    "product_id" => $returnItem['product_id'],

                    "product_name" => $returnItem['product_name'],
                    "product_sku" => $returnItem['product_sku'],
                    "product_type" => $returnItem['product_type'],

                    "brand_id" => $returnItem['brand_id'],
                    "product_size_id" => $returnItem['product_size_id'],
                    "product_color_id" => $returnItem['product_color_id'],

                    "cost_price" => $returnItem['cost_price'],
                    "unit_price" => $returnItem['unit_price'],
                    "unit_discount" => $returnItem['unit_discount'],
                    "price" => $returnItem['price'],
                    "quantity" => $returnItem['quantity'],
                    "old_quantity" => $oldPrOrdItem->quantity,
                    "total_discount" => $returnItem['total_discount'],
                    "total_amount" => $returnItem['total_amount'],
                );
            }
            array_push($cart_return_lists, $cart_return_list);
        }
        $request->session()->forget('product_order_data');
        $request->session()->put('product_order_data', $cart_return_lists);
        $order_details = $request->session()->get('product_order_data');

        if ($order_details) {

            $view = view('admin.pages.returns.return-list', compact('order_details'))->render();
            return response()->json(['html' => $view]);
        } else {
            return 'Order Not Found!!!';
        }
    }

    function return_order_details_deleted(Request $request)
    {
        $product_id = $request->product_id;

        $order_details =  $request->session()->get('product_order_data');

        foreach ($order_details as $key => $returnItem) {
            if ($returnItem['product_id'] == $product_id) {
            } else {
                $cart_return_list = array(
                    "product_order_id" => $returnItem['product_order_id'],
                    "warehouse_id" => $returnItem['warehouse_id'],
                    "customer_id" => $returnItem['customer_id'],
                    "product_id" => $returnItem['product_id'],

                    "product_name" => $returnItem['product_name'],
                    "product_sku" => $returnItem['product_sku'],
                    "product_type" => $returnItem['product_type'],

                    "brand_id" => $returnItem['brand_id'],
                    "product_size_id" => $returnItem['product_size_id'],
                    "product_color_id" => $returnItem['product_color_id'],

                    "cost_price" => $returnItem['cost_price'],
                    "unit_price" => $returnItem['unit_price'],
                    "unit_discount" => $returnItem['unit_discount'],
                    "price" => $returnItem['price'],
                    "quantity" => $returnItem['quantity'],
                    "total_discount" => $returnItem['total_discount'],
                    "total_amount" => $returnItem['total_amount'],
                );
                $cart_return_lists[] = $cart_return_list;
            }
        }
        $request->session()->forget('product_order_data');
        $request->session()->put('product_order_data', $cart_return_lists);
        $order_details = $request->session()->get('product_order_data');

        if ($order_details) {

            $view = view('admin.pages.returns.return-list', compact('order_details'))->render();
            return response()->json(['html' => $view]);
        } else {
            return 'Order Not Found!!!';
        }
    }

    public function returnTotalAmount(Request $request)
    {
        $return_list =   $request->session()->get('product_order_data');

        $data['quantity'] = 0;
        $data['amount'] = 0;
        foreach ($return_list as $key => $value) {

            $data['quantity'] +=  $value['quantity'];
            $data['amount'] +=  $value['total_amount'];
        }
        return response()->json($data);
    }

    public function return_products_modal(Request $request, $id)
    {
        $return_details = ProductReturn::with(['product_return_item' => function ($query) {
            $query->with('product');
        }, 'warehouse'])->find($request->id);
        $view = view('admin.pages.returns.show-modal', compact('return_details'))->render();
        return response()->json(['html' => $view]);
    }
    public function search_order_item_details(Request $request)
    {

        $product_id = $request->id;
        $warehouse_id = $request->warehouse_id;
        $sale_quantity = $request->sale_quantity;
        $customer_id = $request->customer_id;

        $isOrdItem = ProductOrderItem::where('warehouse_id', $warehouse_id)
            ->where('product_id', $product_id)
            ->where('customer_id', $customer_id)->first();

        $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->where('products.id', $isOrdItem->product_id)->where('product_prices.warehouse_id', $isOrdItem->warehouse_id)
            ->where('product_prices.quantity', '>', 0)->first();

        if ($product_details) {
            $order_warehouse_customer = $request->session()->get('order_warehouse_customer');
            if (!$order_warehouse_customer) {
                $order_warehouse_customers = array(

                    "warehouse_id" => $warehouse_id,
                    "customer_id" => $customer_id,

                );
                $request->session()->put('order_warehouse_customer', $order_warehouse_customers);
            }
            $cart_list = $request->session()->get('cart_product_list');
            if (!$cart_list) {
                if (strtotime($product_details->offer_start_date)  <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date) >= strtotime(date('Y-m-d'))) {
                    $offer_price = $product_details->offer_price;
                } else {
                    $offer_price = 0;
                }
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
                    "sale_price" => $request->net_price ? $request->net_price : $product_details->price,
                    "offer_price" =>  $offer_price,
                    "quantity" => $product_details->quantity,
                    "sale_quantity" => $sale_quantity,
                    "tax_rate" => $product_details->tax_rate,
                    "offer_start_date" => $product_details->offer_start_date,
                    "offer_end_date" => $product_details->offer_end_date,
                    "customer_id" => $customer_id,
                );
                $request->session()->put('cart_product_list', $cart_product_list);
            } else {

                $product_has = 0;
                $cart_product_list_pp = Session::get('cart_product_list');
                foreach ($cart_list as $key => $value) {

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
                            "sale_price" => $request->net_price ? $request->net_price : $product_details->price,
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
                            "sale_price" => $request->net_price ? $request->net_price : $cart_product_list_pp[$key]['price'],
                            "offer_price" => $cart_product_list_pp[$key]['offer_price'],
                            "quantity" => $cart_product_list_pp[$key]['quantity'],
                            "sale_quantity" => $cart_product_list_pp[$key]['sale_quantity'],
                            "tax_rate" => $cart_product_list_pp[$key]['tax_rate'],
                            "offer_start_date" => $cart_product_list_pp[$key]['offer_start_date'],
                            "offer_end_date" => $cart_product_list_pp[$key]['offer_end_date'],
                            "customer_id" => $customer_id,
                        );
                    }
                    $cart_product_list[] = $cart_product_list_ar;
                }

                $request->session()->forget('cart_product_list');

                $request->session()->put('cart_product_list', $cart_product_list);

                if ($product_has == 0) {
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
                        "sale_price" => $request->net_price  ? $request->net_price : $product_details->price,
                        "offer_price" => $product_details->offer_price,
                        "quantity" => $product_details->quantity,
                        "sale_quantity" => $sale_quantity,
                        "tax_rate" => $product_details->tax_rate,
                        "offer_start_date" => $product_details->offer_start_date,
                        "offer_end_date" => $product_details->offer_end_date,
                        "customer_id" => $customer_id,
                    );
                    $request->session()->push('cart_product_list', $cart_product_list);
                }
            }
            //$request->session()->forget('cart_product_list');

            // return $cart_product_list;

            return response()->json($product_details);
        } else {
            $request->session()->forget('order_warehouse_customer');
            $request->session()->forget('cart_product_list');

            $msg = ['msg' => "Order Item not found!", 'data' => 0];
            return response()->json($msg);
        }
    }
    
}
