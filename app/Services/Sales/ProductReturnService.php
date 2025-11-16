<?php

namespace App\Services\Sales;

use App\Jobs\SendResellerApiRequest;
use App\Jobs\UpdateRokomariStock;
use App\Models\ComboProduct;
use App\Models\Common\StockHistory;
use App\Models\CustomerPayment;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\ProductPrice;
use App\Models\ProductReturn;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class ProductReturnService
{
    /**
     * @throws Exception
     */
    public function process($request)
    {
        $sessionData = $request->session()->get('product_order_data');

        if (empty($sessionData) || !isset($sessionData[0])) {
            throw new Exception('Session data not found. Please select an order first.');
        }

        $orderId = $sessionData[0]['product_order_id'];
        $order = ProductOrder::findOrFail($orderId);
        $shippingCharge = $order->shipping_charge ?? 0;

        if ($order->order_status == 0) {
            throw new Exception('The invoice is already cancelled.');
        }

        [$returnItems, $totalQty, $totalAmount] = $this->prepareReturnItems($request, $sessionData);

        if (empty($returnItems)) {
            throw new Exception('Please select at least one product for return.');
        }

        try {
            DB::transaction(function () use ($request, $order, $returnItems, $totalQty, $totalAmount, $shippingCharge) {

                $productReturn = ProductReturn::create([
                    'order_id'       => $order->id,
                    'biller_id'      => $request->biller_id,
                    'warehouse_id'   => $order->warehouse_id,
                    'customer_id'    => $order->customer_id,
                    'product_return_publish' => 1,
                    'total_qty'      => $totalQty,
                    'total_amount'   => $totalAmount,
                    'return_date'    => $request->return_date,
                    'return_note'    => $request->return_note,
                    'reson_for_cancellation' => $request->reson_for_cancellation,
                    'created_by'     => Auth::id(),
                ]);

                $productReturn->product_return_item()->createMany($returnItems);

                $this->syncInventory($returnItems, $order->id);
                $this->updateOrderTotals($order, $totalQty, $totalAmount, $request, $shippingCharge);
                $this->updateCustomerPayments($request, $order, $totalAmount);
            });

            return response()->json(['message' => 'Product return saved successfully!'], 200);

        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }


    private function prepareReturnItems($request, array $sessionData): array
    {
        $items = [];
        $totalQty = 0;
        $totalAmount = 0;

        foreach ($request->product_id as $index => $productId) {
            if (empty($request->delete_check[$productId]) || $request->delete_check[$productId] != 1) {
                continue;
            }

            $quantity = convertToInt($request->quantity[$index]);
            $salePrice = convertToInt($request->price[$index]);
            $unitPrice = ($request->unit_price[$index]);
            $lineTotal = $quantity * $salePrice;


            $items[] = [
                'warehouse_id' => $sessionData[0]['warehouse_id'],
                'customer_id' => $sessionData[0]['customer_id'],
                'product_id' => $productId,
                'product_name' => $request->product_name[$index],
                'product_sku' => $request->product_sku[$index],
                'product_type' => $request->product_type[$index],
                'brand_id' => $request->brand_id[$index],
                'product_size_id' => $request->product_size_id[$index],
                'product_color_id' => $request->product_color_id[$index],
                'unit_price' => $unitPrice,
                'price' => $salePrice,
                'quantity' => $quantity,
                'total_amount' => $lineTotal,
            ];

            $totalQty += $quantity;
            $totalAmount += $lineTotal;
        }

        return [$items, $totalQty, $totalAmount];
    }

    private function syncInventory(array $returnItems, int $orderId): void
    {
        foreach ($returnItems as $item) {
            $orderItem = ProductOrderItem::where('product_id', $item['product_id'])
                ->where('product_order_id', $orderId)
                ->where('warehouse_id', $item['warehouse_id'])
                ->firstOrFail();

            if ($item['product_type'] == 3) {
                $comboProducts = ComboProduct::where('combo_product_id', $item['product_id'])->get();
                foreach ($comboProducts as $comboItem) {
                    ProductPrice::where('product_id', $comboItem->product_id)
                        ->where('warehouse_id', $item['warehouse_id'])
                        ->increment('quantity', $item['quantity']);
                }
            } else {
                $product = Product::find($item['product_id']);
                $productPrice = ProductPrice::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $item['warehouse_id'])
                    ->first();

                ProductPrice::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $item['warehouse_id'])
                    ->increment('quantity', $item['quantity']);

                $currentPrice = ProductPrice::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $item['warehouse_id'])
                    ->first();


                $this->logStockHistory(
                    $orderId,
                    $product->sku ?? null,
                    $item['product_id'],
                    $item['warehouse_id'],
                    $product->cost_price,
                    $product->last_cost_price,
                    $productPrice->quantity,
                    $item['quantity'],
                    $currentPrice->quantity,
                );

                $this->dispatchStockUpdateJobs($product, $productPrice, $item);
            }

            $this->updateOrderItemStatus($orderItem, $item);
        }
    }

    private function dispatchStockUpdateJobs($product, $productPrice, array $item): void
    {
        if ($item['warehouse_id'] != 1 || !$productPrice || $productPrice->quantity > 0) {
            return;
        }

        $payload = [
            'product_id' => $product->id,
            'sku' => $product->sku,
            'supplier' => 'AzanWholeSale',
            'name' => $product->name,
            'price' => $productPrice->price_2,
            'wholesale_price' => $product->wholesale_price,
            'stock' => $productPrice->quantity,
        ];

        SendResellerApiRequest::dispatch('update-stock', $payload, 'Savers API')->onQueue('su_api');
        UpdateRokomariStock::dispatch('sales_return', $payload, 'Savers API')->onQueue('su_api');
    }


    private function updateOrderItemStatus(ProductOrderItem $orderItem, array $item): void
    {
        //dd('fully retur')
        $orderItem->decrement('quantity', $item['quantity']);
        $orderItem->decrement('total_amount', $item['total_amount']);
        $orderItem->increment('return_quantity', $item['quantity']);

        if ($orderItem->quantity === 0) {
            $orderItem->update(['status' => 0]); // Fully returned
        } else {
            $orderItem->update(['status' => 2]); // Partially returned
        }
    }


    private function updateOrderTotals(ProductOrder $order, int $totalQty, float $totalAmount, $request, float $shippingCharge): void
    {
        // Decrease main totals
        $order->decrement('total_qty', $totalQty);
        $order->decrement('total_amount', $totalAmount);
        $order->decrement('sub_total', $totalAmount);
        $order->decrement('grand_total', $totalAmount);
        $order->decrement('due', $totalAmount);

        // Optional: remove delivery charge if applicable
        if ($request->deleveryChearge) {
            $order->decrement('shipping_charge', $shippingCharge);
            $order->decrement('grand_total', $shippingCharge);
            $order->decrement('due', $shippingCharge);
        }
    }


    private function updateCustomerPayments($request, ProductOrder $order, float $totalAmount): void
    {
        if ($totalAmount <= 0) {
            return;
        }

        if (!$request->has('payment_ids') || !$request->has('amount')) {
            return;
        }

        foreach ($request->payment_ids as $paymentId) {
            $newAmount = $request->amount[$paymentId] ?? null;
            if (!$newAmount) continue;

            $payment = CustomerPayment::find($paymentId);
            if (!$payment) continue;

            $original = $payment->amount;
            $difference = $original - $newAmount;

            $payment->update([
                'amount' => $newAmount,
                'note' => $request->note,
            ]);

            $order->decrement('paid', $difference);
            $order->increment('due', $difference);
        }

        $order->update(['edit_status' => 0]);
    }

    private function logStockHistory(
        $referenceId,
        $sku,
        $productId,
        $warehouseId,
        $costPrice,
        $oldCostPrice,
        $oldQty,
        $changeQty,
        $newQty
    )
    {
        StockHistory::create([
            'reference_id'      => $referenceId,
            'reference_type'    => 'sale',
            'action'            => 'return',
            'sku'               => $sku,
            'product_id'        => $productId,
            'warehouse_id'      => $warehouseId,
            'cost_price'        => $costPrice,
            'old_cost_price'    => $oldCostPrice,
            'user_id'           => Auth::id(),
            'old_quantity'      => $oldQty,
            'change_quantity'   => $changeQty,
            'current_quantity'  => $newQty,
            'note'              => $note ?? "Stock change for product #{$productId}",
        ]);
    }
}
