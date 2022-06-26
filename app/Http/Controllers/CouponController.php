<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CouponController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:coupon-list|coupon-create|coupon-edit|coupon-delete', ['only' => ['index','show']]);
         $this->middleware('permission:coupon-create', ['only' => ['create','store']]);
         $this->middleware('permission:coupon-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:coupon-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $customers  = Customer::orderBy('id', 'DESC')->get();
        $coupons = Coupon::orderBy('start_date', 'ASC')->get();
        return view('admin.pages.settings.coupon.index', compact('coupons', 'customers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
       
        $validator = Validator::make($request->all(), 
        [
            'start_date' => ['required'],
            'expired_date' => ['required'],
            'cupon_type' => ['required'],
            'value' => ['required','between:0,99.99'],
            'max_use' => ['required',],
            'number_of_time_used' => ['required',],
        ]);

        if ($validator->fails()) {
            return  $validator->errors();
        }
      
        $couponData = [

            'customer_id' => $request->customer,
            'cupon_number' => $request->cupon_number,
            'start_date' => $request->start_date, 
            'expired_date' => $request->expired_date, 
            'cupon_type' => $request->cupon_type,  
            'value' => $request->value,  
            'max_use' => $request->max_use,  
            'number_of_time_used' => $request->number_of_time_used,  
            'number_of_time_used' => 1,  
        ];
        Coupon::create($couponData);

        return redirect()->route('admin.coupon.index')->with('success','Coupon Created successfully!');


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
    public function edit(Request $request)
    {
      
        if ($request->ajax()) {
            $id = $request->id;
            $customers  = Customer::orderBy('name', 'ASC')->get();
		    $coupon = Coupon::findOrFail($id);
            $view = view('admin.pages.settings.coupon.updateform', compact('coupon','customers'))->render();
            return response()->json(['html' => $view]);
        }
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
        $validator = Validator::make($request->all(), 
        [
            'start_date' => ['required'],
            'expired_date' => ['required'],
            'cupon_type' => ['required'],
            'value' => ['required'],
            'max_use' => ['required'],
            'number_of_time_used' => ['required',],
        ]);

        if ($validator->fails()) {
            return  $validator->errors();
        }

            
        $couponData = [

            'customer_id' => $request->customer,
            'cupon_number' => $request->cupon_number,
            'start_date' => $request->start_date, 
            'expired_date' => $request->expired_date, 
            'cupon_type' => $request->cupon_type,  
            'value' => $request->value,  
            'max_use' => $request->max_use,  
            'number_of_time_used' => $request->number_of_time_used,  
            
        ];
        Coupon::where('id', $id)->update($couponData);

        return redirect()->route('admin.coupon.index')->with('info','Coupon Updated successfully!');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $coupon = Coupon::findOrFail($id);
        Coupon::destroy($id);
        return redirect()->back()->with('error','Coupon Deleted successfully!');
    }
}
