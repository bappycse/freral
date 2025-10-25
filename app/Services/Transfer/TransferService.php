<?php

namespace App\Services\Transfer;

use App\Models\Transfer;
use App\Models\ProductPrice;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class TransferService
{
    public function createTransfer($request)
    {
        return DB::transaction(function () use ($request) {
            $products = Session::get('session_transfer_list', []);

            if (!is_array($products) && !is_object($products)) {
                throw new \Exception("Invalid product list in session");
            }

            $transferItems = $this->prepareTransferItems($products, $request);

            $transferData = $this->prepareTransferData($request);

            if ($request->transfer_status == '2') {
                $this->processCompletedTransfer($transferItems);
            }

            $transfer = Transfer::create($transferData);
            $transfer->transfer_items()->createMany($transferItems);

            $this->clearTransferSession();

            return $transfer;
        });
    }

    private function prepareTransferItems($products, $request)
    {
        $items = [];
        foreach ($products as $product) {
            $items[] = [
                'product_id'       => $product['product_id'],
                'warehouse_id'     => intval($product['warehouse_id']),
                'to_warehouse_id'  => intval($request->to_warehouse_id),
                'unit_quantity'    => $product['unit_quantity'],
            ];
        }
        return $items;
    }

    private function prepareTransferData($request)
    {
        return [
            'created_by'      => Auth::id(),
            'warehouse_id'    => $request->warehouse_id,
            'to_warehouse_id' => $request->to_warehouse_id,
            'reference_no'    => $request->reference_no,
            'quantity'        => $request->total_transfer_quantity,
            'transfer_status' => $request->transfer_status,
            'date'            => $request->order_date,
            'note'            => $request->note,
        ];
    }

    private function processCompletedTransfer($items)
    {
        foreach ($items as $item) {
            $this->currentStockCheck(
                $item['product_id'],
                $item['warehouse_id'],
                $item['unit_quantity']
            );

            // Deduct stock
            ProductPrice::where('product_id', $item['product_id'])
                ->where('warehouse_id', $item['warehouse_id'])
                ->decrement('quantity', $item['unit_quantity']);

            // Add to destination warehouse
            ProductPrice::where('product_id', $item['product_id'])
                ->where('warehouse_id', $item['to_warehouse_id'])
                ->increment('quantity', $item['unit_quantity']);

            // Notify reseller
            $this->resellerNotificationSend(
                $item['product_id'],
                $item['warehouse_id'],
                'transfer'
            );
        }
    }

    private function clearTransferSession()
    {
        Session::forget('session_transfer_list');
        Session::forget('from_warehouse_id');
        Session::forget('to_warehouse_id');
    }

    // You can move these to dedicated services later
    private function currentStockCheck($productId, $warehouseId, $quantity)
    {
        // Your existing logic
    }

    private function resellerNotificationSend($productId, $warehouseId, $type)
    {
        // Your existing logic
    }
}
