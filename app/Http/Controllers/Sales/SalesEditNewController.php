<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\District;
use App\Models\PacketSize;
use App\Models\ProductOrder;
use App\Models\TaxRate;
use Illuminate\Support\Facades\Redis;

class SalesEditNewController extends Controller
{
    public function __invoke($orderId)
    {
        $order      = ProductOrder::findOrFail($orderId);
        $userId     = auth()->id();
        $warehouseId = $order->warehouse_id;
        $key        = $this->ordersKey($userId, $orderId);
        $order->load([
            'order_items' => function ($q) {
                return $q->orderBy('created_at', 'DESC');
            },
            'order_items.product' => function ($q) use ($warehouseId) {
                $q->with([
                    'brand',
                    'productPrice' => function ($p) use ($warehouseId) {
                        return $p->where('warehouse_id', $warehouseId);
                    },
                ]);
            },
            'customer',
            'warehouse',
        ]);

        $taxes              = TaxRate::orderBy('name')->get();
        $districts          = District::orderBy('id')->get();
        $packetSizes        = PacketSize::orderBy('id')->get();
        $orderDistrictAreas = Area::where('district_id', $order->district_id)
            ->orderBy('name')->get();

        $items = $this->loadOrBuildInvoiceItems($key, $order);
        $invoiceAmounts = $this->calculateBasicTotals($items, $order);
        $invoiceAmounts = $this->calculateInvoiceAmount($order, $invoiceAmounts);

        return view('admin.pages.sales.edit-new', compact(
            'order', 'items', 'taxes', 'districts', 'orderDistrictAreas', 'packetSizes', 'invoiceAmounts'
        ));
    }

    protected function loadOrBuildInvoiceItems(string $key, ProductOrder $order): array
    {
        $redisItems = Redis::hgetall($key);
        Redis::expire($key, 3600);
        if (count($redisItems) > 0) {
            return array_map(function ($i) {
                return json_decode($i, true);
            }, $redisItems);
        }

        foreach ($order->order_items as $item) {
            $data = $this->prepareItemData($item);
            Redis::hset($key, $item->product_id, json_encode($data));
        }

        return array_map(function ($i) {
            return json_decode($i, true);
        }, Redis::hgetall($key));
    }

    protected function prepareItemData($item): array
    {
        $salesPrice = $item->price;
        $subTotal   = round($salesPrice * $item->quantity);

        $customerPrice = round($item->customer_price) != 0
            ? $item->customer_price
            : $item->price;


        return [
            "exist_order_id"      => $item->product_order_id,
            "product_id"          => $item->product_id,
            "warehouse_id"        => $item->warehouse_id,
            "brand_id"            => $item->brand_id,
            "product_size_id"     => $item->product_size_id,
            "product_color_id"    => $item->product_color_id,
            "name"                => $item->product_name,
            "sku"                 => $item->product_sku,
            "product_type"        => $item->product_type,
            "cost_price"          => $item->cost_price,
            "last_cost_price"     => $item->product->last_cost_price,
            "unit_price"          => $item->unit_price,
            "sale_price"          => $salesPrice,
            "customer_price"      => $customerPrice,
            "available_quantity"  => $item->product->productPrice->quantity,
            "quantity"            => $item->quantity,
            "sub_total"           => $subTotal,
        ];
    }

    protected function calculateBasicTotals(array $items, ProductOrder $order): array
    {
        $isReseller = $order->reseller_id ?? 0;

        $totals = [
            'subTotal'   => 0,
            'quantity'   => 0,
            'customerSubTotal' => 0,
            'grandTotal' => 0,
            'customerGrandTotal' => 0,
        ];


        foreach ($items as $item) {
            $totals['quantity']   += $item['quantity'];
            $totals['subTotal']   += $item['sub_total'];
            if ($isReseller) {
                $totals['customerSubTotal'] += $item['customer_price'];
            }
        }

        $totals['grandTotal'] = $totals['subTotal'];

        if ($isReseller) {
            $totals['customerGrandTotal'] += $item['customer_price'];
        }

        return $totals;
    }

    protected function calculateInvoiceAmount($order, array $amounts): array
    {
        $userId = auth()->id();
        $key = "invoice:{$userId}:{$order->id}:totals";
        $invoiceAmounts = Redis::hgetall($key);;

        if (!$invoiceAmounts) {
            $amounts['due'] = $order->due;

            $hasShipping = $order->shipping_charge > 0 && $order->shipping_charge !== null;
            $hasDiscount = $order->order_discount > 0 || $order->order_discount !== null;
            $grandTotal = 0;
            if ($hasShipping || $hasDiscount) {
                $grandTotal = $amounts['grandTotal'];
                $grandTotal += $hasShipping ? $order->shipping_charge : 0;
                $grandTotal -= $hasDiscount ? $order->order_discount : 0;
            }

            $amounts['grandTotal'] = $grandTotal;

            $amounts['due'] = $order->paid ? $grandTotal - $order->paid : $grandTotal;

            Redis::set($key, json_encode($amounts));
            Redis::expire($key, 3600);
            //dd($amounts);

            return $amounts;
        }

        return json_decode($invoiceAmounts, true);
    }

    protected function ordersKey(int $userId, $orderId = null): string
    {
        return "invoice:{$userId}" . ($orderId ? ":{$orderId}" : "");
    }
}
