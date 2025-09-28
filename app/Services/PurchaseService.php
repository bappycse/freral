<?php
namespace App\Services;

use App\Models\{Purchase, ProductPrice, Purchase\StockHistory, SupplierPayment};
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
            // ✅ Create main purchase
            $purchase = Purchase::create($purchaseData);

            // ✅ Attach items
            $purchase->purchase_items()->createMany($purchaseItems);

            foreach ($purchaseItems as $item) {
                // update product stock
                $price = ProductPrice::firstOrNew([
                    'product_id'   => $item['product_id'],
                    'warehouse_id' => $item['warehouse_id'],
                ]);

                $oldQty = $price->quantity ?? 0;
                $newQty = $oldQty + $item['quantity'];

                $price->quantity = $newQty;
                $price->save();


                StockHistory::create([
                    'product_id'      => $item['product_id'],
                    'warehouse_id'    => $item['warehouse_id'],
                    'user_id'         => Auth::id(),
                    'action'          => 'purchase',
                    'old_quantity'    => $oldQty,
                    'new_quantity'    => $newQty,
                    'change_quantity' => $item['quantity'],
                    'note'            => "Purchase #{$purchase->id}",
                ]);
            }


            if (!empty($purchaseData['paid']) && $purchaseData['paid'] > 0) {
                SupplierPayment::create([
                    'supplier_id' => $purchaseData['supplier_id'],
                    'purchase_id' => $purchase->id,
                    'amount'      => $purchaseData['paid'],
                    'paid_by'     => $purchaseData['payment_gateway'],
                    'transaction_id' => $purchaseData['transaction_id'] ?? null,
                    'date'        => now(),
                    'note'        => "Payment for Purchase #{$purchase->id}",
                ]);
            }

            return $purchase;
        });
    }
}

