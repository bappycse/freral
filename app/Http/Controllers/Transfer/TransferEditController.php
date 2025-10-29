<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Models\ProductPrice;
use App\Models\Transfer;
use App\Services\Transfer\TransferService;
use Illuminate\Http\Request;


class TransferEditController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function __invoke($id, TransferService $transferService)
    {
        $transferDetails = $transferService->loadTransferForEdit($id);

        return view('admin.pages.transfers.latest-edit', compact('transferDetails'));
    }
}
