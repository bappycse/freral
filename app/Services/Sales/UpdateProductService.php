<?php

namespace App\Services\Sales;

use App\Constants\WareHouseType;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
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

    public static function buildCartItem($product, $unitPrice, $salePrice, $unitDiscount)
    {
        return [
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

    public function saveToCart($orderId, $item)
    {
        $userId = auth()->id();
        $key = $this->ordersKey($userId, $orderId ?? null);
        Log::info('cart', [$item]);
        Redis::hset($key, $item['product_id'], json_encode($item));
    }

    public function ordersKey(int $userId, $orderId = null): string
    {
        return "invoice:{$userId}" . ($orderId ? ":{$orderId}" : "");
    }
}
