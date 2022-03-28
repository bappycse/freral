<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerPayment;
use Illuminate\Http\Request;

class CustomerPaymentController extends Controller
{
    public function index()
    {
        $data['customer'] = Customer::orderBy('id', 'DESC')->get();
        $data['customer_payment'] = CustomerPayment::with('customer')->orderBy('id', 'DESC')->get();
        return view('admin.pages.people.customer-payment.index', compact('data'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $customerPaymentData = [
            'customer_id' => $request->customer,
            'payment_amount' => $request->amount,
            'payment_date' => $request->date,
            'payment_type' => $request->payment_type,
            'comments' => $request->comment,
            'status' => 1,
        ];
        CustomerPayment::create($customerPaymentData);

        return redirect(route('admin.customers-payment.index'))->with('success', 'Customer Payment Insert Successfully!!');
    }

    public function show($id)
    {
        //
    }

    public function edit(Request $request, $id)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $data['customer'] = Customer::orderBy('id', 'DESC')->get();
            $data['customer_payment'] = CustomerPayment::find($id);
            $view = view('admin.pages.people.customer-payment.updateform', compact('data'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        $customerPaymentData = [
            'customer_id' => $request->customer,
            'payment_amount' => $request->amount,
            'payment_date' => $request->date,
            'payment_type' => $request->payment_type,
            'comments' => $request->comment,
            'status' => 1,
        ];
        CustomerPayment::where('id', $id)->update($customerPaymentData);

        return redirect(route('admin.customers-payment.index'))->with('info', 'Update Successfully');
    }

    public function destroy($id)
    {
        CustomerPayment::destroy($id);
        return redirect()->back()->with('error', 'Delete Successfully');
    }
}
