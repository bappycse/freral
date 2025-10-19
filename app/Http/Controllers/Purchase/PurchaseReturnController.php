<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use App\Jobs\SendResellerApiRequest;
use App\Jobs\UpdateRokomariStock;
use App\Models\ProductPrice;
use App\Models\PurchaseItem;
use App\Models\SupplierPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseReturnController extends Controller
{
    public function __invoke(Request $request)
    {
        $request->session()->forget('return_purchase_data');
        $billers = Auth::user();
        return view('admin.pages.purchases.return-invoice', compact('billers'));
    }
}
