<?php

namespace App\Services\Sales;

use Carbon\Carbon;
use Illuminate\Support\Facades\Session;

class UpdateProductService
{
    public static function calculateSalePrice($product, $isReseller, $webId)
    {
        $today = Carbon::today();

        if ($isReseller != null) {
           return $product->wholesale_price;
        }

        if ($product->productPrice->warehouse_id == 1 && $webId != null) {
            if ($webId == 2) {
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

        return $product->price;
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
            "cost_price"        => $product->cost_price,
            "last_cost_price"   => $product->last_cost_price ?? 0,
            "unit_price"        => $unitPrice,
            "sale_price"        => $salePrice,
            "unit_discount"     => $unitDiscount,
            "available_quantity" => $product->productPrice->quantity,
            "quantity"          => 1,
        ];
    }

    public static function saveToCart($item)
    {
        $cart = Session::get('update_cart_product_list', []);

        // If same product+warehouse exists → update quantity only
        foreach ($cart as &$c) {
            if ($c['product_id'] == $item['product_id'] &&
                $c['warehouse_id'] == $item['warehouse_id']
            ) {
                $c['quantity'] = $item['quantity'];
                $c['sale_price'] = $item['sale_price'];
                $c['customer_price'] = $item['customer_price'];
                $c['customer_total_amount'] = $item['customer_price'] * $item['quantity'];

                //Session::put('update_cart_product_list', $cart);
                return;
            }
        }

        // New item
        $cart[] = $item;
        //Session::put('update_cart_product_list', $cart);
    }
}
