<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use App\Models\TaxRate;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PurchaseCreateController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function __invoke(Request $request)
    {
        if ($request->session()->has('product')) {
            $product = $request->session()->get('product');
        } else {
            $product = NULL;
        }
        $billers = Auth::user();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();
        $warehouses = Warehouse::where('status',1)->orderBy('id', 'ASC')->get();
        $suppliers = Supplier::orderBy('name', 'ASC')->get();

        return view('admin.pages.purchases.add', compact('warehouses', 'suppliers', 'taxes', 'billers'));
    }
}
