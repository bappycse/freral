@extends('admin.layouts.master_pos')
@section('title')
    Pos Sales List
@endsection
@section('content')
    <div id="wrapper">
        @include('admin.partials.header')
        <div id="content">
            <div class="c1">
                <div class="pos">
                    <div id="pos">
                        <form action="{{ route('admin.pos.sale.store') }}" enctype="multipart/form-data"
                            data-toggle="validator" role="form" id="pos-sale-form" method="post" accept-charset="utf-8"
                            onSubmit="return checkValue()">
                            @csrf
                            <div id="leftdiv">
                                <div id="printhead">
                                    <h4 style="text-transform:uppercase;">Azan Wholesale</h4>
                                    <h5 style="text-transform:uppercase;">Order List</h5>Date 25/08/2022 11:06
                                </div>
                                <div id="left-top">
                                    <div style="position: absolute; left:-9999px;"><input type="text" name="test"
                                            value="" id="test"
                                            class="kb-pad ui-keyboard-input ui-widget-content ui-corner-all"
                                            aria-haspopup="true" role="textbox">
                                    </div>
                                    <div class="form-group">
                                        <div class="input-group" style="z-index:1;">
                                            {{-- <select class="form-control pos-input-tip" name="customer_id" id="customer_id">
                                                <option value="">Select Customer
                                                </option>
                                                @foreach ($data['customers'] as $item)
                                                    <option value="{{ $item->id }}">
                                                        {{ ucfirst($item->name) }} - {{ $item->phone }}
                                                    </option>
                                                @endforeach
                                            </select> --}}
                                            <span id="replace_customer_section"></span>
                                            <span id="customer_section">
                                                <select name="customer_id" id="customer_id" onchange="getCustomer();"
                                                    class="form-control pos-input-tip" required>
                                                    @if (Session::has('pos_warehouse_customer'))
                                                        @foreach (Session::get('pos_warehouse_customer') as $key => $value)
                                                            @php
                                                                $customer = Session::get('pos_warehouse_customer');
                                                                $customer_id = $customer['customer_id'];
                                                            @endphp
                                                            @foreach ($data['customers'] as $item)
                                                                @if ($customer_id == $item->id)
                                                                    <option value="{{ $customer_id }}">
                                                                        {{ ucfirst($item->name) }} -
                                                                        {{ $item->phone }}
                                                                    </option>
                                                                @endif
                                                            @endforeach
                                                        @endforeach
                                                    @else
                                                        <option value="">Select Customer
                                                        </option>
                                                        @foreach ($data['customers'] as $item)
                                                            <option value="{{ $item->id }}">
                                                                {{ ucfirst($item->name) }} - {{ $item->phone }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </span>
                                            <input type="hidden" id="getCustomerId" value="">
                                            <div class="input-group-addon no-print"
                                                style="padding: 2px 8px; border-left: 0;">
                                                <a href="#" id="toogle-customer-read-attr" class="external"
                                                    tabindex="-1">
                                                    <i class="fa fa-pencil" id="addIcon" style="font-size: 1.2em;"></i>
                                                </a>
                                            </div>
                                            <div class="input-group-addon no-print"
                                                style="padding: 2px 7px; border-left: 0;">
                                                <a href="#" id="view-customer" class="external" data-toggle="modal"
                                                    data-target="#myModal" tabindex="-1">
                                                    <i class="fa fa-eye" id="addIcon" style="font-size: 1.2em;"></i>
                                                </a>
                                            </div>
                                            <div class="input-group-addon no-print" style="padding: 2px 8px;">
                                                <a href="" id="add-customer" class="external" data-toggle="modal"
                                                    data-target="#myModal" tabindex="-1">
                                                    <i class="fa fa-plus-circle" id="addIcon"
                                                        style="font-size: 1.5em;"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div style="clear:both;"></div>
                                    </div>
                                    <div class="no-print">
                                        <div class="form-group">
                                            {{-- <select name="warehouse_id" id="warehouse_id" class="form-control pos-input-tip"
                                                data-placeholder="Select Warehouse" required="required"
                                                style="width: 100%;">
                                                @php
                                                    if (Auth::user()->warehouse_id) {
                                                        $warehouse_id = Auth::user()->warehouse_id;
                                                    } else {
                                                        $warehouse_id = 1;
                                                    }
                                                @endphp
                                                @foreach ($data['warehouses'] as $item)
                                                    <option value="{{ $item->id }}"
                                                        selected="{{ $item->id == $warehouse_id ? 'selected' : '' }}">
                                                        {{ ucfirst($item->name) }}</option>
                                                @endforeach
                                            </select> --}}
                                            <select name="warehouse_id" id="warehouse_id" required="required"
                                                class="form-control pos-input-tip">
                                                @php
                                                    if (Auth::user()->warehouse_id) {
                                                        $authWarehouse_id = Auth::user()->warehouse_id;
                                                    } else {
                                                        $authWarehouse_id = intval(1);
                                                    }
                                                @endphp

                                                @if (Session::has('pos_warehouse_customer'))
                                                    @foreach (Session::get('pos_warehouse_customer') as $key => $value)
                                                        @php
                                                            $warehouse = Session::get('pos_warehouse_customer');
                                                            $warehouse_id = $warehouse['warehouse_id'];
                                                        @endphp
                                                        @foreach ($data['warehouses'] as $item)
                                                            @if ($warehouse_id == $item->id)
                                                                <option value="{{ $warehouse_id }}"
                                                                    {{ $item->id == $authWarehouse_id ? 'selected' : '' }}>
                                                                    {{ ucfirst($item->name) }}</option>
                                                            @endif
                                                        @endforeach
                                                    @endforeach
                                                @else
                                                    <option value="">Select Warehouse
                                                    </option>
                                                    @foreach ($data['warehouses'] as $item)
                                                        <option value="{{ $item->id }}"
                                                            {{ $item->id == $authWarehouse_id ? 'selected' : '' }}>
                                                            {{ ucfirst($item->name) }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                        <div class="form-group" id="ui">
                                            <div class="input-group">
                                                <input type="text" name="add_item" id="add_item" onclick="set_null();"
                                                    class="form-control pos-tip ui-autocomplete-input"
                                                    placeholder="Scan/Search product by name/code">
                                                <div class="input-group-addon" style="padding: 2px 8px;">
                                                    <a href="#" id="addManually" tabindex="-1">
                                                        <i class="fa fa-plus-circle" id="addIcon"
                                                            style="font-size: 1.5em;"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div style="clear:both;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div id="print">
                                    <div id="left-middle" style="height: 53vh; min-height: 278px;">
                                        <div id="product-list" style="height: 0px; min-height: 278px;"
                                            class="ps-container">
                                            <table
                                                class="table items table-striped table-bordered table-condensed table-hover sortable_table"
                                                id="posTable" style="margin-bottom: 0px; padding: 0px;">
                                                <thead class="tableFloatingHeaderOriginal">
                                                    <tr>
                                                        <th width="40%">Product</th>
                                                        <th width="15%">Price</th>
                                                        <th width="15%">Qty</th>
                                                        <th width="20%">Subtotal</th>
                                                        <th style="width: 5%; text-align: center;">
                                                            <i class="fa fa-trash-o"
                                                                style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody class="ui-sortable">
                                                    @php
                                                        
                                                        $pr = 0;
                                                        $offer_pr = 0;
                                                        $qty = 0;
                                                        // $disc = 0;
                                                        // $total_tax = 0;
                                                        $totalItem = 0;
                                                        $s_total = 0;
                                                    @endphp
                                                    @if (Session::has('pos_product_list'))
                                                        @php
                                                            $pos_quantity = 1;
                                                            $s_total = 0;
                                                            $totalItem = 0;
                                                        @endphp

                                                        @foreach (Session::get('pos_product_list') as $key => $value)
                                                            @php
                                                                $totalItem += 1;
                                                                // $pos_product_list = Session::get('pos_product_list');
                                                                $product_name = $value['name'];
                                                                $product_sku = $value['sku'];
                                                                $product_price = $value['price'];
                                                                // $product_tax_rate = $value['tax_rate'];
                                                                $product_id = $value['product_id'];
                                                                $warehouse_id = $value['warehouse_id'];
                                                                $quantity = $value['quantity'];
                                                                $sale_quantity = $value['sale_quantity'];
                                                                
                                                                if ($value['offer_price'] > 0) {
                                                                    // $discount = ($value['price'] - $value['offer_price']) * $value['sale_quantity'];
                                                                    // $tax_value = ceil(($value['offer_price'] / 100) * $value['tax_rate'] * $value['sale_quantity']);
                                                                    $total_sale = $value['offer_price'] * $value['sale_quantity'];
                                                                    $sub_total = $total_sale;
                                                                    $sale_price = $value['offer_price'];
                                                                
                                                                    $pr += $value['price'];
                                                                    $offer_pr += $value['offer_price'];
                                                                    $qty += $value['sale_quantity'];
                                                                    // $disc += $discount;
                                                                    $s_total += $sub_total;
                                                                    // $total_tax += $tax_value;
                                                                } else {
                                                                    // $discount = 0;
                                                                    // $tax_value = ceil(($value['price'] / 100) * $pos_product_list[0]['tax_rate'] * $value['sale_quantity']);
                                                                    $total_sale = $value['price'] * $value['sale_quantity'];
                                                                    $sub_total = $total_sale;
                                                                    $sale_price = $value['price'];
                                                                
                                                                    $pr += $value['price'];
                                                                    $offer_pr += $value['offer_price'];
                                                                    $qty += $value['sale_quantity'];
                                                                    // $disc += $discount;
                                                                    $s_total += $sub_total;
                                                                    // $total_tax += $tax_value;
                                                                }
                                                            @endphp
                                                            <tr>
                                                                <td onClick="productDetails({{ $product_id }})"
                                                                    data-toggle="modal" data-target="#modalDetails">
                                                                    {{ $product_sku }} - {{ $product_name }}
                                                                    <input type="hidden" value="{{ $product_id }}"
                                                                        id="checkDuplicate_{{ $product_id }}"
                                                                        name="product_id[]">
                                                                </td>
                                                                {{-- <td class="text-center">
                                                                    {{ $product_price }}
                                                                    <input type="hidden" name="unit_price[]"
                                                                        value="{{ $product_price }}">
                                                                </td> --}}
                                                                <td class="text-center">
                                                                    {{ $sale_price }}
                                                                    <input type="hidden"
                                                                        id="net_price_{{ $product_id }}"
                                                                        onKeyup="salePriceCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        onChange="salePriceCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        name="net_price[]" value="{{ $sale_price }}"
                                                                        class="form-control">
                                                                </td>
                                                                <td>
                                                                    <input type="number" name="quantity" min="0"
                                                                        max="{{ $quantity }}"
                                                                        value="{{ $sale_quantity }}"
                                                                        onKeyup="maxMumQuentityCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        onChange="maxMumQuentityCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        id="quantity_{{ $product_id }}"
                                                                        class="form-control">
                                                                </td>
                                                                <td class="text-right" id="subTotal_{{ $product_id }}">
                                                                    {{ $sub_total }}
                                                                    <input type="hidden" name="sub_total"
                                                                        value="{{ $sub_total }}">
                                                                </td>
                                                                <td style="width: 30px !important; text-align: center;">
                                                                    <i class="fa fa-trash-o"
                                                                        style="opacity:0.5; filter:alpha(opacity=50);"
                                                                        onClick="removeRow({{ $product_id }})"></i>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @else
                                                        @php
                                                            
                                                            $qty = 0;
                                                            // $disc = 0;
                                                            $s_total = 0;
                                                        @endphp
                                                    @endif
                                                </tbody>
                                            </table>
                                            <div style="clear:both;"></div>
                                            <div class="ps-scrollbar-x-rail"
                                                style="width: 480px; display: none; left: 0px; bottom: 3px;">
                                                <div class="ps-scrollbar-x" style="left: 0px; width: 0px;"></div>
                                            </div>
                                            <div class="ps-scrollbar-y-rail"
                                                style="top: 0px; height: 277px; display: none; right: 3px;">
                                                <div class="ps-scrollbar-y" style="top: 0px; height: 0px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div style="clear:both;"></div>
                                    <div id="left-bottom">
                                        <table id="totalTable"
                                            style="width:100%; float:right; padding:5px; color:#000; background: #FFF;">
                                            <tbody>
                                                <tr>
                                                    <td style="padding: 5px 10px;border-top: 1px solid #DDD;">Items</td>
                                                    <td class="text-right"
                                                        style="padding: 5px 10px;font-size: 14px; border-top: 1px solid #DDD;">
                                                        <span id="titems">{{ $totalItem }}</span>
                                                        <input type="hidden" name="" id="titem"
                                                            value="{{ $totalItem }}">

                                                        (<strong id="total_sales_qty"> {{ $qty }} </strong>)
                                                        <input type="hidden" name="quantity1" id="sales_total_qty"
                                                            value="{{ $qty }}">
                                                    </td>
                                                    <td style="padding: 5px 10px;border-top: 1px solid #DDD;">Total</td>
                                                    <td class="text-right"
                                                        style="padding: 5px 10px;font-size: 14px; font-weight:bold;border-top: 1px solid #DDD;">
                                                        <span id="total">
                                                            <strong id="total_sales_price">{{ $s_total }}</strong>
                                                        </span>

                                                        <input type="hidden" name="sub_total_amount"
                                                            id="sub_total_amount" value="{{ $s_total }}">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="padding: 5px 10px;">Order Tax <a href="#"
                                                            id="pptax2" tabindex="-1">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    </td>
                                                    <td class="text-right"
                                                        style="padding: 5px 10px;font-size: 14px; font-weight:bold;">
                                                        <span id="ttax2">0.00</span>
                                                    </td>
                                                    <td style="padding: 5px 10px;">Discount <a href="#"
                                                            id="ppdiscount" tabindex="-1">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    </td>
                                                    <td class="text-right" style="padding: 5px 10px;font-weight:bold;">
                                                        <span id="tds">0.00</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="padding: 5px 10px; border-top: 1px solid #666; border-bottom: 1px solid #333; font-weight:bold; background:#333; color:#FFF;"
                                                        colspan="2">
                                                        Total Payable <a href="#" id="pshipping" tabindex="-1">
                                                            <i class="fa fa-plus-square"></i>
                                                        </a>
                                                        <span id="tship"></span>
                                                    </td>
                                                    <td class="text-right"
                                                        style="padding:5px 10px 5px 10px; font-size: 14px;border-top: 1px solid #666; border-bottom: 1px solid #333; font-weight:bold; background:#333; color:#FFF;"
                                                        colspan="2">
                                                        <span id="gtotal">{{ $s_total }}</span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>

                                        <div class="clearfix"></div>
                                        <div id="botbuttons" class="col-xs-12 text-center">
                                            <input type="hidden" name="biller" id="biller" value="24">
                                            <div class="row">
                                                <div class="col-xs-4" style="padding: 0;">
                                                    <div class="btn-group-vertical btn-block">
                                                        <button type="button" class="btn btn-warning btn-block btn-flat"
                                                            id="suspend" tabindex="-1">
                                                            Suspend </button>
                                                        <a href="{{ route('admin.pos.session_destroy') }}"
                                                            class="btn btn-danger btn-block btn-flat" id="reset"
                                                            tabindex="-1">
                                                            Cancel </a>
                                                    </div>

                                                </div>
                                                <div class="col-xs-4" style="padding: 0;">
                                                    <div class="btn-group-vertical btn-block">
                                                        <button type="submit" class="btn btn-info btn-block"
                                                            id="print_order" tabindex="-1">
                                                            Order </button>

                                                        <button type="button" class="btn btn-primary btn-block"
                                                            id="print_bill" tabindex="-1">
                                                            Bill </button>
                                                    </div>
                                                </div>
                                                <div class="col-xs-4" style="padding: 0;">
                                                    <button type="button" class="btn btn-success btn-block"
                                                        id="payment" style="height:67px;" tabindex="-1">
                                                        <i class="fa fa-money" style="margin-right: 5px;"></i>Payment
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div style="clear:both; height:5px;"></div>
                                        <div id="num">
                                            <div id="icon"></div>
                                        </div>
                                        <span id="hidesuspend"></span>
                                        <input type="hidden" name="pos_note" value="" id="pos_note">
                                        <input type="hidden" name="staff_note" value="" id="staff_note">

                                        <div id="payment-con">
                                            <input type="hidden" name="amount[]" id="amount_val_1" value="">
                                            <input type="hidden" name="balance_amount[]" id="balance_amount_1"
                                                value="">
                                            <input type="hidden" name="paid_by[]" id="paid_by_val_1" value="cash">
                                            <input type="hidden" name="cc_no[]" id="cc_no_val_1" value="">
                                            <input type="hidden" name="paying_gift_card_no[]"
                                                id="paying_gift_card_no_val_1" value="">
                                            <input type="hidden" name="cc_holder[]" id="cc_holder_val_1"
                                                value="">
                                            <input type="hidden" name="cheque_no[]" id="cheque_no_val_1"
                                                value="">
                                            <input type="hidden" name="cc_month[]" id="cc_month_val_1" value="">
                                            <input type="hidden" name="cc_year[]" id="cc_year_val_1" value="">
                                            <input type="hidden" name="cc_type[]" id="cc_type_val_1" value="">
                                            <input type="hidden" name="cc_cvv2[]" id="cc_cvv2_val_1" value="">
                                            <input type="hidden" name="payment_note[]" id="payment_note_val_1"
                                                value="">
                                            <input type="hidden" name="amount[]" id="amount_val_2" value="">
                                            <input type="hidden" name="balance_amount[]" id="balance_amount_2"
                                                value="">
                                            <input type="hidden" name="paid_by[]" id="paid_by_val_2" value="cash">
                                            <input type="hidden" name="cc_no[]" id="cc_no_val_2" value="">
                                            <input type="hidden" name="paying_gift_card_no[]"
                                                id="paying_gift_card_no_val_2" value="">
                                            <input type="hidden" name="cc_holder[]" id="cc_holder_val_2"
                                                value="">
                                            <input type="hidden" name="cheque_no[]" id="cheque_no_val_2"
                                                value="">
                                            <input type="hidden" name="cc_month[]" id="cc_month_val_2" value="">
                                            <input type="hidden" name="cc_year[]" id="cc_year_val_2" value="">
                                            <input type="hidden" name="cc_type[]" id="cc_type_val_2" value="">
                                            <input type="hidden" name="cc_cvv2[]" id="cc_cvv2_val_2" value="">
                                            <input type="hidden" name="payment_note[]" id="payment_note_val_2"
                                                value="">
                                            <input type="hidden" name="amount[]" id="amount_val_3" value="">
                                            <input type="hidden" name="balance_amount[]" id="balance_amount_3"
                                                value="">
                                            <input type="hidden" name="paid_by[]" id="paid_by_val_3" value="cash">
                                            <input type="hidden" name="cc_no[]" id="cc_no_val_3" value="">
                                            <input type="hidden" name="paying_gift_card_no[]"
                                                id="paying_gift_card_no_val_3" value="">
                                            <input type="hidden" name="cc_holder[]" id="cc_holder_val_3"
                                                value="">
                                            <input type="hidden" name="cheque_no[]" id="cheque_no_val_3"
                                                value="">
                                            <input type="hidden" name="cc_month[]" id="cc_month_val_3" value="">
                                            <input type="hidden" name="cc_year[]" id="cc_year_val_3" value="">
                                            <input type="hidden" name="cc_type[]" id="cc_type_val_3" value="">
                                            <input type="hidden" name="cc_cvv2[]" id="cc_cvv2_val_3" value="">
                                            <input type="hidden" name="payment_note[]" id="payment_note_val_3"
                                                value="">
                                            <input type="hidden" name="amount[]" id="amount_val_4" value="">
                                            <input type="hidden" name="balance_amount[]" id="balance_amount_4"
                                                value="">
                                            <input type="hidden" name="paid_by[]" id="paid_by_val_4" value="cash">
                                            <input type="hidden" name="cc_no[]" id="cc_no_val_4" value="">
                                            <input type="hidden" name="paying_gift_card_no[]"
                                                id="paying_gift_card_no_val_4" value="">
                                            <input type="hidden" name="cc_holder[]" id="cc_holder_val_4"
                                                value="">
                                            <input type="hidden" name="cheque_no[]" id="cheque_no_val_4"
                                                value="">
                                            <input type="hidden" name="cc_month[]" id="cc_month_val_4" value="">
                                            <input type="hidden" name="cc_year[]" id="cc_year_val_4" value="">
                                            <input type="hidden" name="cc_type[]" id="cc_type_val_4" value="">
                                            <input type="hidden" name="cc_cvv2[]" id="cc_cvv2_val_4" value="">
                                            <input type="hidden" name="payment_note[]" id="payment_note_val_4"
                                                value="">
                                            <input type="hidden" name="amount[]" id="amount_val_5" value="">
                                            <input type="hidden" name="balance_amount[]" id="balance_amount_5"
                                                value="">
                                            <input type="hidden" name="paid_by[]" id="paid_by_val_5" value="cash">
                                            <input type="hidden" name="cc_no[]" id="cc_no_val_5" value="">
                                            <input type="hidden" name="paying_gift_card_no[]"
                                                id="paying_gift_card_no_val_5" value="">
                                            <input type="hidden" name="cc_holder[]" id="cc_holder_val_5"
                                                value="">
                                            <input type="hidden" name="cheque_no[]" id="cheque_no_val_5"
                                                value="">
                                            <input type="hidden" name="cc_month[]" id="cc_month_val_5" value="">
                                            <input type="hidden" name="cc_year[]" id="cc_year_val_5" value="">
                                            <input type="hidden" name="cc_type[]" id="cc_type_val_5" value="">
                                            <input type="hidden" name="cc_cvv2[]" id="cc_cvv2_val_5" value="">
                                            <input type="hidden" name="payment_note[]" id="payment_note_val_5"
                                                value="">
                                        </div>
                                        <input name="order_tax" type="hidden" value="1" id="postax2">
                                        <input name="discount" type="hidden" value="" id="posdiscount">
                                        <input name="shipping" type="hidden" value="0" id="posshipping">
                                        <input type="hidden" name="rpaidby" id="rpaidby" value="cash"
                                            style="display: none;">
                                        <input type="hidden" name="total_items" id="total_items" value="0"
                                            style="display: none;">
                                        <input type="submit" id="submit_sale" value="Submit Sale"
                                            style="display: none;">
                                    </div>
                                </div>

                            </div>
                        </form>
                        <div id="cp">
                            <div id="cpinner">
                                <div class="quick-menu">
                                    <div id="proContainer">
                                        <div id="ajaxproducts">
                                            <div id="item-list" style="overflow: scroll; height: 90vh;">
                                                <div id="product-content">
                                                    @foreach ($data['products'] as $item)
                                                        <button id="" type="button" value=""
                                                            title="" class="btn-prni btn-default product pos-tip">
                                                            <img src="{{ $item->productImage->image }}"
                                                                alt="product-image" class="img-rounded">
                                                            <span>{{ $item->name }}</span>
                                                        </button>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div class="btn-group btn-group-justified pos-grid-nav">
                                                <div class="btn-group">
                                                    <button style="z-index:10002;" class="btn btn-primary pos-tip"
                                                        title="" type="button" id="previous"
                                                        data-original-title="Previous" tabindex="-1"
                                                        disabled="disabled">
                                                        <i class="fa fa-chevron-left"></i>
                                                    </button>
                                                </div>
                                                <div class="btn-group">
                                                    <button style="z-index:10003;" class="btn btn-primary pos-tip"
                                                        type="button" id="sellGiftCard" title=""
                                                        data-original-title="Sell Gift Card" tabindex="-1">
                                                        <i class="fa fa-credit-card" id="addIcon"></i> Sell Gift Card
                                                    </button>
                                                </div>
                                                <div class="btn-group">
                                                    <button style="z-index:10004;" class="btn btn-primary pos-tip"
                                                        title="" type="button" id="next"
                                                        data-original-title="Next" tabindex="-1">
                                                        <i class="fa fa-chevron-right"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div style="clear:both;"></div>
                                    </div>
                                </div>
                            </div>
                            <div style="clear:both;"></div>
                        </div>
                        <div style="clear:both;"></div>
                    </div>
                    <div style="clear:both;"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="rotate btn-cat-con">
        <button type="button" id="open-brands" class="btn btn-info open-brands" tabindex="-1">Brands</button>
        <button type="button" id="open-subcategory" class="btn btn-warning open-subcategory" tabindex="-1">Sub
            Categories</button>
        <button type="button" id="open-category" class="btn btn-primary open-category"
            tabindex="-1">Categories</button>
    </div>
    <div id="brands-slider">
        <div id="brands-list" class="ps-container">
            @foreach ($data['brands'] as $item)
                <button id="brand" type="button" value="" class="btn-prni brand" tabindex="-1"
                    onclick="productByChange({{ $item->id }},2)">
                    <img src="{{ @App::make('url')->to('/') . $item->logo }}" class="img-rounded img-thumbnail">
                    <span>{{ $item->brand_name }}</span>
                </button>
            @endforeach
            <div class="ps-scrollbar-x-rail" style="width: 0px; display: none; left: 0px; bottom: 3px;">
                <div class="ps-scrollbar-x" style="left: 0px; width: 0px;"></div>
            </div>
            <div class="ps-scrollbar-y-rail" style="top: 0px; height: 0px; display: none; right: 3px;">
                <div class="ps-scrollbar-y" style="top: 0px; height: 0px;"></div>
            </div>
        </div>
    </div>
    <div id="category-slider">
        <!--<button type="button" class="close open-category"><i class="fa fa-2x">&times;</i></button>-->
        <div id="category-list" class="ps-container">
            @foreach ($data['catgories'] as $item)
                <button id="category" type="button" value="" class="btn-prni category active" tabindex="-1"
                    onclick="productByChange({{ $item->id }},3)">
                    <img src="{{ @App::make('url')->to('/') . $item->cover_photo }}" class="img-rounded img-thumbnail">
                    <span>{{ $item->name }}</span>
                </button>
            @endforeach
            <div class="ps-scrollbar-x-rail" style="width: 0px; display: none; left: 0px; bottom: 3px;">
                <div class="ps-scrollbar-x" style="left: 0px; width: 0px;"></div>
            </div>
            <div class="ps-scrollbar-y-rail" style="top: 0px; height: 0px; display: none; right: 3px;">
                <div class="ps-scrollbar-y" style="top: 0px; height: 0px;"></div>
            </div>
        </div>
    </div>
    <div id="subcategory-slider">
        <!--<button type="button" class="close open-category"><i class="fa fa-2x">&times;</i></button>-->
        <div id="subcategory-list" class="ps-container">
            @foreach ($data['sub_catgories'] as $item)
                <button id="subcategory" type="button" value="" class="btn-prni subcategory" tabindex="-1"
                    onclick="productByChange({{ $item->id }},3)">
                    <img src="{{ @App::make('url')->to('/') . $item->cover_photo }}" class="img-rounded img-thumbnail">
                    <span>{{ $item->name }}</span>
                </button>
            @endforeach
            <div class="ps-scrollbar-x-rail" style="width: 0px; display: none; left: 0px; bottom: 3px;">
                <div class="ps-scrollbar-x" style="left: 0px; width: 0px;"></div>
            </div>
            <div class="ps-scrollbar-y-rail" style="top: 0px; height: 0px; display: none; right: 3px;">
                <div class="ps-scrollbar-y" style="top: 0px; height: 0px;"></div>
            </div>
        </div>
    </div>
    <div class="modal fade in" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="payModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" tabindex="-1"><span
                            aria-hidden="true"><i class="fa fa-2x">×</i></span><span
                            class="sr-only">Close</span></button>
                    <h4 class="modal-title" id="payModalLabel">Finalize Sale</h4>
                </div>
                <div class="modal-body" id="payment_content">
                    <div class="row">
                        <div class="col-md-10 col-sm-9">
                            <div class="form-group">
                                <label for="biller">Biller</label>
                                <div class="select2-container form-control" id="s2id_posbiller"><a
                                        href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                            class="select2-chosen" id="select2-chosen-3">Rasel Mahmud- Azan</span><abbr
                                            class="select2-search-choice-close"></abbr> <span class="select2-arrow"
                                            role="presentation"><b role="presentation"></b></span></a><label
                                        for="s2id_autogen3" class="select2-offscreen"></label><input
                                        class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                        role="button" aria-labelledby="select2-chosen-3" id="s2id_autogen3">
                                    <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search"> <label for="s2id_autogen3_search"
                                                class="select2-offscreen"></label> <input type="text"
                                                autocomplete="off" autocorrect="off" autocapitalize="off"
                                                spellcheck="false" class="select2-input" role="combobox"
                                                aria-expanded="true" aria-autocomplete="list"
                                                aria-owns="select2-results-3" id="s2id_autogen3_search" placeholder="">
                                        </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-3"> </ul>
                                    </div>
                                </div><select name="biller" class="form-control" id="posbiller" required="required"
                                    tabindex="-1" title="" style="display: none;">
                                    <option value="24" selected="selected">Rasel Mahmud- Azan</option>
                                    <option value="142">Rasel Mahmud- ES</option>
                                    <option value="143">Nazmul Hasan- Azan</option>
                                    <option value="144">Bristy - ES</option>
                                    <option value="145">Nazmul Hasan- ES</option>
                                    <option value="146">Jehad - ES</option>
                                    <option value="149">Bristy- Azan</option>
                                    <option value="333">Eshrafil ES</option>
                                    <option value="577">Rubina- ES</option>
                                    <option value="592">Kanta - ES</option>
                                    <option value="739">Euraisa Supplies</option>
                                    <option value="742">Zakir- ES</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <textarea name="sale_note" cols="40" rows="10" id="sale_note"
                                            class="form-control kb-text skip ui-keyboard-input ui-widget-content ui-corner-all" style="height: 100px;"
                                            placeholder="Sale Note" maxlength="250" aria-haspopup="true" role="textbox"></textarea>
                                    </div>
                                    <div class="col-sm-6">
                                        <textarea name="staffnote" cols="40" rows="10" id="staffnote"
                                            class="form-control kb-text skip ui-keyboard-input ui-widget-content ui-corner-all" style="height: 100px;"
                                            placeholder="Staff Note" maxlength="250" aria-haspopup="true" role="textbox"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="clearfir"></div>
                            <div id="payments">
                                <div class="well well-sm well_1">
                                    <div class="payment">
                                        <div class="row">
                                            <div class="col-sm-5">
                                                <div class="form-group">
                                                    <label for="amount_1">Amount</label> <input name="amount[]"
                                                        type="text" id="amount_1"
                                                        class="pa form-control kb-pad1 amount ui-keyboard-input ui-widget-content ui-corner-all"
                                                        aria-haspopup="true" role="textbox">
                                                </div>
                                            </div>
                                            <div class="col-sm-5 col-sm-offset-1">
                                                <div class="form-group">
                                                    <label for="paid_by_1">Paying by</label>
                                                    <div class="select2-container form-control paid_by"
                                                        id="s2id_paid_by_1"><a href="javascript:void(0)"
                                                            class="select2-choice" tabindex="-1"> <span
                                                                class="select2-chosen"
                                                                id="select2-chosen-4">Cash</span><abbr
                                                                class="select2-search-choice-close"></abbr> <span
                                                                class="select2-arrow" role="presentation"><b
                                                                    role="presentation"></b></span></a><label
                                                            for="s2id_autogen4" class="select2-offscreen">Paying
                                                            by</label><input class="select2-focusser select2-offscreen"
                                                            type="text" aria-haspopup="true" role="button"
                                                            aria-labelledby="select2-chosen-4" id="s2id_autogen4">
                                                        <div
                                                            class="select2-drop select2-display-none select2-with-searchbox">
                                                            <div class="select2-search"> <label for="s2id_autogen4_search"
                                                                    class="select2-offscreen">Paying by</label> <input
                                                                    type="text" autocomplete="off" autocorrect="off"
                                                                    autocapitalize="off" spellcheck="false"
                                                                    class="select2-input" role="combobox"
                                                                    aria-expanded="true" aria-autocomplete="list"
                                                                    aria-owns="select2-results-4"
                                                                    id="s2id_autogen4_search" placeholder=""> </div>
                                                            <ul class="select2-results" role="listbox"
                                                                id="select2-results-4"> </ul>
                                                        </div>
                                                    </div><select name="paid_by[]" id="paid_by_1"
                                                        class="form-control paid_by" tabindex="-1" title="Paying by"
                                                        style="display: none;">

                                                        <option value="cash">Cash</option>
                                                        <option value="gift_card">Gift Card</option>
                                                        <option value="CC">Credit Card</option>
                                                        <option value="Cheque">Cheque</option>
                                                        <option value="other">Other</option>
                                                        <option value="deposit">Deposit</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-11">
                                                <div class="form-group gc_1" style="display: none;">
                                                    <label for="gift_card_no_1">Gift Card No</label> <input
                                                        name="paying_gift_card_no[]" type="text" id="gift_card_no_1"
                                                        class="pa form-control kb-pad gift_card_no ui-keyboard-input ui-widget-content ui-corner-all"
                                                        aria-haspopup="true" role="textbox">

                                                    <div id="gc_details_1"></div>
                                                </div>
                                                <div class="pcc_1" style="display:none;">
                                                    <div class="form-group">
                                                        <input type="text" id="swipe_1" class="form-control swipe"
                                                            placeholder="Swipe">
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <input name="cc_no[]" type="text" id="pcc_no_1"
                                                                    class="form-control" placeholder="Credit Card No">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">

                                                                <input name="cc_holer[]" type="text" id="pcc_holder_1"
                                                                    class="form-control" placeholder="Holder Name">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <div class="select2-container form-control pcc_type"
                                                                    id="s2id_pcc_type_1"><a href="javascript:void(0)"
                                                                        class="select2-choice" tabindex="-1"> <span
                                                                            class="select2-chosen"
                                                                            id="select2-chosen-5">Visa</span><abbr
                                                                            class="select2-search-choice-close"></abbr>
                                                                        <span class="select2-arrow" role="presentation"><b
                                                                                role="presentation"></b></span></a><label
                                                                        for="s2id_autogen5"
                                                                        class="select2-offscreen"></label><input
                                                                        class="select2-focusser select2-offscreen"
                                                                        type="text" aria-haspopup="true"
                                                                        role="button" aria-labelledby="select2-chosen-5"
                                                                        id="s2id_autogen5">
                                                                    <div
                                                                        class="select2-drop select2-display-none select2-with-searchbox">
                                                                        <div class="select2-search"> <label
                                                                                for="s2id_autogen5_search"
                                                                                class="select2-offscreen"></label> <input
                                                                                type="text" autocomplete="off"
                                                                                autocorrect="off" autocapitalize="off"
                                                                                spellcheck="false" class="select2-input"
                                                                                role="combobox" aria-expanded="true"
                                                                                aria-autocomplete="list"
                                                                                aria-owns="select2-results-5"
                                                                                id="s2id_autogen5_search" placeholder="">
                                                                        </div>
                                                                        <ul class="select2-results" role="listbox"
                                                                            id="select2-results-5"> </ul>
                                                                    </div>
                                                                </div><select name="cc_type[]" id="pcc_type_1"
                                                                    class="form-control pcc_type" placeholder="Card Type"
                                                                    tabindex="-1" title="" style="display: none;">
                                                                    <option value="Visa">Visa</option>
                                                                    <option value="MasterCard">MasterCard</option>
                                                                    <option value="Amex">Amex</option>
                                                                    <option value="Discover">Discover</option>
                                                                </select>
                                                                <!-- <input type="text" id="pcc_type_1" class="form-control" placeholder="Card Type" />-->
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <input name="cc_month[]" type="text" id="pcc_month_1"
                                                                    class="form-control" placeholder="Month">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">

                                                                <input name="cc_year" type="text" id="pcc_year_1"
                                                                    class="form-control" placeholder="Year">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">

                                                                <input name="cc_cvv2" type="text" id="pcc_cvv2_1"
                                                                    class="form-control" placeholder="Security Code">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="pcheque_1" style="display:none;">
                                                    <div class="form-group"><label for="cheque_no_1">Cheque No</label>
                                                        <input name="cheque_no[]" type="text" id="cheque_no_1"
                                                            class="form-control cheque_no">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for="payment_note">Payment Note</label>
                                                    <textarea name="payment_note[]" id="payment_note_1"
                                                        class="pa form-control kb-text payment_note ui-keyboard-input ui-widget-content ui-corner-all"
                                                        aria-haspopup="true" role="textbox"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="multi-payment"></div>
                            <button type="button" class="btn btn-primary col-md-12 addButton" tabindex="-1"><i
                                    class="fa fa-plus"></i> Add More Payments</button>
                            <div style="clear:both; height:15px;"></div>
                            <div class="font16">
                                <table class="table table-bordered table-condensed table-striped"
                                    style="margin-bottom: 0;">
                                    <tbody>
                                        <tr>
                                            <td width="25%">Total Items</td>
                                            <td width="25%" class="text-right"><span id="item_count">0.00</span>
                                            </td>
                                            <td width="25%">Total Payable</td>
                                            <td width="25%" class="text-right"><span id="twt">0.00</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Total Paying</td>
                                            <td class="text-right"><span id="total_paying">0.00</span></td>
                                            <td>Balance</td>
                                            <td class="text-right"><span id="balance">0.00</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-3 text-center">
                            <span style="font-size: 1.2em; font-weight: bold;">Quick Cash</span>

                            <div class="btn-group btn-group-vertical">
                                <button type="button" class="btn btn-lg btn-info quick-cash" id="quick-payable"
                                    tabindex="-1">0.00
                                </button>
                                <button type="button" class="btn btn-lg btn-warning quick-cash"
                                    tabindex="-1">10</button><button type="button"
                                    class="btn btn-lg btn-warning quick-cash" tabindex="-1">20</button><button
                                    type="button" class="btn btn-lg btn-warning quick-cash"
                                    tabindex="-1">50</button><button type="button"
                                    class="btn btn-lg btn-warning quick-cash" tabindex="-1">100</button><button
                                    type="button" class="btn btn-lg btn-warning quick-cash"
                                    tabindex="-1">500</button><button type="button"
                                    class="btn btn-lg btn-warning quick-cash" tabindex="-1">1000</button><button
                                    type="button" class="btn btn-lg btn-warning quick-cash"
                                    tabindex="-1">5000</button>
                                <button type="button" class="btn btn-lg btn-danger" id="clear-cash-notes"
                                    tabindex="-1">Clear</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-block btn-lg btn-primary" id="submit-sale" tabindex="-1">Submit</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal" id="cmModal" tabindex="-1" role="dialog" aria-labelledby="cmModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" tabindex="-1"><span
                            aria-hidden="true">
                            <i class="fa fa-2x">×</i></span>
                        <span class="sr-only">Close</span>
                    </button>
                    <h4 class="modal-title" id="cmModalLabel"></h4>
                </div>
                <div class="modal-body" id="pr_popover_content">
                    <div class="form-group">
                        <label for="icomment">Comment</label>
                        <textarea name="comment" cols="40" rows="10" class="form-control" id="icomment"
                            style="height:80px;"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="iordered">Ordered</label>
                        <div class="select2-container form-control" id="s2id_iordered" style="width:100%;"><a
                                href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                    class="select2-chosen" id="select2-chosen-6">No</span><abbr
                                    class="select2-search-choice-close"></abbr> <span class="select2-arrow"
                                    role="presentation"><b role="presentation"></b></span></a><label
                                for="s2id_autogen6" class="select2-offscreen">Ordered</label><input
                                class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                role="button" aria-labelledby="select2-chosen-6" id="s2id_autogen6">
                            <div class="select2-drop select2-display-none select2-with-searchbox">
                                <div class="select2-search"> <label for="s2id_autogen6_search"
                                        class="select2-offscreen">Ordered</label> <input type="text"
                                        autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false"
                                        class="select2-input" role="combobox" aria-expanded="true"
                                        aria-autocomplete="list" aria-owns="select2-results-6"
                                        id="s2id_autogen6_search" placeholder=""> </div>
                                <ul class="select2-results" role="listbox" id="select2-results-6"> </ul>
                            </div>
                        </div><select name="ordered" class="form-control" id="iordered"
                            style="width: 100%; display: none;" tabindex="-1" title="Ordered">
                            <option value="0">No</option>
                            <option value="1">Yes</option>
                        </select>
                    </div>
                    <input type="hidden" id="irow_id" value="">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="editComment" tabindex="-1">Submit</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal" id="prModal" tabindex="-1" role="dialog" aria-labelledby="prModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" tabindex="-1"><span
                            aria-hidden="true"><i class="fa fa-2x">×</i></span><span
                            class="sr-only">Close</span></button>
                    <h4 class="modal-title" id="prModalLabel"></h4>
                </div>
                <div class="modal-body" id="pr_popover_content">
                    <form class="form-horizontal" role="form">
                        <div class="form-group">
                            <label class="col-sm-4 control-label">Product Tax</label>
                            <div class="col-sm-8">
                                <div class="select2-container form-control pos-input-tip" id="s2id_ptax"
                                    style="width:100%;"><a href="javascript:void(0)"
                                        class="select2-choice select2-default" tabindex="-1"> <span
                                            class="select2-chosen" id="select2-chosen-7"></span><abbr
                                            class="select2-search-choice-close"></abbr> <span class="select2-arrow"
                                            role="presentation"><b role="presentation"></b></span></a><label
                                        for="s2id_autogen7" class="select2-offscreen"></label><input
                                        class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                        role="button" aria-labelledby="select2-chosen-7" id="s2id_autogen7">
                                    <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search"> <label for="s2id_autogen7_search"
                                                class="select2-offscreen"></label> <input type="text"
                                                autocomplete="off" autocorrect="off" autocapitalize="off"
                                                spellcheck="false" class="select2-input" role="combobox"
                                                aria-expanded="true" aria-autocomplete="list"
                                                aria-owns="select2-results-7" id="s2id_autogen7_search"
                                                placeholder=""> </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-7"> </ul>
                                    </div>
                                </div><select name="ptax" id="ptax" class="form-control pos-input-tip"
                                    style="width: 100%; display: none;" tabindex="-1" title="">
                                    <option value="" selected="selected"></option>
                                    <option value="1">No Tax</option>
                                    <option value="2">VAT @10%</option>
                                    <option value="3">GST @6%</option>
                                    <option value="4">VAT @20%</option>
                                    <option value="5">VAT@2</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="pserial" class="col-sm-4 control-label">Serial No</label>
                            <div class="col-sm-8">
                                <input type="text"
                                    class="form-control kb-text ui-keyboard-input ui-widget-content ui-corner-all"
                                    id="pserial" aria-haspopup="true" role="textbox">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="pquantity" class="col-sm-4 control-label">Quantity</label>
                            <div class="col-sm-8">
                                <input type="text"
                                    class="form-control kb-pad ui-keyboard-input ui-widget-content ui-corner-all"
                                    id="pquantity" aria-haspopup="true" role="textbox">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="punit" class="col-sm-4 control-label">Product Unit</label>
                            <div class="col-sm-8">
                                <div id="punits-div"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="poption" class="col-sm-4 control-label">Product Option</label>
                            <div class="col-sm-8">
                                <div id="poptions-div"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="pdiscount" class="col-sm-4 control-label">Product Discount</label>
                            <div class="col-sm-8">
                                <input type="text"
                                    class="form-control kb-pad ui-keyboard-input ui-widget-content ui-corner-all"
                                    id="pdiscount" aria-haspopup="true" role="textbox">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="pprice" class="col-sm-4 control-label">Unit Price</label>

                            <div class="col-sm-8">
                                <input type="text"
                                    class="form-control kb-pad ui-keyboard-input ui-widget-content ui-corner-all"
                                    id="pprice" aria-haspopup="true" role="textbox">
                            </div>
                        </div>
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr>
                                    <th style="width:25%;">Net Unit Price</th>
                                    <th style="width:25%;"><span id="net_price"></span></th>
                                    <th style="width:25%;">Product Tax</th>
                                    <th style="width:25%;"><span id="pro_tax"></span></th>
                                </tr>
                            </tbody>
                        </table>
                        <div class="form-group">
                            <label for="psubt" class="col-sm-4 control-label">Subtotal</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="psubt" disabled="disabled">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="pdiscount" class="col-sm-4 control-label">Adjust Subtotal</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" id="padiscount"
                                    placeholder="Nearest Subtotal">
                            </div>
                        </div>
                        <input type="hidden" id="punit_price" value="">
                        <input type="hidden" id="old_tax" value="">
                        <input type="hidden" id="old_qty" value="">
                        <input type="hidden" id="old_price" value="">
                        <input type="hidden" id="row_id" value="">
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="editItem" tabindex="-1">Submit</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade in" id="gcModal" tabindex="-1" role="dialog" aria-labelledby="mModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true"
                        tabindex="-1"><i class="fa fa-2x">×</i></button>
                    <h4 class="modal-title" id="myModalLabel">Sell Gift Card</h4>
                </div>
                <div class="modal-body">
                    <p>Please fill in the information below. The field labels marked with * are required input fields.</p>

                    <div class="alert alert-danger gcerror-con" style="display: none;">
                        <button data-dismiss="alert" class="close" type="button" tabindex="-1">×</button>
                        <span id="gcerror"></span>
                    </div>
                    <div class="form-group">
                        <label for="gccard_no">Card No</label> *
                        <div class="input-group">
                            <input type="text" name="gccard_no" value="" class="form-control"
                                id="gccard_no">
                            <div class="input-group-addon" style="padding-left: 10px; padding-right: 10px;">
                                <a href="#" id="genNo" tabindex="-1"><i class="fa fa-cogs"></i></a>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="gcname" value="Gift Card" id="gcname">

                    <div class="form-group">
                        <label for="gcvalue">Value</label> *
                        <input type="text" name="gcvalue" value="" class="form-control" id="gcvalue">
                    </div>
                    <div class="form-group">
                        <label for="gcprice">Price</label> *
                        <input type="text" name="gcprice" value="" class="form-control" id="gcprice">
                    </div>
                    <div class="form-group">
                        <label for="gccustomer">Customer</label>
                        <div class="select2-container form-control" id="s2id_gccustomer"><a href="javascript:void(0)"
                                class="select2-choice" tabindex="-1"> <span class="select2-chosen"
                                    id="select2-chosen-10">&nbsp;</span><abbr
                                    class="select2-search-choice-close"></abbr> <span class="select2-arrow"
                                    role="presentation"><b role="presentation"></b></span></a><label
                                for="s2id_autogen10" class="select2-offscreen">Customer</label><input
                                class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                role="button" aria-labelledby="select2-chosen-10" id="s2id_autogen10">
                            <div class="select2-drop select2-display-none select2-with-searchbox">
                                <div class="select2-search"> <label for="s2id_autogen10_search"
                                        class="select2-offscreen">Customer</label> <input type="text"
                                        autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false"
                                        class="select2-input" role="combobox" aria-expanded="true"
                                        aria-autocomplete="list" aria-owns="select2-results-10"
                                        id="s2id_autogen10_search" placeholder=""> </div>
                                <ul class="select2-results" role="listbox" id="select2-results-10"> </ul>
                            </div>
                        </div><input type="text" name="gccustomer" value="" class="form-control"
                            id="gccustomer" tabindex="-1" title="Customer" style="display: none;">
                    </div>
                    <div class="form-group">
                        <label for="gcexpiry">Expiry Date</label> <input type="text" name="gcexpiry"
                            value="25/08/2024" class="form-control date" id="gcexpiry">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" id="addGiftCard" class="btn btn-primary" tabindex="-1">Sell Gift
                        Card</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade in" id="mModal" tabindex="-1" role="dialog" aria-labelledby="mModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" tabindex="-1"><span
                            aria-hidden="true"><i class="fa fa-2x">×</i></span><span
                            class="sr-only">Close</span></button>
                    <h4 class="modal-title" id="mModalLabel">Add Product Manually</h4>
                </div>
                <div class="modal-body" id="pr_popover_content">
                    <form class="form-horizontal" role="form">
                        <div class="form-group">
                            <label for="mcode" class="col-sm-4 control-label">Product Code *</label>

                            <div class="col-sm-8">
                                <input type="text"
                                    class="form-control kb-text ui-keyboard-input ui-widget-content ui-corner-all"
                                    id="mcode" aria-haspopup="true" role="textbox">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="mname" class="col-sm-4 control-label">Product Name *</label>

                            <div class="col-sm-8">
                                <input type="text"
                                    class="form-control kb-text ui-keyboard-input ui-widget-content ui-corner-all"
                                    id="mname" aria-haspopup="true" role="textbox">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="mtax" class="col-sm-4 control-label">Product Tax *</label>

                            <div class="col-sm-8">
                                <div class="select2-container form-control pos-input-tip" id="s2id_mtax"
                                    style="width:100%;"><a href="javascript:void(0)"
                                        class="select2-choice select2-default" tabindex="-1"> <span
                                            class="select2-chosen" id="select2-chosen-8"></span><abbr
                                            class="select2-search-choice-close"></abbr> <span class="select2-arrow"
                                            role="presentation"><b role="presentation"></b></span></a><label
                                        for="s2id_autogen8" class="select2-offscreen">Product Tax *</label><input
                                        class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                        role="button" aria-labelledby="select2-chosen-8" id="s2id_autogen8">
                                    <div class="select2-drop select2-display-none select2-with-searchbox">
                                        <div class="select2-search"> <label for="s2id_autogen8_search"
                                                class="select2-offscreen">Product Tax *</label> <input type="text"
                                                autocomplete="off" autocorrect="off" autocapitalize="off"
                                                spellcheck="false" class="select2-input" role="combobox"
                                                aria-expanded="true" aria-autocomplete="list"
                                                aria-owns="select2-results-8" id="s2id_autogen8_search"
                                                placeholder=""> </div>
                                        <ul class="select2-results" role="listbox" id="select2-results-8"> </ul>
                                    </div>
                                </div><select name="mtax" id="mtax" class="form-control pos-input-tip"
                                    style="width: 100%; display: none;" tabindex="-1" title="Product Tax *">
                                    <option value="" selected="selected"></option>
                                    <option value="1">No Tax</option>
                                    <option value="2">VAT @10%</option>
                                    <option value="3">GST @6%</option>
                                    <option value="4">VAT @20%</option>
                                    <option value="5">VAT@2</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="mquantity" class="col-sm-4 control-label">Quantity *</label>

                            <div class="col-sm-8">
                                <input type="text"
                                    class="form-control kb-pad ui-keyboard-input ui-widget-content ui-corner-all"
                                    id="mquantity" aria-haspopup="true" role="textbox">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="mdiscount" class="col-sm-4 control-label">Product Discount</label>

                            <div class="col-sm-8">
                                <input type="text"
                                    class="form-control kb-pad ui-keyboard-input ui-widget-content ui-corner-all"
                                    id="mdiscount" aria-haspopup="true" role="textbox">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="mprice" class="col-sm-4 control-label">Unit Price *</label>

                            <div class="col-sm-8">
                                <input type="text"
                                    class="form-control kb-pad ui-keyboard-input ui-widget-content ui-corner-all"
                                    id="mprice" aria-haspopup="true" role="textbox">
                            </div>
                        </div>
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr>
                                    <th style="width:25%;">Net Unit Price</th>
                                    <th style="width:25%;"><span id="mnet_price"></span></th>
                                    <th style="width:25%;">Product Tax</th>
                                    <th style="width:25%;"><span id="mpro_tax"></span></th>
                                </tr>
                            </tbody>
                        </table>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="addItemManually"
                        tabindex="-1">Submit</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade in" id="sckModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" tabindex="-1"><span
                            aria-hidden="true">
                            <i class="fa fa-2x">×</i></span><span class="sr-only">Close</span>
                    </button>
                    <button type="button" class="btn btn-xs btn-default no-print pull-right"
                        style="margin-right:15px;" onclick="window.print();" tabindex="-1">
                        <i class="fa fa-print"></i> Print </button>
                    <h4 class="modal-title" id="mModalLabel">Shortcut Keys</h4>
                </div>
                <div class="modal-body" id="pr_popover_content">
                    <table class="table table-bordered table-striped table-condensed table-hover"
                        style="margin-bottom: 0px;">
                        <thead>
                            <tr>
                                <th>Shortcut Keys</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Ctrl+F3</td>
                                <td>Focus Add Item Input</td>
                            </tr>
                            <tr>
                                <td>Ctrl+Shift+M</td>
                                <td>Add Manual Item to Sale</td>
                            </tr>
                            <tr>
                                <td>Ctrl+Shift+C</td>
                                <td>Customer Input</td>
                            </tr>
                            <tr>
                                <td>Ctrl+Shift+A</td>
                                <td>Add Customer</td>
                            </tr>
                            <tr>
                                <td>Ctrl+F11</td>
                                <td>Toggle Categories Slider</td>
                            </tr>
                            <tr>
                                <td>Ctrl+F12</td>
                                <td>Toggle Subcategories Slider</td>
                            </tr>
                            <tr>
                                <td>F4</td>
                                <td>Cancel Sale</td>
                            </tr>
                            <tr>
                                <td>F7</td>
                                <td>Suspend Sale</td>
                            </tr>
                            <tr>
                                <td>F9</td>
                                <td>Print items list</td>
                            </tr>
                            <tr>
                                <td>F8</td>
                                <td>Finalize Sale</td>
                            </tr>
                            <tr>
                                <td>Ctrl+F1</td>
                                <td>Today's Sale</td>
                            </tr>
                            <tr>
                                <td>Ctrl+F2</td>
                                <td>Open Suspended Sales</td>
                            </tr>
                            <tr>
                                <td>Ctrl+F10</td>
                                <td>Close Register</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade in" id="dsModal" tabindex="-1" role="dialog" aria-labelledby="dsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true" tabindex="-1">
                        <i class="fa fa-2x">×</i>
                    </button>
                    <h4 class="modal-title" id="dsModalLabel">Edit Order Discount</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="order_discount">Order Discount</label>
                        <input type="text" name="order_discount" value="0" min="0"
                            class="form-control kb-pad ui-keyboard-input ui-widget-content ui-corner-all"
                            id="order_discount" onclick="orderDiscountNull()">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" id="updateOrderDiscount" onClick="calculateTaxShippingDiscount()"
                        class="btn btn-primary" tabindex="-1">Update</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade in" id="sModal" tabindex="-1" role="dialog" aria-labelledby="sModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true" tabindex="-1">
                        <i class="fa fa-2x">×</i>
                    </button>
                    <h4 class="modal-title" id="sModalLabel">Shipping</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="shipping_input">Shipping</label>
                        <input type="text" name="shipping_charge" value="0"
                            class="form-control kb-pad ui-keyboard-input ui-widget-content ui-corner-all"
                            id="shipping_charge" onclick="shippingNull()">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" id="updateShipping" onclick="calculateTaxShippingDiscount()"
                        class="btn btn-primary" tabindex="-1">Update</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade in" id="txModal" tabindex="-1" role="dialog" aria-labelledby="txModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true"
                        tabindex="-1"><i class="fa fa-2x">×</i>
                    </button>
                    <h4 class="modal-title" id="txModalLabel">Edit Order Tax</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="taxes_id">Order Tax</label>
                        <select name="taxes_id" id="taxes_id" class="form-control pos-input-tip">
                            <option value="">No Tax</option>
                            @foreach ($data['taxes'] as $item)
                                <option value="{{ $item->id }}">{{ $item->rate }}</option>
                            @endforeach
                        </select>
                        <input type="hidden" name="taxes_value" id="tax_value" value="">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" id="updateOrderTax" onClick="calculateTaxShippingDiscount()"
                        class="btn btn-primary" tabindex="-1">Update</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade in" id="susModal" tabindex="-1" role="dialog" aria-labelledby="susModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true"
                        tabindex="-1"><i class="fa fa-2x">×</i></button>
                    <h4 class="modal-title" id="susModalLabel">Suspend Sale</h4>
                </div>
                <div class="modal-body">
                    <p>Please type reference note and submit to suspend this sale</p>

                    <div class="form-group">
                        <label for="reference_note">Reference Note</label> <input type="text" name="reference_note"
                            value=""
                            class="form-control kb-text ui-keyboard-input ui-widget-content ui-corner-all"
                            id="reference_note" aria-haspopup="true" role="textbox">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" id="suspend_sale" class="btn btn-primary" tabindex="-1">Submit</button>
                </div>
            </div>
        </div>
    </div>
    <div id="order_tbl"><span id="order_span"></span>
        <table id="order-table" class="prT table table-striped" style="margin-bottom:0;" width="100%"></table>
    </div>
    <div id="bill_tbl"><span id="bill_span"></span>
        <table id="bill-table" width="100%" class="prT table table-striped" style="margin-bottom:0;"></table>
        <table id="bill-total-table" class="prT table" style="margin-bottom:0;" width="100%"></table>
        <span id="bill_footer"></span>
    </div>
    <div class="modal fade in" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true"></div>
    <div class="modal fade in" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2"
        aria-hidden="true"></div>
    <div id="modal-loading" style="display: none;">
        <div class="blackbg"></div>
        <div class="loader"></div>
    </div>
@endsection


@push('scripts')
    <script>
        $("#customer_id").select2();

        function productByChange(id, type) {
            // console.log(id);
            $.ajax({
                    url: '{{ URL::route('admin.pos.get_pos_product') }}',
                    type: 'GET',
                    data: {
                        id: id,
                        type: type
                    },
                })
                .done(function(data) {

                    $("#product-content").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })

        }
        $("#add_item").autocomplete({

            minLength: 2,
            source: function(request, response) {
                var warehouse_id = $('#warehouse_id').val();
                var customer_id = $('#customer_id').val();
                if (warehouse_id == '') {

                    alert('Please Select Warehouse');

                } else if (customer_id == '') {

                    alert('Please Select Customer');
                } else {
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.product.search_product') }}',
                        data: {
                            term: request.term
                        },
                        success: response,
                        dataType: 'json',
                        maxResults: 10,
                        delay: 100
                    });
                }
            },

            // response: function(event, ui){
            // ui.content.push({value: 'Near Me',data: 'Near Me',lat: '',lng: ''});
            // },
            //minLength: 2,
            autoFocus: true,
            open: function(event) {},
            close: function() {},
            focus: function(event, ui) {
                if (ui.item.total_item == 1) {
                    var product_id = ui.item.data;
                    var warehouse_id = $('#warehouse_id').val();
                    var customer_id = $('#customer_id').val();
                    var titems = parseInt($('#titem').val());
                    // console.log(titems);
                    // console.log(product_id);
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.pos.search_product_details') }}',
                        data: {
                            id: product_id,
                            warehouse_id: warehouse_id,
                            sale_quantity: 1,
                            customer_id: customer_id,
                            type: 1
                        },
                        success: function(response) {
                            // console.log(response);
                            $("#add_item").val('');
                            if (response.data == 0) {
                                alert(response.msg);
                            } else {
                                $('#cart_quantity').val(1);
                                var unit_price = response.price;
                                var offer_price = response.offer_price;
                                var quantity = response.quantity;
                                // var tax_rate = response.tax_rate;

                                var offer_start_date = Date.parse(response.offer_start_date);
                                var offer_end_date = Date.parse(response.offer_end_date);

                                if (offer_price > 0 && offer_start_date <= Date.now() &&
                                    offer_end_date >= Date.now()) {
                                    var discount = unit_price - offer_price;
                                    var sale_price = offer_price;
                                    // var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                    var sub_total = sale_price;
                                } else {
                                    var sale_price = unit_price;
                                    var discount = 0;
                                    // var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                    var sub_total = sale_price;
                                }
                                // console.log(sale_price);
                                var ckdup = $('#checkDuplicate_' + response.product_id + '').val();
                                if (ckdup) {
                                    var oldQty = $('#quantity_' + response.product_id + '').val();
                                    oldQty++;
                                    var total_amount = sale_price * oldQty;
                                    // alert(total_amount);
                                    $('#subTotal_' + response.product_id + '').html(total_amount);
                                    $('#quantity_' + response.product_id + '').val(oldQty);
                                    sales_get_total_amount_quantity();
                                } else {
                                    $('.ui-sortable').prepend(`<tr id="rowId_${response.product_id}">
                                        <td onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                            ${response.sku} - ${response.name}
                                            <input type="hidden" name="checkDuplicate" id="checkDuplicate_${response.product_id}" value="${response.product_id}">
                                        </td>
                                        <td class="text-center">
                                            ${sale_price}
                                            <input type="hidden" id="net_price_${response.product_id}" name="net_price" value="${sale_price}" class="form-control">
                                        </td>
                                        <td>
                                            <input type="number" name="quantity" id="quantity_${response.product_id}" value="1" min="0" max="${response.quantity}"  class="form-control"
                                            onKeyup="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})" onChange="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})">
                                        </td>
                                        <td class="text-right" id="subTotal_${response.product_id}">${sub_total}</td>
                                        <td style="width: 30px !important; text-align: center;">
                                            <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);" onClick="removeRow(${response.product_id})"><i>
                                        </td>
                                    </tr>`);
                                    var ntitems = titems + 1;
                                    $('#titems').html(ntitems);
                                    $('#titem').val(ntitems);

                                    sales_get_total_amount_quantity();
                                }
                            }
                            sales_get_total_amount_quantity();
                            $(event.target).autocomplete("close");
                        },
                        dataType: 'json',
                        maxResults: 10,
                        delay: 100
                    });
                }
            },
            open: function() {
                //$('.ui-autocomplete').prepend('<li class="ui-menu-item"><div id="ui-id-45644" tabindex="-1" style="color:#2eaae1;" class="ui-menu-item-wrapper" onclick="getLocation();"><i class="fas fa-location-arrow" style="margin-top:3px"></i> Near Me</div></li>');
            },
            select: function(event, ui) {
                var product_id = ui.item.data;
                var warehouse_id = $('#warehouse_id').val();
                var customer_id = $('#customer_id').val();
                var titems = parseInt($('#titem').val());
                // console.log(titems);
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.pos.search_product_details') }}',
                    data: {
                        id: product_id,
                        warehouse_id: warehouse_id,
                        sale_quantity: 1,
                        customer_id: customer_id,
                        type: 1
                    },
                    success: function(response) {
                        // console.log(response);
                        $("#add_item").val('');
                        if (response.data == 0) {
                            alert(response.msg);
                        } else {
                            $('#cart_quantity').val(1);
                            var unit_price = response.price;
                            var offer_price = response.offer_price;
                            var quantity = response.quantity;
                            // var tax_rate = response.tax_rate;

                            var offer_start_date = Date.parse(response.offer_start_date);
                            var offer_end_date = Date.parse(response.offer_end_date);

                            if (offer_price > 0 && offer_start_date <= Date.now() &&
                                offer_end_date >= Date.now()) {
                                var discount = unit_price - offer_price;
                                var sale_price = offer_price;
                                // var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                var sub_total = sale_price;
                            } else {
                                var sale_price = unit_price;
                                var discount = 0;
                                // var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                var sub_total = sale_price;
                            }
                            // console.log(response.id);
                            var ckdup = $('#checkDuplicate_' + response.product_id + '').val();
                            if (ckdup) {
                                var oldQty = $('#quantity_' + response.product_id + '').val();
                                oldQty++;
                                var total_amount = sale_price * oldQty;
                                // alert(total_amount);
                                $('#subTotal_' + response.product_id + '').html(total_amount);
                                $('#quantity_' + response.product_id + '').val(oldQty);
                                sales_get_total_amount_quantity();
                            } else {
                                $('.ui-sortable').prepend(`<tr id="rowId_${response.product_id}">
                                    <td onClick="productDetails(${response.product_id})" data-toggle="modal" data-target="#modalDetails">
                                        ${response.sku} - ${response.name}
                                        <input type="hidden" name="checkDuplicate" id="checkDuplicate_${response.product_id}" value="${response.product_id}">
                                    </td>
                                    <td class="text-center">
                                        ${sale_price}
                                        <input type="hidden" id="net_price_${response.product_id}" name="net_price" value="${sale_price}" class="form-control">
                                    </td>
                                    <td>
                                        <input type="number" name="quantity" id="quantity_${response.product_id}" value="1" min="0" max="${response.quantity}"  class="form-control"
                                        onKeyup="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})" onChange="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})">
                                    </td>
                                    <td class="text-right" id="subTotal_${response.product_id}">${sub_total}</td>
                                    <td style="width: 30px !important; text-align: center;">
                                        <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);" onClick="removeRow(${response.product_id})"><i>
                                    </td>
                                </tr>`);
                                var ntitems = titems + 1;
                                $('#titems').html(ntitems);
                                $('#titem').val(ntitems);

                                sales_get_total_amount_quantity();
                            }

                        }
                        sales_get_total_amount_quantity();
                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });

            }
        });

        function removeRow(id) {
            // console.log(id);
            var titems = parseInt(0);
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.pos.pos_product_delete') }}',
                data: {
                    product_id: id,
                },
                success: function(response) {
                    $('.ui-sortable').html('');
                    var total_qty = 0;
                    var total_sales_price = 0;
                    if (response == 0) {
                        // alert('ok');
                    } else {

                        // console.log(response);
                        $.each(response, function(key, value) {
                            $('#cart_quantity').val(1);
                            var unit_price = value.price;
                            var offer_price = value.offer_price;
                            var quantity = value.quantity;
                            var tax_rate = value.tax_rate;

                            var offer_start_date = Date.parse(value.offer_start_date);
                            var offer_end_date = Date.parse(value.offer_end_date);

                            if (offer_price > 0 && offer_start_date <= Date.now() &&
                                offer_end_date >=
                                Date.now()) {
                                var discount = unit_price - offer_price;
                                var sale_price = offer_price;
                                var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                var sub_total = sale_price;
                            } else {
                                var sale_price = unit_price;
                                var discount = 0;
                                var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                                var sub_total = sale_price;
                            }
                            // console.log(value.id);
                            $('.ui-sortable').prepend(`<tr id="rowId_${value.product_id}">
                                <td onClick="productDetails(${value.product_id})" data-toggle="modal" data-target="#modalDetails">
                                    ${value.sku} - ${value.name}<input type="hidden" name="checkDuplicate" id="checkDuplicate_${value.product_id}" value="${value.product_id}"></td>
                                <td class="text-center">
                                    ${sale_price}
                                    <input type="hidden" id="net_price_${value.product_id}" name="net_price" value="${sale_price}" class="form-control">
                                </td>
                                <td>
                                    <input type="number" name="quantity" id="quantity_${value.product_id}" value="${value.sale_quantity}" min="1" max="${value.quantity}" class="form-control" 
                                    onKeyup="maxMumQuentityCheck(${value.product_id},${value.warehouse_id})" onChange="maxMumQuentityCheck(${value.product_id},${value.warehouse_id})">
                                </td>
                                <td class="text-right" id="subTotal_${value.product_id}">${sub_total}</td>
                                <td style="width: 30px !important; text-align: center;">
                                    <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);" onClick="removeRow(${value.product_id})"><i>
                                </td>
                            </tr>`);

                            var ntitems = titems + 1;
                            $('#titems').html(ntitems);
                            $('#titem').val(ntitems);
                            // alert(value.sale_price);
                            total_qty = parseInt(total_qty) + parseInt(value.sale_quantity);
                            total_sales_price = parseInt(total_sales_price) + parseInt(value.price);
                        });
                        $("#total_sales_qty").html(total_qty);
                        $("#total_sales_price").html(total_sales_price);
                        sales_get_total_amount_quantity();
                    }
                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }


        function maxMumQuentityCheck(id, warehouse_id) {

            var max = parseInt($("#quantity_" + id + "").attr('max'));
            var min = parseInt($("#quantity_" + id + "").attr('min'));

            if ($("#quantity_" + id + "").val() > max) {
                $("#quantity_" + id + "").val(max);
                alert('Maximun Value is ' + max + '');
            } else if ($("#quantity_" + id + "").val() < min) {
                $("#quantity_" + id + "").val(min);

            }
            var quantity = $("#quantity_" + id + "").val();
            var sale_price = $("#net_price_" + id + "").val();
            // alert(sale_price);
            setTimeout(() => {

                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.pos.search_product_details') }}',
                    data: {
                        id: id,
                        warehouse_id: warehouse_id,
                        sale_price: sale_price,
                        sale_quantity: quantity,
                        type: 2
                    },
                    success: function(result) {
                        //alert('here');
                        var tier_quantity_three = result.tier_quantity_three;
                        var tier_quantity_two = result.tier_quantity_two;
                        var tier_quantity_one = result.tier_quantity_one;
                        var tax_rate = result.tax_rate;

                        var offer_start_date = Date.parse(result.offer_start_date);
                        var offer_end_date = Date.parse(result.offer_end_date);

                        if (quantity >= tier_quantity_three && tier_quantity_three > 0) {
                            var sale_price = result.tier_price_three;

                        } else if (quantity >= tier_quantity_two && tier_quantity_two > 0) {
                            var sale_price = result.tier_price_two;

                        } else if (quantity >= tier_quantity_one && tier_quantity_one > 0) {
                            var sale_price = result.tier_price_one;

                        } else {
                            // if (result.offer_price > 0 && offer_start_date <= Date.now() &&
                            //     offer_end_date >= Date.now()) {
                            //     var sale_price = result.offer_price;
                            // } else {
                            //     var sale_price = result.price;
                            // }
                            var sale_price = $("#net_price_" + id + "").val();

                        }
                        // alert(sale_price);

                        var unit_price = result.price;
                        var discount_price = (quantity * unit_price) - (sale_price * quantity);
                        var total_product_price = sale_price * quantity;
                        // var tax_value = Math.ceil((total_product_price / 100) * tax_rate);
                        var sub_total = total_product_price;
                        // alert(discount_price);
                        $("#net_price_" + id + "").val(sale_price);
                        $("#discount_" + id + "").html(discount_price);
                        $("#subTotal_" + id + "").html(sub_total);
                        // $("#tax_" + id + "").html(tax_value + '(' + tax_rate + ')');
                        sales_get_total_amount_quantity();
                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });
            }, 1000);
        }

        function sales_get_total_amount_quantity() {
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.pos.pos_get_total_amount_quantity') }}',
                data: {},
                success: function(result) {
                    // alert(result.sale_quantity);
                    $("#total_sales_qty").html(result.sale_quantity);
                    $("#sales_total_qty").val(result.sale_quantity);
                    // alert(result.sale_amount);
                    $("#total_sales_price").html(result.sale_amount);
                    $("#sub_total_amount").val(result.sale_amount);

                    $("#total").html(result.sale_amount);
                    $("#gtotal").html(result.sale_amount);
                    
                    calculateTaxShippingDiscount();
                    grandTotal();
                    paidAmount();

                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }

        function grandTotal() {
            var shipping_charge = $("#shipping_charge").val() ? $("#shipping_charge").val() : 0;
            var order_discount = $("#order_discount").val() ? $("#order_discount").val() : 0;
            var tax_value = $("#tax_value").val() ? $("#tax_value").val() : 0;
            var sub_total_amount = $('#sub_total_amount').val();
            var grand_total = (parseInt(sub_total_amount) + parseInt(shipping_charge) + parseInt(tax_value)) - parseInt(
                order_discount);
            $("#gtotal").html(grand_total);
            // $("#gtotal").html(sub_total_amount);
            // console.log('shipping_charge ' + shipping_charge);
            // console.log('order_discount ' + order_discount);

        }

        function paidAmount() {
            var paid = parseInt($('#paid').val());
            if ($('#paid').val().length === 0) {
                paid = 0;
            }
            var total_amount = parseInt($('#gtotal').html());
            // console.log(total_amount);
            var total_due = parseInt(total_amount - paid);

            if (paid <= total_amount) {
                $("#due").val(total_due);
            } else if (total_amount < paid) {
                alert('Paid Amount More Than Total Amount');
                $("#due").val(0);
            } else {
                $("#due").val(total_due);
            }

        }

        function calculateTaxShippingDiscount() {
            var tax = $("#taxes_id option:selected").text();
            if (tax == "No Tax") {
                tax_rate = parseInt(0);
            } else {
                tax_rate = parseInt(tax);
            }
            // alert(tax_rate);
            var sale_amount = $("#sub_total_amount").val();
            // console.log(sale_amount);
            var total_tax = Math.ceil((sale_amount * tax_rate) / 100);
            $("#ttax2").html(total_tax);
            $("#tax_value").val(total_tax);

            var shipping_charge = parseInt($("#shipping_charge").val());
            // console.log(shipping_charge);
            $("#tship").html(shipping_charge);

            var order_discount = parseInt($("#order_discount").val());
            // console.log(order_discount);
            $("#tds").html(order_discount);

            grandTotal();
            paidAmount();

        }

        function shippingNull() {
            document.getElementById("shipping_charge").value = "";
        }

        function orderDiscountNull() {
            document.getElementById("order_discount").value = "";
        }

        function set_null() {
            document.getElementById("add_item").value = "";
        }
    </script>
@endpush
