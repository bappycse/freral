<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Sales\UpdateProductService;

class UpdateSalePrice extends Controller
{
    private $updateSalePrice;

    public function __invoke(Request $request, UpdateProductService $updateSalePrice)
    {
       $this->updateSalePrice = $updateSalePrice;
       $orderId = $request->get('orderId');
       $productId = $request->get('productId');
       $salePrice = $request->get('salePrice');
       $this->updateSalePrice->updateSalePrice($orderId, $productId, $salePrice);
    }

}
