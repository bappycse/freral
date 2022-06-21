<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnItem;
use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\SupplierPayment;

class SupplierController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:suppliers-list|suppliers-create|suppliers-edit|suppliers-delete', ['only' => ['index','show']]);
         $this->middleware('permission:suppliers-create', ['only' => ['create','store']]);
         $this->middleware('permission:suppliers-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:suppliers-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $suppliers = Supplier::orderBy('id','DESC')->get();
        return view('admin.pages.people.supplier.index',compact('suppliers'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        // return $request->all();
        $this->validate($request, [
            'company' => 'required',
            'name' => 'required',
            'vat' => 'required',
            'gst' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'postal' => 'required'
        ]);
        $supplierData = [
            'company' => $request->company,
            'name' => $request->name,
            'vat' => $request->vat, 
            'gst' => $request->gst, 
            'email' => $request->email, 
            'phone' => $request->phone, 
            'address' => $request->address, 
            'city' => $request->city, 
            'state' => $request->state, 
            'postal' => $request->postal,
            'country' => $request->country,
            'status' =>1, 
        ];
        //return $supplierData;
		Supplier::create($supplierData);

        return redirect(route('admin.suppliers.index'))->with('success', 'Supplier Insert Successfully');

    }

    public function show($id)
    {
        //
    }

    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
		    $supplier = Supplier::find($id);
            $view = view('admin.pages.people.supplier.updateform', compact('supplier'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            // 'company' => 'required',
            'name' => 'required',
            // 'vat' => 'required',
            // 'gst' => 'required',
            'email' => 'required',
            'phone' => 'required'
        ]);
        $supplierData = [
            'company' => $request->company,
            'name' => $request->name,
            'vat' => $request->vat, 
            'gst' => $request->gst, 
            'email' => $request->email, 
            'phone' => $request->phone, 
            'address' => $request->address, 
            'city' => $request->city, 
            'state' => $request->state,
            'country' => $request->country,
            'status' =>1, 
        ];
        Supplier::where('id', $id)->update($supplierData);

        return redirect(route('admin.suppliers.index'))->with('info', 'Update Successfully');
    }

    public function destroy($id)
    {
        Supplier::destroy($id);
        return redirect()->back()->with('error', 'Delete Successfully');
    }

    public function getAllDetails($id)
    {

        $supplier = Supplier::with(['supplier_payment','purchase' => function ($q){
            $q->with('purchase_items','purchase_return','warehouse');
        },'purchase_return' => function ($q){
            $q->with('purchase_return_item');
        }])->find($id);


        $data['supplier_payment'] = $supplier->supplier_payment;

        $data['total_amount'] = Purchase::where('supplier_id',$id)->sum('total_amount');
        $data['paid'] = Purchase::where('supplier_id',$id)->sum('paid');
        $data['total_purchase'] = Purchase::where('supplier_id',$id)->count('supplier_id');
        $data['total_return'] = PurchaseReturn::where('supplier_id',$id)->count('supplier_id');

        $data['purchase'] = $supplier->purchase;
        $data['purchase_return'] = $supplier->purchase_return;
        // $data['balance'] = $supplier->supplier_payment;

        return view('admin.pages.people.supplier.all-details', compact('data','supplier'));
    }

    
}
