<?php

namespace App\Services\Purchase;

use App\Jobs\SendResellerApiRequest;
use App\Jobs\UpdateRokomariStock;
use App\Services\StockHistoryService;
use App\Models\{PurchaseReturn, PurchaseItem, Purchase, SupplierPayment, ProductPrice, Product};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use function Symfony\Component\String\s;


class PurchaseReturnService
{
    public function processReturn(array $validated, $request)
    {
        try {
            DB::transaction(function () use ($validated, $request) {

                $session = $request->session()->get('return_purchase_data')[0];

                $items = $this->prepareItems($validated, $session);
                if (!$items) {
                    throw new \Exception("No items found for return.");
                }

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

                $purchaseReturn->purchase_return_item()->createMany($items);

                $this->updateStockAndPurchaseItems($items, $session['purchase_id']);

                $this->updatePurchaseSummary($items, $session['purchase_id']);

                if ($request->filled('payment_id')) {
                    $this->adjustSupplierPayments($validated, $session['purchase_id']);
                }
            });

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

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

            $productOldQty = $priceRow->quantity;

            $historyData['reference_id'] = $purchaseId;
            $historyData['reference_type'] = 'purchase';
            $historyData['action'] = 'return';
            $historyData['warehouse_id'] =  $item['warehouse_id'];
            $historyData['user_id'] = Auth::user()->id;
            $historyData['product_id'] = $item['product_id'];

            if (!$priceRow) {
                throw new \Exception("Product not found for warehouse!");
            }

            if ($priceRow->quantity < $item['quantity']) {
                throw new \Exception("Not enough stock available!");
            }

            $purchaseItem = PurchaseItem::where('purchase_id', $purchaseId)
                ->where('product_id', $item['product_id'])
                ->lockForUpdate()
                ->first();

            if (!$purchaseItem->quantity >= $item['quantity']) {
                throw new \Exception("Not enough stock available!");
            }

            $priceRow->decrement('quantity', $item['quantity']);

            [$productAvgCost] = $this->calculateAverageCost($item['product_id'], $priceRow->quantity, convertToInt($item['purchase_cost']));
            // Handle Purchase Item

            if ($purchaseItem) {
                $purchaseItem->decrement('quantity', $item['quantity']);
                $purchaseItem->increment('return_quantity', $item['quantity']);
                $purchaseItem->decrement('total_cost', $item['total_cost']);
                $purchaseItem->status = ($purchaseItem->quantity <= 0) ? 0 : 2;
                $purchaseItem->save();
            }

            $product = Product::find($item['product_id']);

            $data = [
                "product_id" => $item['product_id'],
                "sku"        => $product->sku ?? '',
                "supplier"   => "AzanWholeSale",
                "name"       => $product->name ?? '',
                "price"      => $priceRow->price_2 ?? '',
                "stock"      => $priceRow->quantity
            ];

            if ($priceRow->quantity < 5 && $item['warehouse_id'] == 1) {
                SendResellerApiRequest::dispatch('update-stock', $data, 'Savers API')->onQueue('su_api');
                UpdateRokomariStock::dispatch('purchase_return', $data, 'Savers API')->onQueue('su_api');
            }

            $historyData['sku'] = $product->sku;
            $historyData['old_cost_price'] = $item['purchase_cost'];
            $historyData['cost_price'] = $productAvgCost;
            $historyData['total_cost'] = $item['total_cost'];
            $historyData['old_quantity'] = $productOldQty;
            $historyData['current_quantity'] = $priceRow->quantity;
            $historyData['change_quantity'] = $item['quantity'];

            StockHistoryService::log($historyData);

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

    public function calculateAverageCost($productId, $quantity, $purchaseCost): array
    {
        $totals = PurchaseItem::where('product_id', $productId)
                ->whereNull('deleted_at') // optional, if you use soft deletes
                ->selectRaw('
            SUM(quantity) as total_qty,
            SUM(purchase_cost * quantity) as total_cost
        ')->first();

        $previousQty  = convertToInt($totals->total_qty) ?? 0;
        $previousCost = convertToInt($totals->total_cost) ?? 0;
        $currentTotalCost =  $purchaseCost * $quantity;

        $totalQty = $previousQty + $quantity;
        $totalCost = $previousCost + $currentTotalCost;
        $averageCost = $totalQty > 0 ? round($totalCost / $totalQty, 2) : 0;

        return [$averageCost];
    }
}

