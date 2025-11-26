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


        $invoiceAmounts = $this->calculateBasicTotals($items);
        $invoiceAmounts = $this->calculateInvoiceAmount($order, $invoiceAmounts);

        return view('admin.pages.sales.edit-new', compact(
            'order', 'items', 'taxes', 'districts', 'orderDistrictAreas', 'packetSizes', 'invoiceAmounts'
        ));
    }

    protected function loadOrBuildInvoiceItems(string $key, ProductOrder $order): array
    {

        $redisItems = Redis::hgetall($key);

        if (!empty($redisItems)) {
            return array_map(function ($i) {
                return json_decode($i, true);
            }, $redisItems);
        }

        // Cache missed → build from DB
        foreach ($order->order_items as $item) {
            $data = $this->prepareItemData($item);
            Redis::hset($key, $item->product_id, json_encode($data));
        }
        Redis::expire($key, 1800);

        // Return newly cached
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
            "product_id"          => $item->product_id,
            "warehouse_id"        => $item->warehouse_id,
            "brand_id"            => $item->brand_id,
            "product_size_id"     => $item->product_size_id,
            "product_color_id"    => $item->product_color_id,
            "name"                => $item->product_name,
            "sku"                 => $item->product_sku,
            "product_type"        => $item->product_type,
            "cost_price"          => $item->cost_price,
            "unit_price"          => $item->price,
            "sale_price"          => $salesPrice,
            "customer_price"      => $customerPrice,
            "available_quantity"  => $item->product->productPrice->quantity,
            "quantity"            => $item->quantity,
            "sub_total"           => $subTotal,
        ];
    }



    protected function calculateBasicTotals(array $items): array
    {
        $totals = [
            'subTotal'   => 0,
            'quantity'   => 0,
            'grandTotal' => 0,
        ];

        foreach ($items as $item) {
            $totals['quantity']   += $item['quantity'];
            $totals['subTotal']   += $item['sub_total'];
        }

        $totals['grandTotal'] = $totals['subTotal'];

        return $totals;
    }

    protected function calculateInvoiceAmount($order, array $amounts): array
    {
        $userId = auth()->id();
        $key = "invoice:{$userId}:{$order->id}:totals";

        // get simple string value
        //$cached = Redis::get($key);

        $invoiceAmounts = Redis::hgetall($key);;


        dd($invoiceAmounts);
        if (!$cached) {
            $amounts['due'] = $order->due;

            $hasShipping = $order->shipping_charge > 0 && $order->shipping_charge !== null;
            $hasDiscount = $order->order_discount > 0 || $order->order_discount !== null;

            if ($hasShipping || $hasDiscount) {
                $amounts['grandTotal'] += $order->shipping_charge;
                $amounts['grandTotal'] -= $order->order_discount;
                $amounts['due'] = $amounts['grandTotal'] - $order->paid;
            } else {
                $amounts['grandTotal'] = $order->shipping_charge;
                $amounts['due'] = $amounts['grandTotal'] - $order->paid;
            }

            // store JSON string
            Redis::set($key, json_encode($amounts));
            Redis::expire($key, 1800);

            return $amounts;
        }

        //dd(json_decode($cached, true));

        // decode the string
        return json_decode($cached, true);
    }

    protected function ordersKey(int $userId, $orderId = null): string
    {
        return "invoice:{$userId}" . ($orderId ? ":{$orderId}" : "");
    }

    protected function productField($productId): string
    {
        return "product_{$productId}";
    }

    protected function totalsKey($userId, $orderId): string
    {
        return "invoice:{$userId}:{$orderId}:totals";
    }





}
