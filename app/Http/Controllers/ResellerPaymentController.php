<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Reseller;
use App\Models\CustomerPayment;
use App\Models\ResellerPayment;
use Illuminate\Http\Request;

class ResellerPaymentController extends Controller
{
    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 100;
        $data['reseller'] = Reseller::orderBy('id', 'DESC')->paginate($per_page);
        $data['reseller_payment'] = ResellerPayment::with('reseller')
        ->orderBy('id', 'DESC')->paginate($per_page);
        return view('admin.pages.people.reseller-payment.index', compact('data'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $resellerPaymentData = [
            'reseller_id' => $request->customer,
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
        ResellerPayment::create($resellerPaymentData);

        return redirect(route('admin.customers-payment.index'))->with('success', 'Reseller Payment Insert Successfully!!');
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
            $data['customer_payment'] = ResellerPayment::findOrFail($id);
            $view = view('admin.pages.people.customer-payment.updateform', compact('data'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        $resellerPaymentData = [
            'reseller_id' => $request->customer,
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
        ResellerPayment::where('id', $id)->update($resellerPaymentData);

        return redirect(route('admin.reseller-payment.index'))->with('info', 'Update Successfully');
    }

    public function destroy($id)
    {
        ResellerPayment::destroy($id);
        return redirect()->back()->with('error', 'Delete Successfully');
    }
}
