<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Common;
use App\Models\PurchaseItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CartUpdateService
{
    /**
     * @var Purchase
     */
    private $purchase;
    /**
     * @var mixed
     */
    private $warehouseId;

    public function __construct(Purchase &$purchase, $warehouseId)
    {
        $this->purchase = $purchase;
        $this->warehouseId = $warehouseId;
    }
    /**
     * Replace purchase items with cart items from session.
     */
    public function replaceItems(): array
    {
        $this->purchase->load([
            'purchase_items' => function ($query) {
                $query->orderBy('id', 'asc');
            },
            'purchase_items.product',
        ]);

        $cartItems = Session::get('update_cart_purchase_list', []);

        DB::transaction(function () use ($cartItems) {
            $purchaseItems = $this->purchase->purchase_items()->get();

            foreach ($purchaseItems as $purchaseItem) {
                $match = collect($cartItems)->firstWhere('product_id', $purchaseItem->product_id);

                if ($match) {

                    $oldQty = (float)$purchaseItem->quantity;
                    $newQty = (float)$match['quantity'];
                    $diff   = $newQty - $oldQty;

                    $purchaseItem->update([
                        'quantity'      => $newQty,
                        'purchase_cost' => $match['price'],
                        'total_cost'    => convertToInt($match['quantity']) * convertToInt($match['price']),
                        'expire_date'   => $match['product_exp_date'] ?? null,
                    ]);


                    if ($diff != 0) {
                        ProductPrice::where('product_id', $purchaseItem->product_id)
                            ->where('warehouse_id', $this->purchase->warehouse_id)
                            ->increment('quantity', $diff);
                    }
                } else {

                    $qtyToRemove = convertToInt($purchaseItem->quantity) ;

                    $purchaseItem->delete();
                    ProductPrice::where('product_id', $purchaseItem->product_id)
                        ->where('warehouse_id', $this->purchase->warehouse_id)
                        ->decrement('quantity', $qtyToRemove);
                }
            }

            foreach ($cartItems as $cartItem) {
                $exists = $purchaseItems->firstWhere('product_id', $cartItem['product_id']);

                if (!$exists) {
                    $new = $this->purchase->purchase_items()->create([
                        'product_id'       => $cartItem['product_id'],
                        'brand_id'         => $cartItem['brand_id'] ?? null,
                        'warehouse_id'     => $this->purchase->warehouse_id,
                        'supplier_id'      => $this->purchase->supplier_id,
                        'purchase_cost'    => $cartItem['price'],
                        'quantity'         => $cartItem['quantity'],
                        'quantity_received'=> $cartItem['quantity'],
                        'total_cost'       => convertToInt($cartItem['quantity']) * convertToInt($cartItem['price']),
                        'expire_date'      => $cartItem['product_exp_date'] ?? null,
                        'status'           => 1,
                        'created_by'       => auth()->id(),
                    ]);

                    ProductPrice::where('product_id', $new->product_id)
                        ->where('warehouse_id', $this->purchase->warehouse_id)
                        ->increment('quantity', $new->quantity);
                }
            }
        });


        $cartItems = Session::get('update_cart_purchase_list', []);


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


