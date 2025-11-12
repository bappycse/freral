<?php

namespace App\Http\Controllers\Adjustment;

use App\Http\Controllers\Controller;
use App\Jobs\SendResellerApiRequest;
use App\Jobs\UpdateRokomariStock;
use App\Models\Common\StockHistory;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\QuantityAdjustment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Exception;

class AdjustmentStoreController extends Controller
{
    public function __invoke(Request $request)
    {
        if (!Session::has('cart_adjustment_list') || empty(Session::get('cart_adjustment_list'))) {
            $request->session()->forget(['cart_adjustment_list', 'adjustment_warehouse']);
            return back()->with('error', 'Please add at least one item!');
        }

        DB::beginTransaction();

        $historyRecords = [];

        try {
            $adjustments = Session::get('cart_adjustment_list');

            $adjustmentItems = collect($adjustments)->map(function ($item) use ($request) {
                return [
                    'product_id'       => $item['product_id'],
                    'warehouse_id'     => $request->warehouse_id,
                    'type'             => $item['action_type'],
                    'quantity'         => (int) $item['changble_quantity'],
                    'product_quantity' => (int) $item['quantity'],
                    'status'           => 1,
                ];
            })->toArray();

            $adjustment = QuantityAdjustment::create([
                'warehouse_id' => $request->warehouse_id,
                'reference_no' => $request->reference_no,
                'note'         => $request->note,
                'attachment'   => 1,
                'status'       => 1,
                'date'         => $request->date,
                'otp'          => $request->otp,
                'created_by'   => Auth::id(),
            ]);

            $adjustment->adjustment_items()->createMany($adjustmentItems);

            $historyData = [
                'reference_type'    => 'adjustment',
                'reference_id'      =>  $adjustment->id,
                'warehouse_id'      =>  $request->warehouse_id,
                'user_id'           => Auth::id(),
            ];

            foreach ($adjustmentItems as $item) {
                $query = ProductPrice::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $item['warehouse_id']);

                $product = Product::find($item['product_id']);

                $oldQuantity = $query->value('quantity');
                $currentQty = $oldQuantity + ($item['type'] === 'subtraction' ? -1 : 1) * $item['quantity'];

                $historyRecords[] = array_merge($historyData, [
                    'action'            =>  $item['type'],
                    'product_id'        =>  $item['product_id'],
                    'sku'               =>  $product->sku,
                    'cost_price'        =>  $product->cost_price,
                    'old_cost_price'    =>  $product->last_cost_price,
                    'change_quantity'   =>  $item['quantity'],
                    'old_quantity'      =>  $oldQuantity,
                    'current_quantity' =>   $currentQty,
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]);

                if ($item['type'] === 'subtraction') {
                    if (!($oldQuantity <= $item['quantity'])) {
                        throw new Exception('Stock Quantity not available!');
                    }

                    $query->decrement('quantity', $item['quantity']);
                } else {
                    $query->increment('quantity', $item['quantity']);
                }

                $payload = [
                    "sku" => $product->sku ?? '',
                    "supplier" => 'AzanWholeSale',
                    "name" => $product->name ?? '',
                    "price" => $productPrice->price_2 ?? '',
                    "wholesale_price" => $product->wholesale_price ?? '',
                    "stock" => $currentQty ?? 0,
                ];

                if ($item['type'] === 'subtraction') {
                    if ($request->warehouse_id == 1 && $currentQty <= 5) {
                        SendResellerApiRequest::dispatch('update-stock', $payload, 'Savers API')
                            ->onQueue('su_api');
                        UpdateRokomariStock::dispatch('subtraction', $payload, 'Savers API')
                            ->onQueue('su_api');
                    }
                } else {
                    if ($request->warehouse_id == 1 && $oldQuantity <= 5) {
                        SendResellerApiRequest::dispatch('update-stock', $payload, 'Savers API')
                            ->onQueue('su_api');
                        UpdateRokomariStock::dispatch('addition', $payload, 'Savers API')
                            ->onQueue('su_api');
                    }
                }
            }

            StockHistory::insert($historyRecords);

            DB::commit();

            $request->session()->forget(['cart_adjustment_list', 'adjustment_warehouse']);

            return redirect()
                ->route('admin.quantity_adjustments.index')
                ->with('success', 'Adjustment inserted successfully!');

        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Adjustment creation failed', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return back()->with('error', 'Something went wrong while saving the adjustment. Please try again.');
        }
    }
}
