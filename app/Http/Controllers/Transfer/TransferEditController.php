<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Models\Transfer;
use App\Models\Warehouse;
use App\Services\Transfer\TransferService;



class TransferEditController extends Controller
{
    public function __invoke($id, TransferService $transferService)
    {
        try {
            $transfer = Transfer::with([
                'fromWarehouse:id,name',
                'toWarehouse:id,name',
            ])->find($id);

            if ($transfer->action == 'complete') {
                throw new \Exception("Transfer already completed");
            }

            $transferDetails = $transferService->loadTransferForEdit($id);
            $warehouses = Warehouse::where('status', 1)->orderBy('id', 'ASC')->get();

            return view('admin.pages.transfers.latest-edit', compact('transfer', 'transferDetails', 'warehouses'));
        } catch (\Throwable $e) {
            return redirect('admin/transfer')->withErrors([$e->getMessage()]);
        }
    }
}
