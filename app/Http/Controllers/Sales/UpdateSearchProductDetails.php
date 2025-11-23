<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\Sales\UpdateProductService;
use Illuminate\Http\Request;


class UpdateSearchProductDetails extends Controller
{
    public function __invoke(Request $request)
    {
        $product = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->where('products.id', $request->id)
            ->where('product_prices.warehouse_id', $request->warehouse_id)
            ->first();

        if (!$product) {
            return response()->json(['msg' => "Quantity not found!", 'data' => 0]);
        }

        $qty = $request->sale_quantity;
        $webId = $request->web_id ?? 1;
        $type = $request->type;

        // 1. Calculate price
        $salePrice = UpdateProductService::calculateSalePrice(
            $product,
            $qty,
            $type,
            $webId
        );

        // 2. Build item
        $item = UpdateProductService::buildCartItem(
            $product,
            $qty,
            $salePrice,
            $request->customer_id,
            $webId
        );

        // 3. Save to cart session
        UpdateProductService::saveToCart($item);

        return response()->json($item);
    }

    protected function productsKey(int $userId, $orderId = null): string
    {
        return "invoice:{$userId}" . ($orderId ? ":{$orderId}" : "");
    }

    protected function productField($productId): string
    {
        return "product_" . $productId;
    }
}
