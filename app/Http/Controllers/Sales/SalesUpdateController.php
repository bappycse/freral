<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Services\Sales\OrderUpdateService;
use Illuminate\Http\Request;

class SalesUpdateController extends Controller
{
    public function __invoke(Request $request, $id, OrderUpdateService $orderUpdateService)
    {
        $result = $orderUpdateService->updateOrder($id, $request);

        if ($result['status']) {
            return redirect('admin/sales/list')->with('success', $result['message']);
        }

        return redirect()->back()->with('error', $result['message']);
    }
}
