<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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
    private $purchaseRequest;

    public function __construct($purchase, $request)
    {
        $this->purchase = $purchase;
        $this->purchaseRequest = $request;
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
        $historyData['reference_id'] = $this->purchase->id;
        $historyData['reference_type'] = 'purchase';
        $historyData['action'] = 'update';
        $historyData['warehouse_id'] = $this->purchase->warehouse_id;
        $historyData['user_id'] = Auth::user()->id;


        DB::transaction(function () use ($cartItems, $historyData) {
            $purchaseItems = $this->purchase->purchase_items()->get();

            foreach ($purchaseItems as $purchaseItem) {
                $product =  Product::with(['productPrice' => function ($query) use ($purchaseItem) {
                    $query->where('warehouse_id', $purchaseItem->warehouse_id);
                }])->find($purchaseItem->product_id);

                $match = collect($cartItems)->firstWhere('product_id', $purchaseItem->product_id);

                $pOldQty = $product->productPrice->quantity;
                $oldQty = convertToInt($purchaseItem->quantity) ?? null;

                if ($match) {
                    $newQty = convertToInt($match['quantity']);

                    $historyData['product_id'] = $match['product_id'];
                    $totalCost = convertToInt($match['quantity']) * convertToInt($match['price']);

                    if ($newQty >= $oldQty) {
                        $stockAdd = true;
                        $diff   = $newQty - $oldQty;
                    } else {
                        $stockAdd = false;
                        $diff   = $oldQty - $newQty;
                    }

                    $query = ProductPrice::where('product_id', $purchaseItem->product_id)
                        ->where('warehouse_id', $this->purchase->warehouse_id);

                    if ($stockAdd) {
                        $query->increment('quantity', $diff);
                    } else {
                        if($diff > $pOldQty){
                            return false;
                        }
                        $query->decrement('quantity', $diff);
                    }

                    $historyData['sku'] = $product->sku;
                    $historyData['old_quantity'] = $oldQty;
                    $historyData['change_quantity'] = $diff;
                    $historyData['current_quantity'] = $pOldQty + $diff;
                    $historyData['old_cost_price'] = $match['ave_cost_price'];
                    $historyData['cost_price'] = $match['price'];
                    $historyData['total_cost'] = $totalCost;

                    StockHistoryService::log($historyData);

                    $purchaseItem->update([
                        'quantity'      => $newQty,
                        'purchase_cost' => $match['price'],
                        'total_cost'    => $totalCost,
                        'expire_date'   => $match['product_exp_date'] ?? null,
                    ]);

                } else {
                    $qtyToRemove = convertToInt($purchaseItem->quantity) ;
                    $historyData['product_id'] = $purchaseItem->product_id;
                    $historyData['sku'] = $product->sku;
                    $historyData['old_quantity'] = convertToInt($purchaseItem->quantity);
                    $historyData['change_quantity'] = $pOldQty - $oldQty;
                    $historyData['current_quantity'] = $pOldQty - $oldQty;
                    $historyData['action'] = 'delete';

                    if ($qtyToRemove > $pOldQty) {
                        return false;
                    }

                    StockHistoryService::log($historyData);

                    $purchaseItem->delete();
                    ProductPrice::where('product_id', $purchaseItem->product_id)
                        ->where('warehouse_id', $this->purchase->warehouse_id)
                        ->decrement('quantity', $qtyToRemove);
                }
            }

            foreach ($cartItems as $cartItem) {
                $product =  Product::with(['productPrice' => function ($query) use ($cartItem) {
                    $query->where('warehouse_id', $this->purchase->warehouse_id);
                }])->find($cartItem['product_id']);

                $exists = $purchaseItems->firstWhere('product_id', $cartItem['product_id']);
                $historyData['product_id'] = $cartItem['product_id'];
                $historyData['sku'] = $product->sku;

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

                    $pOldQty = convertToInt($product->productPrice->quantity);
                    $newQty = convertToInt($cartItem['quantity']);
                    $currentQty = $pOldQty + $newQty;
                    $totalCost = convertToInt($cartItem['quantity']) * convertToInt($cartItem['price']);

                    $historyData['old_quantity'] = 0;
                    $historyData['change_quantity'] = $newQty;
                    $historyData['current_quantity'] = $currentQty;
                    $historyData['old_cost_price'] = $cartItem['ave_cost_price'];
                    $historyData['cost_price'] = $cartItem['price'];
                    $historyData['total_cost'] = $totalCost;
                    $historyData['action'] = 'store';

                    StockHistoryService::log($historyData);

                    ProductPrice::where('product_id', $new->product_id)
                        ->where('warehouse_id', $this->purchase->warehouse_id)
                        ->increment('quantity', $new->quantity);
                }
            }
        });

        return Session::get('update_cart_purchase_list', []);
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
     * Clear cart session data after update
     */
    public function clearSession(Request $request): void
    {
        $request->session()->forget('update_cart_purchase_list');
        $request->session()->forget('update_purchase_warehouse_supplier');
    }
}


