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
    public function __invoke($purchase)
    {
        DB::transaction(function () use ($purchase) {
            $purchase = Purchase::with('purchase_items')->findOrFail($purchase);
            $purchaseItems = $purchase->purchase_items;


            $purchaseItems->delete();

            foreach ($purchaseItems as $item) {
                if ($item->product_type == 3) {
                    $this->handleComboProductRestock($item);
                } else {
                    $this->restockProduct($item);
                }
            }
        });

        return redirect()->back()->with('success', 'Sale deleted successfully.');
    }

    private function handleComboProductRestock($item): void
    {
        $comboItems = ComboProduct::where('combo_product_id', $item->product_id)->get(['product_id']);

        foreach ($comboItems as $comboItem) {
            $this->restockProduct($item, $comboItem->product_id);
        }
    }

    private function restockProduct($item, $productId = null): void
    {
        $productId = $productId ?? $item->product_id;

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

        if ($item->warehouse_id == 1 && $productPrice->quantity == 0) {
            SendResellerApiRequest::dispatch('update-stock', $data, 'Savers API')->onQueue('su_api');
            UpdateRokomariStock::dispatch('sales_delete', $data, 'Savers API')->onQueue('su_api');
        }
    }
}
