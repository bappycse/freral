<?php


namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use App\Models\ProductPrice;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\SupplierPayment;
use App\Services\CartService;
use App\Services\PurchaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class PurchaseUpdateController extends Controller
{
    public function __invoke(Request $request, Purchase $purchase, PurchaseService $service)
    {
        $service->update($request, $purchase);

        return redirect()
            ->route('admin.purchase.index')
            ->with('success', 'Purchase updated successfully!');
    }
}
