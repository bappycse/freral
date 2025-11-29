<?php

namespace App\Services\Sales;

use App\Jobs\SendResellerApiRequest;
use App\Jobs\UpdateRokomariStock;
use App\Models\{Common\StockHistory, Product, ProductOrder, ProductPrice, ComboProduct, Coupon, CustomerPayment};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Session;

class NewOrderUpdateService
{
    public function updateOrder($id, $request)
    {
        $oldOrder = ProductOrder::findOrFail($id);
        $userId = Auth::id();
        $key = $this->ordersKey($userId, $id ?? null);
        $cartData = Redis::hgetall($key);

        if (empty($cartData)) {
            return ['status' => false, 'message' => 'Please add at least one item!'];
        }

        $cartProducts = [];

        foreach ($cartData as $productId => $productJson) {
            $cartProducts[] = json_decode($productJson, true);
        }

        try {
            DB::transaction(function () use ($id, $oldOrder, $cartProducts, $request) {
                $taxValue = $request->taxes_value ?? 0;
                $shipping = $request->shipping_charge ?? 0;
                $orderDiscount = $request->order_discount ?? 0;

                $cProductItems = [];
                $totalPriceValue = 0;
                $totalQty = 0;

                foreach ($cartProducts as $index => $product) {
                    $customerPrice = $request->input("customer_price.$index") ?? $product['customer_price'] ?? $product['sale_price'];
                    $customerTotalAmount = $customerPrice * $product['quantity'];

                    $cProductItems[] = [
                        'product_id' => $product['product_id'],
                        'warehouse_id' => $request->warehouse_id,
                        'customer_id' => $request->customer_id ?? 0,
                        'brand_id' => $product['brand_id'],
                        'product_name' => $product['name'],
                        'product_sku' => $product['sku'],
                        'product_type' => $product['product_type'],
                        'cost_price' => $product['cost_price'],
                        'product_size_id' => $product['product_size_id'],
                        'product_color_id' => $product['product_color_id'],
                        'unit_price' =>  $product['unit_price'],
                        'price' => $product['sale_price'],
                        'last_cost_price' => $product['last_cost_price'] ?? 0,
                        'customer_price' => $customerPrice,
                        'customer_total_amount' => $customerTotalAmount,
                        'quantity' => $product['quantity'],
                        'sale_quantity' => $product['quantity'],
                        'sale_quantity_main' => $product['sale_quantity'] ?? 0,
                        'discount' => $request->discounts,
                        'total_amount' => $product['sale_price'] * $product['quantity'],
                        'reseller_package_type' => $request->reseller_package_type ?? null,
                        'reseller_package_price' => $request->reseller_package_price ?? null,
                    ];

                    $totalPriceValue += ($product['sale_price'] * $product['quantity']);
                    $totalQty += $product['quantity'];
                }



                $subTotal = $request->sub_total_amount + $taxValue + $shipping;
                $dueTotal = $request->due;

                $couponDiscount = $this->calculateCouponDiscount($oldOrder, $totalPriceValue);

                if ($couponDiscount > 0) {
                    $subTotal -= $couponDiscount;
                    $dueTotal -= $couponDiscount;
                }

                $orderData = [
                    'customer_id' => $request->customer_id,
                    'biller_id' => Auth::id(),
                    'warehouse_id' => $request->warehouse_id,
                    'customer_type' => 'register',
                    'company' => 'ABCD',
                    'reference_no' => $request->reference_no,
                    'total_amount' => $request->sub_total_amount,
                    'tax_rate_id' => $request->taxes_id,
                    'taxes_value' => $taxValue,
                    'coupon_discount' => $couponDiscount,
                    'shipping_charge' => $shipping,
                    'sub_total' => $subTotal + $shipping,
                    'order_discount' => $orderDiscount,
                    'total_qty' => $totalQty,
                    'grand_total' => $subTotal - $orderDiscount,
                    'paid' => $request->paid,
                    'due' => $dueTotal,
                    'reseller_package_type' => $request->reseller_package_type,
                    'reseller_package_price' => $request->reseller_package_price,
                    'order_status' => $request->order_status,
                    'reson_for_cancellation' => $request->reson_for_cancellation ?: null,
                    'payment_term' => $request->payment_term,
                    'payment_status' => $request->payment_status,
                    'order_date' => $request->order_date,
                    'sale_note' => $request->sale_note,
                    'staff_note' => $request->staff_note,
                ];

                $productOrder = ProductOrder::findOrFail($id);
                $productOrder->update($orderData);

                $this->handlePayment($id, $request);
                $this->syncInventory($productOrder, $cProductItems, $request);
            });

            Session::forget('update_cart_product_list');

            return ['status' => true, 'message' => 'Product Sale Updated Successfully!'];

        } catch (\Exception $e) {
            // Automatic rollback happens here due to exception
            Session::forget('update_cart_product_list');
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    protected function ordersKey(int $userId, $orderId = null): string
    {
        return "invoice:{$userId}" . ($orderId ? ":{$orderId}" : "");
    }

    private function calculateCouponDiscount($order, $totalPrice)
    {
        if (!$order->coupon_code) return 0;

        $coupon = Coupon::where('coupon_code', $order->coupon_code)->first();
        if (!$coupon) return 0;

        return $coupon->coupon_type === 'percentage'
            ? floor(($totalPrice / 100) * $coupon->value)
            : 0;
    }

    private function handlePayment($orderId, $request)
    {
        if ($request->paid <= 0 || $request->payment_status <= 0) {
            return;
        }

        $existingPayments = CustomerPayment::where('sales_id', $orderId)->get();
        foreach ($existingPayments as $payment) {
            $payment->update(['deleted_at' => now()]);
        }

        CustomerPayment::create([
            'customer_id' => $request->customer_id,
            'sales_id' => $orderId,
            'amount' => $request->paid,
            'paid_by' => $request->payment_term,
            'note' => "This payment is updated for Order <strong>$orderId</strong>",
            'date' => now(),
            'status' => 1,
        ]);
    }

    /**
     * @throws \Exception
     */
    private function syncInventory($productOrder, $cProductItems)
    {
        $existingItems = $productOrder->order_items()->get();

        // Track items for comparison
        $existingItemMap = $existingItems->keyBy('product_id');
        $newItemIds = collect($cProductItems)->pluck('product_id')->toArray();

        // Handle removed items (present before but not now)
        foreach ($existingItems as $oldItem) {
            if (!in_array($oldItem->product_id, $newItemIds)) {

                // Stock back (increment)
                $this->adjustProductStock(
                    $productOrder->id,
                    $oldItem->product_id,
                    $oldItem->warehouse_id,
                    $oldItem['cost_price'],
                    $oldItem['last_cost_price'],
                    $oldItem->quantity,
                    'increment',
                    $oldItem->product_type
                );

                // Delete this removed item
                $oldItem->delete();
            }
        }

        // Handle new or updated items

        foreach ($cProductItems as $item) {
            $existingItem = $existingItemMap->get($item['product_id']);
            if ($existingItem) {
                $qtyDifference = $item['quantity'] - $existingItem->quantity;

                if ($qtyDifference != 0) {
                    $operation = $qtyDifference > 0 ? 'decrement' : 'increment';

                    if (!$this->stockQuantityCheck($item['product_id'], $item['warehouse_id'], $qtyDifference, $operation)) {
                        throw new \Exception("Product stock no available");
                    }

                    $this->adjustProductStock(
                        $productOrder->id,
                        $item['product_id'],
                        $item['warehouse_id'],
                        $item['cost_price'],
                        $item['last_cost_price'],
                        abs($qtyDifference),
                        $operation,
                        $item['product_type']
                    );
                }

                // Update existing item
                $existingItem->update($item);
            } else {
                if (!$this->stockQuantityCheck($item['product_id'], $item['warehouse_id'], $item['quantity'], 'decrement')) {
                    throw new \Exception("Product stock no available");
                }
                $this->adjustProductStock(
                    $productOrder->id,
                    $item['product_id'],
                    $item['warehouse_id'],
                    $item['cost_price'],
                    $item['last_cost_price'],
                    $item['quantity'],
                    'decrement',
                    $item['product_type']
                );

                $productOrder->order_items()->create($item);
            }
        }
    }

    private function adjustProductStock($orderId, $productId, $warehouseId, $costPrice, $oldCostPrice, $quantity, $operation, $productType)
    {
        $productInfo = Product::find($productId);

        $product = ProductPrice::where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->first();

        $oldQty = $product->quantity ?? 0;

        $productQuantityInfo =  ProductPrice::where('product_id', $productId)
            ->where('warehouse_id', $warehouseId);

        if ($operation === 'increment') {
            $productQuantityInfo->increment('quantity', abs($quantity));
        } elseif ($operation === 'decrement') {
            $productQuantityInfo->decrement('quantity', abs($quantity));
        } else {
            throw new \InvalidArgumentException("Invalid stock operation: $operation");
        }

        $qty = $productQuantityInfo->first()->quantity;

        $payload = [
            "product_id" => $productId,
            "sku" => $productInfo->sku ?? '',
            "supplier" => 'AzanWholeSale',
            "name" => $productInfo->name ?? '',
            "price" => $product->price_2 ?? '',
            "wholesale_price" => $product->wholesale_price ?? '',
            "stock" => $qty,
        ];

        $newQty = $operation === 'increment'
            ? $oldQty + $quantity
            : $oldQty - $quantity;

        if ($warehouseId == 1 && $qty <= 5) {
            if ($qty == 0) {
                SendResellerApiRequest::dispatch('update-stock', $payload, 'Savers API')->onQueue('su_api');
                UpdateRokomariStock::dispatch('sales', $payload, 'Savers API')->onQueue('su_api');
            } else {
                SendResellerApiRequest::dispatch('update-stock', $payload, 'Savers API')->onQueue('su_api');
                UpdateRokomariStock::dispatch('notify', $payload, 'Savers API')->onQueue('su_api');
            }
        }

        $this->logStockHistory(
            $orderId,
            $productInfo->sku ?? null,
            $productId,
            $warehouseId,
            $costPrice,
            $oldCostPrice,
            $oldQty,
            $newQty,
            abs($quantity),
            $operation === 'increment' ? 'stock_return' : 'stock_sale',
        );

        if ($productType == 3) {
            $comboProducts = ComboProduct::where('combo_product_id', $productId)->get();
            foreach ($comboProducts as $combo) {
                if ($operation === 'increment') {
                    ProductPrice::where('product_id', $combo->product_id)
                        ->where('warehouse_id', $warehouseId)
                        ->increment('quantity', abs($quantity));
                } else {
                    ProductPrice::where('product_id', $combo->product_id)
                        ->where('warehouse_id', $warehouseId)
                        ->decrement('quantity', abs($quantity));
                }
            }
        }
    }

    private function logStockHistory(
        $referenceId,
        $sku,
        $productId,
        $warehouseId,
        $costPrice,
        $oldCostPrice,
        $oldQty,
        $newQty,
        $changeQty,
        $note = null
    )
    {
        StockHistory::create([
            'reference_id'      => $referenceId,
            'reference_type'    => 'sale',
            'action'            => 'update',
            'sku'               => $sku,
            'product_id'        => $productId,
            'warehouse_id'      => $warehouseId,
            'cost_price'        => $costPrice,
            'old_cost_price'    => $oldCostPrice,
            'user_id'           => Auth::user()->id,
            'old_quantity'      => $oldQty,
            'current_quantity'  => $newQty,
            'change_quantity'   => $changeQty,
            'note'              => $note ?? "Stock change for product #{$productId}",
        ]);
    }

    public function stockQuantityCheck($productId, $warehouseId, $quantity, $operation): bool
    {
        if ($operation == 'increment') {
            return true;
        }

        $productPriceStock = ProductPrice::where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->first()->quantity;

        if($productPriceStock >= $quantity) {
            return true;
        }

        return false;
    }
}
