<?php

namespace App\Services\Purchase;

use Illuminate\Support\Facades\Log;
use App\Models\{
    PurchaseReturn,
    PurchaseItem,
    Purchase,
    SupplierPayment,
    ProductPrice,
    Product
};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Jobs\{SendResellerApiRequest, UpdateRokomariStock};

class PurchaseReturnService
{
    public function processReturn(array $validated, $request)
    {
        //dd($validated);
        $session = $request->session()->get('return_purchase_data');
        if (!$session || !isset($session[0])) {
            Log::warning('Invalid session data.');
        }
        $session = $session[0];

        // Prepare items
        $items = $this->prepareItems($validated, $session);
        if (empty($items)) {
            Log::warning("No valid products selected for return.");
        }

        DB::transaction(function () use ($validated, $session, $items, $request) {

            // Create Purchase Return
            $purchaseReturn = PurchaseReturn::create([
                'purchase_id'          => $session['purchase_id'],
                'biller_id'            => $validated['biller_id'],
                'warehouse_id'         => $session['warehouse_id'],
                'supplier_id'          => $session['supplier_id'],
                'purchase_return_date' => $validated['purchase_return_date'],
                'reference_no'         => $validated['reference_no'] ?? $this->generateReferenceNo(),
                'purchase_return_note' => $validated['purchase_return_note'] ?? null,
                'total_qty'            => array_sum(array_column($items, 'quantity')),
                'total_amount'         => array_sum(array_column($items, 'total_cost')),
                'created_by'           => Auth::id(),
            ]);

            // Create child items
            $purchaseReturn->purchase_return_item()->createMany($items);

            // Update stock & original purchase items
            $this->updateStockAndPurchaseItems($items, $session['purchase_id']);

            // Update purchase totals
            $this->updatePurchaseSummary($items, $session['purchase_id']);

            // Optional Supplier Payment Adjustments
            if ($request->filled('payment_id')) {
                $this->adjustSupplierPayments($validated, $session['purchase_id']);
            }
        });

        $request->session()->forget('return_purchase_data');
    }

    private function prepareItems($validated, $session)
    {
        $items = [];
        foreach ($validated['delete_check'] as $id) {
            $key = array_search($id, $validated['product_id']);
            if ($key === false || ($validated['quantity'][$key] ?? 0) <= 0) {
                continue;
            }

            $available = ProductPrice::where('product_id', $id)
                ->where('warehouse_id', $session['warehouse_id'])
                ->value('quantity');

            if ($validated['quantity'][$key] > $available) {
                throw new \Exception("Quantity exceeds available stock for product ID {$id}.");
            }

            $qty = $validated['quantity'][$key];
            $cost = $validated['purchase_cost'][$key];
            $items[] = [
                'warehouse_id' => $session['warehouse_id'],
                'supplier_id'  => $session['supplier_id'],
                'product_id'   => $id,
                'quantity'     => $qty,
                'purchase_cost'=> $cost,
                'total_cost'   => $qty * $cost,
            ];
        }
        return $items;
    }

    private function updateStockAndPurchaseItems($items, $purchaseId)
    {
        foreach ($items as $item) {
            $priceRow = ProductPrice::where('product_id', $item['product_id'])
                ->where('warehouse_id', $item['warehouse_id'])
                ->lockForUpdate()
                ->first();

            if ($priceRow) {
                $priceRow->quantity = max(0, $priceRow->quantity - $item['quantity']);
                $priceRow->save();
            }

            $purchaseItem = PurchaseItem::where('purchase_id', $purchaseId)
                ->where('product_id', $item['product_id'])
                ->lockForUpdate()
                ->first();

            if ($purchaseItem) {
                $purchaseItem->quantity -= $item['quantity'];
                $purchaseItem->return_quantity += $item['quantity'];
                $purchaseItem->total_cost -= $item['total_cost'];
                $purchaseItem->status = ($purchaseItem->quantity <= 0) ? 0 : 2;
                $purchaseItem->save();
            }

            $product = Product::find($item['product_id']);
            $data = [
                "product_id" => $item['product_id'],
                "sku" => $product->sku ?? '',
                "name" => $product->name ?? '',
                "stock" => $priceRow->quantity ?? 0,
            ];

            if (($priceRow->quantity ?? 0) <= 0) {
                SendResellerApiRequest::dispatch('update-stock', $data, 'Savers API')->onQueue('su_api');
                UpdateRokomariStock::dispatch('purchase_return', $data, 'Savers API')->onQueue('su_api');
            }
        }
    }

    private function updatePurchaseSummary($items, $purchaseId)
    {
        $purchase = Purchase::lockForUpdate()->findOrFail($purchaseId);
        $qty = array_sum(array_column($items, 'quantity'));
        $amount = array_sum(array_column($items, 'total_cost'));

        $purchase->total_qty -= $qty;
        $purchase->total_amount -= $amount;
        $purchase->due = max(0, $purchase->due - $amount);
        $purchase->status = ($purchase->total_qty <= 0) ? 0 : 2;
        $purchase->save();
    }

    private function adjustSupplierPayments($validated, $purchaseId)
    {
        $purchase = Purchase::lockForUpdate()->findOrFail($purchaseId);
        $totalAdjustment = 0;

        foreach ($validated['payment_id'] as $paymentId) {
            $newAmount = $validated['amount'][$paymentId] ?? null;
            if ($newAmount === null) continue;

            $payment = SupplierPayment::lockForUpdate()->find($paymentId);
            if (!$payment) continue;

            $original = $payment->amount;
            $payment->update([
                'amount' => $newAmount,
                'note' => $validated['note'] ?? 'Adjusted for return'
            ]);

            $totalAdjustment += ($original - $newAmount);
        }

        $purchase->paid -= $totalAdjustment;
        $purchase->due = $purchase->grand_total - $purchase->paid;
        $purchase->save();
    }

    private function generateReferenceNo()
    {
        return 'RET-' . strtoupper(uniqid());
    }
}

