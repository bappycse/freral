<?php


namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Services\CartService;
use App\Services\PurchaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PurchaseEditController extends Controller
{
    public function __invoke(Request $request, $id)
    {
        // Reset session cart for editing
        $this->resetUpdateCartSession($request);

        // Get purchase with related products
        $product_details = $this->getPurchaseWithItems($id);

        // Store items in session for update
        $this->setUpdateCartSession($request, $product_details);

        // Load required data
        $billers    = Auth::user();
        $warehouses = Warehouse::orderBy('id')->get();
        $suppliers  = Supplier::orderBy('name')->get();

        return view('admin.pages.purchases.edit', compact('billers', 'warehouses', 'suppliers', 'product_details'));
    }

    private function resetUpdateCartSession(Request $request): void
    {
        $request->session()->forget('update_cart_purchase_list');
    }

    private function getPurchaseWithItems($id)
    {
        return Purchase::with(['purchase_items.product'])->findOrFail($id);
    }

    private function setUpdateCartSession(Request $request, $purchase): void
    {
        $items = $purchase->purchase_items->map(function ($item) {
            return [
                "purchase_item_id" => $item->id,
                "product_id"       => $item->product_id,
                "brand_id"         => $item->product->brand_id,
                "sku"              => $item->product->sku,
                "product_type"     => $item->product->product_type,
                "product_size_id"  => $item->product->product_size_id,
                "product_color_id" => $item->product->product_color_id,
                "name"             => $item->product->name,
                "product_exp_date" => $item->product->product_exp_date,
                "ave_cost_price"   => $item->previous_average_cost,
                "price"            => $item->purchase_cost,
                "quantity"         => $item->quantity,
            ];
        })->toArray();

        $request->session()->put('update_cart_purchase_list', $items);
    }

}
