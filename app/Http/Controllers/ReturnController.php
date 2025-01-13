<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\ProductPrice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\ProductReturn;
use App\Models\TaxRate;
use App\Models\Warehouse;
use App\Models\ComboProduct;
use App\Models\TemporaryOrderReturnItems;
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
        $warehouses = Warehouse::all();
        $customers = Customer::orderBy('name', 'ASC')->get();
        $per_page = $request->per_page ?? 10;

        $returns_query = ProductReturn::with('product_return_item', 'order', 'customer', 'warehouse', 'user');

        if ($request->keyword) {
            $returns_query->where('order_id', 'LIKE', "%" . $request->keyword . '%');
        }
        if ($request->warehouse_id) {
            $returns_query->where('warehouse_id',  $request->warehouse_id);
        }

        if ($request->start_date) {
            $returns_query->where('return_date', '>=', $request->start_date);
        }
        if ($request->start_date) {
            $returns_query->where('return_date', '<=', $request->end_date);
        }
        $returns =   $returns_query->orderBy('id', 'DESC')
            ->paginate($per_page)
            ->withQueryString();

        return view('admin.pages.returns.index', compact(
            'returns',
            'customers',
            'warehouses',
        ));
    }
    public function getDataByWarehouse($warehouse_id)
    {

        $warehouses = Warehouse::all();
        $customers = Customer::orderBy('name', 'ASC')->get();

        $returns = ProductReturn::with('product_return_item', 'order', 'customer', 'warehouse', 'user')
            ->orderBy('id', 'DESC')
            ->where('warehouse_id', $warehouse_id)
            ->get();

        return view('admin.pages.returns.index', compact(
            'returns',
            'customers',
            'warehouses',
        ));
    }


    public function create(Request $request)
    {

        $request->session()->forget('product_order_data');

        $billers = Auth::user();

        // $warehouses = Warehouse::all();
        // $customers = Customer::orderBy('name', 'ASC')->get();


        return view('admin.pages.returns.add', compact('billers'));
    }
    public function return_product(Request $request)
    {

        // $request->session()->forget('return_product_order_data');

        $billers = Auth::user();
        $warehouses = Warehouse::where('status', 1)->orderBy('id', 'ASC')->get();
        $customers = Customer::orderBy('name', 'ASC')->get();
        $products = Product::orderBy('name', 'ASC')->get();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();

        return view('admin.pages.returns.add_return_product', compact('billers', 'warehouses', 'customers', 'products'));
    }


   /* public function store(Request $request)
    {


        //return $request->all();

        $shipping_charge = 0;

        // return $request->product_id;
        if ($request->product_id) {

            $product_order_data = $request->session()->get('product_order_data');
            $shipping_charge = ProductOrder::findOrFail($product_order_data[0]['product_order_id'])->shipping_charge ?? 0;

            $total_qty = 0;
            $test = '';
            $grand_total_amount = 0;
            $return_items = [];
			$error_items =[];
            foreach ($request->product_id as $key => $value) {
                $product_id = $request->product_id[$key];
				if(!empty($request->price[$key])){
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
				}else{
					$error_items=[
						'warehouse_id' => $product_order_data[0]['warehouse_id'],
						'customer_id' => $product_order_data[0]['customer_id'],
						'product_id' => $request->product_id[$key],
						'product_name' => $request->product_name[$key],
						'product_sku' => $request->product_sku[$key]
					];
				}
				return $error_items;
               
                //return $request->product_id[$key];
                //return $request->delete_check;
                if (isset($request->delete_check[$product_id]) && $request->delete_check[$product_id] == 1) {
                    // $test.=$product_id.'-'.$request->delete_check[$product_id].',';
                    array_push($return_items, $return_item);
                    $grand_total_amount += $request->total_amount[$key];
                    $total_qty += $request->quantity[$key];
                }
            }
            //return $test;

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

            // ProductPrice::where('product_id', $item['product_id'])
            //     ->where('warehouse_id', $item['warehouse_id'])
            //     ->increment('quantity', $item['quantity']);


            if ($item['product_type'] == 3) {
                $combo_products = ComboProduct::where('combo_product_id', $item['product_id'])->get();
                foreach ($combo_products as $combo_item_data) {
                    ProductPrice::where('product_id', $combo_item_data['product_id'])
                        ->where('warehouse_id', $item['warehouse_id'])
                        ->increment('quantity', $item['quantity']);
                }
            } else {
                ProductPrice::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $item['warehouse_id'])
                    ->increment('quantity', $item['quantity']);
            }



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

        // $ord = ProductOrder::find($product_return['order_id']);
        // if ($ord->total_qty == $product_return['total_qty']) {
        //     ProductOrder::where('id', $product_return['order_id'])
        //         ->update(array('order_status' => 0));
        // }
        // if ($ord->total_qty > $product_return['total_qty']) {
        //     ProductOrder::where('id', $product_return['order_id'])
        //         ->update(array('order_status' => 6));
        // }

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


        // add new
        if ($request->deleveryChearge) {
            ProductOrder::where('id', $product_return['order_id'])
                ->decrement('shipping_charge', $shipping_charge);

            ProductOrder::where('id', $product_return['order_id'])
                ->decrement('grand_total', $shipping_charge);

            ProductOrder::where('id', $product_return['order_id'])
                ->decrement('due', $shipping_charge);
        }

        $request->session()->forget('product_order_data');
        return redirect()->route('admin.sales.index')->with('success', 'Product Return Successfully!!!');
    }*/
	
	public function store(Request $request)
	{
		return $request->product_id;
		$shipping_charge = 0;

		if ($request->product_id) {
			// Retrieve return items from TemporaryOrderReturnItems table
			$return_order_id =  $request->session()->get('return_order_id');
			$return_items_record = TemporaryOrderReturnItems::where('product_order_id', $return_order_id)->first();

			if (!$return_items_record) {
				return redirect()->route('admin.sales.index')->with('error', 'No product return data found.');
			}

			$product_order_data = json_decode($return_items_record->order_items, true);
			$shipping_charge = ProductOrder::findOrFail($product_order_data[0]['product_order_id'])->shipping_charge ?? 0;

			$total_qty = 0;
			$grand_total_amount = 0;
			$return_items = [];
			$error_items = [];

			foreach ($request->product_id as $key => $value) {
				$product_id = $request->product_id[$key];

				if (!empty($request->price[$key])) {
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
						'unit_price' => $request->unit_price[$key],
						'price' => $request->price[$key],
						'customer_price' => $request->customer_price[$key],
						"customer_total_amount" => $request->customer_total_amount[$key],
						'quantity' => $request->quantity[$key],
						'total_amount' => $request->total_amount[$key],
						"customer_total_amount" => $request->customer_total_amount[$key],
					];

					if (isset($request->delete_check[$product_id]) && $request->delete_check[$product_id] == 1) {
						array_push($return_items, $return_item);
						$grand_total_amount += $request->total_amount[$key];
						$total_qty += $request->quantity[$key];
					}
				} else {
					$error_items[] = [
						'warehouse_id' => $product_order_data[0]['warehouse_id'],
						'customer_id' => $product_order_data[0]['customer_id'],
						'product_id' => $request->product_id[$key],
						'product_name' => $request->product_name[$key],
						'product_sku' => $request->product_sku[$key],
					];
				}
			}
			return $error_items;
			if (!empty($error_items)) {
				return redirect()->back()->with('error', 'Some items have missing prices. Please review the data.');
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
			];

			$created_order = ProductReturn::create($product_return);
			$created_order->product_return_item()->createMany($return_items);

			foreach ($return_items as $item) {
				$ord_item = ProductOrderItem::where('product_id', $item['product_id'])
					->where('product_order_id', $product_return['order_id'])
					->where('warehouse_id', $item['warehouse_id'])->first();

				if ($item['product_type'] == 3) {
					$combo_products = ComboProduct::where('combo_product_id', $item['product_id'])->get();
					foreach ($combo_products as $combo_item_data) {
						ProductPrice::where('product_id', $combo_item_data['product_id'])
							->where('warehouse_id', $item['warehouse_id'])
							->increment('quantity', $item['quantity']);
					}
				} else {
					ProductPrice::where('product_id', $item['product_id'])
						->where('warehouse_id', $item['warehouse_id'])
						->increment('quantity', $item['quantity']);
				}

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
						->update(['status' => 0]);
				} elseif ($ord_item->sale_quantity > $item['quantity']) {
					ProductOrderItem::where('product_order_id', $product_return['order_id'])
						->where('product_id', $item['product_id'])
						->update(['status' => 2]);
				}
			}

			ProductOrder::where('id', $product_return['order_id'])
				->decrement('total_qty', $product_return['total_qty'])
				->decrement('total_amount', $product_return['total_amount'])
				->decrement('sub_total', $product_return['total_amount'])
				->decrement('grand_total', $product_return['total_amount'])
				->decrement('due', $product_return['total_amount']);

			if ($request->deleveryChearge) {
				ProductOrder::where('id', $product_return['order_id'])
					->decrement('shipping_charge', $shipping_charge)
					->decrement('grand_total', $shipping_charge)
					->decrement('due', $shipping_charge);
			}

			// Clear temporary return items after processing
			$return_items_record->delete();
			$request->session()->forget('return_order_id');

			return redirect()->route('admin.sales.index')->with('success', 'Product Return Successfully!!!');
		}

		return redirect()->route('admin.sales.index')->with('error', 'Invalid product return request.');
	}

    public function store_return_product(Request $request)
    {

        $products = Session::get('return_product_order_data');
        // return $products;
        $total_qty = 0;
        $grand_total_amount = 0;

        $product_return_items = [];
        foreach ($products as $product) {
            $product_item = [
                'product_id' => $product['product_id'],
                'warehouse_id' => $request->warehouse_id,
                'customer_id' => $request->customer_id,
                'brand_id' => $product['brand_id'],
                'product_size_id' => $product['product_size_id'],
                'product_color_id' => $product['product_color_id'],
                'product_name' => $product['product_name'],
                'product_sku' => $product['product_sku'],
                'product_type' => $product['product_type'],
                'cost_price' => $product['cost_price'],
                'unit_price' => $product['price'],
                // 'unit_discount' => $product['price'] - $product['offer_price'],
                'price' => $product['price'],
                'customer_price' => $product['customer_price'],
                'quantity' => $product['quantity'],
                // 'total_discount' => $request->discounts,
                // 'tax_rate_id' => $request->tax_rate_id,
                // 'taxes_value' => ceil(($product['offer_price'] / 100) * $product['tax_rate']),
                'total_amount' => $product['price'] * $product['quantity'],
                'customer_total_amount' => $product['customer_price'] * $product['quantity']
            ];
            array_push($product_return_items, $product_item);

            $grand_total_amount += $product['price'] * $product['quantity'];
            $customer_grand_total_amount += $product['customer_price'] * $product['quantity'];
            $total_qty += $product['quantity'];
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
            'customer_total_amount' => $customer_grand_total_amount,

            'reference_no' => $request->reference_no,
            'return_date' => $request->return_date,
            'return_note' => $request->return_note,
            'reson_for_cancellation' => $request->reson_for_cancellation,

            // 'product_items' => $product_items


        ];

        $request->session()->forget('return_product_order_data');
        $request->session()->forget('return_order_warehouse_customer');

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
        }, 'warehouse'])->findOrFail($id);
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
        $returnItems = ProductReturn::with('product_return_item')->findOrFail($id);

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
        if ($search_result != "") {
            $result =  explode('-', $search_result);
        }
        // $search_result = ltrim($search_result,'0'); //it's also working
        $search_result = intval($result[2]);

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


  /*  public function return_order_details(Request $request)
    {
        if ($request->id != 0) {
            $order_details = ProductOrder::with(['warehouse', 'order_items'])
                ->find($request->id);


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
                    "customer_price" => $item->customer_price,
                    "quantity" => $item->quantity,
                    "old_quantity" => $item->quantity,
                    "total_discount" => $item->total_discount,
                    "total_amount" => $item->total_amount,
                    "customer_total_amount" => $item->customer_total_amount,
                    "is_checked" => 0,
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
	*/
	
	public function return_order_details(Request $request)
	{
		if ($request->id != 0) {
			$return_items_record = TemporaryOrderReturnItems::where('product_order_id', $request->id)->first();
			if(!empty($return_items_record)){
				TemporaryOrderReturnItems::where('product_order_id', $request->id)->delete();
			}
			$order_details = ProductOrder::with(['warehouse', 'order_items'])
				->find($request->id);

			$return_item_list = [];
			$request->session()->forget('return_order_id');
			
			

			foreach ($order_details->order_items as $item) {
				$return_item_list[] = [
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
					"customer_price" => $item->customer_price,
					"quantity" => $item->quantity,
					"old_quantity" => $item->quantity,
					"total_discount" => $item->total_discount,
					"total_amount" => $item->total_amount,
					"customer_total_amount" => $item->customer_total_amount,
					"is_checked" => 0,
				];
			}

			// Store in the database
			TemporaryOrderReturnItems::updateOrCreate(
				['product_order_id' => $request->id],
				['order_items' => json_encode($return_item_list)]
			);

			$data['warehouseId'] = $order_details->warehouse_id;
			$data['warehouseName'] = $order_details->warehouse->name;
			$data['customerId'] = $order_details->customer_id;
			$data['customerName'] = $order_details->name;

			// Retrieve data for rendering
			$order_details = $return_item_list;
			
			$request->session()->put('return_order_id', $request->id);
			

			$view = view('admin.pages.returns.return-list', compact('order_details'))->render();
			return response()->json(['html' => $view, 'data' => $data]);
		} else {
			TemporaryOrderReturnItems::where('product_order_id', $request->id)->delete();
			return 'Order Not Found!!!';
		}
	}

    /*function return_order_details_updated(Request $request)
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
                $return_customer_total_amount = $quantity * $returnItem['customer_price'];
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
                    "customer_price" => $returnItem['customer_price'],
                    "quantity" => $quantity,
                    "old_quantity" => $oldPrOrdItem->quantity,
                    "total_discount" => $returnItem['unit_discount'] * $quantity,
                    "total_amount" => $return_total_amount,
                    "customer_total_amount" => $return_customer_total_amount,
                    "is_checked" => $returnItem['is_checked'],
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
                    "customer_price" => $returnItem['customer_price'],
                    "quantity" => $returnItem['quantity'],
                    "old_quantity" => $oldPrOrdItem->quantity,
                    "total_discount" => $returnItem['total_discount'],
                    "total_amount" => $returnItem['total_amount'],
                    "customer_total_amount" => $returnItem['customer_total_amount'],
                    "is_checked" => $returnItem['is_checked'],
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
    }*/
	public function return_order_details_updated(Request $request)
	{
		$product_id = $request->product_id;
		$quantity = $request->return_quantity;

		// Fetch return data for the given product_order_id
		$return_order_id =  $request->session()->get('return_order_id');
		$return_items_record = TemporaryOrderReturnItems::where('product_order_id', $return_order_id)->first();

		if (!$return_items_record) {
			return response()->json(['message' => 'Order Not Found!!!'], 404);
		}

		$return_items = json_decode($return_items_record->order_items, true); // Decode JSON to array
		$cart_return_lists = [];

		foreach ($return_items as $returnItem) {
			// Get the original product order item for reference
			$oldPrOrdItem = ProductOrderItem::where('product_order_id', $returnItem['product_order_id'])
				->where('product_id', $returnItem['product_id'])
				->first();

			if ($returnItem['product_id'] == $product_id) {
				// Update quantity and recalculate amounts for the specific product
				$return_total_amount = $quantity * $returnItem['price'];
				$return_customer_total_amount = $quantity * $returnItem['customer_price'];

				$cart_return_list = [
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
					"customer_price" => $returnItem['customer_price'],
					"quantity" => $quantity,
					"old_quantity" => $oldPrOrdItem->quantity,
					"total_discount" => $returnItem['unit_discount'] * $quantity,
					"total_amount" => $return_total_amount,
					"customer_total_amount" => $return_customer_total_amount,
					"is_checked" => $returnItem['is_checked'],
				];
			} else {
				// Retain existing data for other products
				$cart_return_list = [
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
					"customer_price" => $returnItem['customer_price'],
					"quantity" => $returnItem['quantity'],
					"old_quantity" => $oldPrOrdItem->quantity,
					"total_discount" => $returnItem['total_discount'],
					"total_amount" => $returnItem['total_amount'],
					"customer_total_amount" => $returnItem['customer_total_amount'],
					"is_checked" => $returnItem['is_checked'],
				];
			}

			$cart_return_lists[] = $cart_return_list;
		}

		// Update the database record with the modified return items
		$return_items_record->update(['order_items' => json_encode($cart_return_lists)]);

		// Fetch updated return items for rendering
		$order_details = $cart_return_lists;

		if ($order_details) {
			$view = view('admin.pages.returns.return-list', compact('order_details'))->render();
			return response()->json(['html' => $view]);
		} else {
			return response()->json(['message' => 'Order Not Found!!!'], 404);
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
                    "old_quantity" => $returnItem['old_quantity'],
                    "total_discount" => $returnItem['total_discount'],
                    "total_amount" => $returnItem['total_amount'],
                    "is_checked" => $returnItem['is_checked'],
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

    /*function total_return_update_add_is_checked(Request $request)
    {
        $product_id = $request->product_id;

        //$order_details =  $request->session()->get('product_order_data');
		$return_order_id =  $request->session()->get('return_order_id');
		$return_items_record = TemporaryOrderReturnItems::where('product_order_id', $return_order_id)->first();

		if (!$return_items_record) {
			return response()->json(['message' => 'Order Not Found!!!'], 404);
		}

		$order_details = json_decode($return_items_record->order_items, true); // Decode JSON to array

        foreach ($order_details as $key => $returnItem) {
            if ($returnItem['product_id'] == $product_id) {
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
                    "old_quantity" => $returnItem['old_quantity'],
                    "total_discount" => $returnItem['total_discount'],
                    "total_amount" => $returnItem['total_amount'],
                    "is_checked" => 1,
                );
                $cart_return_lists[] = $cart_return_list;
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
                    "old_quantity" => $returnItem['old_quantity'],
                    "total_discount" => $returnItem['total_discount'],
                    "total_amount" => $returnItem['total_amount'],
                    "is_checked" => $returnItem['is_checked'],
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
    }*/
	function total_return_update_add_is_checked(Request $request)
	{
		$product_id = $request->product_id;

        //$order_details =  $request->session()->get('product_order_data');
		$return_order_id =  $request->session()->get('return_order_id');

		// Fetch return items record from TemporaryOrderReturnItems
		$return_items_record = TemporaryOrderReturnItems::where('product_order_id', $return_order_id)->first();

		if (!$return_items_record) {
			return response()->json(['message' => 'Order Not Found!!!'], 404);
		}

		// Decode the order_items JSON field into an array
		$order_details = json_decode($return_items_record->order_items, true);

		// Initialize an empty list for the updated return items
		$cart_return_lists = [];

		foreach ($order_details as $returnItem) {
			if ($returnItem['product_id'] == $request->product_id) {
				$cart_return_list = [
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
					"customer_price" => $returnItem['customer_price'],
					"quantity" => $returnItem['quantity'],
					"old_quantity" => $returnItem['quantity'], // Assuming old_quantity is initially equal to quantity
					"total_discount" => $returnItem['total_discount'],
					"total_amount" => $returnItem['total_amount'],
					"customer_total_amount" => $returnItem['customer_total_amount'],
					"is_checked" => 1, // Mark as checked
				];
			} else {
				$cart_return_list = [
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
					"customer_price" => $returnItem['customer_price'],
					"quantity" => $returnItem['quantity'],
					"old_quantity" => $returnItem['quantity'],
					"total_discount" => $returnItem['total_discount'],
					"total_amount" => $returnItem['total_amount'],
					"customer_total_amount" => $returnItem['customer_total_amount'],
					"is_checked" => $returnItem['is_checked'], // Keep original checked status
				];
			}
			$cart_return_lists[] = $cart_return_list;
		}

		// Save the updated list back to the database as JSON
		$return_items_record->order_items = json_encode($cart_return_lists);
		$return_items_record->save();
		
		$return_items_record = TemporaryOrderReturnItems::where('product_order_id', $return_order_id)->first();

		if (!$return_items_record) {
			return response()->json(['message' => 'Order Not Found!!!'], 404);
		}

		// Decode the order_items JSON field into an array
		$order_details = json_decode($return_items_record->order_items, true);

		// Render the updated return list
		$view = view('admin.pages.returns.return-list', compact('order_details'))->render();

		return response()->json(['html' => $view]);
	}

   /* public function returnTotalAmount(Request $request)
    {
        $return_list =   $request->session()->get('product_order_data');

        $data['quantity'] = 0;
        $data['amount'] = 0;
        foreach ($return_list as $key => $value) {

            $data['quantity'] +=  $value['quantity'];
            $data['amount'] +=  $value['total_amount'];
        }
        return response()->json($data);
    }*/
	
	public function returnTotalAmount(Request $request)
	{
		// Fetch the return items for the given product_order_id
		$return_order_id =  $request->session()->get('return_order_id');
		$return_list = TemporaryOrderReturnItems::where('product_order_id', $return_order_id)->first();

		// Initialize response data
		$data['quantity'] = 0;
		$data['amount'] = 0;

		// Check if return list exists
		if ($return_list) {
			$order_items = json_decode($return_list->order_items, true); // Decode JSON to array

			foreach ($order_items as $item) {
				$data['quantity'] += $item['quantity'];
				$data['amount'] += $item['total_amount'];
			}
		}

		return response()->json($data);
	}
	

    public function product_return_session_destroy(Request $request)
    {
        $request->session()->forget('product_order_data');
        return back()->with('info', 'Reset successfully!');
    }

    public function return_products_modal(Request $request, $id)
    {
        $return_details = ProductReturn::with(['product_return_item' => function ($query) {
            $query->with('product');
        }, 'warehouse'])->findOrFail($request->id);
        $view = view('admin.pages.returns.show-modal', compact('return_details'))->render();
        return response()->json(['html' => $view]);
    }

    // single product return methods //
    public function search_order_item_details(Request $request)
    {

        $product_id = $request->id;
        $warehouse_id = $request->warehouse_id;
        $return_quantity = $request->sale_quantity;
        $customer_id = $request->customer_id;
        $return_price = $request->sale_price;
        $type = $request->type;
        // return $product_id;

        // $isOrdItem = ProductOrderItem::where('warehouse_id', $warehouse_id)
        // ->where('product_id', $product_id)
        // ->where('customer_id', $customer_id)->first();

        $isOrdItem = DB::table('product_orders')
            ->join('product_order_items', 'product_orders.id', '=', 'product_order_items.product_order_id')
            ->select('product_order_items.*', 'product_order_items.customer_id')
            ->where('product_orders.warehouse_id', $warehouse_id)
            ->where('product_order_items.product_id', $product_id)
            ->where('product_orders.customer_id', $customer_id)
            ->first();

        if ($isOrdItem) {
            $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
                ->where('products.id', $isOrdItem->product_id)->where('product_prices.warehouse_id', $isOrdItem->warehouse_id)
                ->first();
            if ($product_details) {
                $return_order_warehouse_customer = $request->session()->get('return_order_warehouse_customer');
                if (!$return_order_warehouse_customer) {
                    $return_order_warehouse_customers = array(

                        "warehouse_id" => $warehouse_id,
                        "customer_id" => $customer_id,

                    );
                    $request->session()->put('return_order_warehouse_customer', $return_order_warehouse_customers);
                }

                $cart_list = $request->session()->get('return_product_order_data');
                if (!$cart_list) {

                    $cart_product_list[] = array(
                        "product_order_id" => NULL,
                        "warehouse_id" => $warehouse_id,
                        "customer_id" => $customer_id,
                        "product_id" => $product_details->product_id,

                        "product_name" => $product_details->name,
                        "product_sku" => $product_details->sku,
                        "product_type" => $product_details->product_type,

                        "brand_id" => $product_details->brand_id,
                        "product_size_id" => $product_details->product_size_id,
                        "product_color_id" => $product_details->product_color_id,

                        "cost_price" => $product_details->cost_price,
                        "unit_price" => $product_details->unit_price,
                        "unit_discount" => $product_details->unit_discount,
                        "price" => $product_details->price,
                        "quantity" => $return_quantity,
                        "old_quantity" => $product_details->quantity,
                        "total_discount" => $product_details->total_discount,
                        "total_amount" => $product_details->total_amount,
                    );
                    $request->session()->put('return_product_order_data', $cart_product_list);
                } else {

                    $product_has = 0;
                    $cart_product_list_pp = Session::get('return_product_order_data');
                    foreach ($cart_list as $key => $value) {

                        if ($cart_product_list_pp[$key]['product_id'] == $product_id && $cart_product_list_pp[$key]['warehouse_id'] == $warehouse_id) {

                            if ($type == 1) {
                                $return_quantity = $cart_product_list_pp[$key]['quantity'] + 1;
                            } elseif ($type == 2) {
                                $return_quantity = $return_quantity;
                            }


                            $cart_product_list_ar = array(
                                "product_order_id" => NULL,
                                "warehouse_id" => $warehouse_id,
                                "customer_id" => $value['customer_id'],
                                "product_id" => $value['product_id'],

                                "product_name" => $value['product_name'],
                                "product_sku" => $value['product_sku'],
                                "product_type" => $value['product_type'],

                                "brand_id" => $value['brand_id'],
                                "product_size_id" => $value['product_size_id'],
                                "product_color_id" => $value['product_color_id'],

                                "cost_price" => $value['cost_price'],
                                "unit_price" => $value['unit_price'],
                                "unit_discount" => $value['unit_discount'],
                                "price" => $return_price,
                                "quantity" => $return_quantity,
                                "old_quantity" => $value['quantity'],
                                "total_discount" => $value['total_discount'],
                                "total_amount" => $value['total_amount'],
                            );


                            $product_has = 1;
                        } else {

                            $cart_product_list_ar = array(
                                "product_order_id" => NULL,
                                "warehouse_id" => $cart_product_list_pp[$key]['warehouse_id'],
                                "customer_id" => $cart_product_list_pp[$key]['customer_id'],
                                "product_id" => $cart_product_list_pp[$key]['product_id'],
                                "product_name" => $cart_product_list_pp[$key]['product_name'],
                                "product_sku" => $cart_product_list_pp[$key]['product_sku'],
                                "product_type" => $cart_product_list_pp[$key]['product_type'],
                                "brand_id" => $cart_product_list_pp[$key]['brand_id'],
                                "product_size_id" => $cart_product_list_pp[$key]['product_size_id'],
                                "product_color_id" => $cart_product_list_pp[$key]['product_color_id'],
                                "cost_price" => $cart_product_list_pp[$key]['cost_price'],
                                "unit_price" => $cart_product_list_pp[$key]['unit_price'],
                                "unit_discount" => $cart_product_list_pp[$key]['unit_discount'],
                                "price" => $cart_product_list_pp[$key]['price'],
                                "quantity" =>  $cart_product_list_pp[$key]['quantity'],
                                "old_quantity" => $cart_product_list_pp[$key]['old_quantity'],
                                "total_discount" => $cart_product_list_pp[$key]['total_discount'],
                                "total_amount" => $cart_product_list_pp[$key]['total_amount'],
                            );
                        }
                        $cart_product_list[] = $cart_product_list_ar;
                    }

                    $request->session()->forget('return_product_order_data');

                    $request->session()->put('return_product_order_data', $cart_product_list);

                    if ($product_has == 0) {
                        $cart_product_list = array(
                            "product_order_id" => NULL,
                            "warehouse_id" => $warehouse_id,
                            "customer_id" => $customer_id,
                            "product_id" => $product_details->product_id,

                            "product_name" => $product_details->name,
                            "product_sku" => $product_details->sku,
                            "product_type" => $product_details->product_type,

                            "brand_id" => $product_details->brand_id,
                            "product_size_id" => $product_details->product_size_id,
                            "product_color_id" => $product_details->product_color_id,

                            "cost_price" => $product_details->cost_price,
                            "unit_price" => $product_details->unit_price,
                            "unit_discount" => $product_details->unit_discount,
                            "price" => $product_details->price,
                            "quantity" => $return_quantity,
                            "old_quantity" => $product_details->quantity,
                            "total_discount" => $product_details->total_discount,
                            "total_amount" => $product_details->total_amount,
                        );
                        $request->session()->push('return_product_order_data', $cart_product_list);
                    }
                }
                // $cart_product_list = $request->session()->get('return_product_order_data');
                // return $cart_product_list;

                return response()->json($product_details);
            } else {
                //$request->session()->forget('return_product_order_data');

                $msg = ['msg' => "Order Item not found!", 'data' => 0];
                return response()->json($msg);
            }
        } else {
            //$request->session()->forget('return_product_order_data');

            $msg = ['msg' => "Item not found for Order on this warehouse and customer", 'data' => 0];
            return response()->json($msg);
        }
        // return  $product_details;

    }

    public function return_cart_product_delete(Request $request)
    {
        $product_id = $request->product_id;
        // $customer_id = $request->customer_id;
        $cart_list = $request->session()->get('return_product_order_data');
        if (!$cart_list) {
            $request->session()->forget('return_product_order_data');
            return 0;
        } else {
            $cart_product_list_pp = Session::get('return_product_order_data');
            foreach ($cart_list as $key => $value) {

                if ($cart_product_list_pp[$key]['product_id'] == $product_id) {
                } else {

                    $cart_product_list_ar = array(
                        "product_order_id" => NULL,
                        "warehouse_id" => $cart_product_list_pp[$key]['warehouse_id'],
                        "customer_id" => $cart_product_list_pp[$key]['customer_id'],
                        "product_id" => $cart_product_list_pp[$key]['product_id'],
                        "product_name" => $cart_product_list_pp[$key]['product_name'],
                        "product_sku" => $cart_product_list_pp[$key]['product_sku'],
                        "product_type" => $cart_product_list_pp[$key]['product_type'],
                        "brand_id" => $cart_product_list_pp[$key]['brand_id'],
                        "product_size_id" => $cart_product_list_pp[$key]['product_size_id'],
                        "product_color_id" => $cart_product_list_pp[$key]['product_color_id'],
                        "cost_price" => $cart_product_list_pp[$key]['cost_price'],
                        "unit_price" => $cart_product_list_pp[$key]['unit_price'],
                        "unit_discount" => $cart_product_list_pp[$key]['unit_discount'],
                        "price" => $cart_product_list_pp[$key]['price'],
                        "quantity" => $cart_product_list_pp[$key]['quantity'],
                        "old_quantity" => $cart_product_list_pp[$key]['old_quantity'],
                        "total_discount" => $cart_product_list_pp[$key]['total_discount'],
                        "total_amount" => $cart_product_list_pp[$key]['total_amount'],
                    );
                    $cart_product_list[] = $cart_product_list_ar;
                }
            }
            $request->session()->forget('return_product_order_data');

            $request->session()->put('return_product_order_data', $cart_product_list);
            return response()->json($cart_product_list);
        }
    }

    public function return_get_total_amount_quantity(Request $request)
    {
        $cart_list = $request->session()->get('return_product_order_data');

        $data['return_quantity'] = 0;
        $data['return_amount'] = 0;

        foreach ($cart_list as $key => $value) {
            $data['return_quantity'] +=  $value['quantity'];
            $data['return_amount'] +=  $value['quantity'] * $value['price'];
        }
        return response()->json($data);
        // return $amount;
    }
    public function single_product_return_session_destroy(Request $request)
    {
        $request->session()->forget('return_product_order_data');
        $request->session()->forget('return_order_warehouse_customer');
        return back()->with('info', 'Reset successfully!');
    }
}
