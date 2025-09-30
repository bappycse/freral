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
        $products = $cartService->getCart();

        if (empty($products)) {
            return back()->with('error', 'Please add at least one item!');
        }

        $purchaseData = [
            'supplier_id'   => $request->supplier_id,
            'warehouse_id'  => $request->warehouse_id,
            'biller_id'     => Auth::id(),
            'purchase_date' => $request->purchase_date,
            'purchase_order_publish' => 1,
            'reference_no'  => $request->reference_no,
            'note'          => $request->note,
            'attachment'    => 1,
            'payment_term'  => $request->payment_term,
            'payment_gateway' => $request->payment_gateway,
            'total_qty'     => $request->purchase_total_qty,
            'total_amount'  => $request->purchase_total_amount,
            'discount_amount' => $request->discount_amount,
            'net_total_amount' => $request->net_total_amount,
            'paid'          => $request->paid,
            'due'           => $request->due,
            'due_date'       => $request->due_date,
            'status'        => $request->status,
            'payment_status' => $request->payment_status,
            'process_by' => Auth::id(),
            'created_by'    => Auth::id(),
        ];

        $purchaseItems = [];

        foreach ($products as $product) {
            $purchaseItems[] = [
                'product_id'            => $product['product_id'],
                'brand_id'              => $product['brand_id'],
                'warehouse_id'          => $request->warehouse_id,
                'supplier_id'           => $request->supplier_id,
                'purchase_date'         => $request->purchase_date,
                'purchase_cost'         => $product['price'],
                'previous_average_cost' => $product['ave_cost_price'],
                'expire_date'           => $product['product_exp_date'],
                'quantity'              => intval($product['quantity']),
                'quantity_received'     => intval($product['quantity']),
                'total_cost'            => $product['price'] * $product['quantity'],
                'created_by'            => Auth::id(),
                'status'                => 3,
            ];
        }

        $purchaseService->store($purchaseData, $purchaseItems);


        $cartService->clear();

        return redirect()->route('admin.purchase.index')
            ->with('success', 'Purchase created successfully!');
    }
}
