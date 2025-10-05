<?php

namespace App\Services\Sales;

use App\Models\{Common\StockHistory, Product, ProductOrder, ProductPrice, ComboProduct, Coupon, CustomerPayment};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;


class OrderUpdateService
{
    public function updateOrder($id, $request)
    {
        $oldOrder = ProductOrder::findOrFail($id);
        $products = Session::get('update_cart_product_list');

        if (!$products || empty($products)) {
            Session::forget('update_cart_product_list');
            return ['status' => false, 'message' => 'Please add at least one item!'];
        }

        $taxValue = $request->taxes_value ?? 0;
        $shipping = $request->shipping_charge ?? 0;
        $orderDiscount = $request->order_discount ?? 0;

        $productItems = [];
        $totalPriceValue = 0;

        foreach ($products as $index => $product) {
            $customerPrice = $request->input("customer_price.$index") ?? $product['customer_price'] ?? $product['sale_price'];
            $customerTotalAmount = $customerPrice * $product['quantity'];

            $productItems[] = [
                'product_id' => $product['product_id'],
                'warehouse_id' => $request->warehouse_id,
                'customer_id' => $request->customer_id,
                'brand_id' => $product['brand_id'],
                'product_name' => $product['name'],
                'product_sku' => $product['sku'],
                'product_type' => $product['product_type'],
                'cost_price' => $product['cost_price'],
                'product_size_id' => $product['product_size_id'],
                'product_color_id' => $product['product_color_id'],
                'unit_price' => $product['price'],
                'price' => $product['sale_price'],
                'last_cost_price' => $product['last_cost_price'] ?? 0,
                'customer_price' => $customerPrice,
                'customer_total_amount' => $customerTotalAmount,
                'quantity' => $product['quantity'],
                'sale_quantity' => $product['quantity'],
                'sale_quantity_main' => $product['sale_quantity'],
                'discount' => $request->discounts,
                'total_amount' => $product['sale_price'] * $product['quantity'],
                'reseller_package_type' => $request->reseller_package_type,
                'reseller_package_price' => $request->reseller_package_price,
            ];

            $totalPriceValue += ($product['sale_price'] * $product['quantity']);
        }

        $subTotal = $request->sub_total_amount + $taxValue;
        $dueTotal = $request->due;
        $couponDiscount = $this->calculateCouponDiscount($oldOrder, $totalPriceValue);

        if ($couponDiscount > 0) {
            $subTotal -= $couponDiscount;
            $dueTotal -= $couponDiscount;
        }

        $orderData = [
            'customer_id' => $request->customer_id,
            'biller_id' => Auth::user()->id,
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
            'total_qty' => $request->quantity1,
            'grand_total' => $subTotal + $shipping - $orderDiscount,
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
        $this->syncInventory($productOrder, $productItems, $request);

        Session::forget('update_cart_product_list');
        return ['status' => true, 'message' => 'Product Sale Updated Successfully!'];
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

    private function syncInventory($productOrder, $productItems, $request)
    {
        $orderDetails = ProductOrder::with('order_items')->find($productOrder->id);
        foreach ($orderDetails->order_items as $item) {


            $this->adjustProductStock($item->product_order_id,
                $item->product_id,
                $item->warehouse_id,
                $item->quantity, 'increment',
                $item->product_type
            );
        }

        $productOrder->order_items()->forceDelete();
        $productOrder->order_items()->createMany($productItems);

        foreach ($productItems as $item) {
            $this->adjustProductStock(
                $productOrder->id,
                $item['product_id'],
                $productInfo->sku ?? null,
                $item['warehouse_id'],
                $item['quantity'],
                'decrement',
                $item['product_type']
            );
        }
    }

    private function adjustProductStock($orderId, $productId, $warehouseId, $quantity, $operation, $productType)
    {
        $productInfo = Product::find($productId);

        $product = ProductPrice::where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->first();

        $oldQty = $product->quantity ?? 0;

        //dd($operation);

        if ($operation === 'increment') {
            ProductPrice::where('product_id', $productId)
                ->where('warehouse_id', $warehouseId)
                ->increment('quantity', $quantity);
        } elseif ($operation === 'decrement') {
            ProductPrice::where('product_id', $productId)
                ->where('warehouse_id', $warehouseId)
                ->decrement('quantity', $quantity);
        } else {
            throw new \InvalidArgumentException("Invalid operation: $operation");
        }



        $newQty = $operation === 'increment'
            ? $oldQty + $quantity
            : $oldQty - $quantity;

        //dd($oldQty, $newQty, $operation, $productType);

        $this->logStockHistory(
            $orderId,
            'order_update',
            $productInfo->sku ?? null,
            $productId,
           $warehouseId,
            $oldQty,
            $newQty,
            $quantity,
            $operation === 'increment' ? 'stock_return' : 'stock_sale',
            ucfirst($operation) . " stock during order update"
        );

        if ($productType == 3) {
            $comboProducts = ComboProduct::where('combo_product_id', $productId)->get();
            foreach ($comboProducts as $combo) {
                ProductPrice::where('product_id', $combo->product_id)
                    ->where('warehouse_id', $warehouseId)
                    ->$operation('quantity', $quantity);
            }
        }
    }

    private function logStockHistory($referenceId, $referenceType, $sku, $productId, $warehouseId, $oldQty, $newQty, $changeQty, $action, $note = null)
    {
        StockHistory::create([
            'reference_id'      => $referenceId,
            'reference_type'    => $referenceType,
            'sku'               => $sku,
            'product_id'        => $productId,
            'warehouse_id'      => $warehouseId,
            'user_id'           => Auth::id(),
            'action'            => $action,
            'old_quantity'      => $oldQty,
            'current_quantity'  => $newQty,
            'change_quantity'   => $changeQty,
            'note'              => $note ?? "Stock change for product #{$productId}",
        ]);
    }

}
