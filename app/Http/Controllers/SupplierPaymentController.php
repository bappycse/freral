<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\SupplierPayment;
use Illuminate\Http\Request;

class SupplierPaymentController extends Controller
{
    public function index()
    {
        $data['supplier'] = Supplier::orderBy('id','DESC')->get();
        $data['supplier_paayment'] = SupplierPayment::with('supplier')->orderBy('id','DESC')->get();
        return view('admin.pages.people.supplier-payment.index',compact('data'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $supplierPaymentData = [
            'supplier_id' => $request->supplier,
            'payment_amount' => $request->amount,
            'payment_date' => $request->date, 
            'payment_type' => $request->payment_type, 
            'comments' => $request->comment, 
            'status' =>1, 
        ];
        // return $supplierPaymentData;
		SupplierPayment::create($supplierPaymentData);

        return redirect(route('admin.supplier-payment.index'))->with('success', 'Supplier Payment Insert Successfully!!');
    }

    public function show($id)
    {
        //
    }

    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $data['supplier'] = Supplier::orderBy('id','DESC')->get();
		    $data['supplier_payment'] = SupplierPayment::find($id);
            $view = view('admin.pages.people.supplier-payment.updateform', compact('data'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        $supplierPaymentData = [
            'supplier_id' => $request->supplier,
            'payment_amount' => $request->amount,
            'payment_date' => $request->date, 
            'payment_type' => $request->payment_type, 
            'comments' => $request->comment, 
            'status' =>1, 
        ];
        SupplierPayment::where('id', $id)->update($supplierPaymentData);

        return redirect(route('admin.supplier-payment.index'))->with('info', 'Update Successfully');
    }

    public function destroy($id)
    {
        SupplierPayment::destroy($id);
        return redirect()->back()->with('error', 'Delete Successfully');
    }
}
