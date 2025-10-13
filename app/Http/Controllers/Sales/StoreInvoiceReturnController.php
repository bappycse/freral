<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sales\StoreProductReturnRequest;
use App\Services\Sales\ProductReturnService;
use Illuminate\Support\Facades\DB;

class StoreInvoiceReturnController extends Controller
{
    public function __invoke(StoreProductReturnRequest $request, ProductReturnService $service)
    {
        try {
            DB::beginTransaction();

            $service->process($request);

            DB::commit();

            $request->session()->forget('product_order_data');

            return redirect()
                ->route('admin.returns.index')
                ->with('success', 'Product Return Processed Successfully!');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error processing return: ' . $e->getMessage());
        }
    }
}
