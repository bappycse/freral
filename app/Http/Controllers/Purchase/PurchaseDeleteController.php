<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use App\Jobs\SendResellerApiRequest;
use App\Jobs\UpdateRokomariStock;
use App\Services\StockHistoryService;
use App\Models\{ComboProduct, Product, ProductPrice, Purchase};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseDeleteController extends Controller
{
    public function __invoke($purchaseId)
    {
        DB::transaction(function () use ($purchaseId) {
            $purchase = Purchase::with('purchase_items')->findOrFail($purchaseId);

            $deletedItems = $purchase->purchase_items();

            $purchase->purchase_items()->delete();

            foreach ($deletedItems as $item) {
                $this->restockProduct($item);
            }
        });

        return redirect()->back()->with('success', 'Purchase deleted successfully.');
    }

    private function restockProduct($item): void
    {
        dd($item);
        $productId = $itemproduct_id;
        dd($productId);

        $product = Product::select(['id', 'sku', 'name', 'wholesale_price', 'cost_price', 'last_cost_price'])
            ->find($productId);

        if (!$product) {
            return;
        }

        $oldProductPrice = ProductPrice::where('product_id', $productId)
            ->where('warehouse_id', $item->warehouse_id)
            ->first();

        if (!$oldProductPrice) {
            return;
        }

        $productPrice = ProductPrice::where('product_id', $productId)
            ->where('warehouse_id', $item->warehouse_id)
            ->lockForUpdate()
            ->first();

        $historyData = [
            'reference_id'      => $item->product_order_id,
            'reference_type'    => 'sale',
            'action'            => 'delete',
            'warehouse_id'      => $item->warehouse_id,
            'product_id'        => $productId,
            'user_id'           => Auth::id(),
            'sku'               => $product->sku,
            'old_cost_price'    => $product->last_cost_price,
            'cost_price'        => $product->cost_price,
            'change_quantity'   => $item->sale_quantity,
            'old_quantity'      => $oldProductPrice->quantity,
        ];

        // Update quantity
        $productPrice->increment('quantity', $item->sale_quantity);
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
}
