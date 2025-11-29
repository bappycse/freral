<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Services\Sales\NewOrderUpdateService;
use Illuminate\Http\Request;

class NewSalesUpdateController extends Controller
{
    public function __invoke(Request $request, $id, NewOrderUpdateService $orderUpdateService)
    {
        $result = $orderUpdateService->updateOrder($id, $request);

        if ($result['status']) {
            return redirect('admin/sales/list')->with('success', $result['message']);
        }

        return redirect()->back()->with('error', $result['message']);
    }
}
