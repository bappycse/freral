<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use App\Jobs\SendResellerApiRequest;
use App\Jobs\UpdateRokomariStock;
use App\Models\ProductPrice;
use App\Models\PurchaseItem;
use App\Models\SupplierPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StorePurchaseReturnController extends Controller
{
    public function __invoke(Request $request)
    {
        dd($request->all());
        $validated = $request->validate([
            'delete_check'          => 'required|array',
            'product_id'            => 'required|array',
            'purchase_return_date'  => 'required|date',
            'biller_id'             => 'required|integer',
            'quantity'              => 'required|array',
            'quantity.*'            => 'numeric|min:1',

            /* additional arrays referenced later in the code */
            'purchase_cost'             => 'required|array',
            'purchase_cost.*'           => 'numeric|min:0',
            'previous_average_cost'     => 'nullable|array',
            'previous_average_cost.*'   => 'numeric|min:0',

            'expire_date'               => 'nullable|array',
            'expire_date.*'             => 'nullable|date',

            'purchase_date'             => 'nullable|array',
            'purchase_date.*'           => 'nullable|date',

            /* optional payment‑adjustment fields */
            'amount'        => 'nullable|array',
            'amount.*'      => 'numeric|min:0',
            'purchase_id'   => 'nullable|array',
            'purchase_id.*' => 'integer',
            'payment_id'    => 'nullable|array',
            'payment_id.*'  => 'integer',
            'note'          => 'nullable|string|max:255',
            'reference_no'  => 'nullable|string|max:191',
            'purchase_return_note' => 'nullable|string',
        ]);

        /* -----------------------------------------------------------------
         | 2. Fetch and verify session data created on the “return” screen
         * ----------------------------------------------------------------- */
        $returnPurchaseData = $request->session()->get('return_purchase_data');

        if (!$returnPurchaseData || !isset($returnPurchaseData[0])) {
            return redirect()
                ->route('admin.purchase.index')
                ->with('error', 'Invalid session data.');
        }

        /* -----------------------------------------------------------------
         | 3. Build the items array and accumulate totals
         * ----------------------------------------------------------------- */
        $returnItems   = [];
        $totalQty      = 0;
        $totalAmount   = 0;
        $update_stocks = [];
        foreach ($request->delete_check as $deleteProductId) {
            $key = array_search($deleteProductId, $request->product_id, true);

            // Skip if product not found in array or qty invalid
            if ($key === false || ($request->quantity[$key] ?? 0) <= 0) {
                continue;
            }

            /* ---- 3a. Ensure enough stock in the warehouse ---- */
            $availableQty = ProductPrice::where('product_id', $deleteProductId)
                ->where('warehouse_id', $returnPurchaseData[0]['warehouse_id'])
                ->value('quantity');

            if ($request->quantity[$key] > $availableQty) {
                return back()->withInput()->withErrors([
                    'quantity' => "Quantity exceeds available stock for product ID {$deleteProductId}."
                ]);
            }

            /* ---- 3b. Calculate totals & push into $returnItems ---- */
            $itemQty   = $request->quantity[$key];
            $unitCost  = $request->purchase_cost[$key];          // validated numeric
            $itemTotal = $unitCost * $itemQty;

            $returnItems[] = [
                'warehouse_id'          => $returnPurchaseData[0]['warehouse_id'],
                'supplier_id'           => $returnPurchaseData[0]['supplier_id'],
                'product_id'            => $deleteProductId,
                'previous_average_cost' => $request->previous_average_cost[$key] ?? null,
                'purchase_cost'         => $unitCost,
                'expire_date'           => $request->expire_date[$key]   ?? null,
                'purchase_date'         => $request->purchase_date[$key] ?? null,
                'quantity'              => $itemQty,
                'total_cost'            => $itemTotal,
            ];

            $totalQty    += $itemQty;
            $totalAmount += $itemTotal;
        }

        if (empty($returnItems)) {
            return back()->with('error', 'No valid products selected for return.');
        }

        /* -----------------------------------------------------------------
         | 4. Perform all DB writes inside a single transaction
         * ----------------------------------------------------------------- */
        DB::beginTransaction();

        try {
            /* ---- 4a. Create purchase return master record ---- */
            $purchaseReturn = PurchaseReturn::create([
                'purchase_id'          => $returnPurchaseData[0]['purchase_id'],
                'biller_id'            => $request->biller_id,
                'warehouse_id'         => $returnPurchaseData[0]['warehouse_id'],
                'supplier_id'          => $returnPurchaseData[0]['supplier_id'],
                'purchase_return_date' => $request->purchase_return_date,
                'reference_no'         => $request->reference_no ?? $this->generateReferenceNo(),
                'purchase_return_note' => $request->purchase_return_note,
                'total_qty'            => $totalQty,
                'total_amount'         => $totalAmount,
                'created_by'           => Auth::id(),
            ]);

            /* ---- 4b. Insert the individual return‑item rows ---- */
            $purchaseReturn->purchase_return_item()->createMany($returnItems);

            /* ---- 4c. Inventory and PurchaseItem updates ---- */
            foreach ($returnItems as $item) {

                /*  Inventory (ProductPrice)  */
                $priceRow = ProductPrice::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $item['warehouse_id'])
                    ->lockForUpdate()
                    ->first();

                if ($priceRow) {
                    $priceRow->quantity = max(0, $priceRow->quantity - $item['quantity']);
                    $priceRow->save();
                }

                /*  Original PurchaseItem  */
                $purchaseItem = PurchaseItem::where('purchase_id', $returnPurchaseData[0]['purchase_id'])
                    ->where('product_id', $item['product_id'])
                    ->lockForUpdate()
                    ->first();

                if ($purchaseItem) {
                    $purchaseItem->quantity        = max(0, $purchaseItem->quantity - $item['quantity']);
                    $purchaseItem->total_cost      = max(0, $purchaseItem->total_cost - $item['total_cost']);
                    $purchaseItem->return_quantity += $item['quantity'];
                    $purchaseItem->status          = ($purchaseItem->quantity == 0) ? 0 : 2;
                    $purchaseItem->save();
                }
                $product = Product::find($item['product_id']);

                $data = [
                    "product_id" => $item['product_id'],
                    "sku" => $product->sku ?? '',
                    "supplier" => 'AzanWholeSale',
                    "name" => $product->name ?? '',
                    "price" => $product->price_2 ?? '',
                    "wholesale_price" => $product->wholesale_price ?? '',
                    "stock" => $priceRow->quantity ?? '',
                ];

                if ($this->isOutOfStock($priceRow)) {
                    SendResellerApiRequest::dispatch('update-stock', $data, 'Savers API')->onQueue('su_api');
                    UpdateRokomariStock::dispatch('purchase_return', $data, 'Savers API')->onQueue('su_api');
                }

            }

            $purchase = Purchase::lockForUpdate()->findOrFail($returnPurchaseData[0]['purchase_id']);

            $purchase->total_qty   = max(0, $purchase->total_qty   - $totalQty);
            $purchase->total_amount= max(0, $purchase->total_amount- $totalAmount);
            $purchase->due         = max(0, $purchase->due         - $totalAmount);
            $purchase->status      = ($purchase->total_qty == 0) ? 0 : 2;
            $purchase->save();

            /* ---- 4e. Optional: adjust existing SupplierPayments ---- */
            if (
                $totalAmount > 0 &&
                $request->filled('payment_id') &&
                is_array($request->payment_id)
            ) {
                $totalAdjustment = 0;

                foreach ($request->payment_id as $idx => $paymentId) {
                    $newAmount = $request->amount[$paymentId];
                    if ($newAmount === null) {
                        continue;   // nothing to adjust for this row
                    }

                    $supplierPayment = SupplierPayment::lockForUpdate()->find($paymentId);
                    if (!$supplierPayment) {
                        continue;   // skip non‑existent records
                    }

                    $original = $supplierPayment->amount;
                    $supplierPayment->update([
                        'amount' => $newAmount,
                        'note'   => $request->note ?? 'Adjusted for purchase return',
                    ]);

                    $totalAdjustment += ($original - $newAmount); // positive if reduced
                }

                // Re‑calculate Purchase.paid + due
                $purchase->paid = max(0, $purchase->paid - $totalAdjustment);
                $purchase->due  = max(0, $purchase->grand_total - $purchase->paid);
                $purchase->edit_status = 0;
                $purchase->save();
            }

            DB::commit();

            /* ---- 4f. Clear the session slice used on the wizard page ---- */
            $request->session()->forget('return_purchase_data');

            return redirect()
                ->route('admin.purchase.index')
                ->with('success', 'Purchase return successfully processed!');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}
