<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceReturnController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->session()->forget('product_order_data');
        $billers = Auth::user();
        return view('admin.pages.sales.return.create', compact('billers'));
    }
}
