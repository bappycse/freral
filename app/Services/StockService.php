<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductPrice;

class StockService
{
    public static function buildProductData($productId, $warehouseId, $supplier = 'AzanWholeSale'): array
    {
        $product = Product::find($productId);
        $productPrice = ProductPrice::where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->first();

        return [
            'product_id'       => $productId,
            'sku'              => $product->sku ?? '',
            'supplier'         => $supplier,
            'name'             => $product->name ?? '',
            'price'            => $productPrice->price_2 ?? 0,
            'wholesale_price'  => $product->wholesale_price ?? 0,
            'stock'            => $productPrice->quantity ?? 0,
        ];
    }
}
