<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\SupplierPayment;
use Illuminate\Http\Request;

class SupplierPaymentController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:supplier-payment-list|supplier-payment-create|supplier-payment-edit|supplier-payment-delete', ['only' => ['index','show']]);
         $this->middleware('permission:supplier-payment-create', ['only' => ['create','store']]);
         $this->middleware('permission:supplier-payment-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:supplier-payment-delete', ['only' => ['destroy']]);
    }

     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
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
            'amount' => $request->amount,
            'date' => $request->date, 
            'paid_by' => $request->paid_by, 
            'pcc_no' => $request->pcc_no, 
            'pcc_holder' => $request->pcc_holder, 
            'phone' => $request->phone, 
            'cheque_no' => $request->cheque_no, 
            'mobile_banking' => $request->mobile_banking, 
            'note' => $request->comment, 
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
		    $data['supplier_payment'] = SupplierPayment::findOrFail($id);
            $view = view('admin.pages.people.supplier-payment.updateform', compact('data'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        $supplierPaymentData = [
            'supplier_id' => $request->supplier,
            'amount' => $request->amount,
            'date' => $request->date, 
            'paid_by' => $request->paid_by, 
            'pcc_no' => $request->pcc_no, 
            'pcc_holder' => $request->pcc_holder, 
            'phone' => $request->phone, 
            'cheque_no' => $request->cheque_no, 
            'mobile_banking' => $request->mobile_banking, 
            'note' => $request->comment, 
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
