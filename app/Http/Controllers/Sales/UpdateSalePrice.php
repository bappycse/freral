<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Sales\UpdateProductService;

class UpdateSalePrice extends Controller
{
    private $updateSalePrice;

    public function __invoke(Request $request, UpdateProductService $updateCart)
    {
       $this->updateCart = $updateCart;
       $orderId = $request->get('orderId');
       $productId = $request->get('productId');
       $salePrice = $request->get('salePrice');
       $customerPrice = $request->get('customerPrice');
       $quantity = $request->get('quantity');
       $oldQty = $request->get('oldQty');

       return $this->updateCart->updateSalePrice($orderId, $productId, $salePrice, $customerPrice, $quantity, $oldQty);
    }

}
