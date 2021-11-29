<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\TaxRate;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        return $request->all();
        $validator = Validator::make($request->all(), [
            'date'=>['required'],
            'reference_no'=>['string','required'],
            'biller'=>['required','string'],
            'name'=>['required','string'],
            'company'=>['required','string'],

            'address' =>['required'],
            'phone' =>['required'],
            'email' => ['required','email','max:191'],
            'division_id' =>['required'],
            'district_id' =>['required'],
            'area_id' =>['required'],
            'zip'=>['required','string'],
            'country_id'=>['integer'],

            'billing_name' =>['required','string'],
            'billing_company' => ['required','string'],
            'billing_email' => ['required','email','max:191'],
            'billing_phone' =>['required'],
            'billing_address' =>['required'],
            'billing_division_id' =>['required'],
            'billing_district_id' =>['required'],
            'billing_area_id' =>['required'],
            'billing_zip' => ['required','string'],
            'billing_country_id'=>['required','string'],

            'comments'=>['required','string'],
            'payment_getway'=>['required','string'],
            'subtotal_amount'=>['required','string'],
            'coupon_value'=>['required','string'],
            'coupon_discount'=>['required','string'],
            'taxes_value'=>['required','string'],

            'shipping_type'=>['required','string'],
            'shipping_time'=>['required','string'],
            'shipping_value'=>['required','string'],
            'total_amount'=>['required','string'],
            'order_status'=>['required','string'],
            'reson_for_cancellation'=>['required','string'],
            'terms_and_condition'=>['required','string'],
            'transaction_id'=>['required','string'],
            'process_by'=>['required','string'],
            'status'=>['integer']
        ]);
        
        if ($validator->fails()){
           return  $validator->errors();
        }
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
        return view('admin.pages.sales.details',compact('order_detail'));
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
        $warehouses = Warehouse::orderBy('name','ASC')->get();
        $customers = Customer::orderBy('name','ASC')->get();
        $products = Product::orderBy('name','ASC')->get();
        $taxes = TaxRate::orderBy('name','ASC')->get();
        return view('admin.pages.sales.add',compact('billers','warehouses','customers','products','taxes'));
    }

    public function deliveries()
    {
        return view('admin.pages.sales.delivery');
    }
    
    public function giftCard()
    {
        return view('admin.pages.sales.giftcard');
    }

    public function search(Request $request)
    {
        $movies = [];

        if($request->has('q')){
            $search = $request->q;
            $movies =Customer::select("id", "name")
            		->where('name', 'LIKE', "%$search%")
            		->get();
        }
        return response()->json($movies);
    }
    
}
