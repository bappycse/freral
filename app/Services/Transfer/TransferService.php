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

            if ($request->transfer_status == 'complete') {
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
            'action'          => $request->transfer_status,
            'date'            => $request->order_date,
            'note'            => $request->note,
        ];
    }

    private function processCompletedTransfer($items)
    {
        foreach ($items as $item) {
            if (!$this->currentStockCheck(
                $item['product_id'],
                $item['warehouse_id'],
                $item['unit_quantity']
            )) {
                throw new \Exception("Quantity exceeds available stock.");
            }

            // Deduct stock
            ProductPrice::where('product_id', $item['product_id'])
                ->where('warehouse_id', $item['warehouse_id'])
                ->decrement('quantity', $item['unit_quantity']);

            // Add to destination warehouse
            ProductPrice::where('product_id', $item['product_id'])
                ->where('warehouse_id', $item['to_warehouse_id'])
                ->increment('quantity', $item['unit_quantity']);


            $deductHistoryData = [
                'reference_id'      => $item->purchase_id,
                'reference_type'    => 'transfer',
                'action'            => 'store',
                'warehouse_id'      => $item['warehouse_id'],
                'product_id'        =>  $item['product_id'],
                'user_id'           => Auth::id(),
                'sku'               => $product->sku,
                'old_cost_price'    => $product->cost_price,
                'cost_price'        => convertToInt($productAvgCost),
                'change_quantity'   => $item->quantity,
                'old_quantity'      => $oldProductPrice->quantity,
            ];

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
        $productPriceStock = ProductPrice::where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->first()->quantity;

        if($productPriceStock >= $quantity) {
            return true;
        }

        return false;
    }

    public function loadTransferForEdit($id)
    {
        // Remove old session values
        Session::forget('update_session_transfer_list');
        Session::forget('update_transfer_from_warehouse_id');
        Session::forget('update_transfer_to_warehouse_id');

        $transfer = Transfer::with([
            'transfer_items.product',
            'warehouse',
            'toWarehouse'
        ])->findOrFail($id);

        // Store From Warehouse in session (if empty)
        if (!Session::has('update_transfer_from_warehouse_id')) {
            Session::put('update_transfer_from_warehouse_id', [
                'warehouse_id' => $transfer->warehouse_id
            ]);
        }

        // Store To Warehouse in session (if empty)
        if (!Session::has('update_transfer_to_warehouse_id')) {
            Session::put('update_transfer_to_warehouse_id', [
                'warehouse_id' => $transfer->to_warehouse_id
            ]);
        }

        // Prepare transfer items for session
        $transferItems = [];
        foreach ($transfer->transfer_items as $item) {

            $productPrice = ProductPrice::where('product_id', $item->product_id)
                ->where('warehouse_id', $transfer->warehouse_id)
                ->first();

            $transferItems[] = [
                "product_id"       => $item->product_id,
                "name"             => $item->product->name,
                "sku"              => $item->product->sku,
                "warehouse_id"     => $item->warehouse_id,
                "product_quantity" => $productPrice?->quantity ?? 0,
                "unit_quantity"    => $item->unit_quantity,
            ];
        }

        // Save items to session only once
        Session::put('update_session_transfer_list', $transferItems);

        return $transfer;
    }

    private function resellerNotificationSend($productId, $warehouseId, $type)
    {
        // Your existing logic
    }


}
