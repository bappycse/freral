<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\ProductOrder;
use App\Models\Purchase;
use App\Models\Quotation;
use App\Models\Supplier;
use App\Models\Transfer;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $sales = ProductOrder::with('customer')->orderBy('id','DESC')->take(10)->get();
        $quotations = Quotation::with('customer')->orderBy('id','DESC')->take(10)->get();
        $purchases = Purchase::with('supplier')->orderBy('id','DESC')->take(10)->get();
        $transfers = Transfer::with('warehouse','toWarehouse')->orderBy('id','DESC')->take(10)->get();
        $customers = Customer::with('customer_address')->orderBy('id','DESC')->take(10)->get();
        $suppliers = Supplier::orderBy('id','DESC')->take(10)->get();

        return view('admin.pages.dashboard',compact(
            'sales',
            'quotations',
            'purchases',
            'transfers',
            'customers',
            'suppliers',
        ));
    }
}
