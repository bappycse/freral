<?php

namespace App\Services\Sales;

use App\Constants\WareHouseType;
use App\Models\{Common\StockHistory,
    ProductOrder,
    Product,
    ComboProduct,
    ProductPrice,
    Customer,
    CustomerAddress,
    CustomerPayment};
use App\Jobs\{SendResellerApiRequest, UpdateRokomariStock};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class OrderCreateService
{
    public function create($request)
    {
        $this->validateCart($request);

        $customer = Customer::findOrFail($request->customer_id);
        $customerAddress = CustomerAddress::where('customer_id', $customer->id)->first();

        $productItems = $this->prepareProducts($request);
        $orderData = $this->prepareOrderData($request, $customer, $customerAddress);

        $this->validateStock($productItems);

        $order = ProductOrder::create($orderData);
        $order->order_items()->createMany($productItems);

        $this->handlePayment($request, $order);
        $this->updateStockAndDispatchJobs($order->id, $productItems);

        Session::forget(['cart_product_list', 'order_warehouse_customer']);
    }

    private function validateCart($request)
    {
        if (!Session::has('cart_product_list') || empty(Session::get('cart_product_list'))) {
            throw new \Exception('Please add at least one item!');
        }

        if ($request->warehouse_id == WareHouseType::EURASIA_SUPPLIES_WHOLESALE) {
            if (empty($request->reference_no)) {
                throw new \Exception('Please add Reference No!');
            }
        }

    }

    private function prepareProducts($request)
    {
        $products = Session::get('cart_product_list');
        $productItems = [];

        foreach ($products as $product) {
            $salesPrice = $this->determineSalesPrice($product);
            $quantity = $product['sale_quantity'] ?: 1;

            $productItems[] = [
                'product_id' => $product['product_id'],
                'warehouse_id' => intval($request->warehouse_id),
                'customer_id' => $request->customer_id,
                'brand_id' => $product['brand_id'],
                'product_name' => $product['name'],
                'product_sku' => $product['sku'],
                'cost_price' => $product['cost_price'],
                'product_size_id' => $product['product_size_id'],
                'product_color_id' => $product['product_color_id'],
                'unit_price' => $product['unit_price'],
                'price' => $salesPrice,
                'quantity' => $quantity,
                'sale_quantity' => $quantity,
                'total_amount' => $salesPrice * $quantity,
                'product_type' => $product['product_type'],
                'reseller_package_type' => $request->reseller_package_type,
                'reseller_package_price' => $request->reseller_package_price,
            ];
        }

        return $productItems;
    }

    private function determineSalesPrice($product)
    {
        if (!empty($product['offer_price'])
            && now()->between($product['offer_start_date'], $product['offer_end_date'])) {
            return $product['offer_price'];
        }

        return $product['adminsaleing_price'] > 0
            ? $product['adminsaleing_price']
            : $product['sale_price'];
    }

    private function prepareOrderData($request, $customer, $customerAddress)
    {
        $taxesValue = $request->taxes_value ?? 0;
        $shipping = $request->shipping_charge ?? 0;
        $total = $request->sub_total_amount + $taxesValue + $shipping;
        $orderDiscount = $request->order_discount ?? 0;
        $grandTotal = $total - $orderDiscount;

        return [
            'reference_no' => $request->reference_no,
            'customer_id' => $request->customer_id,
            'biller_id' => Auth::id(),
            'warehouse_id' => $request->warehouse_id,
            'web_id' => $request->web_id,
            'name' => $customer->name,
            'phone' => $customer->phone,
            'email' => $customer->email,
            'total_qty' => $request->quantity1,
            'total_amount' => $request->sub_total_amount,
            'shipping_charge' => $shipping,
            'sub_total' => $total,
            'discount' => $orderDiscount,
            'grand_total' => $grandTotal,
            'paid' => $request->paid ?? 0,
            'due' => $request->due,
            'order_status' => $request->order_status,
            'payment_term' => $request->payment_term,
            'payment_status' => $request->payment_status,
            'order_date' => $request->order_date,
            'sale_note' => $request->sale_note,
            'staff_note' => $request->staff_note,
            'division_id' => $customerAddress->division_id ?? null,
            'district_id' => $customerAddress->district_id ?? null,
            'area_id' => $customerAddress->area_id ?? null,
            'billing_division_id' => $customerAddress->division_id ?? null,
            'billing_district_id' => $customerAddress->district_id ?? null,
            'billing_area_id' => $customerAddress->area_id ?? null,
            'address' => $customerAddress->address ?? null,
            'billing_name' => $customerAddress->name ?? null,
            'billing_phone' => $customerAddress->phone ?? null,
            'billing_email' => $customerAddress->email ?? null,
            'billing_address' => $customerAddress->address ?? null
        ];
    }

    private function validateStock($productItems)
    {
        $outOfStock = [];

        foreach ($productItems as $item) {
            $product = Product::find($item['product_id']);

            if ($product) {
                if ($product->product_type == 3) {
                    $price = ProductPrice::where('product_id', $item['product_id'])
                        ->where('warehouse_id', $item['warehouse_id'])
                        ->whereNull('deleted_at')
                        ->first();

                    if ($price->quantity >= $item['quantity']) {
                        $comboProducts = ComboProduct::where('combo_product_id', $item['product_id'])
                            ->whereNull('deleted_at')
                            ->get();

                        foreach ($comboProducts as $comboProduct) {
                            $comboStock = ProductPrice::where('product_id', $comboProduct->product_id)
                                ->where('warehouse_id', $item['warehouse_id'])
                                ->whereNull('deleted_at')
                                ->first();

                            if ($comboStock && $item['quantity'] > $comboStock->quantity) {
                                $outOfStock[] = $comboProduct->product_id;
                            }
                        }
                    } else {
                        $outOfStock[] = $item['product_sku'];
                    }
                }
            }

            $price = ProductPrice::where('product_id', $item['product_id'])
                ->where('warehouse_id', $item['warehouse_id'])
                ->first();

            if ($price && $item['quantity'] > $price->quantity) {
                $outOfStock[] = $item['product_sku'];
            }
        }

        if (!empty($outOfStock)) {
            throw new \Exception('Out of stock: ' . implode(',', $outOfStock));
        }
    }

    private function handlePayment($request, $order)
    {
        if ($request->paid > 0) {
            CustomerPayment::create([
                'customer_id' => $request->customer_id,
                'sales_id' => $order->id,
                'amount' => $request->paid,
                'paid_by' => $request->payment_term,
                'note' => "Payment for Order #{$order->id}",
                'date' => now(),
                'status' => 1,
            ]);
        }
    }

    private function updateStockAndDispatchJobs($orderId, $productItems)
    {
        foreach ($productItems as $item) {
            $product = Product::find($item['product_id']);
            if (!$product) continue;
            $method = $product->isCombo() ? 'decrementComboStock' : 'decrementStock';
            $this->$method($orderId, $item, $product);
        }
    }

    private function decrementStock($orderId, $item, $product)
    {
        $oldPrice =  ProductPrice::where('product_id', $item['product_id'])
            ->where('warehouse_id', $item['warehouse_id'])
            ->first();

        $price =  ProductPrice::where('product_id', $item['product_id'])
            ->where('warehouse_id', $item['warehouse_id']);

        $price->decrement('quantity', $item['quantity']);

        $price = ProductPrice::where('product_id', $item['product_id'])
            ->where('warehouse_id', $item['warehouse_id'])
            ->first();

        $changeQty = $oldPrice->quantity - $price->quantity;

        if (!$price) return;

        $data = [
            'product_id' => $item['product_id'],
            'sku' => $product->sku,
            'supplier' => 'AzanWholeSale',
            'name' => $product->name,
            'price' => $product->price_2,
            'wholesale_price' => $product->wholesale_price,
            'stock' => $price->quantity,
        ];

        $this->logStockHistory(
            $orderId,
            $product->sku,
            $item['product_id'],
            $item['warehouse_id'],
            $item['cost_price'],
            0,
            $oldPrice->quantity,
            $price->quantity,
            $changeQty,
            $note = null
        );

        if ($item['warehouse_id'] == 1 && $price->quantity <= 5) {
            $action = $price->quantity == 0 ? 'sales' : 'notify';
            SendResellerApiRequest::dispatch('update-stock', $data, 'Savers API')->onQueue('su_api');
            UpdateRokomariStock::dispatch($action, $data, 'Savers API')->onQueue('su_api');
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
            'action'            => 'store',
            'sku'               => $sku,
            'product_id'        => $productId,
            'warehouse_id'      => $warehouseId,
            'cost_price'        => $costPrice,
            'old_cost_price'    => $oldCostPrice,
            'user_id'           => Auth::id(),
            'old_quantity'      => $oldQty,
            'current_quantity'  => $newQty,
            'change_quantity'   => $changeQty,
            'note'              => $note ?? "Stock change for product #{$productId}",
        ]);
    }

    private function decrementComboStock($orderId, $item, $product)
    {
        $combo =  ProductPrice::where('product_id', $item['product_id'])
            ->where('warehouse_id', $item['warehouse_id'])
            ->whereNull('deleted_at');

        $comboInfo = $combo->first();

        if ($comboInfo->quantity >= $item['quantity']) {
            $comboProducts = ComboProduct::where('combo_product_id', $item['product_id'])
                ->whereNull('deleted_at')
                ->get();

            foreach ($comboProducts as $comboProduct) {

                $product = Product::find($comboProduct->product_id);

                $comboStock = ProductPrice::where('product_id', $comboProduct->product_id)
                    ->where('warehouse_id', $item['warehouse_id'])
                    ->whereNull('deleted_at')
                    ->first();


                $comboPrice =  ProductPrice::where('product_id', $comboProduct->product_id)
                    ->where('warehouse_id', $item['warehouse_id'])
                    ->whereNull('deleted_at');

                $comboPrice->decrement('quantity', $item['quantity']);

                $comboPrice = ProductPrice::where('product_id', $comboProduct->product_id)
                    ->where('warehouse_id', $item['warehouse_id'])
                    ->whereNull('deleted_at')
                    ->first();

                $changeQty = $comboStock->quantity - $comboPrice->quantity;

                $data = [
                    'product_id' => $item['product_id'],
                    'sku' => $comboStock->sku,
                    'supplier' => 'AzanWholeSale',
                    'name' => $product->name,
                    'price' => $comboPrice->price_2,
                    'wholesale_price' => $product->wholesale_price,
                    'stock' => $comboPrice->quantity,
                ];

                $this->logStockHistory(
                    $orderId,
                    $product->sku,
                    $comboProduct->product_id,
                    $item['warehouse_id'],
                    $item['cost_price'],
                    0,
                    $comboStock->quantity,
                    $comboPrice->quantity,
                    $changeQty,
                    $note = null
                );

                if ($item['warehouse_id'] == 1 && $comboPrice->quantity <= 5) {
                    $action = $comboPrice->quantity == 0 ? 'sales' : 'notify';
                    SendResellerApiRequest::dispatch('update-stock', $data, 'Savers API')->onQueue('su_api');
                    UpdateRokomariStock::dispatch($action, $data, 'Savers API')->onQueue('su_api');
                }
            }

            $combo->decrement('quantity', $item['quantity']);
        }
    }
}
