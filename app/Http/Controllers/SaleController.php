<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\District;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\ProductPrice;
use App\Models\TaxRate;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $orders = ProductOrder::all();
        return view('admin.pages.sales.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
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
        // $validator = Validator::make($request->all(), [
        //     'order_date'=>['required'],
        //     'reference_no'=>['string','required'],
        // 'biller'=>['required','string'],
        // 'name'=>['required','string'],
        // 'company'=>['required','string'],

        // 'address' =>['required'],
        // 'phone' =>['required'],
        // 'email' => ['required','email','max:191'],
        // 'division_id' =>['required'],
        // 'district_id' =>['required'],
        // 'area_id' =>['required'],
        // 'zip'=>['required','string'],
        // 'country_id'=>['integer'],

        // 'billing_name' =>['required','string'],
        // 'billing_company' => ['required','string'],
        // 'billing_email' => ['required','email','max:191'],
        // 'billing_phone' =>['required'],
        // 'billing_address' =>['required'],
        // 'billing_division_id' =>['required'],
        // 'billing_district_id' =>['required'],
        // 'billing_area_id' =>['required'],
        // 'billing_zip' => ['required','string'],
        // 'billing_country_id'=>['required','string'],

        // 'comments'=>['required','string'],
        // 'payment_getway'=>['required','string'],
        // 'subtotal_amount'=>['required','string'],
        // 'coupon_value'=>['required','string'],
        // 'coupon_discount'=>['required','string'],
        // 'taxes_value'=>['required','string'],

        // 'shipping_type'=>['required','string'],
        // 'shipping_time'=>['required','string'],
        // 'shipping_value'=>['required','string'],
        // 'total_amount'=>['required','string'],
        // 'order_status'=>['required','string'],
        // 'reson_for_cancellation'=>['required','string'],
        // 'terms_and_condition'=>['required','string'],
        // 'transaction_id'=>['required','string'],
        // 'process_by'=>['required','string'],
        // 'status'=>['integer']
        // ]);

        // if ($validator->fails()){
        //    return  $validator->errors();
        // }
        // $this->validate($request, [
        //     'order_date' => 'required',
        //     'reference_no' => 'required|string',
        //     'warehouse_id' => 'required',
        //     // 'customer_id' => 'required',
        //     'taxes_value' => 'required',
        // ]);

        $total = $request->sub_total_amount;
        $order_discount = $request->discounts;
        $shipping = $request->shipping_value;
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
        // return $products[0]['name'];
        $product_items = [];
        foreach ($products as $product) {
            $product_item = [
                'product_id' => $product['product_id'],
                'product_name' => $product['name'],
                'product_sku' => $product['sku'],
                'cost_price' => $product['cost_price'],
                'warehouse_id' => $product['warehouse_id'],
                'brand_id' => $product['brand_id'],
                'product_size_id' => $product['product_size_id'],
                'product_color_id' => $product['product_color_id'],
                'unit_price' => $product['price'],
                'unit_discount' => $product['price'] - $product['offer_price'],
                'price' => $product['offer_price'],
                'quantity' => $request->quantity,
                'total_discount' => $request->discounts,
                'tax_rate_id' => $request->tax_rate_id,
                'taxes_value' => ceil(($product['offer_price'] / 100) * $product['tax_rate']),
                'total_amount' => ($product['price'] - $product['offer_price']) * $product['quantity'],

                'product_type' => 1,
            ];
            array_push($product_items, $product_item);
        }

         $product_order = [
            'customer_id' => $request->customer_id,
            'biller_id' => Auth::user()->id,
            'warehouse_id' => $request->warehouse_id,

            'division_id' => $customer_details->division_id,
            'district_id' => $customer_details->district_id,
            'area_id' => $customer_details->area_id,

            'billing_division_id' => $customer_details->division_id,
            'billing_district_id' => $customer_details->district_id,
            'billing_area_id' => $customer_details->area_id,

            'customer_type' => 'register',

            'name' => $customer_details->name,
            'phone' => $customer_details->phone,
            'email' => $customer_details->email,
            'address' => $customer_details->address,

            'company' => 'ABCD',

            'billing_name' => $customer_details->name,
            'billing_phone' => $customer_details->phone,
            'billing_email' => $customer_details->email,
            'billing_address' => $customer_details->address,
            'billing_company' => 'ABCD',

            'tax_rate_id' => $request->taxes_id,
            'taxes_value' => $taxes_value,

            'reference_no' => $request->reference_no,
            'total_amount' => $request->total_price,
            'taxes_value' => $request->taxes_id,
            'sub_total' => $total,
            'grand_total' => $grand_total_2,
            'shipping_value' => $request->shipping_value,
            'shipping_value' => $request->shipping_value,

            'order_status' => $request->sale_status,
            'payment_term' => $request->payment_term,
            'payment_status' => $request->payment_status,
            'payment_status' => $request->payment_status,
            'attachment' => $request->attachment,
            // 'product_items' =>$product_items

        ];

        $created_order = ProductOrder::create($product_order);
        $created_order->product_order_details()->createMany($product_items);
        $request->session()->forget('cart_product_list');
        return redirect()->back()->with('success','Product Sale Successfully!!!');

        // $data['order'] = [
        //     'customer_type' => $request['customer_type'],
        //     'customer_id' => auth('sanctum')->user()->id,

        //     'name' => $request['name'],
        //     'phone' => $request['phone'],
        //     'email' => $request['email'],
        //     'address' => $request['address'],
        //     'division_id' => $request['division_id'],
        //     'district_id' => $request['district_id'],
        //     'area_id' => $request['area_id'],

        //     'billing_name' => $request['billing_name'],
        //     'billing_email' => $request['billing_email'],
        //     'billing_phone' => $request['billing_phone'],
        //     'billing_address' => $request['billing_address'],
        //     'billing_division_id' => $request['billing_division_id'],
        //     'billing_district_id' => $request['billing_district_id'],
        //     'billing_area_id' => $request['billing_area_id'],

        //     'comments' => $request['comments'],
        //     'payment_getway' => $request['payment_getway'],

        //     'total_amount' => $total_amount,
        //     'sub_total' => $sub_total,

        //     'coupon_code' => $couponData ? $couponData->coupon_code : NULL,
        //     'coupon_type' => $couponData ? $couponData->coupon_type : NULL, 
        //     'coupon_discount' => $coupon_discount,
        //     'shipping_charge' => $request['shipping_charge'],
        //     'grand_total' => $grand_total,

        // ];




        // return $product_order = [
        //     'order_date' => $request->order_date,
        //     'reference_no' => $request->reference_no,
        //     'biller_id' => $request->biller_id,
        //     'warehouse_id' => $request->warehouse_id,
        //     'customer' =>  $customer_details,
        //     'discounts' => $order_discount,
        //     'shipping_value' => $shipping,
        //     'attachment' => $request->attachment,
        //     'sale_status' => $request->sale_status,
        //     'payment_term' => $request->payment_term,
        //     'payment_status' => $request->payment_status,
        //     'discounts' => $request->discounts,
        //     'quantity' => $request->quantity,
        //     'tax_s' => $request->tax_s,
        //     'sub_total_amount' => $total,
        //     'taxes_value' => $taxes_value,
        //     'grand_total_amount' => $grand_total_2,
        //     'product_id' =>$products,

        // ];
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        $order_detail = ProductOrder::with('product_order_details')->find($id);
        return view('admin.pages.sales.details', compact('order_detail'));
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

    public function salesAdd()
    {
        $billers = Auth::user();
        $warehouses = Warehouse::orderBy('name', 'ASC')->get();
        $customers = Customer::orderBy('name', 'ASC')->get();
        $products = Product::orderBy('name', 'ASC')->get();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();
        return view('admin.pages.sales.add', compact('billers', 'warehouses', 'customers', 'products', 'taxes'));
    }

    public function deliveries()
    {
        return view('admin.pages.sales.delivery');
    }

    public function giftCard()
    {
        return view('admin.pages.sales.giftcard');
    }

    public function getDistrict(Request $request)
    {
        if ($request->ajax()) {
            $division_id = $request->division_id;

            $data['districts'] = District::where('division_id', $division_id)->get();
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
}
