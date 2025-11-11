<?php

namespace App\Http\Controllers\Adjustment;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class AdjustmentCreateController extends Controller
{
    public function __invoke(Request $request)
    {
        $warehouses = Warehouse::orderBy('name', 'ASC')->get();
        return view('admin.pages.product.create-adjustments', compact('warehouses'));
    }
}
