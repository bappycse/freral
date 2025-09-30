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
     * Replace purchase items with cart items from session.
     */
    public function replaceItems(Request $request, Purchase $purchase): array
    {
        $cartItems = Session::get('update_cart_purchase_list', []);

        foreach ($cartItems as $item) {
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


