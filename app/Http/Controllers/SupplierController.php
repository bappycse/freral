<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnItem;
use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Models\Warehouse;

class SupplierController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:suppliers-list|suppliers-create|suppliers-edit|suppliers-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:suppliers-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:suppliers-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:suppliers-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $suppliers = Supplier::orderBy('id', 'DESC')->get();
        return view('admin.pages.people.supplier.index', compact('suppliers'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:suppliers,email',
            'phone' => 'required',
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
            'status' => 1,
        ];
        //return $supplierData;
        Supplier::create($supplierData);

        return redirect()->back()->with('success', 'Supplier Insert Successfully');
    }

    public function show(Request $request, $id)
    {
        $result = Supplier::findOrFail($request->id);
        $view = view('admin.pages.people.supplier.supplier-details', compact('result'))->render();
        return response()->json(['html' => $view]);
    }

    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $supplier = Supplier::findOrFail($id);
            $view = view('admin.pages.people.supplier.updateform', compact('supplier'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:suppliers,email,' . $id,
            'phone' => 'required',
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
            'postal' => $request->postal,
            'status' => 1,
        ];
        Supplier::where('id', $id)->update($supplierData);

        return redirect()->back()->with('info', 'Update Successfully');
    }

    public function destroy($id)
    {
        Supplier::destroy($id);
        return redirect()->back()->with('error', 'Delete Successfully');
    }

    public function getAllDetails($id)
    {
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();
        $supplier = Supplier::with(['supplier_payment', 'purchase' => function ($q) {
            $q->with('purchase_items', 'purchase_return', 'warehouse', 'user');
        }, 'purchase_return' => function ($q) {
            $q->with('purchase_return_item', 'purchase', 'warehouse');
        }])->findOrFail($id);


        $data['supplier_payment'] = SupplierPayment::where('supplier_id', $id)
            ->with(['purchase' => function ($q) {
                $q->with('purchase_returns');
            }])->get();

        $data['purchase_return_without_purchase_id'] = PurchaseReturn::with('purchase_return_item')->where('supplier_id', $id)
            ->where('purchase_id', NULL)->get();

        $data['total_amount'] = Purchase::where('supplier_id', $id)->sum('total_amount');
        $data['total_purchase_return_amount'] = PurchaseReturn::where('supplier_id', $id)->sum('total_amount');
        $data['total_payment_amount'] = SupplierPayment::where('supplier_id', $id)->sum('amount');
        $data['total_purchase'] = Purchase::where('supplier_id', $id)->count('supplier_id');
        $data['total_return'] = PurchaseReturn::where('supplier_id', $id)->count('supplier_id');

        $data['purchase'] = $supplier->purchase;
        $data['purchase_return'] = $supplier->purchase_return;
        // $data['balance'] = $supplier->supplier_payment;

        return view('admin.pages.people.supplier.all-details', compact('data', 'supplier'));
    }
    public function purchaseReport(Request $request)
    {
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();
        $supplier = Supplier::with(['supplier_payment'])->findOrFail($request->supplier_id);

        $data['supplier_payment'] = SupplierPayment::where('supplier_id', $request->supplier_id)
            ->with(['purchase' => function ($q) {
                $q->with('purchase_returns');
            }])->get();

        $data['purchase_return_without_purchase_id'] = PurchaseReturn::with('purchase_return_item')->where('supplier_id', $request->supplier_id)
            ->where('purchase_id', NULL)->get();

        $data['total_amount'] = Purchase::where('supplier_id', $request->supplier_id)->sum('total_amount');
        $data['total_purchase_return_amount'] = PurchaseReturn::where('supplier_id', $request->supplier_id)->sum('total_amount');
        $data['total_payment_amount'] = SupplierPayment::where('supplier_id', $request->supplier_id)->sum('amount');
        $data['total_purchase'] = Purchase::where('supplier_id', $request->supplier_id)->count('supplier_id');
        $data['total_return'] = PurchaseReturn::where('supplier_id', $request->supplier_id)->count('supplier_id');

        $data['purchase'] = Purchase::where('supplier_id', $request->supplier_id)
            ->with('purchase_items', 'purchase_return', 'warehouse', 'user')
            ->WithPurchaseFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id
            )->get();

        $data['purchase_return'] = PurchaseReturn::where('supplier_id', $request->supplier_id)
            ->with('purchase_return_item', 'purchase', 'warehouse','user')
            ->get();

        return view('admin.pages.people.supplier.all-details', compact('data', 'supplier'));
    }
    public function purchaseReturnReport(Request $request)
    {
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();
        $supplier = Supplier::with(['supplier_payment'])->findOrFail($request->supplier_id);

        $data['supplier_payment'] = SupplierPayment::where('supplier_id', $request->supplier_id)
            ->with(['purchase' => function ($q) {
                $q->with('purchase_returns');
            }])->get();

        $data['purchase_return_without_purchase_id'] = PurchaseReturn::with('purchase_return_item')->where('supplier_id', $request->supplier_id)
            ->where('purchase_id', NULL)->get();

        $data['total_amount'] = Purchase::where('supplier_id', $request->supplier_id)->sum('total_amount');
        $data['total_purchase_return_amount'] = PurchaseReturn::where('supplier_id', $request->supplier_id)->sum('total_amount');
        $data['total_payment_amount'] = SupplierPayment::where('supplier_id', $request->supplier_id)->sum('amount');
        $data['total_purchase'] = Purchase::where('supplier_id', $request->supplier_id)->count('supplier_id');
        $data['total_return'] = PurchaseReturn::where('supplier_id', $request->supplier_id)->count('supplier_id');

        $data['purchase'] = Purchase::where('supplier_id', $request->supplier_id)
            ->with('purchase_items', 'purchase_return', 'warehouse', 'user')
            ->get();

        $data['purchase_return'] = PurchaseReturn::where('supplier_id', $request->supplier_id)
            ->with('purchase_return_item', 'purchase', 'warehouse','user')
            ->WithPurchaseReturnFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id
            )->get();

        return view('admin.pages.people.supplier.all-details', compact('data', 'supplier'));
    }
    public function storeFromPurchase(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:suppliers',
            'phone' => 'required|unique:suppliers',
            'address' => 'required',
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
            'status' => 1,
        ];
        Supplier::create($supplierData);
        $suppliers = Supplier::orderBy('id', 'DESC')->get();
        $view = view('admin.pages.people.supplier.updatelist', compact('suppliers'))->render();
        return response()->json(['html' => $view]);
    }

    public function editStoreFromPurchase(request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $supplier = Supplier::findOrFail($id);
            $view = view('admin.pages.people.supplier.updateformpurchase', compact('supplier'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function updateStoreFromPurchase(Request $request, $id)
    {

        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:suppliers,email,' . $id,
            'phone' => 'required',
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
            'postal' => $request->postal,
            'status' => 1,
        ];
        Supplier::where('id', $id)->update($supplierData);

        return redirect()->back()->with('info', 'Update Successfully');
    }
}
