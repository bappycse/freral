<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\Sales\UpdateProductService;
use Illuminate\Http\Request;


class UpdateSearchProductDetails extends Controller
{
    /**
     * @var UpdateProductService
     */
    private $updateProductService;

    public function __invoke(Request $request, UpdateProductService $updateProductService)
    {
        $this->updateProductService = $updateProductService;
        $orderId = $request->input('orderId');
        $productId = $request->input('id');
        $warehouseId = $request->input('warehouse_id');
        $webId = $request->input('web_id');
        $isReseller = $request->input('isReseller');
        $warehouses = [2, 3, 4];

        $product = Product::with(['brand', 'productSize', 'productColor', 'productPrice' => function ($query) use ($warehouseId) {
                                $query->where('warehouse_id', $warehouseId);
                            }, ])->findOrFail($productId);

        if ($product->productPrice->quantity <= 0) {
            return response()->json([
                'msg' => "Quantity not found!",
                'quantity' => 0,
            ]);
        }

       $unitPrice = $product->productPrice->price_2;

       if (in_array($warehouseId, $warehouses) || $webId == 1 ) {
           $unitPrice = $product->productPrice->price;
       }

        // 1. Calculate price
        $salePrice = UpdateProductService::calculateSalePrice(
            $product,
            $isReseller,
            $webId
        );

        $unitDiscount = $unitPrice - $salePrice;
        // 2. Build item
        $item = UpdateProductService::buildCartItem(
            $product,
            $unitPrice,
            $salePrice,
            $unitDiscount
        );

        // 3. Save to cart session
        $this->updateProductService->saveToCart($orderId, $item);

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
