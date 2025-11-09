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
            $order_items = ProductOrderItem::where('product_order_id', $request->order_id)->get();

            if ($request->order_status == 0) {
                foreach ($order_items as $item) {
                    $productPrice = ProductPrice::where('product_id', $item->product_id)
                        ->where('warehouse_id', $item->warehouse_id)
                        ->first();

                    $historyData = [
                        'reference_id'      => $request->order_id,
                        'reference_type'    => 'sale',
                        'action'            => 'cancel',
                        'product_id'        => $item->product_id,
                        'warehouse_id'      => $item->warehouse_id,
                        'user_id'           => Auth::id(),
                        'old_quantity'      => $productPrice->quantity,
                        'change_quantity'   => $item->quantity,
                        'note'              => $note ?? "Stock change for product #{$item->product_id}",
                    ];

                    if ($item->product_type == '3') {
                        $comboProducts = ComboProduct::where('combo_product_id', $item->product_id)->get();
                        foreach ($comboProducts as $comboProduct) {
                            ProductPrice::where('product_id', $comboProduct->product_id)
                                ->where('warehouse_id', $item->warehouse_id)
                                ->increment('quantity', $item->quantity);

                            $productQuantity = ProductPrice::where('product_id', $comboProduct->product_id)
                                ->where('warehouse_id', $item->warehouse_id)
                                ->value('quantity');

                            $product = Product::find($comboProduct->product_id);
                            $payload = [
                                "sku" => $product->sku ?? '',
                                "supplier" => 'AzanWholeSale',
                                "name" => $product->name ?? '',
                                "price" => $productPrice->price_2 ?? '',
                                "wholesale_price" => $product->wholesale_price ?? '',
                                "stock" => $productQuantity ?? '',
                            ];

                            if ($item->warehouse_id == 1 && $productPrice->quantity == 0) {
                                SendResellerApiRequest::dispatch('update-stock', $payload, 'Savers API')->onQueue('su_api');
                                UpdateRokomariStock::dispatch('cancel', $payload, 'Savers API')->onQueue('su_api');
                            }

                            $historyData['sku'] = $product->sku;
                            $historyData['product_id'] = $comboProduct->product_id;
                            $historyData['cost_price'] = $product->cost_price;
                            $historyData['old_cost_price'] = $product->last_cost_price;
                            $historyData['user_id'] = Auth::id();
                            $historyData['old_quantity'] = $productPrice->quantity;
                            $historyData['current_quantity'] = $productQuantity;

                            StockHistory::create($historyData);
                        }
                    } else {
                        ProductPrice::where('product_id', $item->product_id)
                            ->where('warehouse_id', $item->warehouse_id)
                            ->increment('quantity', $item->quantity);

                        $productQuantity = ProductPrice::where('product_id', $item->product_id)
                            ->where('warehouse_id', $item->warehouse_id)
                            ->value('quantity');

                        $product = Product::find($historyData['product_id'] = $comboProduct->product_id;);

                        $payload = [
                            "sku" => $product->sku ?? '',
                            "supplier" => 'AzanWholeSale',
                            "name" => $product->name ?? '',
                            "price" => $productPrice->price_2 ?? '',
                            "wholesale_price" => $product->wholesale_price ?? '',
                            "stock" => $productQuantity ?? '',
                        ];

                        $historyData['sku'] = $product->sku;
                        $historyData['product_id'] = $comboProduct->product_id;;
                        $historyData['cost_price'] = $product->cost_price;
                        $historyData['old_cost_price'] = $product->last_cost_price;
                        $historyData['user_id'] = Auth::id();
                        $historyData['old_quantity'] = $productPrice->quantity;
                        $historyData['current_quantity'] = $productQuantity;

                        StockHistory::create($historyData);

                        if ($item->warehouse_id == 1 && $productPrice->quantity == 0) {
                            SendResellerApiRequest::dispatch('update-stock', $payload, 'Savers API')->onQueue('su_api');
                            UpdateRokomariStock::dispatch('cancel', $payload, 'Savers API')->onQueue('su_api');

                        }
                    }
                }
            }

            // Update order status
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
