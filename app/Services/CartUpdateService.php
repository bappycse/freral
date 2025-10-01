<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartUpdateService
{
    /**
     * @var Purchase
     */
    private $purchase;

    public function __construct(Purchase &$purchase)
    {
        $this->purchase = $purchase;
    }
    /**
     * Replace purchase items with cart items from session.
     */
    public function replaceItems(): array
    {

        $this->purchase->load([
            'purchase_items' => function ($query) {
                $query->orderBy('id', 'asc');   // or 'created_at', 'asc'
            },
            'purchase_items.product',
        ]);

        $cartItems = Session::get('update_cart_purchase_list', []);
        $purchaseItems = $this->purchase->purchase_items;

        $updatedPurchaseItems = $purchaseItems->map(function ($purchaseItem) use ($cartItems) {
            foreach ($cartItems as $cartItem) {
                if ($purchaseItem->product_id == $cartItem['product_id']) {
                    // If quantities match, drop this item (will handle in filter)
                    if ((int) round($purchaseItem->quantity) == (int) round($cartItem['quantity'])
                        && (int) round($purchaseItem->purchase_cost) == (int) round($cartItem['price'])) {
                        dd('ee',(int) round($purchaseItem->purchase_cost), (int) round($cartItem['price']));
                        return null;
                    }
                    // Otherwise, adjust to difference
                    $prevQty = ((float)$purchaseItem->quantity);
                    $newQty = (int) round($purchaseItem->quantity) + (int) round($cartItem['quantity']);
                    $changeQty = (float)$purchaseItem->quantity - $newQty;

                    dd($prevQty, $newQty, $changeQty);

                }
                dd($cartItem);
            }
            return $purchaseItem;
        })->filter()->values();



        $cartItems = Session::get('update_cart_purchase_list', []);

        foreach ($cartItems as $key => $item) {
           if (
               $prevItems[$key]['product_id'] == $item->product_id &&
               $prevItems[$key]['quantity'] > $item->quantity)
           {

           }
            PurchaseItem::create([
                'purchase_id'           => $purchase->id,
                'product_id'            => $item['product_id'],
                'brand_id'              => $item['brand_id'],
                'warehouse_id'          => $request->warehouse_id,
                'supplier_id'           => $request->supplier_id,
                'purchase_date'         => $request->purchase_date,
                'purchase_cost'         => $item['price'],
                'expire_date'           => $item['product_exp_date'],
                'previous_average_cost' => $item['ave_cost_price'],
                'quantity'              => (int) $item['quantity'],
                'quantity_received'     => (int) $item['quantity'],
                'total_cost'            => $item['price'] * $item['quantity'],
                'created_by'            => Auth::id(),
            ]);
        }

        return $cartItems;
    }

    /**
     * Update stock and last cost price for all cart items.
     */
    public function updateStock(Request $request, array $cartItems): void
    {
        foreach ($cartItems as $item) {
            ProductPrice::where('product_id', $item['product_id'])
                ->where('warehouse_id', $request->warehouse_id)
                ->increment('quantity', $item['quantity']);



            Product::where('id', $item['product_id'])
                ->update(['last_cost_price' => $item['price']]);
        }
    }

    /**
     * Clear cart session data after update.
     */
    public function clearSession(Request $request): void
    {
        $request->session()->forget('update_cart_purchase_list');
        $request->session()->forget('update_purchase_warehouse_supplier');
    }
}


