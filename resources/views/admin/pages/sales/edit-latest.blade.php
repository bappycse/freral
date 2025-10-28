@php use App\Models\Product; @endphp
@extends('admin.layouts.master')
@section('title')
    Edit Sale
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active"> <a href="">Sales</a></li>
                <li>Edit Sale</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    @include('admin.alert_message')
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Edit Sale</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>
                    <form action="{{ route('admin.sales.update', $productOrder->id) }}" method="POST"
                          onSubmit="return checkValue()">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="order_date">Date</label>
                                        <input type="date" name="order_date" readonly
                                               value="{{ $productOrder->order_date }}" class="form-control input-tip"
                                               id="order_date" data-bv-field="order_date"> @error('order_date')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="reference_no">Reference No</label>
                                        <input type="text" name="reference_no" readonly
                                               value="{{ $productOrder->reference_no }}" class="form-control input-tip"
                                               id="reference_no"> @error('reference_no')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="biller_id">Biller </label>
                                        <input name="biller_id" readonly type="hidden" class="form-control"
                                               value="{{ Auth::user()->id }}">
                                        <input type="text" class="form-control" value="{{ Auth::user()->name }}"
                                               readonly>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-12">
                                    <div class="panel panel-warning">
                                        <div class="panel-heading">Note: Warehouse & Customer not changeble</div>
                                        <div class="panel-body" style="padding: 5px;">


                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="">Customer </label>
                                                    <div class="input-group">
                                                        <input name="customer_id" id="customer_id" type="hidden"
                                                               class="form-control" value="{{ $productOrder->customer_id }}">
                                                        <input type="text" name="customer_name" class="form-control"
                                                               value="{{ $productOrder->customer ? $productOrder->customer->name : $productOrder->name }}"
                                                               readonly>
                                                        {{-- <div class="input-group-addon no-print" style="padding: 2px 8px;">
                                                            <a href="" id="add-customer" class="external"
                                                                data-toggle="modal" data-target="#modalCustomerEditForm"
                                                                tabindex="-1">
                                                                <i class="fa fa-pencil" id="addIcon"
                                                                    style="font-size: 1.2em;">
                                                                </i>
                                                            </a>
                                                        </div> --}}
                                                        <div class="input-group-addon no-print"
                                                             style="padding: 2px 7px; border-left: 0;">
                                                            <a href="#"
                                                               onClick="customerView({{ $productOrder->customer_id }})"
                                                               class="external" data-toggle="modal"
                                                               data-target="#customerModalView" tabindex="-1"> <i
                                                                    class="fa fa-eye" id="addIcon"
                                                                    style="font-size: 1.2em;"></i> </a>
                                                        </div>
                                                    </div>
                                                    @error('customer_id')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror

                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="warehouse_id">Warehouse </label>
                                                    <input name="warehouse_id" id="warehouse_id" type="hidden"
                                                           class="form-control" value="{{ $productOrder->warehouse_id }}">
                                                    <input type="text" class="form-control"
                                                           value="{{ ucfirst($productOrder->warehouse->name) }}" readonly>

                                                </div>
                                            </div>

                                            <div class="col-md-4 form-group" id="show_web_option">

                                                <label for="warehouse_id">shop </label>
                                                <select disabled name="web_id" id="web_id" required="required"
                                                        class="form-control pos-input-tip">
                                                    <option value="">Select Warehouse</option>
                                                    <option {{ $productOrder->web_id == 1 ? 'selected' : '' }}
                                                            value="1">Savers Hall</option>
                                                    <option {{ $productOrder->web_id == 2 ? 'selected' : '' }}
                                                            value="2">Eurasia Supplies</option>
                                                </select>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12" id="sticker" style="width: 1197px; z-index: 2; top: 0px;">
                                    <div class="well well-sm">
                                        <div class="form-group" style="margin-bottom:0;">
                                            <div class="input-group wide-tip">
                                                <div class="input-group-addon"
                                                     style="padding-left: 10px; padding-right: 10px;"> <i
                                                        class="fa fa-barcode addIcon fa-2x"></i> </div>
                                                <input type="text" name="add_item" value=""
                                                       onclick="set_null();" id="add_item"
                                                       class="form-control ui-autocomplete-input input-lg"
                                                       placeholder="Please add products to order list" autocomplete="on">
                                                <div class="input-group-addon"
                                                     style="padding-left: 10px; padding-right: 10px;">
                                                    <a href="#" id="addManually" class="tip" title=""
                                                       data-original-title="Add Product Manually" tabindex="-1">
                                                        <i class="fa fa-plus-circle addIcon fa-2x" id="addIcon"> </i>
                                                    </a>
                                                </div>
                                                <div class="input-group-addon"
                                                     style="padding-left: 10px; padding-right: 10px;">
                                                    <a href="#" id="sellGiftCard" class="tip" title=""
                                                       data-original-title="Sell Gift Card" tabindex="-1">
                                                        <i class="fa fa-credit-card addIcon fa-2x" id="addIcon"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="control-group table-group">
                                        <label class="table-label">Order Items </label>
                                        <div class="controls table-controls">
                                            <table id="slTable"
                                                   class="table items table-striped table-bordered table-condensed table-hover">
                                                <thead>
                                                <tr>
                                                    <th style="width: 50%">Product (Code - Name)</th>
                                                    <th style="width: 100px">L.&nbsp;P.Price</th>
                                                    <th style="width: 100px">Unit&nbsp;Price</th>
                                                    <th>Sale Price</th>
                                                    @if ($productOrder->reseller_id != null)
                                                        <th>Customer Price</th>
                                                    @endif
                                                    <th>Quantity</th>
                                                    <th>Subtotal (<span class="currency">BDT</span>) </th>
                                                    <th style="width: 20px">Action</th>
                                                </tr>
                                                </thead>

                                                <tbody class="ui-sortable">
                                                @php

                                                    $pr = 0;
                                                    $qty = 0;
                                                    $disc = 0;
                                                    $s_total = 0;
                                                    $total_tax = 0;

                                                @endphp
                                                @if (Session::has('update_cart_product_list'))
                                                    @php
                                                        $cart_quantity = 1;
                                                        $totalItem = 0;
                                                    @endphp

                                                    @foreach (Session::get('update_cart_product_list') as $key => $value)
                                                        @php
                                                            $totalItem += 1;
                                                            $product_id = $value['product_id'];
                                                            $warehouse_id = $value['warehouse_id'];
                                                            $product_name = $value['name'];
                                                            $product_sku = $value['sku'];

                                                            $product_price = $value['price'];
                                                            $product_customer_price =
                                                                round($value['customer_price'] != 0
                                                                    ? $value['customer_price']
                                                                    : $value['sale_price']);
                                                            $customer_totla_price =
                                                                round($value['customer_total_amount'] ?? 0);
                                                            $last_cost_price = $value['last_cost_price'] ?? 0;
                                                            $sale_price = round($value['sale_price']);



                                                            $cost_price = $value['cost_price'];
                                                            $product_tax_rate = $value['tax_rate'];
                                                            $quantity = $value['quantity'];
                                                            $available_quantity = $value['available_quantity'];
                                                            $sale_quantity = $value['sale_quantity'];

                                                            // $discount = $value['unit_discount'] * $sale_quantity;
                                                            // $tax_value = ceil(($value['price'] / 100) * $value['tax_rate'] * $value['sale_quantity']);
                                                            $sub_total = round($sale_price * $quantity);

                                                            if ($productOrder->reseller_id != null) {
                                                                $wholesalePrice = Product::find($value['product_id'])->wholesale_price;
                                                                $sale_price = round($wholesalePrice);
                                                                $sub_total = round($sale_price * $quantity);
                                                            }

                                                            $s_total += round($sub_total);

                                                            $pr += $value['sale_price'];
                                                            $qty += $value['quantity'];
                                                            // $disc += $discount;
                                                            // $total_tax += $tax_value;
                                                        @endphp
                                                        {{-- <p>cost_price:{{ $cost_price }}</p> --}}
                                                        @if ($quantity > 0)
                                                            <tr>
                                                                <th onClick="productDetails({{ $product_id }})"
                                                                    data-toggle="modal" data-target="#modalDetails">
                                                                    {{ $product_sku }} - {{ $product_name }}
                                                                    <input type="hidden"
                                                                           id="checkDuplicate_{{ $product_id }}"
                                                                           value="{{ $product_id }}"
                                                                           name="product_id[]">
                                                                </th>

                                                                <th class="text-center">
                                                                    {{ $last_cost_price }}
                                                                </th>
                                                                <th class="text-center">
                                                                    {{ $product_price }}
                                                                    <input type="hidden" name="unit_price[]"
                                                                           value="{{ $product_price }}">
                                                                </th>

                                                                <th>
                                                                    <input type="number"
                                                                           id="net_price_{{ $product_id }}"
                                                                           name="net_price[]"
                                                                           value="{{ $sale_price }}"
                                                                           onKeyup="salePriceCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                           onchange="salePriceCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                           onblur="checkPrice({{ $product_id }},{{ $cost_price }}, {{ $sale_price }}, this.value,{{ $warehouse_id }})"
                                                                           class="form-control" style="width: 80px;">
                                                                </th>
                                                                @if ($productOrder->reseller_id != null)
                                                                    <th class="text-center">
                                                                        <input type="number"
                                                                               name="customer_price[{{ $key }}]"
                                                                               id="customer_price_{{ $product_id }}"
                                                                               value="{{ $product_customer_price }}"
                                                                               class="form-control" style="width:80px;"
                                                                               onchange="updateCustomerPrice({{ $product_id }}, {{ $warehouse_id }}, this.value, {{ $key }})">
                                                                    </th>
                                                                @endif
                                                                @php
                                                                    $maxValue =
                                                                        $sale_quantity + $available_quantity;
                                                                @endphp
                                                                <th>
                                                                    <input type="number" name="sale_quantity[]"
                                                                           value="{{ $quantity }}" min="0"
                                                                           max="{{ $maxValue }}"
                                                                           onKeyup="maxMumQuentityCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                           onChange="maxMumQuentityCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                           id="quantity_{{ $product_id }}"
                                                                           class="form-control">
                                                                    @if ($productOrder->reseller_id == null || $productOrder->reseller_id == 0)
                                                                        <input type="hidden" name="customer_price[]"
                                                                               value="0">
                                                                    @endif
                                                                </th>
                                                                <th class="text-right"
                                                                    id="subTotal_{{ $product_id }}">
                                                                    {{ $sub_total }}
                                                                    <input type="hidden" name="sub_total"
                                                                           value="{{ $sub_total }}">
                                                                    <input type="hidden"
                                                                           name="customer_total_amount[]"
                                                                           value="{{ $customer_totla_price }}">
                                                                </th>
                                                                <th style="text-align: center;">
                                                                    <i class="fa fa-trash-o"
                                                                       style="opacity:0.5; filter:alpha(opacity=50);"
                                                                       onclick="removeRow({{ $product_id}})"></i>
                                                                </th>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                @else
                                                    @php

                                                        $pr = 0;
                                                        $offer_pr = 0;
                                                        $qty = 0;
                                                        $disc = 0;
                                                        $s_total = 0;
                                                        $total_tax = 0;
                                                        $cart_quantity = 0;
                                                    @endphp
                                                @endif

                                                </tbody>

                                                <tfoot>
                                                <tr id="tfoot" class="tfoot active">
                                                    <th class="text-right">Total</th>
                                                    <th class="text-center"></th>
                                                    <th class="text-right"></th>
                                                    <th class="text-right"></th>
                                                    @if ($productOrder->reseller_id != null)
                                                        <th class="text-right"></th>
                                                    @endif
                                                    <th class="">&nbsp;&nbsp;&nbsp;
                                                        <strong id="total_sales_qty">{{ $qty }}</strong>
                                                        <input type="hidden" name="quantity1" id="sales_total_qty"
                                                               value="{{ $qty }}">
                                                    </th>
                                                    <th class="text-right">
                                                        <strong id="total_sales_price"> {{ round($s_total) }}</strong>
                                                        <input type="hidden" name="sub_total_amount"
                                                               id="sub_total_amount" value="{{ $s_total }}">
                                                    </th>
                                                    <th class="text-center">
                                                        <i class="fa fa-trash-o"
                                                           style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                        <input type="hidden" id="cart_quantity"
                                                               value="{{ $cart_quantity }}" name="cart_quantity">
                                                    </th>
                                                </tr>

                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="taxes_id">Order Tax </label>
                                        <select name="taxes_id" id="taxes_id" class="form-control"
                                                onChange="calculateTaxShippingDiscount()">
                                            <option value="">No Tax</option>
                                            @foreach ($taxes as $tax)
                                                <option value="{{ $tax->id }}"
                                                    {{ $tax->id == $productOrder->tax_rate_id ? 'selected' : '' }}>
                                                    {{ $tax->rate }}</option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="taxes_value" id="tax_value"
                                               value="{{ $productOrder->taxes_value }}">

                                        @error('taxes_id')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="shipping_charge">Shipping</label>
                                        <input type="text" name="shipping_charge"
                                               value="{{ $productOrder->shipping_charge }}"
                                               class="form-control input-tip set_null" id="shipping_charge"
                                               onKeyUp="calculateTaxShippingDiscount()">

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="payment_term">Order Discount</label>
                                        <input type="text" name="order_discount" id="order_discount"
                                               value="{{ $productOrder->order_discount }}" min="0"
                                               class="form-control set_null" onKeyUp="calculateTaxShippingDiscount()">

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="paid">Paid Amount</label>
                                        <input type="text" name="paid" value="{{ $productOrder->paid }}"
                                               class="form-control" id="paid" onKeyup="paidAmount()" readonly>
                                    </div>
                                </div>
                                @php
                                    $dueAmount =
                                        $s_total +
                                        $productOrder->taxes_value +
                                        $productOrder->shipping_charge -
                                        $productOrder->order_discount -
                                        $productOrder->paid;
                                @endphp
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="due">Due Amount</label>
                                        <input type="text" name="due" id="due" value="{{ $dueAmount }}"
                                               class="form-control" readonly>

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="payment_status">Payment Status</label>
                                        <select name="payment_status" id="payment_status" class="form-control input-tip"
                                                required>
                                            @if ($productOrder->payment_status == 0)
                                                <option value="0">Due</option>
                                            @elseif($productOrder->payment_status == 1)
                                                <option value="1">Paid</option>
                                            @else
                                                <option value="2">Partial</option>
                                            @endif
                                        </select>

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="payment_term">Payment Term</label>
                                        <select name="payment_term" class="form-control input-tip select">
                                            <option value="Cash on Delivery"
                                                {{ $productOrder->payment_term == 'Cash on Delivery' ? 'selected' : '' }}>
                                                Cash on
                                                Delivery</option>
                                            <option value="Cash"
                                                {{ $productOrder->payment_term == 'Cash' ? 'selected' : '' }}>Cash
                                            </option>
                                            <option value="Online Payment"
                                                {{ $productOrder->payment_term == 'Online Payment' ? 'selected' : '' }}>
                                                Online
                                                Payment</option>
                                        </select>

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="order_status">Sale Status</label>

                                        <select name="order_status" id="order_status_{{ $productOrder->id }}"
                                                onchange="changeOrderStatus({{ $productOrder->id }})"
                                                class="form-control select">
                                            @if ($productOrder->order_status == 0)
                                                <option value="0">Cancel</option>
                                            @elseif($productOrder->order_status == 6)
                                                <option value="6">Partial-Delivered</option>
                                            @elseif($productOrder->order_status == 5)
                                                <option value="5">Delivered</option>
                                            @elseif($productOrder->order_status == 4)
                                                <option value="4" selected>Shipped</option>
                                                <option value="5">Delivered</option>
                                                <option value="6">Partial-Delivered</option>
                                            @elseif($productOrder->order_status == 3)
                                                <option value="2">Confirm</option>
                                                <option value="3" selected>Hold</option>
                                                <option value="4">Shipped</option>
                                                <option value="5">Delivered</option>
                                                <option value="6">Partial-Delivered</option>
                                                <option value="0">Cancel</option>
                                            @elseif($productOrder->order_status == 2)
                                                <option value="2" selected>Confirm</option>
                                                <option value="3">Hold</option>
                                                <option value="4">Shipped</option>
                                                <option value="5">Delivered</option>
                                                <option value="6">Partial-Delivered</option>
                                            @elseif($productOrder->order_status == 1)
                                                <option value="1" selected>Pending</option>
                                                <option value="2">Confirm</option>
                                                <option value="3">Hold</option>
                                                <option value="4">Shipped </option>
                                                <option value="5">Delivered</option>
                                                <option value="6">Partial-Delivered</option>
                                                <option value="0">Cancel</option>
                                            @endif
                                        </select>
                                        <span id="reason_for_cancel"></span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="attachment">Attach Document</label>
                                        <span class="file-input file-input-new">
                                            <input type="file" data-browse-label="Browse ..." name="attachment"
                                                   data-show-upload="false" data-show-preview="false"
                                                   class="form-control file">
                                        </span>
                                    </div>
                                </div>

                                <div class="clearfix"></div>

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="reseller_package_price">Select Packet</label>
                                        <select name="reseller_package_type" class="form-control input-tip" id="reseller_package_type_select">
                                            <option value="">==== Select One ====</option>
                                            @foreach ($packetSizes as $item)
                                                <option value="{{ $item->id }}" data-price="{{ $item->price }}"
                                                    {{ old('reseller_package_type', $productOrder->reseller_package_type) == $item->id ? 'selected' : '' }}>
                                                    {{ $item->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                    </div>
                                </div>

                                <div class="col-sm-4" id="packet_price_wrapper" style="display: none ;">
                                    <div class="form-group">
                                        <label for="reseller_package_price">Packet Price</label>
                                        <input type="text" id="reseller_package_price" name="reseller_package_price" class="form-control" placeholder="Selected Packet Price" value="{{old('reseller_package_price',$productOrder->reseller_package_price)}}" />
                                    </div>
                                </div>

                                <script>
                                    document.addEventListener('DOMContentLoaded', function () {
                                        const select = document.getElementById('reseller_package_type_select');
                                        const input = document.getElementById('reseller_package_price');
                                        const wrapper = document.getElementById('packet_price_wrapper');

                                        select.addEventListener('change', function () {
                                            const selectedOption = select.options[select.selectedIndex];
                                            const price = selectedOption.getAttribute('data-price');

                                            if (select.value) {
                                                input.value = price || '';
                                                wrapper.style.display = 'block';
                                            } else {
                                                input.value = '';
                                                wrapper.style.display = 'none';
                                            }
                                        });
                                    });
                                </script>

                                <input type="hidden" name="total_items" value="" id="total_items"
                                       required="required" data-bv-field="total_items">

                                <div class="row" id="bt">
                                    <div class="col-md-12">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="sale_note">Sale Note</label>
                                                <div>
                                                    <textarea name="sale_note" cols="40" rows="10" class="form-control" id="sale_note" dir="ltr">
                                                        {{ $productOrder->sale_note }}
                                                    </textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="staff_note">Staff Note</label>
                                                <div>
                                                    <textarea name="staff_note" cols="40" rows="10" class="form-control" id="staff_note" dir="ltr">{{ $productOrder->staff_note }}</textarea>
                                                </div>

                                            </div>
                                        </div>


                                    </div>

                                </div>
                                <div class="col-md-12">
                                    <div class="fprom-group">
                                        <input type="submit" name="add_sale" value="Update" id=""
                                               class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;">
                                        <a href="{{ route('admin.update_sale_session_destroy') }}"
                                           class="btn btn-danger">Reset</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </form>
                </div>
                <div id="bottom-total" class="well well-sm"
                     style="margin-bottom: 0px; position: fixed; bottom: 0px; width: 1197px; z-index: 2;">
                    <table class="table table-bordered table-condensed totals" style="margin-bottom:0;">
                        <tbody>
                        <tr class="warning">
                            <td>Items
                                <span class="totals_val pull-right"
                                      id="titems">{{ $totalItem ? $totalItem : 0 }}</span>
                                <input type="hidden" id="titem" value="{{ $totalItem ? $totalItem : 0 }}">

                            </td>
                            <td>Total
                                <span class="totals_val pull-right" id="total">{{ round($s_total) }}</span>
                            </td>
                            <td>Order Discount
                                <span class="totals_val pull-right"
                                      id="tds">{{ $productOrder->order_discount }}</span>
                            </td>
                            <td>Order Tax
                                <span class="totals_val pull-right"
                                      id="ttax2">{{ $productOrder->taxes_value }}</span>
                            </td>
                            <td>Shipping
                                <span class="totals_val pull-right"
                                      id="tship">{{ $productOrder->shipping_charge }}</span>
                            </td>
                            <td>Grand Total
                                <span class="totals_val pull-right"
                                      id="gtotal">{{ $productOrder->grand_total }}</span>
                            </td>
                        </tr>
                        </tbody>

                    </table>
                </div>
            </div>
            {{-- Start Edit Modal --}}
            <div class="modal fade" id="modalCustomerEditForm">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title w-100 font-weight-bold">Update Customer Information</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body mx-6">
                            <p>Please update the information below. The field labels marked with * are required input
                                fields.</p>
                        </div>
                        <form action="{{ route('admin.customers.update', $productOrder->customer_id) }}" method="POST"
                              enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="modal-body mx-3 col-md-6">

                                <div class="md-form mb-4">
                                    <label for="company">Company</label>
                                    <input type="text" id="company" value="{{ $productOrder->company }}"
                                           name="company" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label for="name">Name</label>
                                    <input type="text" name="name" id="name"
                                           value="{{ $productOrder->name }}" class="form-control validate" required>
                                </div>
                                <div class="md-form mb-4">
                                    <label for="email">Email Address</label>
                                    <input type="email" name="email" id="email"
                                           value="{{ $productOrder->email }}" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label for="phone">Phone</label>
                                    <input type="text" name="phone" id="phone"
                                           value="{{ $productOrder->phone }}" class="form-control validate" required>
                                </div>

                            </div>

                            <div class="modal-body mx-3 col-md-6">
                                <div class="md-form mb-4">
                                    <label for="address">Address</label>
                                    <input type="text" name="address" id="address"
                                           value="{{ $productOrder->address }}" Class="form-control validate" required>
                                </div>
                                <div class="md-form mb-4">
                                    <label for="district_id">District</label>
                                    <select name="district_id" id="district_id" class="form-control tip"
                                            onChange="getCustomerArea()">
                                        @foreach ($districts as $item)
                                            @if ($item->id == $productOrder->district_id)
                                                <option selected value="{{ $item->id }}">{{ $item->district_name }}
                                                </option>
                                            @else
                                                <option value="{{ $item->id }}">{{ $item->district_name }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label for="area_id">Area</label>
                                    <span id="ar">
                                        <select class="form-control">
                                            @foreach ($orderDistrictAreas as $areas)
                                                @if ($areas->id == $productOrder->area_id)
                                                    <option selected value="{{ $areas->id }}">{{ $areas->name }}
                                                    </option>
                                                @else
                                                    <option value="{{ $areas->id }}">{{ $areas->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </span>
                                    <span id="area"></span>
                                </div>

                            </div>
                            <div class="modal-footer">
                                <div class="modal-footer d-flex justify-content-center">
                                    <button class="btn btn-primary">Update Customer</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            {{-- End Insert Modal --}}

            {{-- Start Show Modal --}}
            <div class="modal fade" id="customerModalView" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
                 aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <span id="customer_details_content"></span>
                        <script type="text/javascript">
                            $(document).ready(function() {
                                $('.tip').tooltip();
                            });
                        </script>
                    </div>
                </div>
            </div>
            {{-- End Show Modal --}}
        </div>
        @php
            echo $productOrder->reseller_id;
        @endphp
    </div>
    @include('admin.pages.product.product_details_modal')

@endsection
@push('scripts')
    <script>

        const removeProductUrl = "{{ route('admin.update_sales_cart_product_delete') }}";
        const updateSearchProductUrl = "{{ route('admin.update_search_product_details') }}";
        const searchProductUrl = "{{ route('admin.product.search_product') }}";

        function renderProductRow(product, reseller_id = null) {
            const isResellerId = "{{ $productOrder->reseller_id ?? '' }}";
            const salePrice = isResellerId ? product.wholesale_price : product.sale_price;
            const subTotal = isResellerId ? product.wholesale_price  : product.sub_total;

            const customerPriceColumn =  isResellerId
                ? `<th class="text-center">
            <input type="number" class="form-control" name="customer_price[]"
            id="customer_price_${product.id}" value="${product.customer_price}">
          </th>` : "";

            return `
        <tr id="rowId_${product.id}">
            <th onClick="productDetails(${product.id})" data-toggle="modal" data-target="#modalDetails">
                ${product.sku} - ${product.name}
                <input type="hidden" name="checkDuplicate" id="checkDuplicate_${product.id}" value="${product.id}">
            </th>
            <td class="text-center">${product.last_cost_price}</td>
            <th class="text-center">${product.unit_price}</th>
            <th class="text-right">
                <input type="number" id="net_price_${product.id}" name="net_price" class="form-control"
                value="${salePrice}"
                onKeyup="salePriceCheck(${product.id},${product.warehouse_id})"
                onchange="salePriceCheck(${product.id},${product.warehouse_id})">
            </th>
            ${customerPriceColumn}
            <th class="text-right">
                <input type="number" name="sale_quantity" class="form-control"
                id="quantity_${product.id}" value="${product.quantity}" min="1"
                max="${product.max_quantity}"
                onKeyup="maxMumQuentityCheck(${product.id},${product.warehouse_id})"
                onchange="maxMumQuentityCheck(${product.id},${product.warehouse_id})">
            </th>
            <th class="text-right" id="subTotal_${product.id}">${subTotal}</th>
            <th style="width: 30px; text-align: center;">
                <i class="fa fa-trash-o text-danger" style="cursor:pointer;" onclick="removeRow(${product.id})"></i>
            </th>
        </tr>`;
        }

        function addProductRow(product, reseller_id = null) {
            $('.ui-sortable').prepend(renderProductRow(product, reseller_id));
        }

        function clearCartTable() {
            $('.ui-sortable').empty();
        }

        function removeRow(id) {
            if (!confirm("Are you sure you want to remove this product?")) return;

            $.ajax({
                type: "GET",
                url: removeProductUrl,
                data: { product_id: id },
                success: function(response) {
                    $(`#rowId_${id}`).remove();

                    if (!response || response.length === 0) {
                        clearCartTable();
                        alert("No products left in the cart.");
                        update_sales_get_total_amount_quantity();
                        calculateTaxShippingDiscount();
                        return;
                    }

                    rebuildCart(response);
                },
                error: function(xhr, status, error) {
                    console.error("Error removing product:", error);
                    alert("An error occurred while removing the product.");
                }
            });
        }

        function rebuildCart(cartItems) {
            clearCartTable();
            let total_qty = 0;
            let total_sales_price = 0;

            $.each(cartItems, function(_, item) {
                if (!item.quantity) return;

                const product = {
                    id: item.product_id,
                    sku: item.sku,
                    name: item.name,
                    last_cost_price: item.last_cost_price,
                    unit_price: item.price,
                    sale_price: item.sale_price,
                    quantity: item.quantity,
                    max_quantity: item.quantity + item.available_quantity,
                    warehouse_id: item.warehouse_id,
                    sub_total: item.sale_price * item.quantity,
                };

                addProductRow(product);
                total_qty += item.quantity;
                total_sales_price += item.sale_price * item.quantity;
            });

            $("#total_sales_qty").html(total_qty);
            $("#total_sales_price").html(total_sales_price);
            update_sales_get_total_amount_quantity();
            calculateTaxShippingDiscount();
        }

        $("#add_item").autocomplete({
            minLength: 2,
            autoFocus: true,
            source: function(request, response) {
                $.ajax({
                    type: "GET",
                    url: searchProductUrl, // your search route
                    data: { term: request.term },
                    dataType: "json",
                    success: response
                });
            },
            select: function(event, ui) {
                const product_id = ui.item.data;

                // Clear the search bar immediately after selection
                $("#add_item").val('');

                // Prevent duplicates
                if ($(`#quantity_${product_id}`).length) {
                    alert("This product is already in the cart");
                    $(this).val('');
                    return;
                }

                // Fetch product details and add to cart
                const warehouse_id = $('#warehouse_id').val();
                const web_id = parseInt($('#web_id').val());
                const customer_id = $('#customer_id').val();
                const isReseller =  "{{ $productOrder->reseller_id }}";

                alert(web_id);

                $.ajax({
                    type: "GET",
                    url: updateSearchProductUrl, // product details route
                    data: { id: product_id, warehouse_id, web_id, sale_quantity: 1, customer_id, type: 1, isReseller: isReseller },
                    dataType: "json",
                    success: function(response) {
                        if (response.quantity <= 0){
                            alert("Product out of stock");
                            return;
                        }

                        const sale_price = response[`offer_price${web_id === 1 ? '' : '_2'}`];
                        const unit_price = response[`price${web_id === 1 ? '' : '_2'}`];

                        const product = {
                            id: response.product_id,
                            sku: response.sku,
                            name: response.name,
                            last_cost_price: response.last_cost_price,
                            unit_price: unit_price,
                            sale_price: sale_price,
                            quantity: 1,
                            max_quantity: response.quantity,
                            warehouse_id: response.warehouse_id,
                            sub_total: sale_price,
                            wholesale_price: response.wholesale_price
                        };

                        console.log(product);

                        addProductRow(product);
                        update_sales_get_total_amount_quantity();
                        calculateTaxShippingDiscount();
                    }
                });


                return false;
            },
            focus: function(event, ui) {
                event.preventDefault();
            }
        });

        $("#add_item").keypress(function(event) {
            if (event.which === 13) {
                event.preventDefault();
                $(this).val('');
            }
        });

        function maxMumQuentityCheck(id, warehouse_id) {
            const max = parseInt($("#quantity_" + id).attr('max'));
            const min = parseInt($("#quantity_" + id).attr('min'));
            let val = parseInt($("#quantity_" + id).val());

            if (val > max) { val = max; alert('Maximum value is ' + max); }
            else if (val < min) { val = min; }

            $("#quantity_" + id).val(val);

            const sale_price = $("#net_price_" + id).val();

            setTimeout(() => {
                alert('etete');
                $.ajax({
                    type: "get",
                    url: updateSearchProductUrl,
                    data: { id, warehouse_id, sale_price, sale_quantity: val, type: 2 },
                    dataType: 'json',
                    success: function(result) {
                        let price = sale_price;
                        const tiers = [result.tier_quantity_one, result.tier_quantity_two, result.tier_quantity_three];
                        const tier_prices = [result.tier_price_one, result.tier_price_two, result.tier_price_three];

                        if (val >= tiers[2] && tiers[2] > 0) price = tier_prices[2];
                        else if (val >= tiers[1] && tiers[1] > 0) price = tier_prices[1];
                        else if (val >= tiers[0] && tiers[0] > 0) price = tier_prices[0];

                        const total = price * val;
                        const tax_value = Math.ceil((total / 100) * result.tax_rate);
                        const sub_total = total + tax_value;

                        $("#net_price_" + id).val(price);
                        $("#subTotal_" + id).html(sub_total);

                        update_sales_get_total_amount_quantity();
                        calculateTaxShippingDiscount();
                    }
                });
            }, 1000);
        }

        function salePriceCheck(id, warehouse_id) {
            const quantity = $("#quantity_" + id).val();
            const sale_price = $("#net_price_" + id).val();

            setTimeout(() => {
                $.ajax({
                    type: "get",
                    url: updateSearchProductUrl,
                    data: { id, warehouse_id, sale_price, sale_quantity: quantity, type: 3 },
                    dataType: 'json',
                    success: function(result) {
                        const total = sale_price * quantity;
                        const tax_value = Math.ceil((total / 100) * result.tax_rate);
                        $("#subTotal_" + id).html(total + tax_value);
                        update_sales_get_total_amount_quantity();
                        calculateTaxShippingDiscount();
                    }
                });
            }, 2000);
        }

        function update_sales_get_total_amount_quantity() {
            $.ajax({
                type: "GET",
                url: "{{ route('admin.update_sales_get_total_amount_quantity') }}",
                success: function(result) {
                    $("#total_sales_qty").html(result.sale_quantity);
                    $("#sales_total_qty").val(result.sale_quantity);
                    $("#discounts_amount").val(result.total_discount);
                    $("#discounts").html(result.total_discount);
                    $("#total_sales_price").html(result.sale_amount);
                    $("#sub_total_amount").val(result.sale_amount);

                    const paid = parseFloat($("#paid").val()) || 0;
                    $("#due").val(result.sale_amount - paid);

                    $("#total").html(result.sale_amount);
                    $("#gtotal").html(result.sale_amount);
                    calculateTaxShippingDiscount();
                }
            });
        }

        function calculateTaxShippingDiscount() {
            const tax_rate = parseFloat($("#taxes_id option:selected").text()) || 0;
            const sale_amount = parseFloat($("#sub_total_amount").val()) || 0;
            const total_tax = Math.ceil((sale_amount * tax_rate) / 100);
            const shipping_charge = parseFloat($("#shipping_charge").val()) || 0;
            const order_discount = parseFloat($("#order_discount").val()) || 0;
            const grand_total = sale_amount + shipping_charge + total_tax - order_discount;
            const paid = parseFloat($("#paid").val()) || 0;
            const due = grand_total - paid;

            $("#ttax2").html(total_tax);
            $("#tax_value").val(total_tax);
            $("#tship").html(shipping_charge);
            $("#tds").html(order_discount);
            $("#gtotal").html(grand_total);
            $("#due").val(due);

            if (paid == 0) $("#payment_status").html('<option value="0">Due</option>');
            else if (paid >= grand_total) $("#payment_status").html('<option value="1">Paid</option>');
            else $("#payment_status").html('<option value="2">Partial</option>');
        }

        function paidAmount() {
            let paid = parseFloat($('#paid').val()) || 0;
            const total_amount = parseFloat($('#gtotal').html()) || 0;
            let total_due = total_amount - paid;

            if (paid > total_amount) { alert('Paid Amount More Than Total Amount'); total_due = 0; }
            $("#due").val(total_due);

            if (paid == 0) $("#payment_status").html('<option value="0">Due</option>');
            else if (paid >= total_amount) $("#payment_status").html('<option value="1">Paid</option>');
            else $("#payment_status").html('<option value="2">Partial</option>');
        }

        function checkPrice(product_id, cost_price, sale_price, new_price, warehouse_id) {
            if (cost_price > new_price) {
                let confirmChange = confirm('Sale price is less than the cost price. Do you want to proceed?');
                if (!confirmChange) {
                    document.getElementById('net_price_' + product_id).value = sale_price;
                    salePriceCheck(product_id, warehouse_id);

                }
            }

        }

        function set_null() {
            document.getElementById("add_item").value = "";
        }
    </script>
@endpush
