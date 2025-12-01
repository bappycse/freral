<?php

namespace App\Services\Sales;

use App\Constants\WareHouseType;
use App\Models\Product;
use App\Models\ProductOrder;
use Carbon\Carbon;
use Illuminate\Support\Facades\Redis;

class UpdateProductService
{
    public static function calculateSalePrice($product, $isReseller, $webId)
    {
        $today = Carbon::today();

        if ($isReseller != null) {
           return $product->wholesale_price;
        }

        if ($product->productPrice->warehouse_id == WareHouseType::ONLINE_SALES && $webId != null) {
            if ($webId == WareHouseType::EU_WEB) {
                if ($product->productPrice->offer_price_2 > 0 &&
                    $today->between($product->productPrice->offer_start_date_2, $product->productPrice->offer_end_date_2)
                ) {
                    return $product->productPrice->offer_price_2;
                }

                return $product->productPrice->price_2;
            } else {
                if ($product->productPrice->offer_price > 0 &&
                    $today->between($product->productPrice->offer_start_date, $product->productPrice->offer_end_date)
                ) {
                    return $product->productPrice->offer_price;
                }
            }
        }

        return $product->productPrice->price;
    }

    public function buildCartItem($orderId, $product, $unitPrice, $salePrice, $unitDiscount)
    {
        return [
            "order_id"          => $orderId,
            "product_id"        => $product->id,
            "warehouse_id"      => $product->productPrice->warehouse_id,
            "brand_id"          => $product->brand->id ?? null,
            "product_size_id"   => $product->productSize->id ?? null,
            "product_color_id"  => $product->productColor->id ?? null,
            "name"              => $product->name,
            "sku"               => $product->sku,
            "product_type"      => $product->product_type,
            "wholesale_price"   => $product->wholesale_price,
            "cost_price"        => $product->cost_price,
            "last_cost_price"   => $product->last_cost_price ?? 0,
            "unit_price"        => $unitPrice,
            "sale_price"        => $salePrice,
            "unit_discount"     => $unitDiscount,
            "available_quantity" => $product->productPrice->quantity,
            "quantity"          => 1,
            'sub_total'         => $salePrice,
        ];
    }

    public function saveToCart($item): array
    {
        $key = $this->ordersKey($item['order_id'] ?? null);
        Redis::hset($key, $item['product_id'], json_encode($item));
        $invoiceKey = $this->ordersKey($item['order_id']);
        Redis::expire($key, 3600);  // 60 minutes
        $items = Redis::hgetall($invoiceKey);
        return [
            'product' => $item,
            'invoice_amount'=> $this->sumInvoiceItems($item['order_id'], $items)
        ];
    }

    public function ordersKey($orderId = null): string
    {
        $userId = auth()->id();
        return "invoice:{$userId}" . ($orderId ? ":{$orderId}" : "");
    }

    function sumInvoiceItems($orderId, array $items): array
    {
        $totalQty = 0;
        $totalSubTotal = 0;

        $order = ProductOrder::find($orderId);

        foreach ($items as $itemJson) {
            $item = json_decode($itemJson, true);

            if (!$item) {
                continue;
            }

            // Quantity sum
            $totalQty += isset($item['quantity']) ? (int)$item['quantity'] : 0;

            // Subtotal sum
            $totalSubTotal += isset($item['sub_total']) ? (int)$item['sub_total'] : 0;
        }

        $hasShipping = $order->shipping_charge > 0 && $order->shipping_charge !== null;
        $hasDiscount = $order->order_discount > 0 || $order->order_discount !== null;

        $grandTotal = 0;
        if ($hasShipping || $hasDiscount) {
            $grandTotal = $totalSubTotal;
            $grandTotal += $hasShipping ? $order->shipping_charge : 0;
            $grandTotal -= $hasDiscount ? $order->order_discount : 0;
        }

        $due = $order->paid ? $grandTotal - $order->paid : $grandTotal;

        return [
            'total_quantity' => $totalQty,
            'total_subtotal' => $totalSubTotal,
            'due' => $due,
            'grand_total' => $grandTotal,
        ];
    }

    public function updateSalePrice($orderId, $productId, $salePrice, $quantity, $oldQty)
    {
        //dd($orderId, $productId, $salePrice, $quantity, $oldQty);
        $order = ProductOrder::findOrFail($orderId);
        $warehouseId = $order->warehouse_id;

        $product = Product::with([
            'productPrice' => function ($q) use ($warehouseId) {
                $q->where('warehouse_id', $warehouseId);
            }
        ])->findOrFail($productId);

        $invoiceKey = $this->ordersKey($orderId);
        $items = Redis::hgetall($invoiceKey);

        if (!isset($items[$productId])) {
            return response()->json(['error' => ['Product not found']], 404);
        }

        $item = json_decode($items[$productId], true);

        $availableQuantity = $product->productPrice->quantity;
        $requestQty = ($oldQty ?? false) ? $quantity - $oldQty : $quantity;

        //dd($availableQuantity, $requestQty);

        if ($requestQty > $availableQuantity) {
            return response()->json([
                'errors' => ['quantity' => ['Product stock is not available']]
            ], 422);
        }

        //dd($availableQuantity, $requestQty);

        // Sale price validation
        /*if ($salePrice < $product->last_cost_price) {
            return response()->json([
                'errors' => ['sale_price' => ['Sale price is less than cost price']]
            ], 422);
        }*/

        $item['sale_price'] = $salePrice;
        $item['quantity']   = $quantity;
        $item['sub_total']  = $salePrice * $quantity;

        Redis::hset($invoiceKey, $productId, json_encode($item));

        $items = Redis::hgetall($invoiceKey);
        $invoice = $this->sumInvoiceItems($orderId, $items);


        $invoice['product_id'] = $productId;
        $invoice['sub_total']  = $item['sub_total'];
        $invoice['quantity']   = $quantity;

        return response()->json([
            'success' => true,
            'invoice_amount' => $invoice
        ]);
    }

    public function productRemoveFromCart($orderId, $productId)
    {
        $invoiceKey = $this->ordersKey($orderId);
        Redis::hdel($invoiceKey, $productId);
        $items = Redis::hgetall($invoiceKey);
        return [
            'invoice_amount'=> $this->sumInvoiceItems($orderId, $items)
        ];
    }

}
