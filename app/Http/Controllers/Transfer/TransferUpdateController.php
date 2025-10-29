<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Models\ProductPrice;
use App\Models\Transfer;
use App\Services\Transfer\TransferService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class TransferUpdateController extends Controller
{
    public function __invoke($id, Request $request, TransferService $transferService)
    {
        $session_data = Session::get('update_session_transfer_list');

        //    return $session_data;
        $transfer_items = [];

        if (is_array($session_data) || is_object($session_data)) {

            foreach ($session_data as $item) {
                $product_item = [
                    'product_id' => $item['product_id'],
                    'warehouse_id' => $request->warehouse_id,
                    'to_warehouse_id' => $request->to_warehouse_id,
                    'unit_quantity' => $item['unit_quantity'],

                ];
                array_push($transfer_items, $product_item);
            }
        } else // If $myList was not an array, then this block is executed.
        {
            echo "Unfortunately, an error occured.";
        }

        $product_transfer = [
            'created_by' => Auth::user()->id,
            'warehouse_id' => $request->warehouse_id,
            'to_warehouse_id' => $request->to_warehouse_id,
            'reference_no' => $request->reference_no,
            'quantity' => $request->total_transfer_quantity,
            'transfer_status' => $request->transfer_status,
            'date' => $request->order_date,
            'note' => $request->note,
        ];

        $transfer = Transfer::with('transfer_items')->find($id);
        if ($transfer->transfer_status == '2') {
            foreach ($transfer->transfer_items as $item) {
                // return  $item['to_warehouse_id'];
                $this->currentStockCheck(
                    $item->product_id,
                    $item->warehouse_id,
                    $item->unit_quantity
                );

                ProductPrice::where('product_id', $item->product_id)
                    ->where('warehouse_id', $item->warehouse_id)
                    ->increment('quantity', $item->unit_quantity);

                ProductPrice::where('product_id', $item->product_id)
                    ->where('warehouse_id', $item->to_warehouse_id)
                    ->decrement('quantity', $item->unit_quantity);

                $this->resellerNotificationSend(
                    $item->product_id,
                    $item->warehouse_id,
                    'transfer',
                );
            }
        }

        //dd($transfer, $transfer_items);
        if ($request->transfer_status == '2') {
            foreach ($transfer_items as $item) {
                $this->currentStockCheck(
                    $item['product_id'],
                    $item['warehouse_id'],
                    $item['unit_quantity']
                );

                ProductPrice::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $item['warehouse_id'])
                    ->decrement('quantity', $item['unit_quantity']);

                ProductPrice::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $item['to_warehouse_id'])
                    ->increment('quantity', $item['unit_quantity']);

                $this->resellerNotificationSend(
                    $item['product_id'],
                    $item['to_warehouse_id'],
                    'transfer',
                );
            }
        }


        if ($request->transfer_status == '1') {
            foreach ($transfer_items as $item){
                //$item['product_id'], $item['warehouse_id'], $item['unit_quantity']);
                $this->currentStockCheck(
                    $item['product_id'],
                    $item['warehouse_id'],
                    $item['unit_quantity']
                );
            }
        }

        $created_purchase = Transfer::findOrFail($id);
        $created_purchase->transfer_items()->forcedelete();
        $created_purchase->update($product_transfer);
        $created_purchase->transfer_items()->createMany($transfer_items);

        $request->session()->forget('update_session_transfer_list');
        $request->session()->forget('update_transfer_from_warehouse_id');
        $request->session()->forget('update_transfer_to_warehouse_id');

        return redirect()->route('admin.transfer.index')->with('success', 'Transfer Updates Successfully!!!');
    }

    private function currentStockCheck($product_id, $warehouse_id, $unit_quantity)
    {
        $current_stock_quantity = ProductPrice::where('product_id', $product_id)
            ->where('warehouse_id', $warehouse_id)->value('quantity');

        if (!($current_stock_quantity >= $unit_quantity)) {
            abort(redirect()->back()->with('warning', 'Product stock is not available'));
        }
    }
}
