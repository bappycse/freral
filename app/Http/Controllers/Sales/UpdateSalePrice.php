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
       $quantity = $request->get('quantity');
       $data['invoice_amount'] =$this->updateSalePrice->updateSalePrice($orderId, $productId, $salePrice,$quantity);
       return response()->json($data);
    }

}
