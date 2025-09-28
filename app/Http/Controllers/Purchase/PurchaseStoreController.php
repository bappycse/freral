<?php


namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use App\Services\PurchaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PurchaseStoreController extends Controller
{
    public function __invoke(Request $request, CartService $cartService, PurchaseService $purchaseService)
    {
        // ✅ get purchase items from session cart
        $cart = $cartService->getCart();

        if (empty($cart)) {
            return back()->with('error', 'Please add at least one item!');
        }

        $purchaseData = [
            'supplier_id'   => $request->supplier_id,
            'warehouse_id'  => $request->warehouse_id,
            'biller_id'     => Auth::id(),
            'purchase_date' => $request->purchase_date,
            'reference_no'  => $request->reference_no,
            'note'          => $request->note,
            'total_qty'     => $request->purchase_total_qty,
            'total_amount'  => $request->purchase_total_amount,
            'net_total_amount' => $request->net_total_amount,
            'paid'          => $request->paid,
            'due'           => $request->due,
            'status'        => $request->status,
            'created_by'    => Auth::id(),
        ];

        // ✅ store purchase using service
        $purchase = $purchaseService->store($purchaseData, $cart);

        // ✅ clear cart after purchase
        $cartService->clear();

        return redirect()->route('purchases.show', $purchase->id)
            ->with('success', 'Purchase created successfully!');
    }
}
