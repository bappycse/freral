<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Jobs\SendResellerApiRequest;
use App\Jobs\UpdateRokomariStock;
use App\Services\StockHistoryService;
use App\Models\{ComboProduct, Product, ProductOrder, ProductPrice};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleDeleteController extends Controller
{
    public function __invoke(ProductOrder $order)
    {
        DB::transaction(function () use ($order) {
            // Load order items *before* delete
            $order->load('order_items');

            $orderItems = $order; // store separately

           dd($orderItems);

            $order->delete();

            foreach ($orderItems as $item) {
                dump($item->product_type);
                $item->product_type == 3
                    ? $this->handleComboProductRestock($item)
                    : $this->handleNormalProductRestock($item);
            }

            dd('done');
        });


        return redirect()->back()->with('success', 'Sale deleted successfully.');
    }

    private function handleComboProductRestock($item): void
    {
        $comboItems = ComboProduct::where('combo_product_id', $item->product_id)
            ->get(['product_id']);

        foreach ($comboItems as $comboItem) {
            ProductPrice::where('product_id', $comboItem->product_id)
                ->where('warehouse_id', $item->warehouse_id)
                ->increment('quantity', $item->quantity);
        }
    }

    private function handleNormalProductRestock($item): void
    {
        $historyData['reference_id'] = $item->product_order_id;
        $historyData['reference_type'] = 'sale';
        $historyData['action'] = 'delete';
        $historyData['warehouse_id'] = $item->warehouse_id;
        $historyData['product_id'] = $item->product_id;
        $historyData['user_id'] = Auth::user()->id;

        $product = Product::select(['id', 'sku', 'name', 'wholesale_price', 'cost_price', 'old_cost_price'])
            ->find($item->product_id);

        $historyData['sku'] = $product->sku;
        $historyData['old_cost_price'] = $product->old_cost_price;
        $historyData['cost_price'] = $product->old_cost_price;

        $historyData['change_quantity'] = $item->quantity;

        if (!$product) return;

        $productPrice = ProductPrice::where('product_id', $item->product_id)
            ->where('warehouse_id', $item->warehouse_id)
            ->lockForUpdate()
            ->first();

        $historyData['old_quantity'] = $productPrice->quantity;

        if (!$productPrice) return;

        $productPrice->increment('quantity', $item->quantity);

        $historyData['current_quantity'] = $productPrice->quantity;

        $data = [
            'product_id' => $product->id,
            'sku' => $product->sku,
            'supplier' => 'AzanWholeSale',
            'name' => $product->name,
            'price' => $productPrice->price_2,
            'wholesale_price' => $product->wholesale_price,
            'stock' => $productPrice->quantity,
        ];
        dd($historyData);

        StockHistoryService::log($historyData);

        if ($item->warehouse_id == 1 && $productPrice->quantity == 0) {
            SendResellerApiRequest::dispatch('update-stock', $data, 'Savers API')->onQueue('su_api');
            UpdateRokomariStock::dispatch('sales_delete', $data, 'Savers API')->onQueue('su_api');
        }
    }
}
