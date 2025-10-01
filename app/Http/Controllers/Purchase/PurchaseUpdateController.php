<?php


namespace App\Http\Controllers\Purchase;

use App\Constants\HistoryLogReference;
use App\Http\Controllers\Controller;

use App\Models\Purchase;
use App\Services\CartUpdateService;
use App\Services\PurchaseService;
use Illuminate\Http\Request;


class PurchaseUpdateController extends Controller
{
    public function __invoke(Request $request, Purchase $purchase, PurchaseService $service)
    {
        $service->update($request, $purchase);

        return redirect()
            ->route('admin.purchase.index')
            ->with('success', 'Purchase updated successfully!');
    }
}
