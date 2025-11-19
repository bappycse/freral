<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\District;
use App\Models\PacketSize;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\TaxRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SalesNewEditController extends Controller
{
    public function __invoke(Request $request, $sales)
    {
        $order = ProductOrder::with(['user', 'area', 'district', 'warehouse', 'customer',
                    'order_items' => function ($query) {
                        $query->orderBy('id', 'DESC');
                    }, ])->findOrFail($sales);

        return view('admin.pages.sales.edit-new', compact('order'));
    }
}
