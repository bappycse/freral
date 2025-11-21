<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Session;

class UpdateSearchProductDetails extends Controller
{
    public function __invoke(Request $request)
    {
        $userId = auth()->id();

        $key = $this->productsKey($userId, $request->orderId ?? null);

        $raw = Redis::hgetall($key);
        $products = collect($raw)
            ->map(function ($json) {
                return json_decode($json, true);
            })
            ->values()
            ->all();

        dd($products, $request->all());

        $isReseller = $request->isReseller;
        $product_id = $request->id;
        $warehouse_id = $request->warehouse_id;
        $web_id = $request->web_id ?? 'nai';
        $sale_quantity = $request->sale_quantity;
        $customer_id = $request->customer_id;
        $sale_price = $request->sale_price;
        $type = $request->type;
        $index = $request->index ?? null;
        $customer_price = $request->customer_price ?? null;
        // Handle customer price update separately
        if ($type == 4) {
            $products = Session::get('update_cart_product_list');
            if (isset($products[$index])) {
                $products[$index]['customer_price'] = $customer_price;
                $products[$index]['customer_total_amount'] = $customer_price * $products[$index]['quantity'];
                $request->session()->put('update_cart_product_list', $products);
            }
            return response()->json(['success' => true]);
        }

        if ($type == 3) {
            $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
                ->where('products.id', $product_id)
                ->where('product_prices.warehouse_id', $warehouse_id)->first();
        } else {
            $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
                ->where('products.id', $product_id)
                ->where('product_prices.deleted_at', null)
                ->where('product_prices.warehouse_id', $warehouse_id)->first();
        }

        if ($product_details) {
            $cart_list = $request->session()->get('update_cart_product_list');

            if ($web_id == 2) {
                if (!$cart_list) {
                    if (strtotime($product_details->offer_start_date_2) <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date_2) >= strtotime(date('Y-m-d'))) {
                        $offer_price = $product_details->offer_price_2;
                        $sale_price = $product_details->offer_price_2;
                        $customer_price = $product_details->customer_price ?? $sale_price;
                    } else {
                        $offer_price = 0;
                        $customer_price = 0;
                        $sale_price = $product_details->price_2;
                    }

                    $sale_price = $sale_price ? $sale_price : $product_details->price - $offer_price;

                    $update_cart_product_list[] = array(
                        "product_id" => $product_details->product_id,
                        "warehouse_id" => $product_details->warehouse_id,
                        "brand_id" => $product_details->brand_id,
                        "product_size_id" => $product_details->product_size_id,
                        "product_color_id" => $product_details->product_color_id,
                        "name" => $product_details->name,
                        "sku" => $product_details->sku,
                        "product_type" => $product_details->product_type,
                        "cost_price" => $product_details->cost_price,
                        "last_cost_price" => $product_details->last_cost_price ?? 0,
                        "price" => $product_details->price_2,
                        "offer_price" => $offer_price,
                        "sale_price" => $sale_price,
                        "customer_price" => $customer_price,
                        "customer_total_amount" => $customer_price * $sale_quantity,
                        "unit_discount" => $product_details->price_2 - $offer_price,
                        "available_quantity" => $product_details->quantity,
                        "quantity" => $sale_quantity,
                        "sale_quantity" => $sale_quantity,
                        "tax_rate" => $product_details->tax_rate,
                        "offer_start_date" => $product_details->offer_start_date_2,
                        "offer_end_date" => $product_details->offer_end_date_2,
                        "customer_id" => $customer_id,
                    );
                    $request->session()->put('update_cart_product_list', $update_cart_product_list);
                } else {
                    $cart_product_list_pp = Session::get('update_cart_product_list');
                    $product_has = 0;
                    foreach ($cart_list as $key => $value) {
                        if ($value['product_id'] == $product_id && $value['warehouse_id'] == $warehouse_id) {
                            if ($type == 1) {
                                $sale_quantity = $value['quantity'] + $sale_quantity;
                            } else {
                                $sale_quantity = $sale_quantity;
                            }

                            if ($type == 3) {
                                $sale_quantity = $request->sale_quantity;
                                $sale_price = $sale_price;
                            }

                            if ($type != 3) {
                                if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
                                    $sale_price = $product_details->tier_price_three;
                                } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
                                    $sale_price = $product_details->tier_price_two;
                                } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
                                    $sale_price = $product_details->tier_price_one;
                                } elseif ($product_details->offer_price_2 > 0) {
                                    if ($type == 2) {
                                        $sale_price = $sale_price;
                                    } else {
                                        if (strtotime($product_details->offer_start_date_2) <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date_2) >= strtotime(date('Y-m-d'))) {
                                            $offer_price = $product_details->offer_price_2;
                                        } else {
                                            $offer_price = $product_details->price_2;
                                        }
                                        $sale_price = $offer_price;
                                    }
                                } else {
                                    $sale_price = $product_details->price_2;
                                }
                            }



                            $update_cart_product_list_ar = array(
                                "product_id" => $product_details->product_id,
                                "warehouse_id" => $product_details->warehouse_id,
                                "brand_id" => $product_details->brand_id,
                                "product_size_id" => $product_details->product_size_id,
                                "product_color_id" => $product_details->product_color_id,
                                "name" => $product_details->name,
                                "sku" => $product_details->sku,
                                "product_type" => $product_details->product_type,
                                "cost_price" => $product_details->cost_price,
                                "last_cost_price" => $product_details->last_cost_price ?? 0,
                                "price" => $product_details->price_2,
                                "offer_price" => $sale_price,
                                "sale_price" => $sale_price,
                                "unit_discount" => $product_details->price_2 - $sale_price,
                                "customer_price" => $value['customer_price'] ?? ($product_details->customer_price ?? $sale_price),
                                "customer_total_amount" => ($value['customer_price'] ?? ($product_details->customer_price ?? $sale_price)) * $sale_quantity,
                                "available_quantity" => $product_details->quantity,
                                "quantity" => $sale_quantity,
                                "sale_quantity" => $value['sale_quantity'],
                                "tax_rate" => $product_details->tax_rate,
                                "offer_start_date" => $product_details->offer_start_date_2,
                                "offer_end_date" => $product_details->offer_end_date_2,
                                "customer_id" => $customer_id,
                            );

                            $product_has = 1;
                        } else {
                            $update_cart_product_list_ar = array(
                                "product_id" => $value['product_id'],
                                "warehouse_id" => $value['warehouse_id'],
                                "brand_id" => $value['brand_id'],
                                "product_size_id" => $value['product_size_id'],
                                "product_color_id" => $value['product_color_id'],
                                "name" => $value['name'],
                                "sku" => $value['sku'],
                                "product_type" => $value['product_type'],
                                "cost_price" => $value['cost_price'],
                                "last_cost_price" => $value['last_cost_price'],
                                "price" => $value['price'],
                                "offer_price" => $value['offer_price'],
                                "sale_price" => $value['sale_price'],
                                "unit_discount" => $value['unit_discount'],
                                "customer_price" => $value['customer_price'],
                                "customer_total_amount" => $value['customer_total_amount'],
                                "available_quantity" => $value['available_quantity'],
                                "quantity" => $value['quantity'],
                                "sale_quantity" => $value['sale_quantity'],
                                "tax_rate" => $value['tax_rate'],
                                "offer_start_date" => $value['offer_start_date'],
                                "offer_end_date" => $value['offer_end_date'],
                                "customer_id" => $customer_id,
                            );
                        }
                        $update_cart_product_list[] = $update_cart_product_list_ar;
                    }

                    $request->session()->forget('update_cart_product_list');
                    $request->session()->put('update_cart_product_list', $update_cart_product_list);

                    if ($product_has == 0) {
                        if ($type != 3) {
                            if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
                                $sale_price = $product_details->tier_price_three;
                            } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
                                $sale_price = $product_details->tier_price_two;
                            } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
                                $sale_price = $product_details->tier_price_one;
                            } elseif ($product_details->offer_price_2 > 0) {
                                if ($type == 2) {
                                    $sale_price = $sale_price;
                                } else {
                                    if (strtotime($product_details->offer_start_date_2) <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date_2) >= strtotime(date('Y-m-d'))) {
                                        $offer_price = $product_details->offer_price_2;
                                    } else {
                                        $offer_price = $product_details->price_2;
                                    }
                                    $sale_price = $offer_price;
                                }
                            } else {
                                $sale_price = $product_details->price_2;
                            }
                        }

                        $update_cart_product_list = array(
                            "product_id" => $product_details->product_id,
                            "warehouse_id" => $product_details->warehouse_id,
                            "brand_id" => $product_details->brand_id,
                            "product_size_id" => $product_details->product_size_id,
                            "product_color_id" => $product_details->product_color_id,
                            "name" => $product_details->name,
                            "sku" => $product_details->sku,
                            "product_type" => $product_details->product_type,
                            "cost_price" => $product_details->cost_price,
                            "last_cost_price" => $product_details->last_cost_price ?? 0,
                            "price" => $product_details->price_2,
                            "offer_price" => $product_details->offer_price_2,
                            "sale_price" => $sale_price,
                            "unit_discount" => $product_details->price - $sale_price,
                            "available_quantity" => $product_details->quantity,
                            "quantity" => $sale_quantity,
                            "sale_quantity" => $sale_quantity,
                            "customer_price" => $product_details->customer_price ?? $sale_price,
                            "customer_total_amount" => ($product_details->customer_price ?? $sale_price) * $sale_quantity,
                            "tax_rate" => $product_details->tax_rate,
                            "offer_start_date" => $product_details->offer_start_date_2,
                            "offer_end_date" => $product_details->offer_end_date_2,
                            "customer_id" => $customer_id,
                        );
                        $request->session()->push('update_cart_product_list', $update_cart_product_list);
                    }
                }
            } else {
                if (!$cart_list) {
                    if (strtotime($product_details->offer_start_date) <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date) >= strtotime(date('Y-m-d'))) {
                        $offer_price = $product_details->offer_price;
                        $sale_price = $product_details->offer_price;
                    } else {
                        $offer_price = 0;
                        $sale_price = $product_details->price;
                    }

                    $sale_price = $sale_price ? $sale_price : $product_details->price - $offer_price;

                    $update_cart_product_list[] = array(
                        "product_id" => $product_details->product_id,
                        "warehouse_id" => $product_details->warehouse_id,
                        "brand_id" => $product_details->brand_id,
                        "product_size_id" => $product_details->product_size_id,
                        "product_color_id" => $product_details->product_color_id,
                        "name" => $product_details->name,
                        "sku" => $product_details->sku,
                        "product_type" => $product_details->product_type,
                        "cost_price" => $product_details->cost_price,
                        "price" => $product_details->price,
                        "offer_price" => $offer_price,
                        "sale_price" => $sale_price,
                        "last_cost_price" => $product_details->last_cost_price ?? 0,
                        "unit_discount" => $product_details->price - $offer_price,
                        "customer_price" => $product_details->customer_price ?? $sale_price,
                        "customer_total_amount" => ($product_details->customer_price ?? $sale_price) * $sale_quantity,
                        "available_quantity" => $product_details->quantity,
                        "quantity" => $sale_quantity,
                        "sale_quantity" => $sale_quantity,
                        "tax_rate" => $product_details->tax_rate,
                        "offer_start_date" => $product_details->offer_start_date,
                        "offer_end_date" => $product_details->offer_end_date,
                        "customer_id" => $customer_id,
                    );
                    $request->session()->put('update_cart_product_list', $update_cart_product_list);
                } else {
                    $cart_product_list_pp = Session::get('update_cart_product_list');
                    $product_has = 0;
                    foreach ($cart_list as $key => $value) {
                        if ($value['product_id'] == $product_id && $value['warehouse_id'] == $warehouse_id) {
                            if ($type == 1) {
                                $sale_quantity = $value['quantity'] + $sale_quantity;
                            } else {
                                $sale_quantity = $sale_quantity;
                            }

                            if ($type == 3) {
                                $sale_quantity = $request->sale_quantity;
                                $sale_price = $sale_price;
                            }

                            if ($type != 3) {
                                if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
                                    $sale_price = $product_details->tier_price_three;
                                } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
                                    $sale_price = $product_details->tier_price_two;
                                } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
                                    $sale_price = $product_details->tier_price_one;
                                } elseif ($product_details->offer_price > 0) {
                                    if ($type == 2) {
                                        $sale_price = $sale_price;
                                    } else {
                                        if (strtotime($product_details->offer_start_date) <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date) >= strtotime(date('Y-m-d'))) {
                                            $offer_price = $product_details->offer_price;
                                        } else {
                                            $offer_price = $product_details->price;
                                        }
                                        $sale_price = $offer_price;
                                    }
                                } else {
                                    $sale_price = $product_details->price;
                                }
                            }

                            $update_cart_product_list_ar = array(
                                "product_id" => $product_details->product_id,
                                "warehouse_id" => $product_details->warehouse_id,
                                "brand_id" => $product_details->brand_id,
                                "product_size_id" => $product_details->product_size_id,
                                "product_color_id" => $product_details->product_color_id,
                                "name" => $product_details->name,
                                "sku" => $product_details->sku,
                                "product_type" => $product_details->product_type,
                                "cost_price" => $product_details->cost_price,
                                "last_cost_price" => $product_details->last_cost_price ?? 0,
                                "price" => $product_details->price,
                                "offer_price" => $sale_price,
                                "sale_price" => $sale_price,
                                "unit_discount" => $product_details->price - $sale_price,
                                "customer_price" => $value['customer_price'] ?? ($product_details->customer_price ?? $sale_price),
                                "customer_total_amount" => ($value['customer_price'] ?? ($product_details->customer_price ?? $sale_price)) * $sale_quantity,
                                "available_quantity" => $product_details->quantity,
                                "quantity" => $sale_quantity,
                                "sale_quantity" => $value['sale_quantity'],
                                "tax_rate" => $product_details->tax_rate,
                                "offer_start_date" => $product_details->offer_start_date,
                                "offer_end_date" => $product_details->offer_end_date,
                                "customer_id" => $customer_id,
                            );

                            $product_has = 1;
                        } else {
                            $update_cart_product_list_ar = array(
                                "product_id" => $value['product_id'],
                                "warehouse_id" => $value['warehouse_id'],
                                "brand_id" => $value['brand_id'],
                                "product_size_id" => $value['product_size_id'],
                                "product_color_id" => $value['product_color_id'],
                                "name" => $value['name'],
                                "sku" => $value['sku'],
                                "product_type" => $value['product_type'],
                                "cost_price" => $value['cost_price'],
                                "last_cost_price" => $value['last_cost_price'],
                                "price" => $value['price'],
                                "offer_price" => $value['offer_price'],
                                "sale_price" => $value['sale_price'],
                                "unit_discount" => $value['unit_discount'],
                                "customer_price" => $value['customer_price'],
                                "customer_total_amount" => $value['customer_total_amount'],
                                "available_quantity" => $value['available_quantity'],
                                "quantity" => $value['quantity'],
                                "sale_quantity" => $value['sale_quantity'],
                                "tax_rate" => $value['tax_rate'],
                                "offer_start_date" => $value['offer_start_date'],
                                "offer_end_date" => $value['offer_end_date'],
                                "customer_id" => $customer_id,
                            );
                        }
                        $update_cart_product_list[] = $update_cart_product_list_ar;
                    }

                    $request->session()->forget('update_cart_product_list');
                    $request->session()->put('update_cart_product_list', $update_cart_product_list);

                    if ($product_has == 0) {
                        if ($type != 3) {
                            if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
                                $sale_price = $product_details->tier_price_three;
                            } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
                                $sale_price = $product_details->tier_price_two;
                            } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
                                $sale_price = $product_details->tier_price_one;
                            } elseif ($product_details->offer_price > 0) {
                                if ($type == 2) {
                                    $sale_price = $sale_price;
                                } else {
                                    if (strtotime($product_details->offer_start_date) <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date) >= strtotime(date('Y-m-d'))) {
                                        $offer_price = $product_details->offer_price;
                                    } else {
                                        $offer_price = $product_details->price;
                                    }
                                    $sale_price = $offer_price;
                                }
                            } else {
                                $sale_price = $product_details->price;
                            }
                        }

                        if ($isReseller) {
                            $wholesalePrice = Product::find($product_details->product_id)->wholesale_price;
                            $sale_price = $wholesalePrice;
                        }

                        $update_cart_product_list = array(
                            "product_id" => $product_details->product_id,
                            "warehouse_id" => $product_details->warehouse_id,
                            "brand_id" => $product_details->brand_id,
                            "product_size_id" => $product_details->product_size_id,
                            "product_color_id" => $product_details->product_color_id,
                            "name" => $product_details->name,
                            "sku" => $product_details->sku,
                            "product_type" => $product_details->product_type,
                            "customer_price" => $product_details->customer_price ?? $sale_price,
                            "customer_total_amount" => ($product_details->customer_price ?? $sale_price) * $sale_quantity,
                            "cost_price" => $product_details->cost_price,
                            "last_cost_price" => $product_details->last_cost_price ?? 0,
                            "price" => $product_details->price,
                            "offer_price" => $product_details->offer_price,
                            "sale_price" => $sale_price,
                            "unit_discount" => $product_details->price - $sale_price,
                            "available_quantity" => $product_details->quantity,
                            "quantity" => $sale_quantity,
                            "sale_quantity" => $sale_quantity,
                            "tax_rate" => $product_details->tax_rate,
                            "offer_start_date" => $product_details->offer_start_date,
                            "offer_end_date" => $product_details->offer_end_date,
                            "customer_id" => $customer_id,
                        );
                        $request->session()->push('update_cart_product_list', $update_cart_product_list);
                    }
                }
            }

            return response()->json($product_details);
        } else {
            $msg = ['msg' => "Quantity not found!", 'data' => 0];
            return response()->json($msg);
        }
    }

    protected function productsKey(int $userId, $orderId = null): string
    {
        return "invoice:{$userId}" . ($orderId ? ":{$orderId}" : "");
    }

    protected function productField($productId): string
    {
        return "product_" . $productId;
    }
}
