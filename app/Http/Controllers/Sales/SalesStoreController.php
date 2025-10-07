<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Jobs\SendResellerApiRequest;
use App\Jobs\UpdateRokomariStock;
use App\Models\Area;
use App\Models\ComboProduct;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\CustomerPayment;
use App\Models\District;
use App\Models\PacketSize;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductPrice;
use App\Models\TaxRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class SalesStoreController extends Controller
{
    public function __invoke(Request $request)
    {
        DB::beginTransaction();
        try {
            $total_qty = $request->quantity1;
            $taxes_value = $request->taxes_value ? $request->taxes_value : 0;
            $shipping = $request->shipping_charge ? $request->shipping_charge : 0;
            $total = $request->sub_total_amount + $taxes_value + $shipping;
            $order_discount = $request->order_discount ? $request->order_discount : 0;
            $grand_total = $total - $order_discount;

            $customer_id = $request->customer_id;
            $customer = Customer::findOrFail($customer_id);
            $customer_details = CustomerAddress::where('customer_id', $customer_id)->first();

            if (Session::has('cart_product_list')) {
                $products = Session::get('cart_product_list');
                $product_items = [];

                foreach ($products as $product) {
                    if (!empty($product['offer_price'])
                        && !empty($product['offer_start_date'])
                        && !empty($product['offer_end_date'])
                        && now()->between($product['offer_start_date'], $product['offer_end_date'])){
                        $sales_price = $product['offer_price'];
                    } elseif (!empty($product['adminsaleing_price']) && $product['adminsaleing_price'] > 0) {
                        $sales_price = $product['adminsaleing_price'];
                    } else {
                        $sales_price = $product['sale_price'];
                    }

                    if ($product['sale_quantity'] == ''){
                        $quantity = 1;

                    }else{
                        $quantity = $product['sale_quantity'];
                    }

                    $product_items[] = [
                        'product_id' => $product['product_id'],
                        'warehouse_id' => intval($product['warehouse_id']),
                        'customer_id' => $request->customer_id,
                        'brand_id' => $product['brand_id'],
                        'product_name' => $product['name'],
                        'product_sku' => $product['sku'],
                        'cost_price' => $product['cost_price'],
                        'product_size_id' => $product['product_size_id'],
                        'product_color_id' => $product['product_color_id'],
                        'unit_price' => $product['unit_price'],
                        'price' => $sales_price,
                        'quantity' => $quantity,
                        'sale_quantity' => $quantity,
                        'total_amount' => $sales_price * $quantity,
                        'product_type' => $product['product_type'],
                        'reseller_package_type' => $request->reseller_package_type,
                        'reseller_package_price' => $request->reseller_package_price,
                    ];
                }

                $product_order = [
                    'customer_id' => $request->customer_id,
                    'biller_id' => Auth::user()->id,
                    'warehouse_id' => $request->warehouse_id,
                    'web_id' => $request->web_id,
                    'division_id' => $customer_details->division_id ?? null,
                    'district_id' => $customer_details->district_id ?? null,
                    'area_id' => $customer_details->area_id ?? null,
                    'billing_division_id' => $customer_details->division_id ?? null,
                    'billing_district_id' => $customer_details->district_id ?? null,
                    'billing_area_id' => $customer_details->area_id ?? null,
                    'customer_type' => 'register',
                    'name' => $customer->name,
                    'phone' => $customer->phone,
                    'email' => $customer->email,
                    'address' => $customer_details->address ?? null,
                    'company' => 'ABCD',
                    'billing_name' => $customer_details->name ?? null,
                    'billing_phone' => $customer_details->phone ?? null,
                    'billing_email' => $customer_details->email ?? null,
                    'billing_address' => $customer_details->address ?? null,
                    'billing_company' => 'ABCD',
                    'tax_rate_id' => $request->taxes_id,
                    'taxes_value' => $request->taxes_value,
                    'reference_no' => $request->reference_no,
                    'total_qty' => $total_qty,
                    'total_amount' => $request->sub_total_amount,
                    'shipping_charge' => $shipping,
                    'sub_total' => $total,
                    'discount' => $order_discount,
                    'grand_total' => $grand_total,
                    'paid' => $request->paid ? $request->paid : 0,
                    'due' => $request->due,
                    'order_status' => $request->order_status,
                    'payment_term' => $request->payment_term,
                    'payment_status' => $request->payment_status,
                    'order_date' => $request->order_date,
                    'sale_note' => $request->sale_note,
                    'staff_note' => $request->staff_note,
                    'reseller_package_type' => $request->reseller_package_type,
                    'reseller_package_price' => $request->reseller_package_price,
                ];

                $checkQty = 1;
                $sku_list = "";
                foreach ($product_items as $item) {
                    $result = ProductPrice::where('product_id', $item['product_id'])
                        ->where('warehouse_id', $item['warehouse_id'])->first();

                    if ($item['quantity'] > $result->quantity) {
                        $checkQty = 0;
                        $sku_list .= $item['product_sku'] . ",";
                    }
                }

                if ($checkQty == 1) {
                    $created_order = ProductOrder::create($product_order);
                    $created_order->order_items()->createMany($product_items);

                    $extrastr = $created_order->id;
                    if (strlen($created_order->id) < 6) {
                        $extrastr = substr('000000', 0, floor(6 - strlen($created_order->id)));
                    }
                    $ordId = 'ORD-' . date('Ymd', strtotime($request->order_date)) . '-' . $extrastr . $created_order->id;

                    if ($request->paid > 0) {
                        CustomerPayment::create([
                            'customer_id' => $request->customer_id,
                            'sales_id' => $created_order->id,
                            'amount' => $request->paid,
                            'paid_by' => $request->payment_term,
                            'note' => "This payment for Order <strong> $ordId </strong>",
                            'date' => now(),
                            'status' => 1,
                        ]);
                    }

                    foreach ($product_items as $item) {
                        $product = Product::find($item['product_id']);

                        if ($item['product_type'] == 3) {
                            $combo_products = ComboProduct::where('combo_product_id', $item['product_id'])->get();
                            foreach ($combo_products as $combo_item_data) {
                                ProductPrice::where('product_id', $combo_item_data['product_id'])
                                    ->where('warehouse_id', $item['warehouse_id'])
                                    ->decrement('quantity', $item['quantity']);
                            }
                        } else {
                            ProductPrice::where('product_id', $item['product_id'])
                                ->where('warehouse_id', $item['warehouse_id'])
                                ->decrement('quantity', $item['quantity']);

                            $productPrice = ProductPrice::where('product_id', $item['product_id'])
                                ->where('warehouse_id', $item['warehouse_id'])->first();

                            $data = [
                                "product_id" => $item['product_id'],
                                "sku" => $product->sku ?? '',
                                "supplier" => 'AzanWholeSale',
                                "name" => $product->name ?? '',
                                "price" => $product->price_2 ?? '',
                                "wholesale_price" => $product->wholesale_price ?? '',
                                "stock" => $productPrice->quantity ?? '',
                            ];

                            if ($item['warehouse_id'] == 1 && $productPrice->quantity <= 5) {
                                if ($productPrice->quantity == 0) {
                                    SendResellerApiRequest::dispatch('update-stock', $data, 'Savers API')->onQueue('su_api');
                                    UpdateRokomariStock::dispatch('sales', $data, 'Savers API')->onQueue('su_api');
                                } else {
                                    SendResellerApiRequest::dispatch('update-stock', $data, 'Savers API')->onQueue('su_api');
                                    UpdateRokomariStock::dispatch('notify', $data, 'Savers API')->onQueue('su_api');
                                }
                            }
                        }
                    }

                    $request->session()->forget('cart_product_list');
                    $request->session()->forget('order_warehouse_customer');

                    DB::commit();

                    return redirect()->route('admin.sales.index')
                        ->with('success', 'Sale Completed Successfully');
                } else {
                    DB::rollBack();
                    return redirect()->route('admin.sales.add')->with("error", "sku $sku_list Out of Stock recently");
                }
            } else {
                DB::rollBack();
                return redirect()->back()->with('error', 'Please add minimum one items');
            }
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Something went wrong' . $e->getMessage());
        }
    }
}
