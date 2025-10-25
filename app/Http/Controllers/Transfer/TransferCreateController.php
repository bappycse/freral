<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransferCreateController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function __invoke(Request $request)
    {
        $request->session()->forget('session_transfer_list');
        $request->session()->forget('from_warehouse_id');
        $request->session()->forget('to_warehouse_id');

        $billers = Auth::user();
        $warehouses = Warehouse::where('status', 1)->orderBy('id', 'ASC')->get();

        return view('admin.pages.transfers.create', compact('warehouses', 'billers'));
    }
}
