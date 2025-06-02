<?php

namespace App\Http\Controllers;

use App\Exports\SupplierBalanceReportExport;
use App\Exports\SupplierPurchaseReportExport;
use App\Exports\SupplierReturnReportExport;
use App\Models\Purchase;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnItem;
use App\Models\Quotation;
use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class SupplierController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:suppliers-list|suppliers-create|suppliers-edit|suppliers-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:suppliers-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:suppliers-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:suppliers-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        // $suppliers = Supplier::orderBy('id', 'DESC')->get();
        $per_page = \Request::get('per_page') ?: 100;


        $suppliers_query = Supplier::query();

        if ($request->supplier_id) {
            $suppliers_query->where('id',  $request->supplier_id);
        }

        if ($request->name && $request->supplier_id == null) {
            $suppliers_query->where('name', 'LIKE', '%' . $request->name . '%');
        }
        if ($request->email) {
            $suppliers_query->where('email', $request->email);
        }
        if ($request->phone) {
            $suppliers_query->where('phone', $request->phone);
        }

        $suppliers = $suppliers_query->orderBy('id', 'DESC')
            ->paginate($per_page)
            ->withQueryString();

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
        $purchase = Purchase::where('supplier_id', $id)->first();
        if ($purchase) {
            return redirect()->back()->with('error', 'Action failed! supplier have purchases');
        } else {
            Supplier::destroy($id);
            return redirect()->back()->with('error', 'Delete Successfully');
        }
    }
    public function activeInactive(Request $request)
    {
        $this->validate($request, [
            'status' => 'required'
        ]);
        Supplier::findOrFail($request->supplier_id)->update(array('status' => $request->status));
        return redirect()->back()
            ->with('info', 'Supplier Status change successfully');
    }
    public function getAllDetails($id)
    {
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();
        $supplier = Supplier::findOrFail($id);

        $data['supplier_payment'] = Purchase::where('supplier_id', $id)
            ->with(['purchase_return' => function ($q) {
                $q->groupBy('purchase_id')
                    ->selectRaw('*, sum(total_amount) as purchase_return_amount');
            }, 'supplier_payment' => function ($q) {
                $q->groupBy('purchase_id')
                    ->selectRaw('*, sum(amount) as supplier_payment_amount');
            }])->orderBy('id', 'desc')->get();

        $data['purchase_return_without_purchase_id'] = PurchaseReturn::with('purchase_return_item')->where('supplier_id', $id)
            ->where('purchase_id', NULL)->get();
		
		$data['purchase_return_without_purchase_id_sum'] = PurchaseReturn::where('supplier_id', $id)
            ->where('purchase_id', NULL)->sum('total_amount');

        $data['payment_without_purchase_id'] = SupplierPayment::where('supplier_id', $id)
            ->where('purchase_id', NULL)->get();
			
		$data['payment_without_purchase_id_sum'] = SupplierPayment::where('supplier_id', $id)
            ->where('purchase_id', NULL)->sum('amount');

        $data['total_amount'] = Purchase::where('supplier_id', $id)->sum('total_amount');
        $data['discount_amount'] = Purchase::where('supplier_id', $id)->sum('discount_amount');
        $data['total_purchase_return_amount'] = PurchaseReturn::where('supplier_id', $id)->sum('total_amount');
        $data['total_payment_amount'] = SupplierPayment::where('supplier_id', $id)->sum('amount');

        $data['total_purchase'] = Purchase::where('supplier_id', $id)->count('supplier_id');
        $data['total_quotations'] = Quotation::where('supplier_id', $id)->count('supplier_id');
        $data['total_return'] = PurchaseReturn::where('supplier_id', $id)->count('supplier_id');

        $data['purchase'] = Purchase::where('supplier_id', $id)
            ->with('warehouse', 'user')
			->orderBy('id', 'desc') // Order by `id` in descending order
			->get();

        $data['purchase_return'] = PurchaseReturn::where('supplier_id', $id)
            ->with('purchase', 'warehouse')
			->orderBy('id', 'desc') // Order by `id` in descending order
			->get();

        return view('admin.pages.people.supplier.all-details', compact('data', 'supplier'));
    }
    public function purchaseReport(Request $request)
    {
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();
        $supplier = Supplier::findOrFail($request->supplier_id);

        $data['supplier_payment'] = Purchase::where('supplier_id', $request->supplier_id)
            ->with(['purchase_return' => function ($q) {
                $q->groupBy('purchase_id')
                    ->selectRaw('*, sum(total_amount) as purchase_return_amount');
            }, 'supplier_payment' => function ($q) {
                $q->groupBy('purchase_id')
                    ->selectRaw('*, sum(amount) as supplier_payment_amount');
            }])->get();

        $data['purchase_return_without_purchase_id'] = PurchaseReturn::with('purchase_return_item')
            ->where('supplier_id', $request->supplier_id)
            ->where('purchase_id', NULL)->get();

        $data['payment_without_purchase_id'] = SupplierPayment::where('supplier_id', $request->supplier_id)
            ->where('purchase_id', NULL)->get();

        $data['total_amount'] = Purchase::where('supplier_id', $request->supplier_id)->sum('total_amount');
        $data['total_purchase_return_amount'] = PurchaseReturn::where('supplier_id', $request->supplier_id)->sum('total_amount');
        $data['total_payment_amount'] = SupplierPayment::where('supplier_id', $request->supplier_id)->sum('amount');

        $data['total_purchase'] = Purchase::where('supplier_id', $request->supplier_id)->count('supplier_id');
        $data['total_quotations'] = Quotation::where('supplier_id', $request->supplier_id)->count('supplier_id');
        $data['total_return'] = PurchaseReturn::where('supplier_id', $request->supplier_id)->count('supplier_id');


        $data['purchase'] = Purchase::where('supplier_id', $request->supplier_id)
            ->with('warehouse', 'user')
            ->WithPurchaseFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->status
            )->get();

        $data['purchase_return'] = PurchaseReturn::where('supplier_id', $request->supplier_id)
            ->with('purchase', 'warehouse')->get();


        return view('admin.pages.people.supplier.all-details', compact('data', 'supplier'));
    }
    public function purchaseReturnReport(Request $request)
    {
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();
        $supplier = Supplier::findOrFail($request->supplier_id);

        $data['supplier_payment'] = Purchase::where('supplier_id', $request->supplier_id)
            ->with(['purchase_return' => function ($q) {
                $q->groupBy('purchase_id')
                    ->selectRaw('*, sum(total_amount) as purchase_return_amount');
            }, 'supplier_payment' => function ($q) {
                $q->groupBy('purchase_id')
                    ->selectRaw('*, sum(amount) as supplier_payment_amount');
            }])->get();

        $data['purchase_return_without_purchase_id'] = PurchaseReturn::with('purchase_return_item')
            ->where('supplier_id', $request->supplier_id)
            ->where('purchase_id', NULL)->get();

        $data['payment_without_purchase_id'] = SupplierPayment::where('supplier_id', $request->supplier_id)
            ->where('purchase_id', NULL)->get();

        $data['total_amount'] = Purchase::where('supplier_id', $request->supplier_id)->sum('total_amount');
        $data['total_purchase_return_amount'] = PurchaseReturn::where('supplier_id', $request->supplier_id)->sum('total_amount');
        $data['total_payment_amount'] = SupplierPayment::where('supplier_id', $request->supplier_id)->sum('amount');

        $data['total_purchase'] = Purchase::where('supplier_id', $request->supplier_id)->count('supplier_id');
        $data['total_quotations'] = Quotation::where('supplier_id', $request->supplier_id)->count('supplier_id');
        $data['total_return'] = PurchaseReturn::where('supplier_id', $request->supplier_id)->count('supplier_id');

        $data['purchase'] = Purchase::where('supplier_id', $request->supplier_id)
            ->with('warehouse', 'user')->get();

        $data['purchase_return'] = PurchaseReturn::where('supplier_id', $request->supplier_id)
            ->with('purchase', 'warehouse')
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
        $view = view('admin.pages.people.supplier.savefrompurchaselist', compact('suppliers'))->render();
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

    public function updateStoreFromPurchase(Request $request)
    {

        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:suppliers,email,' . $request->id,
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
        Supplier::where('id', $request->id)->update($supplierData);
        $suppliers = Supplier::where('status', 1)->get();
        $supplier_id = $request->id;
        $view = view('admin.pages.people.supplier.updatelist', compact('suppliers', 'supplier_id'))->render();
        return response()->json(['html' => $view]);
    }
    public function purchasePDF($id)
    {
        $data['purchase'] = Purchase::where('supplier_id', $id)
            ->with('warehouse', 'user')->get();
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.people.supplier.purchasePDF', $data);
        return $pdf->download('Supplier-Purchase-Report.pdf');
    }

    public function purchaseXLXS($id)
    {
        $data['purchase'] = Purchase::where('supplier_id', $id)
            ->with('warehouse', 'user')->get();
        $exl = Excel::download(new SupplierPurchaseReportExport($data), 'Supplier-Purchase-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function returnPDF($id)
    {
        $data['purchase_return'] = PurchaseReturn::where('supplier_id', $id)
            ->with('purchase', 'warehouse')->get();
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.people.supplier.returnPDF', $data);
        return $pdf->download('Supplier-Return-Report.pdf');
    }
    public function returnXLXS($id)
    {
        $data['purchase_return'] = PurchaseReturn::where('supplier_id', $id)
            ->with('purchase', 'warehouse')->get();
        $exl = Excel::download(new SupplierReturnReportExport($data), 'Supplier-Return-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function balancePDF($id)
    {
        $data['supplier_payment'] = Purchase::where('supplier_id', $id)
            ->with(['purchase_return' => function ($q) {
                $q->groupBy('purchase_id')
                    ->selectRaw('*, sum(total_amount) as purchase_return_amount');
            }, 'supplier_payment' => function ($q) {
                $q->groupBy('purchase_id')
                    ->selectRaw('*, sum(amount) as supplier_payment_amount');
            }])->orderBy('id', 'desc')->get();

        $data['purchase_return_without_purchase_id'] = PurchaseReturn::with('purchase_return_item')->where('supplier_id', $id)
            ->where('purchase_id', NULL)->orderBy('id', 'desc')->get();
		
		$data['purchase_return_without_purchase_id_sum'] = PurchaseReturn::with('purchase_return_item')->where('supplier_id', $id)
            ->where('purchase_id', NULL)->sum('total_amount');

        $data['payment_without_purchase_id'] = SupplierPayment::where('supplier_id', $id)
            ->where('purchase_id', NULL)->orderBy('id', 'desc')->get();
			
		$data['payment_without_purchase_id_sum'] = SupplierPayment::where('supplier_id', $id)
            ->where('purchase_id', NULL)->sum('amount');

        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.people.supplier.balancePDF', $data);
        return $pdf->download('Supplier-Balance-Report.pdf');
    }
    public function balanceXLXS($id)
    {
        $data['supplier_payment'] = Purchase::where('supplier_id', $id)
            ->with(['purchase_return' => function ($q) {
                $q->groupBy('purchase_id')
                    ->selectRaw('*, sum(total_amount) as purchase_return_amount');
            }, 'supplier_payment' => function ($q) {
                $q->groupBy('purchase_id')
                    ->selectRaw('*, sum(amount) as supplier_payment_amount');
            }])->orderBy('id', 'desc')->get();

        $data['purchase_return_without_purchase_id'] = PurchaseReturn::with('purchase_return_item')->where('supplier_id', $id)
            ->where('purchase_id', NULL)->orderBy('id', 'desc')->get();
		
		$data['purchase_return_without_purchase_id_sum'] = PurchaseReturn::with('purchase_return_item')->where('supplier_id', $id)
            ->where('purchase_id', NULL)->sum('total_amount');

        $data['payment_without_purchase_id'] = SupplierPayment::where('supplier_id', $id)
            ->where('purchase_id', NULL)->orderBy('id', 'desc')->get();
			
		$data['payment_without_purchase_id_sum'] = SupplierPayment::where('supplier_id', $id)
            ->where('purchase_id', NULL)->sum('amount');
			
        $exl = Excel::download(new SupplierBalanceReportExport($data), 'Supplier-Balance-Report.xlsx');
        ob_end_clean();
        return $exl;
    }


    public function search_people_for_supplier(Request $request)
    {
        $peoples = [];
        $search_result = $request->term;


        $peoples = Supplier::select("id", "name")
            ->where('status', 1)
            // ->where(function ($query) {
            //     $query->where('product_type', 1)
            //         ->orWhere('product_type', 3);
            // })
            ->where('name', 'LIKE', "%" . $search_result . "%")
            ->take(20)
            ->get();

        // return ($peoples);
        if (!$peoples->isEmpty()) {
            $total_items = count($peoples);
            foreach ($peoples as $product) {
                $results[] = array('value' => $product->name, 'data' => $product->id, 'total_item' => $total_items);
            }
            return  response()->json($results);
        } else {
            $msg = "People Not Found!";
            $results[] = array('value' =>  $msg, 'data' => 0, 'total_item' => 0);
            return response()->json($results);
        }
    }


    public function editPayments(Request $request, $supplier)
    {
        
        if ($request->ajax()) {
            $supplier = Supplier::findOrFail($supplier);
            
            $payments = collect(); 
            
            $purchase = Purchase::where('supplier_id', $supplier->id)
                ->orderBy('id', 'desc')
                ->first();
          
            $payments = SupplierPayment::where('purchase_id', $purchase->id)
                    ->where('supplier_id', $supplier->id)
                    ->orderBy('id', 'desc')
                    ->get();
            
            return response()->json([
                'html' => view('admin.pages.people.supplier.updateSupplierPaymentform', compact('supplier', 'payments'))->render()
            ]);
        }
    }

   public function updatePayments(Request $request, )
    {
        // return $request->all();
        
        // Validate the request data
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'payments' => 'required|array',
            'payments.*.date' => 'required|date',
            'payments.*.amount' => 'required|numeric',
        ]);
        
        // return $validated;

        $supplierId = $request->supplier_id;
        $paymentsData = $request->payments;
        
        $supplier = Supplier::findOrFail($supplierId);
        $purchase = Purchase::where('supplier_id', $supplier->id)
                ->orderBy('id', 'desc')
                ->first();

        DB::beginTransaction();
        try {
            $totalAdjustment = 0;
            $deletedPaymentsTotal = 0;

            foreach ($paymentsData as $paymentId => $payment) {
                $originalPayment = SupplierPayment::find($paymentId);
                
                if (isset($payment['delete']) && $payment['delete'] == 1) {
                    $deletedPaymentsTotal += $originalPayment->amount;
                    $originalPayment->delete();
                } else {
                    $amountDifference = $payment['amount'] - $originalPayment->amount;
                    $totalAdjustment += $amountDifference;
                    
                    $originalPayment->update([
                        'amount' => $payment['amount'],
                        'date' => $payment['date'],
                    ]);
                }
            }

            $netChange = $totalAdjustment - $deletedPaymentsTotal;
            $purchase->paid += $netChange;
            
            if ($purchase->paid < 0) {
                $purchase->paid = 0;
            }
            
            $purchase->due = $purchase->total - $purchase->paid;
            
            if ($purchase->paid > $purchase->total) {
                $purchase->due = $purchase->total - $purchase->paid;
            }
            
            $purchase->save();
            DB::commit();

            // Check if the request is AJAX
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Payments updated successfully!',
                    'redirect' => url()->previous() // Optional: return redirect URL
                ]);
            }

            return redirect()->back()->with('success', 'Payments updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error updating payments: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Error updating payments: ' . $e->getMessage());
        }
    }
    

}