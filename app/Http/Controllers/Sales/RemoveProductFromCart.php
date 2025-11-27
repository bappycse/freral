<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Sales\UpdateProductService;

class RemoveProductFromCart extends Controller
{
    private $updateCart;

    public function __invoke(Request $request, UpdateProductService $updateCart)
    {
       $this->updateCart = $updateCart;
       $orderId = $request->get('orderId');
       $productId = $request->get('productId');

        return $this->updateCart->productRemoveFromCart($orderId, $productId);
    }

}
