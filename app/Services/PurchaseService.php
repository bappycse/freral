<?php

namespace App\Services;

use App\Jobs\SendResellerApiRequest;
use App\Jobs\UpdateRokomariStock;
use Illuminate\Http\Request;
use App\Models\{Product, Purchase, ProductPrice, Purchase\StockHistory, PurchaseItem, SupplierPayment};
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

    /**
     * Update purchase with items, stock update & payment
     */
    public function update(Request $request, Purchase $purchase): void
    {
        DB::transaction(function () use ($request, $purchase) {
            // rollback old stock
            $purchase->load('purchase_items.product');
            foreach ($purchase->purchase_items as $item) {
                ProductPrice::where('product_id', $item->product_id)
                    ->where('warehouse_id', $item->warehouse_id)
                    ->decrement('quantity', $item->quantity);
            }

            // delete old items
            $purchase->purchase_items()->delete();

            // use CartUpdateService for items
            $cartService = new CartUpdateService();
            $cartItems = $cartService->replaceItems($request, $purchase);

            // update purchase record
            $purchase->update([
                'reference_no'    => $request->reference_no,
                'biller_id'       => Auth::id(),
                'note'            => $request->note,
                'attachment'      => 1,
                'payment_term'    => $request->payment_term,
                'payment_gateway' => $request->payment_gateway,
                'transaction_id'  => $request->transaction_id,
                'payment_status'  => $request->payment_status,
                'total_qty'       => $request->purchase_total_qty,
                'total_amount'    => $request->purchase_total_amount,
                'discount_amount' => $request->discount_amount,
                'net_total_amount'=> $request->net_total_amount,
                'paid'            => $request->paid,
                'due'             => $request->due,
                'due_date'        => $request->due_date,
                'process_by'      => Auth::id(),
                'created_by'      => Auth::id(),
                'status'          => $request->status,
            ]);

            // supplier payments
            $this->updateSupplierPayment($request, $purchase);

            // recalc payment status
            $this->updatePaymentStatus($request, $purchase);

            // stock + product cost updates
            $cartService->updateStock($request, $cartItems);

            // clear session
            $cartService->clearSession($request);
        });
    }



    private function updateSupplierPayment(Request $request, Purchase $purchase): void
    {
        $totalPaid = SupplierPayment::where('purchase_id', $purchase->id)->sum('amount');
        $newPayment = $request->paid - $totalPaid;

        if ($newPayment > 0) {
            SupplierPayment::create([
                'supplier_id'    => $request->supplier_id,
                'purchase_id'    => $purchase->id,
                'amount'         => $newPayment,
                'paid_by'        => $request->payment_gateway,
                'mobile_banking' => $request->transaction_id,
                'note'           => "This payment on updated Purchase {$purchase->id}",
                'date'           => now(),
                'status'         => 1,
            ]);
        }
    }

    private function updatePaymentStatus(Request $request, Purchase $purchase): void
    {
        $status = 0; // due
        $net = (float) $request->net_total_amount;
        $paid = (float) $request->paid;
        $due  = (float) $request->due;

        if ($due <= 0) {
            $status = 1; // fully paid
        } elseif ($paid > 0) {
            $status = 2; // partial
        }

        $purchase->update(['payment_status' => $status]);
    }
}

