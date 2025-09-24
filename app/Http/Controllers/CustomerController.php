<?php

namespace App\Http\Controllers;

use App\Exports\CustomerBalanceReportExport;
use App\Exports\CustomerReturnReportExport;
use App\Exports\CustomerSalesReportExport;
use App\Models\Area;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\CustomerPayment;
use App\Models\CustomerPoint;
use App\Models\District;
use App\Models\Division;
use App\Models\ProductOrder;
use App\Models\ProductReturn;
use App\Models\Quotation;
use App\Models\Warehouse;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\ProductOrderItem;
use App\Models\TaxRate;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use PDF;

class CustomerController extends Controller
{
    function __construct()
    {
        //permission for customers
        $this->middleware('permission:customers-list|customers-create|customers-edit|customers-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:customers-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:customers-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:customers-delete', ['only' => ['destroy']]);
        
        //permission for customers points
        $this->middleware('permission:customer-points',['only' => ['getAllCustomersPoints']]);
    }
    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 100;

        $customers_query = Customer::query();

        if ($request->customer_id) {
            $customers_query->where('id',  $request->customer_id);
        }
        if ($request->name && $request->customer_id == null) {
            $customers_query->where('name', 'LIKE', '%' . $request->name . '%');
        }
        if ($request->email) {
            $customers_query->where('email', $request->email);
        }
        if ($request->phone) {
            $customers_query->where('phone', $request->phone);
        }

        $customers = $customers_query->orderBy('id', 'DESC')
            ->paginate($per_page)
            ->withQueryString();

        $districts = District::orderBy('district_name', 'ASC')->get();

