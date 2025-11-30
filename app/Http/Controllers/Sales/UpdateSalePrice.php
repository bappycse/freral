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
       $quantity = $request->get('quantity');
       $oldQty = $request->get('oldQty');
       //$quantity = $oldQty ? $oldQty + $quantity : $quantity;
       //dd($quantity);

       return $this->updateCart->updateSalePrice($orderId, $productId, $salePrice, $quantity, $oldQty);
    }

}
