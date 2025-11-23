<?php

namespace App\Services\Sales;

use Carbon\Carbon;

class UpdateProductService
{
    public static function calculateSalePrice($product, $qty, $type, $webId)
    {
        // Tier pricing
        if ($product->tier_quantity_three && $qty >= $product->tier_quantity_three) {
            return $product->tier_price_three;
        }

        if ($product->tier_quantity_two && $qty >= $product->tier_quantity_two) {
            return $product->tier_price_two;
        }

        if ($product->tier_quantity_one && $qty >= $product->tier_quantity_one) {
            return $product->tier_price_one;
        }

        // Offer price check
        $today = Carbon::today();

        if ($webId == 2) {
            if ($product->offer_price_2 > 0 &&
                $today->between($product->offer_start_date_2, $product->offer_end_date_2)
            ) {
                return $product->offer_price_2;
            }

            return $product->price_2;
        }

        if ($product->offer_price > 0 &&
            $today->between($product->offer_start_date, $product->offer_end_date)
        ) {
            return $product->offer_price;
        }

        return $product->price;
    }


    public static function buildCartItem($product, $qty, $salePrice, $customerId, $webId)
    {
        $customerPrice = $product->customer_price ?? $salePrice;

        return [
            "product_id"        => $product->product_id,
            "warehouse_id"      => $product->warehouse_id,
            "brand_id"          => $product->brand_id,
            "product_size_id"   => $product->product_size_id,
            "product_color_id"  => $product->product_color_id,
            "name"              => $product->name,
            "sku"               => $product->sku,
            "product_type"      => $product->product_type,
            "cost_price"        => $product->cost_price,
            "last_cost_price"   => $product->last_cost_price ?? 0,
            "price"             => $webId == 2 ? $product->price_2 : $product->price,
            "offer_price"       => $salePrice,
            "sale_price"        => $salePrice,
            "unit_discount"     => ($webId == 2 ? $product->price_2 : $product->price) - $salePrice,
            "customer_price"    => $customerPrice,
            "customer_total_amount" => $customerPrice * $qty,
            "available_quantity" => $product->quantity,
            "quantity"          => $qty,
            "tax_rate"          => $product->tax_rate,
            "offer_start_date"  => $webId == 2 ? $product->offer_start_date_2 : $product->offer_start_date,
            "offer_end_date"    => $webId == 2 ? $product->offer_end_date_2 : $product->offer_end_date,
            "customer_id"       => $customerId,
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
