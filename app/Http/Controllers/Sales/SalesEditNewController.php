<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\District;
use App\Models\PacketSize;
use App\Models\ProductOrder;
use App\Models\TaxRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class SalesEditNewController extends Controller
{
    public function __invoke(Request $request, $orderId)
    {
        $order = ProductOrder::findOrFail($orderId);
        $warehouseId = $order->warehouse_id;
        $order->load([
            'order_items' => function ($query) use ($warehouseId) {
                $query->with([
                    'product' => function ($q) use ($warehouseId) {
                        $q->with([
                            'brand',
                            'productPrice' => function ($priceQuery) use ($warehouseId) {
                                $priceQuery->where('warehouse_id', $warehouseId);
                            }
                        ]);
                    }
                ]);
            },
            'customer',
            'warehouse'
        ]);

        $taxes = TaxRate::orderBy('name')->get();
        $districts = District::orderBy('id')->get();
        $packetSizes = PacketSize::orderBy('id')->get();
        $orderDistrictAreas = Area::where('district_id', $order->district_id)
                                ->orderBy('name')->get();
        $userId = auth()->id();
        $key = $this->ordersKey($userId, $orderId ?? null);

        foreach ($order->order_items as $item) {
            $salesPrice = $item->product->productPrice->offer_price;
            $subTotal = round($salesPrice * $item->quantity);
            $customerPrice = round($item->customer_price) != 0
                    ? $item->customer_price
                    : $item->price;

            $data = [
                "product_id" => $item->product_id,
                "warehouse_id" => $item->warehouse_id,
                "brand_id" => $item->brand_id,
                "product_size_id" => $item->product_size_id,
                "product_color_id" => $item->product_color_id,
                "name" => $item->product_name,
                "sku" => $item->product_sku,
                "product_type" => $item->product_type,
                "cost_price" => $item->cost_price,
                "unit_price" => $item->price,
                "sale_price" => $salesPrice,
                "customer_price" => $customerPrice,
                "available_quantity" => $item->product->productPrice->quantity,
                "quantity" => $item->quantity,
                "sub_total" => $subTotal,
            ];

            Redis::hset($key, $item->product_id, json_encode($data));
        }

        $totalQuantity = $order->order_items->sum('quantity');
        $itemsWithSubtotal = $order->order_items->map(function ($item) {
            $item->subtotal = $item->price * $item->quantity;
            return $item;
        });

        $grandTotal = $itemsWithSubtotal->sum('subtotal');

        //dd($totalQuantity, $grandTotal);

        $items = Redis::hgetall($key);

        foreach ($items as $k => $v) {
            $items[$k] = json_decode($v, true);
        }


        return view('admin.pages.sales.edit-new', compact(
            'order', 'items', 'taxes', 'districts', 'orderDistrictAreas', 'packetSizes'
        ));
    }

    protected function ordersKey(int $userId, $orderId = null): string
    {
        return "invoice:{$userId}" . ($orderId ? ":{$orderId}" : "");
    }

    protected function productField($productId): string
    {
        return "product_" . $productId;
    }
}
