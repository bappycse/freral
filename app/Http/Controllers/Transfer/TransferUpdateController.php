<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Services\Transfer\TransferService;
use Illuminate\Http\Request;

class TransferUpdateController extends Controller
{
    public function __invoke(Request $request, TransferService $transferService)
    {
        try {
            $transferService->createTransfer($request);

            return redirect()
                ->route('admin.transfer.index')
                ->with('success', 'Transfer Added Successfully!!!');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Transfer failed: ' . $e->getMessage());
        }
    }
}
