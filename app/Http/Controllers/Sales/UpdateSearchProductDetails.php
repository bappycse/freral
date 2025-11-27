<?php

namespace App\Http\Controllers\Sales;

use App\Constants\WareHouseType;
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

        $warehouses = [WareHouseType::AZAN_WHOLESALE, WareHouseType::EURASIA_SUPPLIES_WHOLESALE, WareHouseType::EURASIA_SUPPLIES];

        $product = Product::with(['brand', 'productSize', 'productColor', 'productPrice' => function ($query) use ($warehouseId) {
                                $query->where('warehouse_id', $warehouseId);
                            }, ])->findOrFail($productId);

        if ($product->productPrice->quantity <= 0) {
            return response()->json([
                'msg' => "Quantity not found!",
                'quantity' => 0,
            ]);
        }

        if ($product->wholesale_price <= 0) {
            return response()->json([
                'msg' => "Please add wholesale price!",
                'wholesale_price' => $product->wholesale_price,
            ]);
        }

       $unitPrice = $product->productPrice->price_2;

       if (in_array($warehouseId, $warehouses) || $webId == WareHouseType::SA_WEB) {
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
        $item = $this->updateProductService->buildCartItem(
            $orderId,
            $product,
            $unitPrice,
            $salePrice,
            $unitDiscount
        );

        $invoiceAmounts = $this->updateProductService->saveToCart($item);
        $data['invoice_amount'] = $invoiceAmounts;

        return response()->json($this->updateProductService->saveToCart($item));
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