        return view('admin.pages.people.customer.index', compact('customers', 'districts'));
    }

    // public function getDistrictsByDivision(Request $request){
    //     $data=$request->all();
    //     $districts=DB::table('districts')
    //     ->where('districts.division_id','=',$data['division'])
    //     ->select('id','district_name')
    //     ->get();
    //     return Response::json($districts);
    // }


    public function create()
    {
        //
    }


    public function store(Request $request, Customer $customer)
    {
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required|unique:customers',
            'address' => 'required',
            'district_id' => 'required',
            'area_id' => 'required',
        ]);

        $customer_details = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'district_id' => $request->district_id,
            'area_id' => $request->area_id,
            'zip' => $request->zip,
        ];

        $customerData = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            // 'customer_details' => $customer_details
        ];

        // $customer->save();

        $created_customer = Customer::create($customerData);
        $created_customer->customer_address()->create($customer_details);
        return redirect()->route('admin.customers.index')->with('success', 'Customer Added Successfully');
    }


    public function show(Request $request, $id)
    {
        $result = Customer::with('customer_address', 'customer_address.division', 'customer_address.district', 'customer_address.area')
            ->findOrFail($request->id);
        $customer_point_earn = CustomerPoint::where('customer_id', $request->id)->sum('earned_point');
        $customer_point_use = CustomerPoint::where('customer_id', $request->id)->sum('used_point');
        //return $customer_point;

        $view = view('admin.pages.people.customer.customer-details', compact('result', 'customer_point_earn', 'customer_point_use'))->render();
        return response()->json(['html' => $view]);
    }

    public function edit(request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $customer = Customer::with('customer_address', 'customer_address.division', 'customer_address.district', 'customer_address.area')
                ->findOrFail($id);
            $districts = District::orderBy('district_name', 'ASC')->get();

            $view = view('admin.pages.people.customer.updateform', compact('customer', 'districts'))->render();
            return response()->json(['html' => $view]);
        }
    }


    public function update(Request $request, $id)
    {
        // return $request->all();
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required|unique:customers,phone,' . $id,
            'address' => 'required',
            'district_id' => 'required',
        ]);
        $customer_details = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'district_id' => $request->district_id,
            'area_id' => $request->area_id,
            'zip' => $request->zip,
        ];

        $customerData = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ];

        // $customer->save();

        $customer = Customer::find($id);
        $customer->update($customerData);
        $customer_address = CustomerAddress::where('customer_id', $id)->first();
        if ($customer_address) {
            CustomerAddress::where('customer_id', $id)->update($customer_details);
        } else {
            $customer->customer_address()->create($customer_details);
        }
        return redirect()->route('admin.customers.index')->with('info', 'Customer Updated Successfully!');
    }

    public function destroy($id)
    {
        // $customer = Customer::findOrFail($id);
        $customer_payment = CustomerPayment::where('customer_id', $id)->first();
        $sale = ProductOrder::where('customer_id', $id)->first();
        if ($sale || $customer_payment) {
            return redirect()->back()->with('error', 'Action failed! customer have sales!');
        } else {
            Customer::destroy($id);
            return redirect()->back()->with('error', 'Customer Deleted successfully!');
        }
    }
    public function activeInactive(Request $request)
    {
        $this->validate($request, [
            'status' => 'required'
        ]);
        Customer::findOrFail($request->customer_id)->update(array('status' => $request->status));
        return redirect()->back()
            ->with('info', 'Customer Status change successfully');
    }
    public function getAllDetails(Request $request, $id)
    {
        $customer = Customer::find($id);

        $data['sales'] = ProductOrder::where('customer_id', $id)
            ->with(['product_return' => function ($q) {
                $q->groupBy('order_id')
                    ->selectRaw('*, sum(total_amount) as order_return_amount');
            }, 'customer_payment' => function ($q) {
                $q->groupBy('sales_id')
                    ->selectRaw('*, sum(amount) as order_payment_amount');
            }, 'warehouse', 'user'])->get();

        $data['return_without_order_id'] = ProductReturn::with('product_return_item')->where('customer_id', $id)
            ->where('order_id', NULL)->where('deleted_at',null)->get();

        $data['payment_without_order_id'] = CustomerPayment::where('customer_id', $id)->where('deleted_at',null)
            ->where('sales_id', NULL)->get();

        // $data['total_amount'] = ProductOrder::where('customer_id', $id)->sum('grand_total');
        $data['total_return_amount'] = ProductReturn::where('customer_id', $id)->where('deleted_at',null)->sum('total_amount');
        $data['total_payment_amount'] = CustomerPayment::where('customer_id', $id)->where('deleted_at',null)->sum('amount');

        // $data['total_sales'] = ProductOrder::where('customer_id', $id)->count('customer_id');
        $data['total_quotations'] = Quotation::where('customer_id', $id)->count('customer_id');
        $data['total_return'] = ProductReturn::where('customer_id', $id)->where('deleted_at',null)->count('customer_id');
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();

        // $data['sales'] =   $data['customer_payment'];
        // $data['sales'] =  ProductOrder::where('customer_id', $id)
        // ->with('warehouse', 'user')->get();
        $data['total_amount'] =  $data['sales']->where('order_status', '!=', 0)->sum('grand_total');
        $data['total_sales'] =  $data['sales']->where('order_status', '!=', 0)->count('customer_id');

        $data['return'] = ProductReturn::where('customer_id', $id)
            ->where('deleted_at',null)->with('order', 'warehouse')->get();
        return view('admin.pages.people.customer.all-details', compact('data', 'customer'));
    }

    public function salesReport(Request $request)
    {
        $customer = Customer::find($request->customer_id);

        $data['customer_payment'] = ProductOrder::where('customer_id', $request->customer_id)
            ->with(['product_return' => function ($q) {
                $q->groupBy('order_id')
                    ->selectRaw('*, sum(total_amount) as order_return_amount');
            }, 'customer_payment' => function ($q) {
                $q->groupBy('sales_id')
                    ->selectRaw('*, sum(amount) as order_payment_amount');
            }])->get();

        $data['return_without_order_id'] = ProductReturn::with('product_return_item')
            ->where('customer_id', $request->customer_id)
            ->where('order_id', NULL)->get();

        $data['payment_without_order_id'] = CustomerPayment::where('customer_id', $request->customer_id)
            ->where('sales_id', NULL)->get();

        $data['total_amount'] = ProductOrder::where('customer_id', $request->customer_id)->sum('grand_total');
        $data['total_return_amount'] = ProductReturn::where('customer_id', $request->customer_id)->sum('total_amount');
        $data['total_payment_amount'] = CustomerPayment::where('customer_id', $request->customer_id)->sum('amount');

        $data['total_sales'] = ProductOrder::where('customer_id', $request->customer_id)->count('customer_id');
        $data['total_quotations'] = Quotation::where('customer_id', $request->customer_id)->count('customer_id');
        $data['total_return'] = ProductReturn::where('customer_id', $request->customer_id)->count('customer_id');
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();

        $data['sales'] =  ProductOrder::where('customer_id', $request->customer_id)
            ->with('warehouse', 'user')
            ->withFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->order_status
            )->get();

        $data['return'] = ProductReturn::where('customer_id', $request->customer_id)
            ->with('order', 'warehouse')->get();

        return view('admin.pages.people.customer.all-details', compact('data', 'customer'));
    }


    //customer sales edit

    public function editDetails(Request $request, $id)
    {
        // return 'hi';
        $customer = Customer::find($id);

        $product_orders = ProductOrder::with('order_items', 'warehouse')->where('id', $id)->first();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();
        $district = District::orderBy('id', 'ASC')->get();
        $order_district_id = ProductOrder::where('id', $id)->pluck('district_id')->first();
        $order_district_area = Area::where('district_id', $order_district_id)->orderBy('name', 'ASC')->get();

        if (Session::has('update_cart_product_list')) {
            $request->session()->forget('update_cart_product_list');
        }


        foreach ($product_orders->order_items as  $item) {
            $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
                ->where('products.id', $item->product_id)
                ->where('product_prices.warehouse_id', $item->warehouse_id)->first();

            $update_cart_product_list[] = array(
                "product_id" => $item->product_id,
                "warehouse_id" => $item->warehouse_id,
                "brand_id" => $item->brand_id,
                "product_size_id" => $item->product_size_id,
                "product_color_id" => $item->product_color_id,
                "name" => $item->product_name,
                "sku" => $item->product_sku,
                "product_type" => $item->product_type,

                "cost_price" => $item->cost_price,
                "price" => $item->unit_price,
                "sale_price" => $item->price,
                "unit_discount" =>  $item->unit_discount,
                "offer_price" => $product_details->offer_price ? $product_details->offer_price : 0,

                "available_quantity" => $product_details->quantity,
                "quantity" => $item->quantity,
                "sale_quantity" => $item->sale_quantity,

                "tax_rate" => $item->tax_rate,
                "offer_start_date" => $item->offer_start_date,
                "offer_end_date" => $item->offer_end_date,

                "customer_id" => $product_orders->customer_id,
            );

            $request->session()->put('update_cart_product_list', $update_cart_product_list);
        }
        // return session()->get('update_cart_product_list');

        return view('admin.pages.people.customer.edit_sale_details', compact('product_orders', 'taxes', 'district', 'order_district_area', 'customer'));
    }


    // sales details update
    public function updateDetails(Request $request, $id)
    {
        // return 'all ok';
        //print_r($request);exit;
        $customer = Customer::find($id);

        $total_qty = $request->quantity1;
        $sub_total = $request->sub_total_amount;
        $shipping = $request->shipping_charge ? $request->shipping_charge : 0;
        $order_discount = $request->order_discount ? $request->order_discount : 0;
        $tax_id = $request->taxes_id;
        $taxes_value = $request->taxes_value ? $request->taxes_value : 0;
        $coupon_discount_amount = 0;

        $tax = TaxRate::where('id', $tax_id)->pluck('rate')->first();

        $customer_details = CustomerAddress::where('customer_id', $request->customer_id)->first();

        $old_order_data = ProductOrder::find($id);

        if (Session::has('update_cart_product_list')) {
            $products = Session::get('update_cart_product_list');

            $unit_price = 0;
            $item_Qty = 0;

            $product_items = [];
            $total_price_value = 0;
            foreach ($products as $product) {
                $product_item = [
                    'product_id' => $product['product_id'],
                    'warehouse_id' => $request->warehouse_id,
                    'customer_id' => $request->customer_id,
                    'brand_id' => $product['brand_id'],
                    'product_name' => $product['name'],
                    'product_sku' => $product['sku'],
                    'product_type' => $product['product_type'],
                    'cost_price' => $product['cost_price'],

                    'product_size_id' => $product['product_size_id'],
                    'product_color_id' => $product['product_color_id'],

                    'unit_price' => $product['price'],
                    // 'unit_discount' => $product['unit_discount'],
                    'price' => $product['sale_price'],
                    'quantity' => $product['quantity'],
                    'sale_quantity' => $product['quantity'],
                    'sale_quantity_main' => $product['sale_quantity'],
                    'discount' => $request->discounts,
                    // 'tax_rate_id' => $request->taxes_id,
                    // 'taxes_value' => ceil(($product['sale_price'] / 100) * $product['tax_rate']),
                    'total_amount' => $product['sale_price'] * $product['quantity'],

                ];

                array_push($product_items, $product_item);

                $unit_price += $product['price'];
                $item_Qty += $product['quantity'];
                $without_discount_total_amount = $unit_price * $item_Qty;
                $total_price_value = $total_price_value + ($product['sale_price'] * $product['quantity']);
            }

            // if ($request->hasfile('attachment')) {
            //     $attachment = $request->file('attachment');
            //     $folder = 'files';
            //     $data['attachment'] = $this->uploadLocal($attachment, null, $folder);
            // }


            $sub_total = $request->sub_total_amount + $taxes_value;
            $due_total = $request->due;
            if ($old_order_data->coupon_code != '' && $old_order_data->coupon_code != 0.00) {
                $couponData = Coupon::where('coupon_code', $old_order_data->coupon_code)->first();
                if ($couponData->coupon_type == 'percentage') {
                    $coupon_discount_amount = floor(($total_price_value / 100) * $couponData->value);
                    $sub_total = $sub_total - $coupon_discount_amount;
                    $due_total = $due_total - $coupon_discount_amount;
                }
            }

            $product_order = [
                'customer_id' => $request->customer_id,
                'biller_id' => Auth::user()->id,
                'warehouse_id' => $request->warehouse_id,
                //'division_id' => $customer_details ? $customer_details->division_id : $old_order_data->division_id,
                //'district_id' => $customer_details ? $customer_details->district_id : $old_order_data->district_id,
                //'area_id' => $customer_details ? $customer_details->area_id : $old_order_data->area_id,

                //'billing_division_id' => $customer_details ? $customer_details->division_id : $old_order_data->division_id,
                //'billing_district_id' => $customer_details ? $customer_details->district_id : $old_order_data->district_id,
                //'billing_area_id' => $customer_details ? $customer_details->area_id : $old_order_data->area_id,

                'customer_type' => 'register',

                //'name' => $customer_details ? $customer_details->name : $old_order_data->name,
                //'phone' => $customer_details ? $customer_details->phone : $old_order_data->phone,
                //'email' => $customer_details ? $customer_details->email : $old_order_data->email,
                //'address' => $customer_details ? $customer_details->address : $old_order_data->address,
                'company' => 'ABCD',

                //'billing_name' => $customer_details ? $customer_details->name : $old_order_data->name,
                //'billing_phone' => $customer_details ? $customer_details->phone : $old_order_data->phone,
                //'billing_email' => $customer_details ? $customer_details->email : $old_order_data->email,
                //'billing_address' => $customer_details ? $customer_details->address : $old_order_data->address,
                //'billing_company' => 'ABCD',
                'reference_no' => $request->reference_no,

                'total_amount' => $request->sub_total_amount,
                'tax_rate_id' => $request->taxes_id,
                'taxes_value' => $taxes_value,
                'coupon_discount' => $coupon_discount_amount,
                'shipping_charge' => $shipping,
                'sub_total' =>  $sub_total + $shipping,
                'order_discount' => $order_discount,
                'total_qty' => $total_qty,
                'grand_total' => $sub_total + $shipping - $order_discount,

                'paid' => $request->paid,
                'due' => $due_total,

                'order_status' => $request->order_status,
                'reson_for_cancellation' => $request->reson_for_cancellation ? $request->reson_for_cancellation : NULL,
                'payment_term' => $request->payment_term,
                'payment_status' => $request->payment_status,
                // 'attachment' => $attachment,

                'order_date' => $request->order_date,
                'sale_note' => $request->sale_note,
                'staff_note' => $request->staff_note,

                // 'product_items' =>$product_items


            ];

            // return $product_order;

            $productOrder = ProductOrder::findOrFail($id);
            $productOrder->update($product_order);

            $order_details = ProductOrder::with('order_items')->findOrFail($id);
			
			if ($request->paid > 0 && $request->payment_status > 0) {
				// Fetch customer payment information
				$customer_payment_info = CustomerPayment::where('sales_id', $id)->get();

				// Check if payment information exists
				if ($customer_payment_info->isNotEmpty()) {
					foreach ($customer_payment_info as $customer_payments_data) {
						// Prepare the data for soft delete
						$delete_data = [
							'deleted_at' => now()
						];

						// Perform the update for soft delete
						CustomerPayment::where('id', $customer_payments_data->id)->update($delete_data);
					}
				}

				// Create a new payment record
				$customer_payment = [
					'customer_id' => $request->customer_id,
					'sales_id' => $id,
					'amount' => $request->paid,
					'paid_by' => $request->payment_term,
					'note' => "This payment is updated or Order <strong> $id </strong> Edit",
					'date' => now(),
					'status' => 1,
				];
				CustomerPayment::create($customer_payment);
			}

            if ($product_order['order_status'] == 0) {
                foreach ($order_details->order_items as $item) {
                    // return  $item->product_id;
                    ProductPrice::where('product_id', $item->product_id)
                        ->where('warehouse_id', $item->warehouse_id)
                        ->increment('quantity', $item->quantity);

                    if ($item['product_type'] == 3) {
                        $combo_products = ComboProduct::where('combo_product_id', $item['product_id'])->get();
                        foreach ($combo_products as $combo_item_data) {
                            ProductPrice::where('product_id', $combo_item_data['product_id'])
                                ->where('warehouse_id', $item['warehouse_id'])
                                ->increment('quantity', $item['quantity']);
                        }
                    }
                }
            } else {
                foreach ($order_details->order_items as $item) {
                    // return  $item->product_id;
                    ProductPrice::where('product_id', $item->product_id)
                        ->where('warehouse_id', $item->warehouse_id)
                        ->increment('quantity', $item->quantity);

                    if ($item['product_type'] == 3) {
                        $combo_products = ComboProduct::where('combo_product_id', $item['product_id'])->get();
                        foreach ($combo_products as $combo_item_data) {
                            ProductPrice::where('product_id', $combo_item_data['product_id'])
                                ->where('warehouse_id', $item['warehouse_id'])
                                ->increment('quantity', $item['quantity']);
                        }
                    }
                }



                $productOrder->order_items()->forcedelete();
                $productOrder->order_items()->createMany($product_items);

                foreach ($product_items as $item) {
                    // return  $item['product_id'];

                    ProductPrice::where('product_id', $item['product_id'])
                        ->where('warehouse_id', $item['warehouse_id'])
                        ->decrement('quantity', $item['quantity']);

                    if ($item['product_type'] == 3) {
                        $combo_products = ComboProduct::where('combo_product_id', $item['product_id'])->get();
                        foreach ($combo_products as $combo_item_data) {
                            ProductPrice::where('product_id', $combo_item_data['product_id'])
                                ->where('warehouse_id', $item['warehouse_id'])
                                ->decrement('quantity', $item['quantity']);
                        }
                    }
                }
            }
            $request->session()->forget('update_cart_product_list');
            
        //     return redirect()->route('admin.customer.sales_report', ['id' => $id])
        // ->with('success', 'Product Sale Updated Successfully!!!');
        return redirect()->route('admin.customer.sales_report', ['customer_id' => $request->customer_id])->with('success', 'Product Sale Updated Successfully!!!');
        } else {
            $request->session()->forget('update_cart_product_list');

            return redirect()->back()->with('error', 'Plese add minimum one items !!!');
        }

    }
    

    
    
    public function returnReport(Request $request)
    {
        $customer = Customer::find($request->customer_id);

        $data['customer_payment'] = ProductOrder::where('customer_id', $request->customer_id)
            ->with(['product_return' => function ($q) {
                $q->groupBy('order_id')
                    ->selectRaw('*, sum(total_amount) as order_return_amount');
            }, 'customer_payment' => function ($q) {
                $q->groupBy('sales_id')
                    ->selectRaw('*, sum(amount) as order_payment_amount');
            }])->get();

        $data['return_without_order_id'] = ProductReturn::with('product_return_item')
            ->where('customer_id', $request->customer_id)
            ->where('order_id', NULL)->get();

        $data['payment_without_order_id'] = CustomerPayment::where('customer_id', $request->customer_id)
            ->where('sales_id', NULL)->get();

        $data['total_amount'] = ProductOrder::where('customer_id', $request->customer_id)->sum('grand_total');
        $data['total_return_amount'] = ProductReturn::where('customer_id', $request->customer_id)->sum('total_amount');
        $data['total_payment_amount'] = CustomerPayment::where('customer_id', $request->customer_id)->sum('amount');

        $data['total_sales'] = ProductOrder::where('customer_id', $request->customer_id)->count('customer_id');
        $data['total_quotations'] = Quotation::where('customer_id', $request->customer_id)->count('customer_id');
        $data['total_return'] = ProductReturn::where('customer_id', $request->customer_id)->count('customer_id');
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();

        $data['sales'] =  ProductOrder::where('customer_id', $request->customer_id)
            ->with('warehouse', 'user')->get();

        $data['return'] = ProductReturn::where('customer_id', $request->customer_id)
            ->with('order', 'warehouse')
            ->withReturnFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
            )->get();

        return view('admin.pages.people.customer.all-details', compact('data', 'customer'));
    }
    public function getDistrict(Request $request)
    {
        if ($request->ajax()) {
            $division_id = $request->division_id;

            $data['districts'] = District::where('division_id', $division_id)->get();
            return response()->json($data);
        }
    }
    public function getallDistrict(Request $request)
    {
        if ($request->ajax()) {
            $data['districts'] = District::where('status', 1)->get();
            return response()->json($data);
        }
    }

    public function getArea(Request $request)
    {
        if ($request->ajax()) {
            $district_id = $request->district_id;

            $data['area'] = Area::where('district_id', $district_id)->get();
            return response()->json($data);
        }
    }


    public function storeFromSale(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required|unique:customers',
            'address' => 'required',
            'district_id' => 'required',
        ]);
        $customer_details = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'district_id' => $request->district_id,
            'area_id' => $request->area_id,
            'zip' => $request->zip,
        ];

        $customerData = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            // 'customer_details' => $customer_details
        ];

        // $customer->save();
        // if ($validate) {
        //     return redirect()->back();
        // }else{

        // }
        $created_customer = Customer::create($customerData);
        $created_customer->customer_address()->create($customer_details);
        // return response()->json($created_customer->id);
        $customers = Customer::orderBy('id', 'DESC')->get();
        $customer_id = $created_customer->id;
        $view = view('admin.pages.people.customer.updatelist', compact('customers', 'customer_id'))->render();
        return response()->json(['html' => $view]);
    }

    public function editStoreFromSale(request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $customer = Customer::with('customer_address', 'customer_address.division', 'customer_address.district', 'customer_address.area')
                ->findOrFail($id);
            $districts = District::orderBy('district_name', 'ASC')->get();

            $view = view('admin.pages.people.customer.updateformsale', compact('customer', 'districts'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function updateStoreFromSale(Request $request)
    {
        // return $request->all();
        $customer_details = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'district_id' => $request->district_id,
            'area_id' => $request->area_id,
            'zip' => $request->zip,
        ];

        $customerData = [
            // 'company' => $request->company,
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ];

        // $customer->save();


        $customer = Customer::find($request->id);
        $customer->update($customerData);
        $customer_address = CustomerAddress::where('customer_id', $request->id)->first();
        if ($customer_address) {
            CustomerAddress::where('customer_id', $request->id)->update($customer_details);
        } else {
            $customer->customer_address()->create($customer_details);
        }
        $customers = Customer::where('status', 1)->get();
        $customer_id = $request->id;
        $view = view('admin.pages.people.customer.updatelist', compact('customers', 'customer_id'))->render();
        return response()->json(['html' => $view]);
    }
    public function storeFromPos(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required|unique:customers',
        ]);
        $customer_details = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address
        ];

        $customerData = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make('12345'),
        ];

        $created_customer = Customer::create($customerData);
        $customer_id = $created_customer->id;
        $created_customer->customer_address()->create($customer_details);

        $customers = Customer::orderBy('id', 'DESC')->get();

        $view = view('admin.pages.people.customer.updatelist', compact('customers', 'customer_id'))->render();
        return response()->json(['html' => $view]);
    }
    public function editStoreFromPos(request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $customer = Customer::with('customer_address', 'customer_address.division', 'customer_address.district', 'customer_address.area')
                ->findOrFail($id);
            $districts = District::orderBy('district_name', 'ASC')->get();

            $view = view('admin.pages.people.customer.updateformsale', compact('customer', 'districts'))->render();
            return response()->json(['html' => $view]);
        }
    }
    public function salesPDF(Request $request, $id)
    {
        
        $data['sales'] =  ProductOrder::where('customer_id', $id)
            ->with('warehouse', 'user')->get();

        // return $data['sales'][0]->name;
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.people.customer.salesPDF', $data);
        return $pdf->download('Customer-Sales-Report.pdf');
        // return view('admin.pages.people.customer.all-details', compact('data', 'customer'));
    }

    public function salesXLXS(Request $request, $id)
    {
        $data['sales'] =  ProductOrder::where('customer_id', $id)
            ->with('warehouse', 'user')->get();

        $exl = Excel::download(new CustomerSalesReportExport($data), 'Customer-Sales-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function returnPDF(Request $request, $id)
    {
        $data['return'] = ProductReturn::where('customer_id', $id)
            ->with('order', 'warehouse')->get();

        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.people.customer.returnPDF', $data);
        return $pdf->download('Customer-Sales-Report.pdf');
    }

    public function returnXLXS(Request $request, $id)
    {
        $data['return'] = ProductReturn::where('customer_id', $id)
            ->with('order', 'warehouse')->get();

        $exl = Excel::download(new CustomerReturnReportExport($data), 'Customer-Return-Report.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function balancePDF(Request $request, $id)
    {

        $data['customer_payment'] = ProductOrder::where('customer_id', $id)
            ->with(['product_return' => function ($q) {
                $q->groupBy('order_id')
                    ->selectRaw('*, sum(total_amount) as order_return_amount');
            }, 'customer_payment' => function ($q) {
                $q->groupBy('sales_id')
                    ->selectRaw('*, sum(amount) as order_payment_amount');
            }])->get();
        $data['return_without_order_id'] = ProductReturn::with('product_return_item')->where('customer_id', $id)
            ->where('order_id', NULL)->get();

        $data['payment_without_order_id'] = CustomerPayment::where('customer_id', $id)
            ->where('sales_id', NULL)->get();

        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.people.customer.balancePDF', $data);
        return $pdf->download('Customer-Balance-Report.pdf');
    }

    public function balanceXLXS(Request $request, $id)
    {
        $data['customer_payment'] = ProductOrder::where('customer_id', $id)
            ->with(['product_return' => function ($q) {
                $q->groupBy('order_id')
                    ->selectRaw('*, sum(total_amount) as order_return_amount');
            }, 'customer_payment' => function ($q) {
                $q->groupBy('sales_id')
                    ->selectRaw('*, sum(amount) as order_payment_amount');
            }])->get();
        $data['return_without_order_id'] = ProductReturn::with('product_return_item')->where('customer_id', $id)
            ->where('order_id', NULL)->get();

        $data['payment_without_order_id'] = CustomerPayment::where('customer_id', $id)
            ->where('sales_id', NULL)->get();

        $exl = Excel::download(new CustomerBalanceReportExport($data), 'Customer-Balance-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function getAllCustomersPoints()
    {
        $customerpoints = CustomerPoint::with(['customers', 'product_orders'])->orderBy('id', 'DESC')->get();
        //return $customerpoints;
        $districts = District::orderBy('district_name', 'ASC')->get();
        return view('admin.pages.people.customer.pointslist', compact('customerpoints', 'districts'));
    }


    public function search_people_for_customer(Request $request)
    {
        $peoples = [];
        $search_result = $request->term;


        $peoples = Customer::select("id", "name", 'phone')
            ->where('status', 1)
            // ->where(function ($query) {
            //     $query->where('product_type', 1)
            //         ->orWhere('product_type', 3);
            // })
            ->where('name', 'LIKE', "%" . $search_result . "%")
            ->orWhere('phone', 'LIKE', "%" . $search_result . "%")
            ->take(20)
            ->get();

        // return ($peoples);
        if (!$peoples->isEmpty()) {
            $total_items = count($peoples);
            foreach ($peoples as $product) {
                $results[] = array('value' => $product->name .'--'.$product->phone, 'data' => $product->id, 'total_item' => $total_items);
            }
            return  response()->json($results);
        } else {
            $msg = "People Not Found!";
            $results[] = array('value' =>  $msg, 'data' => 0, 'total_item' => 0);
            return response()->json($results);
        }
    }
	
	 public function getProductReport(Request $request, $id)
    {
        $categories = Category::orderby('name', 'ASC')->get();
        $warehouse = Warehouse::orderby('name', 'ASC')->get();
        $brand = Brand::orderby('brand_name', 'ASC')->get();
		$start_date=$request->start_date ?? '2023-01-01';
		$end_date=$request->end_date ?? Carbon::today()->toDateString();
        // return $request->all();
        $per_page = \Request::get('per_page') ?: 100;
		
		$customer = Customer::find($id);
      
        $keyword = $request->keyword;
		$per_page = \Request::get('per_page') ?: 100;
		if($keyword!=''){
			$data= ProductOrderItem::whereHas('order', function ($query) use ($id, $start_date, $end_date) {
				$query->where('order_status', '!=', 0) // Exclude canceled orders
					  ->where('customer_id', $id) // Filter by customer_id
					  ->whereBetween('order_date', [$start_date, $end_date]); // Filter by date range
			})
			->select('product_name', 'product_sku', 'product_id', \DB::raw('SUM(quantity) as total_quantity'))
			->where('product_name','like',"%$keyword%")
			->where('quantity','>',0)
			->groupBy('product_order_id', 'product_id') // Ensure correct grouping
			->orderByDesc('total_quantity') // Order by total quantity in descending order
			->paginate($per_page);
		}elseif($request->product_id!=''){
			$data= ProductOrderItem::whereHas('order', function ($query) use ($id, $start_date, $end_date) {
				$query->where('order_status', '!=', 0) // Exclude canceled orders
					  ->where('customer_id', $id) // Filter by customer_id
					  ->whereBetween('order_date', [$start_date, $end_date]); // Filter by date range
			})
			->select('product_name', 'product_sku', 'product_id', \DB::raw('SUM(quantity) as total_quantity'))
			->where('product_id',$request->product_id)
			->where('quantity','>',0)
			->groupBy('product_order_id', 'product_id') // Ensure correct grouping
			->orderByDesc('total_quantity') // Order by total quantity in descending order
			->paginate($per_page);
		}else{
			$data= ProductOrderItem::whereHas('order', function ($query) use ($id, $start_date, $end_date) {
				$query->where('order_status', '!=', 0) // Exclude canceled orders
					  ->where('customer_id', $id) // Filter by customer_id
					  ->whereBetween('order_date', [$start_date, $end_date]); // Filter by date range
			})
			->select('product_name', 'product_sku', 'product_id', \DB::raw('SUM(quantity) as total_quantity'))
			->where('quantity','>',0)
			->groupBy('product_id') // Ensure correct grouping
			->orderByDesc('total_quantity') // Order by total quantity in descending order
			->paginate($per_page);
		}
		

        $search_data = [
            'start_date' => $request->start_date ?? Carbon::yesterday()->toDateString(),
            'end_date' => $request->end_date ?? Carbon::today()->toDateString(),
            'warehouse_id' => $request->warehouse_id ?? '',
            //'brand_id' => $request->brand_id ?? '',
            //'category_id' => $request->category_id ?? '',
            'product_id' => $request->product_id ?? '',
        ];
		//return $data;
        //$request->session()->put('product_report_search',  $search_data);
        return view('admin.pages.people.customer.product-report', compact('data', 'categories', 'warehouse', 'brand','customer','keyword'));
    }

}