<?php

namespace App\Services\Transfer;

use App\Jobs\SendResellerApiRequest;
use App\Jobs\UpdateRokomariStock;
use App\Models\Product;
use App\Models\Transfer;
use App\Models\ProductPrice;
use App\Services\StockHistoryService;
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

            $transferItems = $this->prepareTransferItems($products);

            $transferData = $this->prepareTransferData($request);

            $transfer = Transfer::create($transferData);

            if ($request->transfer_status == 'complete') {
                $this->processCompletedTransfer($transfer, $transferItems);
            }
            $transfer->transfer_items()->createMany($transferItems);

            $this->clearTransferSession();

            return $transfer;
        });
    }

    public function updateTransfer($id, $request)
    {
        $transfer = Transfer::with('transfer_items')->findOrFail($id);
        $transferItems = $this->buildTransferItems($request->warehouse_id, $request->to_warehouse_id);

        // Handle transfer state logic
        if ($request->transfer_status == '2') {
            $this->processCompletedTransfer($transfer, $transferItems);
        } elseif ($request->transfer_status == '1') {
            $this->validatePendingTransfer($transferItems);
        }

        // Update transfer and items
        $this->updateTransferRecord($transfer, $request, $transferItems);

        // Clear session data
        $this->clearTransferSession();
    }

    public function completeTransfer($id)
    {
        return DB::transaction(function () use ($id) {
            $transfer = Transfer::with('transfer_items')->findOrFail($id);
            $this->processCompletedTransfer($transfer, $transfer->transfer_items);

            return $transfer;
        });
    }

    public function pendingTransfer($id)
    {
        return DB::transaction(function () use ($id) {
            $transfer = Transfer::with('transfer_items')->findOrFail($id);
            $this->processPendingTransfer($transfer, $transfer->transfer_items);

            return $transfer;
        });
    }

    private function prepareTransferItems($products): array
    {
        if (!count($products) > 0) {
            throw new \Exception("At least one item data is required");
        }

        $items = [];
        foreach ($products as $product) {
            $productSku = Product::find($product['product_id'])->sku;
            if (!($product['unit_quantity'] > 0)) {
                throw new \Exception("Quantity must be greater than 0 product SKU : " . $productSku);
            }
            $items[] = [
                'product_id'       => $product['product_id'],
                'unit_quantity'    => $product['unit_quantity'],
            ];
        }
        return $items;
    }

    private function prepareTransferData($request): array
    {
        return [
            'created_by'      => Auth::id(),
            'warehouse_id'    => $request->warehouse_id,
            'to_warehouse_id' => $request->to_warehouse_id,
            'reference_no'    => $request->reference_no,
            'quantity'        => $request->total_transfer_quantity,
            'date'            => $request->order_date,
            'note'            => trim(strip_tags($request->input('note'))),
        ];
    }

    private function processCompletedTransfer($transfer, $items)
    {
        if ($transfer->action == 'complete') {
            throw new \Exception("Already Completed");
        }
        $fromWarehouseId = $transfer['warehouse_id'];
        $toWarehouseId = $transfer['to_warehouse_id'];
        $productIds = collect($items)->pluck('product_id')->unique();

        $productPrices = ProductPrice::whereIn('product_id', $productIds)
            ->whereIn('warehouse_id', [$fromWarehouseId, $toWarehouseId])
            ->get()
            ->groupBy(function ($p) {
                return "{$p->product_id}-{$p->warehouse_id}";
            });

        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        foreach ($items as $item) {
            $productId = $item['product_id'];
            $quantity = (float) $item['unit_quantity'];

            //Stock check before transfer
            if (!$this->currentStockCheck($productId, $fromWarehouseId, $quantity)) {
                throw new \Exception("Quantity exceeds available stock for product ID: {$productId}");
            }

            $product = $products[$productId];

            // Get product price entries for both warehouses
            $fromPrice = $productPrices["{$productId}-{$fromWarehouseId}"]->first() ?? null;

            $toPrice = $productPrices["{$productId}-{$toWarehouseId}"]->first() ?? null;

            if (!$fromPrice || !$toPrice) {
                throw new \Exception("Product price record missing for product ID: {$productId}");
            }

            $fromOldQty = $fromPrice->quantity;
            $toOldQty = $toPrice->quantity;

            //Update quantities
            $fromPrice->decrement('quantity', $quantity);
            $toPrice->increment('quantity', $quantity);


            $fromPrice->refresh();
            $toPrice->refresh();

            //Prepare common log data
            $baseLogData = [
                'reference_id'    => $transfer['id'],
                'reference_type'  => 'transfer',
                'product_id'      => $productId,
                'user_id'         => Auth::id(),
                'sku'             => $product->sku,
                'old_cost_price'  => $product->cost_price,
                'cost_price'      => convertToInt($product->cost_price),
                'change_quantity' => $quantity,
            ];

            //Log departure (from warehouse)
            StockHistoryService::log(array_merge($baseLogData, [
                'action'           => 'departure',
                'warehouse_id'     => $fromWarehouseId,
                'old_quantity'     => $fromOldQty,
                'current_quantity' => $fromPrice->quantity,
            ]));

            //Log received (to warehouse)
            StockHistoryService::log(array_merge($baseLogData, [
                'action'           => 'received',
                'warehouse_id'     => $toWarehouseId,
                'old_quantity'     => $toOldQty,
                'current_quantity' => $toPrice->quantity,
            ]));

            if ($fromPrice->quantity <= 5 && $fromWarehouseId == 1) {
                $this->resellerNotificationSend(
                    $product,
                    $fromPrice,
                    'transfer_departure',
                    $fromPrice->quantity
                );
            }

            if ($toOldQty <= 5 && $toWarehouseId == 1) {
                $this->resellerNotificationSend(
                    $product,
                    $toPrice,
                    'transfer_receive',
                    $toPrice->quantity
                );
            }
        }

        $transfer->update([
            'action' => 'complete',
            'updated_by' => Auth::id(),
        ]);
    }

    private function processPendingTransfer($transfer, $items)
    {
        if ($transfer->action == 'pending') {
            throw new \Exception("Already Pending");
        }

        $fromWarehouseId = $transfer['warehouse_id'];
        $toWarehouseId = $transfer['to_warehouse_id'];
        $productIds = collect($items)->pluck('product_id')->unique();

        $productPrices = ProductPrice::whereIn('product_id', $productIds)
            ->whereIn('warehouse_id', [$fromWarehouseId, $toWarehouseId])
            ->get()
            ->groupBy(function ($p) {
                return "{$p->product_id}-{$p->warehouse_id}";
            });

        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        foreach ($items as $item) {
            $productId = $item['product_id'];
            $quantity = (float) $item['unit_quantity'];

            //Stock check before transfer
            if (!$this->currentStockCheck($productId, $toWarehouseId, $quantity)) {
                throw new \Exception("Quantity exceeds available stock for product ID: {$productId}");
            }

            $product = $products[$productId];

            // Get product price entries for both warehouses
            $fromPrice = $productPrices["{$productId}-{$fromWarehouseId}"]->first() ?? null;

            $toPrice = $productPrices["{$productId}-{$toWarehouseId}"]->first() ?? null;

            if (!$fromPrice || !$toPrice) {
                throw new \Exception("Product price record missing for product ID: {$productId}");
            }

            $fromOldQty = $fromPrice->quantity;
            $toOldQty = $toPrice->quantity;

            //Update quantities
            $fromPrice->increment('quantity', $quantity);
            $toPrice->decrement('quantity', $quantity);


            $fromPrice->refresh();
            $toPrice->refresh();

            //Prepare common log data
            $baseLogData = [
                'reference_id'    => $transfer['id'],
                'reference_type'  => 'transfer',
                'product_id'      => $productId,
                'user_id'         => Auth::id(),
                'sku'             => $product->sku,
                'old_cost_price'  => $product->cost_price,
                'cost_price'      => convertToInt($product->cost_price),
                'change_quantity' => $quantity,
            ];

            //Log departure (from warehouse)
            StockHistoryService::log(array_merge($baseLogData, [
                'action'           => 'received',
                'warehouse_id'     => $fromWarehouseId,
                'old_quantity'     => $fromOldQty,
                'current_quantity' => $fromPrice->quantity,
            ]));

            //Log received (to warehouse)
            StockHistoryService::log(array_merge($baseLogData, [
                'action'           => 'departure',
                'warehouse_id'     => $toWarehouseId,
                'old_quantity'     => $toOldQty,
                'current_quantity' => $toPrice->quantity,
            ]));

            if ($fromPrice->quantity <= 5 && $fromWarehouseId == 1) {
                $this->resellerNotificationSend(
                    $product,
                    $fromPrice,
                    'transfer_receive',
                    $fromPrice->quantity
                );
            }

            if ($toOldQty <= 5 && $toWarehouseId == 1) {
                $this->resellerNotificationSend(
                    $product,
                    $toPrice,
                    'transfer_departure',
                    $toPrice->quantity
                );
            }
        }

        $transfer->update([
            'action' => 'pending',
            'updated_by' => Auth::id(),
        ]);
    }

    private function updateTransferRecord($transfer, $request, array $transferItems): void
    {
        $transfer->transfer_items()->forceDelete();

        $transfer->update([
            'updated_by'       => Auth::id(),
            'warehouse_id'     => $request->warehouse_id,
            'to_warehouse_id'  => $request->to_warehouse_id,
            'reference_no'     => $request->reference_no,
            'quantity'         => $request->total_transfer_quantity,
            'transfer_status'  => $request->transfer_status,
            'date'             => $request->order_date,
            'note'             => $request->note,
        ]);

        $transfer->transfer_items()->createMany($transferItems);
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
                "product_quantity" => $productPrice->quantity ?? 0,
                "unit_quantity"    => $item->unit_quantity,
            ];
        }

        Session::put('update_session_transfer_list', $transferItems);

        return $transfer;
    }

    private function resellerNotificationSend($product, $productPrice, $type, $quantity)
    {
        $payload = [
            "product_id" => $product->id ?? '',
            "sku" => $product->sku ?? '',
            "supplier" => 'AzanWholeSale',
            "name" => $product->name ?? '',
            "price" => $productPrice->price_2 ?? '',
            "wholesale_price" => $product->wholesale_price ?? '',
            "stock" => $quantity ?? '',
        ];

        SendResellerApiRequest::dispatch('update-stock', $payload, 'Savers API')->onQueue('su_api');
        UpdateRokomariStock::dispatch($type, $payload, 'Savers API')->onQueue('su_api');
    }

    public function buildTransferItems($warehouseId, $toWarehouseId): array
    {
        $sessionData = Session::get('update_session_transfer_list', []);

        if (!count($sessionData) > 0) {
            throw new \Exception("At least one item data is required");
        }

        if (!is_iterable($sessionData)) {
            throw new \RuntimeException('Invalid transfer session data.');
        }

        return collect($sessionData)->map(function ($item) use ($warehouseId, $toWarehouseId) {
            $product = Product::find($item['product_id']);
            if (!($item['unit_quantity'] > 0)) {
                throw new \Exception("Quantity must be greater than 0 product SKU : " . $product->sku);
            }
            return [
                'product_id' => $item['product_id'],
                'warehouse_id' => $warehouseId,
                'to_warehouse_id' => $toWarehouseId,
                'unit_quantity' => $item['unit_quantity'],
            ];
        })->values()->all();
    }

    private function validatePendingTransfer(array $transferItems): void
    {
        foreach ($transferItems as $item) {
            $this->currentStockCheck($item['product_id'], $item['warehouse_id'], $item['unit_quantity']);
        }
    }

    private function clearTransferSession()
    {
        Session::forget('session_transfer_list');
        Session::forget('from_warehouse_id');
        Session::forget('to_warehouse_id');
    }
}
