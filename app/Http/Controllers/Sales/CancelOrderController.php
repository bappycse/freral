<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Jobs\SendResellerApiRequest;
use App\Jobs\UpdateRokomariStock;
use App\Models\ComboProduct;
use App\Models\Common\StockHistory;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\ProductPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CancelOrderController extends Controller
{
    public function __invoke(Request $request)
    {
        DB::beginTransaction();

        try {
            $productOrder = ProductOrder::findOrFail($request->order_id);
            $orderItems = ProductOrderItem::where('product_order_id', $request->order_id)->get();

            if ($request->order_status == 0) {
                foreach ($orderItems as $item) {
                    $productPrice = ProductPrice::where('product_id', $item->product_id)
                        ->where('warehouse_id', $item->warehouse_id)
                        ->first();

                    $historyData = [
                        'reference_id'      => $request->order_id,
                        'reference_type'    => 'sale',
                        'action'            => 'cancel',
                        'warehouse_id'      => $item->warehouse_id,
                        'user_id'           => Auth::id(),
                        'change_quantity'   => $item->quantity,
                        'note'              => $note ?? "Stock change for product #{$item->product_id}",
                    ];

                    if ($item->product_type == '3') {
                        $comboProducts = ComboProduct::where('combo_product_id', $item->product_id)
                            ->pluck('product_id');

                        if ($comboProducts->isEmpty()) {
                            return;
                        }

                        $productPrices = ProductPrice::whereIn('product_id', $comboProducts)
                            ->where('warehouse_id', $item->warehouse_id)
                            ->get()
                            ->keyBy('product_id');

                        $products = Product::whereIn('id', $comboProducts)
                            ->get()
                            ->keyBy('id');

                        $historyRecords = [];

                        foreach ($comboProducts as $productId) {
                            $product = $products[$productId] ?? null;
                            $productPrice = $productPrices[$productId] ?? null;

                            if (!$product || !$productPrice) {
                                continue; // Skip if product or price missing
                            }

                            $oldQuantity = $productPrice->quantity;
                            $newQuantity = $oldQuantity + $item->quantity;

                            $productPrice->increment('quantity', $item->quantity);

                            $payload = [
                                "sku" => $product->sku ?? '',
                                "supplier" => 'AzanWholeSale',
                                "name" => $product->name ?? '',
                                "price" => $productPrice->price_2 ?? '',
                                "wholesale_price" => $product->wholesale_price ?? '',
                                "stock" => $newQuantity ?? 0,
                            ];


                            if ($item->warehouse_id == 1 && $newQuantity <= 5 || $oldQuantity != $newQuantity) {
                                SendResellerApiRequest::dispatch('update-stock', $payload, 'Savers API')
                                    ->onQueue('su_api');
                                UpdateRokomariStock::dispatch('cancel', $payload, 'Savers API')
                                    ->onQueue('su_api');
                            }

                            // Prepare stock history for bulk insert
                            $historyRecords[] = array_merge($historyData, [
                                'sku' => $product->sku,
                                'product_id' => $productId,
                                'cost_price' => $product->cost_price,
                                'old_cost_price' => $product->last_cost_price,
                                'old_quantity' => $oldQuantity,
                                'current_quantity' => $newQuantity,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }

                        if (!empty($historyRecords) || $oldQuantity != $newQuantity) {
                            StockHistory::insert($historyRecords);
                        }
                    } else {
                        ProductPrice::where('product_id', $item->product_id)
                            ->where('warehouse_id', $item->warehouse_id)
                            ->increment('quantity', $item->quantity);

                        $productQuantity = ProductPrice::where('product_id', $item->product_id)
                            ->where('warehouse_id', $item->warehouse_id)
                            ->value('quantity');

                        $product = Product::find($item->product_id);

                        $payload = [
                            "sku" => $product->sku ?? '',
                            "supplier" => 'AzanWholeSale',
                            "name" => $product->name ?? '',
                            "price" => $productPrice->price_2 ?? '',
                            "wholesale_price" => $product->wholesale_price ?? '',
                            "stock" => $productQuantity ?? '',
                        ];

                        $historyRecords = array_merge($historyData, [
                            'sku' => $product->sku,
                            'product_id' => $item->product_id,
                            'cost_price' => $product->cost_price,
                            'old_cost_price' => $product->last_cost_price,
                            'old_quantity' => $productPrice->quantity,
                            'current_quantity' => $productQuantity,
                        ]);

                        if ($productPrice->quantity != $productQuantity) {
                            StockHistory::create($historyRecords);
                        }

                        if ($item->warehouse_id == 1 && $productQuantity <= 5 || $productPrice->quantity != $productQuantity) {
                            SendResellerApiRequest::dispatch('update-stock', $payload, 'Savers API')->onQueue('su_api');
                            UpdateRokomariStock::dispatch('cancel', $payload, 'Savers API')->onQueue('su_api');
                        }
                    }
                }
            }

            $productOrder->update([
                'order_status' => $request->order_status
            ]);

            DB::commit();
            return back()->with('success', 'Change Order Status Successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to update order status: ' . $e->getMessage());
        }
    }
}
