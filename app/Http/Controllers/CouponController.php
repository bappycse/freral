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
        $this->middleware('permission:coupon-list|coupon-create|coupon-edit|coupon-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:coupon-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:coupon-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:coupon-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $customers  = Customer::orderBy('id', 'DESC')->get();
        $coupons = Coupon::orderBy('start_date', 'ASC')->get();
        return view('admin.pages.settings.coupon.index', compact('coupons', 'customers'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        // return $request->all();
        $this->validate($request, [
            'start_date'=> 'required',
            'expired_date' => 'required',
            'coupon_type' => 'required',
            'cupon_number' => 'required|between:0,99.99',
            'max_use' => 'required',
            'max_amount_use' => 'nullable|integer',
            'number_of_time_used' => 'required',
        ]);
        $couponData = [

            'customer_id' => $request->customer,
            'coupon_code' => $request->cupon_number,
            'start_date' => $request->start_date,
            'expired_date' => $request->expired_date,
            'coupon_type' => $request->coupon_type,
            'value' => $request->value,
            'max_amount_use' => $request->max_amount_use,
            'max_use' => $request->max_use,
            'number_of_time_used' => $request->number_of_time_used,
            'number_of_time_used' => 1,
        ];
        Coupon::create($couponData);

        return redirect()->route('admin.coupon.index')->with('success', 'Coupon Created successfully!');
    }

    public function show($id)
    {
        //
    }

    public function edit(Request $request)
    {

        if ($request->ajax()) {
            $id = $request->id;
            $customers  = Customer::orderBy('name', 'ASC')->get();
            $coupon = Coupon::findOrFail($id);
            $view = view('admin.pages.settings.coupon.updateform', compact('coupon', 'customers'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'start_date'=> 'required',
            'expired_date' => 'required',
            'coupon_type' => 'required',
            'cupon_number' => 'required|between:0,99.99',
            'max_use' => 'required',
            'max_amount_use' => 'nullable|integer',
            'number_of_time_used' => 'required',
        ]);


        $couponData = [

            'customer_id' => $request->customer,
            'coupon_code' => $request->cupon_number,
            'start_date' => $request->start_date,
            'expired_date' => $request->expired_date,
            'coupon_type' => $request->coupon_type,
            'value' => $request->value,
            'max_use' => $request->max_use,
            'max_amount_use' => $request->max_amount_use,
            'number_of_time_used' => $request->number_of_time_used,

        ];
        Coupon::where('id', $id)->update($couponData);

        return redirect()->route('admin.coupon.index')->with('info', 'Coupon Updated successfully!');
    }

    public function destroy($id)
    {
        Coupon::destroy($id);
        return redirect()->back()->with('error', 'Coupon Deleted successfully!');
    }
    public function status($id)
    {
        $color = Coupon::find($id);
        if ($color->status == 0) {
            Coupon::where('id', $id)->update(['status' => 1]);
        } else {
            Coupon::where('id', $id)->update(['status' => 0]);
        }
        return redirect()->route('admin.coupon.index')->with('success', 'Coupon Update successfully!');
    }
}
