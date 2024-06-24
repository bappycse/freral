<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\CustomerPayment;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductPrice;
use App\Models\Suspense;
use App\Models\TaxRate;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class PosController extends Controller
{
    // function __construct()
    // {
        // $this->middleware('permission:pos-list|pos-create|pos-edit|pos-delete', ['only' => ['index', 'show']]);
        // $this->middleware('permission:pos-create', ['only' => ['create', 'store']]);
        // $this->middleware('permission:pos-edit', ['only' => ['edit', 'update']]);
        // $this->middleware('permission:pos-delete', ['only' => ['destroy']]);
    // }


    public function index()
    {
        $warehouses = Warehouse::all();
        $pos_orders =  ProductOrder::orderBy('id', 'DESC')
            ->where('pos', 1)
            ->get();
		//echo "<pre>";print_r($pos_orders);echo "</pre>";exit;
        return view('admin.pages.pos.index', compact('pos_orders', 'warehouses'));
    }
    public function getDataByWarehouse($warehouse_id)
    {
        $warehouses = Warehouse::all();
        $pos_orders = ProductOrder::orderBy('id', 'DESC')
            ->with(['order_items', 'user', 'customer'])
            ->where('pos', 1)
            ->where('warehouse_id', $warehouse_id)
            ->get();
        return view('admin.pages.pos.index', compact('pos_orders', 'warehouses'));
    }
    public function create()
    {
        $data['taxes'] = TaxRate::where('status', 1)->orderBy('name', 'ASC')->get();
        $data['customers'] = Customer::where('status', 1)->orderBy('name', 'ASC')->get();

        $data['users'] = User::where('status', 1)->get();
        $data['warehouses'] = Warehouse::where('status', 1)->get();
        $data['brands'] = Brand::where('status', 1)->latest()->get();
        $data['catgories'] = Category::where('status', 1)->where('parent_id', NULL)->latest()->get();
        $data['sub_catgories'] = Category::where('status', 1)->whereNotNull('parent_id')->latest()->get();

        if (Auth::user()->warehouse_id) {
            $warehouse_id = Auth::user()->warehouse_id;
        } else {
            $warehouse_id = 1;
        }

        //$product_ids = ProductPrice::where('warehouse_id', $warehouse_id)->where('quantity', '>', 0)->get('product_id');
        //$data['products'] = Product::with('productImage')->whereIn('id', $product_ids)->where('status', 1)->orderBy('id', 'desc')->paginate(8);;
        $data['products'] =array();
		return view('admin.pages.pos.create', compact('data'));
    }


    public function store(Request $request)
    {
        // return $request->all();
        $total_qty = $request->quantity1;
        $taxes_value =  $request->taxes_value ? $request->taxes_value : 0;
        $shipping = $request->shipping ? $request->shipping : 0;
        $total = $request->sub_total_amount + $taxes_value + $shipping;
        $order_discount = $request->ord_discount ? $request->ord_discount : 0;
        // $tax_id = $request->taxes_id;
        // $tax = TaxRate::where('id', $tax_id)->pluck('rate')->first();
        $grand_total = $total - $order_discount;
        // $taxes_value = ceil(($total * $tax) / 100);
        // $grand_total_2 = ceil(($grand_total) / 100 + $grand_total) + $shipping;

        $customer_id = $request->customer_id;
        $customer = Customer::findOrFail($customer_id);
        $customer_details = CustomerAddress::where('customer_id', $customer_id)->first();
        if($grand_total > $request->total_payment){
            $payment_status = 0;
        }elseif($grand_total = $request->total_payment){
            $payment_status = 1;
        }else{
            $payment_status = 2;
        }
        if (Session::has('pos_product_list')) {
            $products = Session::get('pos_product_list');
            // return $products;
            $product_items = [];
            foreach ($products as $product) {

                $product_item = [
                    'product_id' => $product['product_id'],
                    'warehouse_id' => intval($product['warehouse_id']),
                    'customer_id' => $request->customer_id,
                    'brand_id' => $product['brand_id'],
                    'product_name' => $product['name'],
                    'product_sku' => $product['sku'],
                    'product_type' => $product['product_type'],
                    'cost_price' => $product['cost_price'],
                    'product_size_id' => $product['product_size_id'],
                    'product_color_id' => $product['product_color_id'],

                    'unit_price' => $product['price'],
                    'price' => $product['sale_price'],
                    'quantity' => $product['sale_quantity'],
                    'sale_quantity' => $product['sale_quantity'],
                    'total_amount' => $product['sale_price'] * $product['sale_quantity'],
                ];
                array_push($product_items, $product_item);
            }

        $product_order = [
                'customer_id' => $request->customer_id,
                'biller_id' => Auth::user()->id,
                'warehouse_id' => $request->warehouse_id,
                'web_id' => $request->web_id,

                'division_id' => $customer_details ? $customer_details->division_id : NUll,
                'district_id' => $customer_details ? $customer_details->district_id : NUll,
                'area_id' => $customer_details ? $customer_details->area_id : NUll,

                'billing_division_id' => $customer_details ? $customer_details->division_id : NUll,
                'billing_district_id' => $customer_details ? $customer_details->district_id : NUll,
                'billing_area_id' => $customer_details ? $customer_details->area_id : NUll,

                'customer_type' => 'register',
                'pos' => 1,

                'name' => $customer->name,
                'phone' => $customer->phone,
                'email' => $customer->email,
                'address' => $customer_details ? $customer_details->address : NUll,
                'company' => NUll,

                'billing_name' => $customer_details ? $customer_details->name : NUll,
                'billing_phone' => $customer_details ? $customer_details->phone : NUll,
                'billing_email' => $customer_details ? $customer_details->email : NUll,
                'billing_address' => $customer_details ? $customer_details->address : NUll,
                'billing_company' => NUll,

                'tax_rate_id' => $request->taxes,
                'taxes_value' => $request->taxes_value,

                'reference_no' => $request->reference_no,
                'total_qty' => $total_qty,

                'total_amount' => $request->sub_total_amount,
                'shipping_charge' => $shipping,
                'sub_total' => $total,
                'order_discount' => $order_discount,
                'grand_total' => $grand_total,

                'paid' => $request->total_payment ? $request->total_payment : 0,
                'due' => $grand_total - $request->total_payment,

                'order_status' => 5,
                'payment_term' => 'Cash',
                'payment_status' => $payment_status,

                'order_date' => date('Y-m-d'),
                'sale_note' => $request->sale_note,
                'staff_note' => $request->staff_note,
                'created_by' => Auth::user()->id,
                // 'product_items' => $product_items


            ];

            $checkQty = 1;
            $sku_list = "";
            foreach ($product_items as $item) {
                $result = ProductPrice::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $item['warehouse_id'])->first();

                if ($item['quantity'] > $result->quantity) {
                    $checkQty = 0;
                    $sku_list .= $item['product_sku'];
                    $sku_list .= ",";
                }
            }

            if ($checkQty == 1) {

                $created_order = ProductOrder::create($product_order);
                $created_order->order_items()->createMany($product_items);

                // $extrastr = $created_order->id;
                // if (strlen($created_order->id) < 6) {
                //     $extrastr = substr('000000', 0, floor(6 - strlen($created_order->id)));
                // }
                // $ordId = 'ORD-' . date('Ymd', strtotime($request->order_date)) . '-' . $extrastr . $created_order->id;

                foreach ($request->amount as $key => $value) {
                    $customer_payment = [
                        'customer_id' => $request->customer_id,
                        'sales_id' => $created_order->id,
                        'amount' => $request->amount[$key],
                        'date' => now(),
                        'paid_by' => $request->paid_by[$key],
                        'pcc_no' => $request->pcc_no[$key],
                        'pcc_holder' => $request->pcc_holder[$key],
                        'phone' => $request->phone[$key],
                        'cheque_no' => $request->cheque_no[$key],
                        'gift_card_no' => $request->gift_card_no[$key],
                        'mobile_banking' => $request->mobile_banking[$key],
                        'note' => $request->note[$key],
                        'status' => 1,
                    ];
                    CustomerPayment::create($customer_payment);
                }

                foreach ($product_items as $item) {
                    // return  $item['product_id'];
                    ProductPrice::where('product_id', $item['product_id'])
                        ->where('warehouse_id', $item['warehouse_id'])
                        ->decrement('quantity', $item['quantity']);
                }

                $request->session()->forget('pos_product_list');
                $request->session()->forget('pos_warehouse_customer');
                return redirect()->route('admin.sales.index')
                    ->with('success', 'Product Sale Successfully!!!');
            } else {
                return redirect()->route('admin.pos.create')->with("error", "sku $sku_list Out of Stock recently!!!");
            }
        } else {
            $request->session()->forget('pos_product_list');
            $request->session()->forget('pos_warehouse_customer');

            return redirect()->back()->with('error', 'Plese add minimum one items !!!');
        }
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

        $view = view('admin.pages.pos.show', compact('result'))->render();
        return response()->json(['html' => $view]);
    }

    public function printInvoice(Request $request, $id)
    {
        $result = ProductOrder::with(['order_items' => function ($query) {
            $query->orderBy('id', 'DESC');
        }, 'user', 'area', 'district', 'warehouse', 'customer'])
            ->where('pos', 1)
            ->findOrFail($request->id);
        return view('admin.pages.pos.printInvoice', compact('result'));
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
            $view = view('admin.pages.pos.pos-sale-product', compact('data'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function search_product_details(Request $request)
    {

        $product_id = $request->id;
        $warehouse_id = $request->warehouse_id;
        $web_id = $request->web_id;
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
			if($web_id==2){
				if (!$pos_list) {
					// return strtotime($product_details->offer_end_date);
					if (strtotime($product_details->offer_start_date_2)  <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date_2) >= strtotime(date('Y-m-d'))) {
						$offer_price = $product_details->offer_price_2;
						$sale_price = $product_details->offer_price_2;
					} else {
						$sale_price = $product_details->price_2;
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
						"price" => $product_details->price_2,
						"sale_price" => $sale_price,
						"offer_price" => $offer_price,
						"quantity" => $product_details->quantity,
						"sale_quantity" => $sale_quantity,
						"tax_rate" => $product_details->tax_rate,
						"offer_start_date" => $product_details->offer_start_date_2,
						"offer_end_date" => $product_details->offer_end_date_2,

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
											$offer_price = $product_details->offer_price_2;
										} else {
											$offer_price = $product_details->price_2;
										}
										$sale_price = $offer_price;
									}
								} else {
									$sale_price = $product_details->price_2;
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
								"price" => $product_details->price_2,
								"sale_price" => $sale_price,
								"offer_price" => $sale_price,
								"quantity" => $product_details->quantity,
								"sale_quantity" => $sale_quantity,
								"tax_rate" => $product_details->tax_rate,
								"offer_start_date" => $product_details->offer_start_date_2,
								"offer_end_date" => $product_details->offer_end_date_2,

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
							"price" => $product_details->price_2,
							"sale_price" => $product_details->price_2,
							"offer_price" => $product_details->offer_price_2,
							"quantity" => $product_details->quantity,
							"sale_quantity" => $sale_quantity,
							"tax_rate" => $product_details->tax_rate,
							"offer_start_date" => $product_details->offer_start_date_2,
							"offer_end_date" => $product_details->offer_end_date_2,

							"customer_id" => $customer_id,
						);
						$request->session()->push('pos_product_list', $pos_product_list);
					}
				}
			}else{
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

			}
            //$request->session()->forget('pos_product_list');

            //return $pos_product_list;

            return response()->json($product_details);
        } else {
            // $request->session()->forget('pos_warehouse_customer');
            // $request->session()->forget('pos_product_list');

            $msg = ['msg' => "Quantity not found!", 'data' => 0];
            return response()->json($msg);
        }
    }

    public function product_delete(Request $request)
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

    public function get_total_amount_quantity(Request $request)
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
public function testroute(){
    return 'Testing here';
}
    
}
