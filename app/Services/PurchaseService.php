<?php

namespace App\Services;

use App\Jobs\SendResellerApiRequest;
use App\Jobs\UpdateRokomariStock;
use App\Models\{Product, Purchase, ProductPrice, Purchase\StockHistory, SupplierPayment};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseService
{
    /**
     * Store purchase with items, stock update & payment
     */
    public function store(array $purchaseData, array $purchaseItems): Purchase
    {
        return DB::transaction(function () use ($purchaseData, $purchaseItems) {

            $purchase = Purchase::create($purchaseData);
            $purchase->purchase_items()->createMany($purchaseItems);

            foreach ($purchaseItems as $item) {

                $price = ProductPrice::firstOrNew([
                    'product_id'   => $item['product_id'],
                    'warehouse_id' => $item['warehouse_id'],
                ]);

                $product = Product::with('purchase_item')->find($item['product_id']);

                $previousQty  = $product->purchase_item->sum('quantity');
                $previousCost = $product->purchase_item->sum('total_cost');
                $newQty  = $item['quantity'];
                $newCost = $item['total_cost'];
                $totalQty  = $previousQty + $newQty;
                $totalCost = $previousCost + $newCost;
                $productAvgCost = $totalQty > 0 ? ceil($totalCost / $totalQty) : $item['purchase_cost'];

                $oldQty = $price->quantity ?? 0;
                $newQty = $oldQty + $item['quantity'];

                $product->update(['cost_price' => $productAvgCost]);

                $productData = StockService::buildProductData($item['product_id'], $item['warehouse_id']);

                SendResellerApiRequest::dispatch('update-stock', $productData, 'Savers API')->onQueue('su_api');
                UpdateRokomariStock::dispatch('purchase', $productData, 'Savers API')->onQueue('su_api');


                $price->quantity = $newQty;
                $price->save();

                StockHistory::create([
                    'purchase_id'     => $purchase->id,
                    'sku'             => $product->sku,
                    'product_id'      => $item['product_id'],
                    'warehouse_id'    => $item['warehouse_id'],
                    'user_id'         => Auth::id(),
                    'action'          => 'purchase',
                    'old_quantity'    => $oldQty,
                    'current_quantity'  => $newQty,
                    'change_quantity'   => $item['quantity'],
                    'old_cost_price'    => $item['previous_average_cost'],
                    'cost_price'        => $productAvgCost,
                    'total_cost'        => $item['total_cost'],
                    'note'              => "Purchase #{$purchase->id}",
                ]);
            }

            if (!empty($purchaseData['paid']) && $purchaseData['paid'] > 0) {
                SupplierPayment::create([
                    'supplier_id' => $purchaseData['supplier_id'],
                    'purchase_id' => $purchase->id,
                    'amount'      => $purchaseData['paid'],
                    'paid_by'     => $purchaseData['payment_gateway'],
                    'mobile_banking' => $purchaseData['transaction_id'] ?? null,
                    'date'        => now(),
                    'note'        => "Payment for Purchase #{$purchase->id}",
                ]);
            }

            return $purchase;
        });
    }
}

