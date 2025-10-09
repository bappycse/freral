<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerPayment;
use Illuminate\Http\Request;

class CustomerPaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:customers-payment-list|customers-payment-create|customers-payment-edit|customers-payment-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:customers-payment-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:customers-payment-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:customers-payment-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 100;
        $data['customer'] = Customer::orderBy('id', 'DESC')->paginate($per_page);
        $data['customer_payment'] = CustomerPayment::with('customer')
        ->orderBy('id', 'DESC')->paginate($per_page);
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
            'amount' => $request->amount,
            'date' => $request->date,
            'paid_by' => $request->paid_by,
            'pcc_no' => $request->pcc_no,
            'pcc_holder' => $request->pcc_holder,
            'phone' => $request->phone,
            'cheque_no' => $request->cheque_no,
            'mobile_banking' => $request->mobile_banking,
            'note' => $request->comment,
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
            $data['customer_payment'] = CustomerPayment::findOrFail($id);
            $view = view('admin.pages.people.customer-payment.updateform', compact('data'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        $customerPaymentData = [
            'customer_id' => $request->customer,
            'amount' => $request->amount,
            'date' => $request->date,
            'paid_by' => $request->paid_by,
            'pcc_no' => $request->pcc_no,
            'pcc_holder' => $request->pcc_holder,
            'phone' => $request->phone,
            'cheque_no' => $request->cheque_no,
            'mobile_banking' => $request->mobile_banking,
            'note' => $request->comment,
            'status' => 1,
        ];
        // return $customerPaymentData;
        CustomerPayment::where('id', $id)->update($customerPaymentData);

        return redirect(route('admin.customers-payment.index'))->with('info', 'Update Successfully');
    }

    public function destroy($id)
    {
        CustomerPayment::destroy($id);
        return redirect()->back()->with('error', 'Delete Successfully');
    }
}
