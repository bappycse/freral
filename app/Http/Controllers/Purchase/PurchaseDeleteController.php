<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use App\Jobs\SendResellerApiRequest;
use App\Jobs\UpdateRokomariStock;
use App\Services\StockHistoryService;
use App\Models\{Product, ProductPrice, Purchase, PurchaseItem};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseDeleteController extends Controller
{
    public function __invoke($purchaseId)
    {
        $purchase = Purchase::with('purchase_items')->findOrFail($purchaseId);

        DB::transaction(function () use ($purchase) {
            foreach ($purchase->purchase_items as $item) {
                $this->restockProduct($item);
            }

            $purchase->purchase_items()->delete();
        });

        return redirect()->back()->with('success', 'Purchase deleted successfully.');
    }

    private function restockProduct($item): void
    {
        $product = Product::select(['id', 'sku', 'name', 'wholesale_price', 'cost_price', 'last_cost_price'])
            ->find($item->product_id);

        if (!$product) {
            return;
        }

        $oldProductPrice = ProductPrice::where('product_id', $item->product_id)
            ->where('warehouse_id', $item->warehouse_id)
            ->first();

        if (!$oldProductPrice) {
            return;
        }

        [$productAvgCost] = $this->calculateAverageCost($item['product_id'], $item->quantity, $item['purchase_cost']);

        $productPrice = ProductPrice::where('product_id', $item->product_id)
            ->where('warehouse_id', $item->warehouse_id)
            ->lockForUpdate()
            ->first();

        $historyData = [
            'reference_id'      => $item->purchase_id,
            'reference_type'    => 'purchase',
            'action'            => 'delete',
            'warehouse_id'      => $item->warehouse_id,
            'product_id'        => $item->product_id,
            'user_id'           => Auth::id(),
            'sku'               => $product->sku,
            'old_cost_price'    => $product->cost_price,
            'cost_price'        => convertToInt($productAvgCost),
            'change_quantity'   => $item->quantity,
            'old_quantity'      => $oldProductPrice->quantity,
        ];

        $product->update([
            'cost_price' => convertToInt($productAvgCost),
            'last_cost_price' => $item['purchase_cost']
        ]);

        // Update quantity
        $productPrice->decrement('quantity', $item->quantity);
        $historyData['current_quantity'] = $productPrice->quantity;

        $data = [
            'product_id'        => $product->id,
            'sku'               => $product->sku,
            'supplier'          => 'AzanWholeSale',
            'name'              => $product->name,
            'price'             => $productPrice->price_2,
            'wholesale_price'   => $product->wholesale_price,
            'stock'             => $productPrice->quantity,
        ];

        StockHistoryService::log($historyData);

        if ($oldProductPrice->quantity == 0) {
            SendResellerApiRequest::dispatch('update-stock', $data, 'Savers API')->onQueue('su_api');
            UpdateRokomariStock::dispatch('purchase_delete', $data, 'Savers API')->onQueue('su_api');
        }
    }

    public function calculateAverageCost($productId, $quantity, $purchaseCost): array
    {
        $totals = PurchaseItem::where('product_id', $productId)
                ->whereNull('deleted_at')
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
