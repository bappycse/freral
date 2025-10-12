<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Jobs\SendResellerApiRequest;
use App\Jobs\UpdateRokomariStock;
use App\Models\Area;
use App\Models\ComboProduct;
use App\Models\District;
use App\Models\PacketSize;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\ProductPrice;
use App\Models\TaxRate;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CancelOrderController extends Controller
{
    public function __invoke(Request $request)
    {
        DB::beginTransaction();

        try {
            $productOrder = ProductOrder::findOrFail($request->order_id);
            $order_items = ProductOrderItem::where('product_order_id', $request->order_id)->get();

            if ($request->order_status == 0) {
                foreach ($order_items as $item) {
                    $productPrice = ProductPrice::where('product_id', $item->product_id)
                        ->where('warehouse_id', $item->warehouse_id)
                        ->first();

                    if ($item->product_type == '3') {
                        $comboProducts = ComboProduct::where('combo_product_id', $item->product_id)->get();
                        foreach ($comboProducts as $comboProduct) {
                            ProductPrice::where('product_id', $comboProduct->product_id)
                                ->where('warehouse_id', $item->warehouse_id)
                                ->increment('quantity', $item->quantity);
                        }
                    } else {
                        ProductPrice::where('product_id', $item->product_id)
                            ->where('warehouse_id', $item->warehouse_id)
                            ->increment('quantity', $item->quantity);

                        $product_quantity = ProductPrice::where('product_id', $item->product_id)
                            ->where('warehouse_id', $item->warehouse_id)
                            ->value('quantity');


                        $product = Product::find($item->product_id);

                        $data = [
                            "product_id" => $item->product_id,
                            "sku" => $product->sku ?? '',
                            "supplier" => 'AzanWholeSale',
                            "name" => $product->name ?? '',
                            "price" => $productPrice->price_2 ?? '',
                            "wholesale_price" => $product->wholesale_price ?? '',
                            "stock" => $product_quantity ?? '',
                        ];

                        // Only dispatch if warehouse=1 and previous stock was 0
                        if ($item->warehouse_id == 1 && $productPrice->quantity == 0) {
                            SendResellerApiRequest::dispatch('update-stock', $data, 'Savers API')->onQueue('su_api');
                            UpdateRokomariStock::dispatch('cancel', $data, 'Savers API')->onQueue('su_api');

                        }
                    }
                }
            }

            // Update order status
            $productOrder->update([
                'order_status' => $request->order_status
            ]);

            DB::commit();

            //return back()->with('success', 'Change Order Status Successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            //return back()->with('error', 'Failed to update order status: ' . $e->getMessage());
        }
    }
}
