@extends('admin.layouts.master_pos')
@section('title')
    Pos Sales List
@endsection
@section('content')
    <div id="wrapper">
        @include('admin.partials.pos-header')
        <div id="content">
            <div class="c1">
                <div class="pos">
                    <div id="pos">
                        <form action="{{ route('admin.pos.store') }}" enctype="multipart/form-data" data-toggle="validator"
                            role="form" id="pos-sale-form" method="POST" accept-charset="utf-8"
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
                                                <a href="#" id="add-customer" class="external" data-toggle="modal"
                                                    data-target="#modalCustomerEdit" tabindex="-1">
                                                    <i class="fa fa-pencil" id="addIcon" style="font-size: 1.2em;"></i>
                                                </a>
                                            </div>
                                            <div class="input-group-addon no-print"
                                                style="padding: 2px 7px; border-left: 0;">
                                                <a href="#" id="view-customer" class="external" data-toggle="modal"
                                                    data-target="#customerModalView" tabindex="-1">
                                                    <i class="fa fa-eye" id="addIcon" style="font-size: 1.2em;"></i>
                                                </a>
                                            </div>
                                            <div class="input-group-addon no-print" style="padding: 2px 8px;">
                                                <a href="" id="add-customer" class="external" data-toggle="modal"
                                                    data-target="#modalCustomerADD" tabindex="-1">
                                                    <i class="fa fa-plus-circle" id="addIcon"
                                                        style="font-size: 1.5em;"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div style="clear:both;"></div>
                                    </div>
                                    <div class="no-print">
                                        <div class="form-group">
                                            <select name="warehouse_id" onchange="show_online_option();" id="warehouse_id" required="required"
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
										<div class="form-group" id="show_web_option">
                                            <select name="web_id" id="web_id" required="required"
                                                class="form-control pos-input-tip">
                                                    <option value="">Select Warehouse</option>
                                                    <option value="1">Savers Hall</option>
                                                    <option value="2">Eurasia Supplies</option>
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
									
                                    <span id="response_message"></span>
                                </div>
                                <div id="print">
                                    <div id="left-middle" style="height: 53vh; min-height: 400px;">
                                        <div id="product-list" style="height: 0px; min-height: 400px;"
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
                                                            $cart_quantity = 1;
                                                            $s_total = 0;
                                                            $totalItem = 0;
                                                        @endphp

                                                        @foreach (Session::get('pos_product_list') as $key => $value)
                                                            @php
                                                                $totalItem += 1;
                                                                $product_name = $value['name'];
                                                                $product_sku = $value['sku'];
                                                                $product_price = $value['price'];
                                                                $product_id = $value['product_id'];
                                                                $warehouse_id = $value['warehouse_id'];
                                                                $quantity = $value['quantity'];
                                                                $sale_quantity = $value['sale_quantity'];
                                                                
                                                                if ($value['offer_price'] > 0) {
                                                                    $total_sale = $value['offer_price'] * $value['sale_quantity'];
                                                                    $sub_total = $total_sale;
                                                                    $sale_price = $value['offer_price'];
                                                                
                                                                    $pr += $value['price'];
                                                                    $offer_pr += $value['offer_price'];
                                                                    $qty += $value['sale_quantity'];
                                                                    $s_total += $sub_total;
                                                                } else {
                                                                    $total_sale = $value['price'] * $value['sale_quantity'];
                                                                    $sub_total = $total_sale;
                                                                    $sale_price = $value['price'];
                                                                
                                                                    $pr += $value['price'];
                                                                    $offer_pr += $value['offer_price'];
                                                                    $qty += $value['sale_quantity'];
                                                                    $s_total += $sub_total;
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
                                                                    <i class="fa fa-times"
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
                                                            $cart_quantity = 0;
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

                                                        <input type="hidden" id="cart_quantity"
                                                            value="{{ $cart_quantity }}" name="cart_quantity">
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
                                                        <input type="hidden" name="taxes_value" id="tax_value" value="0">
                                                    </td>
                                                    <td style="padding: 5px 10px;">Discount <a href="#"
                                                            id="ppdiscount" tabindex="-1">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    </td>
                                                    <td class="text-right" style="padding: 5px 10px;font-weight:bold;">
                                                        <span id="tds">0.00</span>
                                                        <input type="hidden" name="ord_discount" id="ord_discount" value="0">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="padding: 5px 10px; border-top: 1px solid #666; border-bottom: 1px solid #333; font-weight:bold; background:#333; color:#FFF;"
                                                        colspan="2">
                                                        Shipping Charge <a href="#" id="pshipping" tabindex="-1">
                                                            <i class="fa fa-plus-square"></i>
                                                        </a>
                                                        <span id="tship"></span>
                                                        <input type="hidden" name="shipping" id="shipping" value="0">
                                                    </td>
                                                    <td class="text-right"
                                                        style="padding:5px 10px 5px 10px; font-size: 14px;border-top: 1px solid #666; border-bottom: 1px solid #333; font-weight:bold; background:#333; color:#FFF;"
                                                        colspan="2">
                                                        Total Payable: <span id="gtotal">{{ $s_total }}</span>
                                                    </td>
                                                    <input type="hidden" name="g_total" id="g_total"
                                                        value="{{ $s_total }}">
                                                    <input type="hidden" name="total_payment" id="total_payment"
                                                        value="0">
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
                                                            id="suspend" data-toggle="modal"
                                                            data-target="#suspendModal"
                                                            onclick="return checkSuspendValue()" tabindex="-1">
                                                            Suspend </button>
                                                        <a href="{{ route('admin.pos.session_destroy') }}"
                                                            class="btn btn-danger btn-block btn-flat" id="reset"
                                                            tabindex="-1">
                                                            Cancel </a>
                                                    </div>

                                                </div>
                                                <div class="col-xs-4" style="padding: 0;">
                                                    <div class="btn-group-vertical btn-block">
                                                        <button type="button" class="btn btn-info btn-block"
                                                            id="print_order" tabindex="-1">
                                                            Order </button>

                                                        <button type="button" class="btn btn-primary btn-block"
                                                            id="print_bill" tabindex="-1">
                                                            Bill </button>
                                                    </div>
                                                </div>
                                                <div class="col-xs-4" style="padding: 0;">
                                                    <button type="button" class="btn btn-success btn-block"
                                                        onclick="return checkValue()" id="payment" data-toggle="modal"
                                                        data-target="#paymentModal" style="height:67px;" tabindex="-1">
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

                                    </div>
                                </div>

                            </div>
                            <div class="modal fade in" id="suspendModal" tabindex="-1" role="dialog"
                                aria-labelledby="payModalLabel" aria-hidden="true">
                                <span id="suspendModalContent">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-hidden="true" tabindex="-1"><i class="fa fa-2x">×</i></button>
                                                <h4 class="modal-title" id="susModalLabel">Suspend Sale</h4>
                                            </div>
                                            <div class="modal-body">
                                                <p>Please type reference note and submit to suspend this sale</p>

                                                <div class="form-group">
                                                    <label for="reference_note">Reference Note</label>
                                                    <input type="text" name="reference_note" value=""
                                                        class="form-control" id="reference_note">
                                                </div>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-primary" tabindex="-1"
                                                    onclick="saveSuspend()">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </span>

                            </div>
                            <div class="modal fade in" id="paymentModal" tabindex="-1" role="dialog"
                                aria-labelledby="payModalLabel" aria-hidden="true">
                                <span id="paymentModalContent">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"
                                                    tabindex="-1"><span aria-hidden="true"><i
                                                            class="fa fa-2x">×</i></span><span
                                                        class="sr-only">Close</span></button>
                                                <h4 class="modal-title" id="payModalLabel">Finalize Sale</h4>
                                            </div>
                                            <div class="modal-body" id="payment_content">
                                                <div class="row">
                                                    <div class="col-md-10 col-sm-9">
                                                        <div class="form-group">
                                                            <label for="biller">Biller</label>
                                                            <select name="biller" class="form-control" id="posbiller"
                                                                required="required">
                                                                @foreach ($data['users'] as $user)
                                                                    <option value="{{ $user->id }}"
                                                                        {{ Auth::user()->id == $user->id ? 'selected' : '' }}>
                                                                        {{ $user->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="row">
                                                                <div class="col-sm-6">
                                                                    <textarea name="sale_note" id="sale_note" class="form-control" style="height: 100px;" placeholder="Sale Note"
                                                                        maxlength="250"></textarea>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <textarea name="staff_note" id="staff_note" class="form-control" style="height: 100px;" placeholder="Staff Note"
                                                                        maxlength="250"></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="clearfir"></div>
                                                        <div id="payments">
                                                            <div class="well well-sm well_1">
                                                                <div class="payment">
                                                                    <input type="hidden" id="increment_1"
                                                                        name="increment" value="1">
                                                                    <div class="row">
                                                                        <div class="col-sm-5">
                                                                            <div class="form-group">
                                                                                <label for="amount_1">Amount *</label>
                                                                                <input name="amount[]" type="number"
                                                                                    id="amount_1" value="0"
                                                                                    onkeyup="paymentCalculation(1)"
                                                                                    onclick="paymentCalculation(1)"
                                                                                    class="form-control" required>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-sm-5 col-sm-offset-1">
                                                                            <div class="form-group">
                                                                                <label for="paid_by_1">Paying by</label>
                                                                                <select name="paid_by[]" id="paid_by_1"
                                                                                    class="form-control paid_by"
                                                                                    onchange="payingBy(1)">
                                                                                    <option value="Cash">Cash</option>
                                                                                    <option value="Bkash">Bkash</option>
                                                                                    <option value="Nagad">Nagad</option>
                                                                                    <option value="Rocket">Rocket</option>
                                                                                    <option value="Gift Card">Gift Card
                                                                                    </option>
                                                                                    <option value="Credit Card">Credit Card
                                                                                    </option>
                                                                                    <option value="Cheque">Cheque</option>
                                                                                    <option value="Other">Other</option>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-sm-11">
                                                                            <span id="changable-field_1"></span>

                                                                            <input type="hidden" id="pcc_no_1"
                                                                                name="pcc_no[]" value="">
                                                                            <input type="hidden" id="pcc_holder_1"
                                                                                name="pcc_holder[]" value="">
                                                                            <input type="hidden" id="phone_1"
                                                                                name="phone[]" value="">
                                                                            <input type="hidden" id="cheque_no_1"
                                                                                name="cheque_no[]" value="">
                                                                            <input type="hidden" id="gift_card_no_1"
                                                                                name="gift_card_no[]" value="">
                                                                            <input type="hidden" id="mobile_banking_1"
                                                                                name="mobile_banking[]" value="">

                                                                            <div class="form-group">
                                                                                <label for="payment_note">Payment
                                                                                    Note</label>
                                                                                <textarea name="note[]" id="payment_note_1"
                                                                                    class="pa form-control kb-text payment_note ui-keyboard-input ui-widget-content ui-corner-all"
                                                                                    aria-haspopup="true" role="textbox"></textarea>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div id="multi-payment"></div>
                                                        <input type="hidden" name="total_payment_number"
                                                            id="total_payment_number" value="1">
                                                        <button type="button" class="btn btn-primary col-md-12 addButton"
                                                            onclick="addMorePayment()"><i class="fa fa-plus"></i> Add More
                                                            Payments</button>
                                                        <div style="clear:both; height:15px;"></div>
                                                        <div class="font16">
                                                            <table
                                                                class="table table-bordered table-condensed table-striped"
                                                                style="margin-bottom: 0;">
                                                                <tbody>
                                                                    <tr>
                                                                        <td width="25%">Total Items</td>
                                                                        <td width="25%" class="text-right">
                                                                            <span
                                                                                id="item_count">{{ $qty }}</span>
                                                                        </td>
                                                                        <td width="25%">Total Payable</td>
                                                                        <td width="25%" class="text-right">
                                                                            <span
                                                                                id="twt">{{ $s_total }}</span>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Paid</td>
                                                                        <td class="text-right">
                                                                            <span id="total_paying">0.00</span>
                                                                        </td>
                                                                        <td>Due</td>
                                                                        <td class="text-right">
                                                                            <span id="balance">{{ $s_total }}</span>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                            <div class="clearfix"></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2 col-sm-3 text-center">
                                                        <span style="font-size: 1.2em; font-weight: bold;">Quick
                                                            Cash</span>

                                                        <div class="btn-group btn-group-vertical">
                                                            <button type="button" class="btn btn-lg btn-info quick-cash"
                                                                id="quick-payable" tabindex="-1">0.00
                                                            </button>
                                                            <button type="button"
                                                                class="btn btn-lg btn-warning quick-cash"
                                                                tabindex="-1">10</button><button type="button"
                                                                class="btn btn-lg btn-warning quick-cash"
                                                                tabindex="-1">20</button><button type="button"
                                                                class="btn btn-lg btn-warning quick-cash"
                                                                tabindex="-1">50</button><button type="button"
                                                                class="btn btn-lg btn-warning quick-cash"
                                                                tabindex="-1">100</button><button type="button"
                                                                class="btn btn-lg btn-warning quick-cash"
                                                                tabindex="-1">500</button><button type="button"
                                                                class="btn btn-lg btn-warning quick-cash"
                                                                tabindex="-1">1000</button><button type="button"
                                                                class="btn btn-lg btn-warning quick-cash"
                                                                tabindex="-1">5000</button>
                                                            <button type="button" class="btn btn-lg btn-danger"
                                                                id="clear-cash-notes" tabindex="-1">Clear</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-block btn-lg btn-primary" id="submit-sale"
                                                    tabindex="-1">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </span>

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
                                                            onclick="addProduct({{ $item->id }})" title=""
                                                            class="btn-prni btn-default product pos-tip">
                                                            <img src="{{ @App::make('url')->to('/') . $item->productImage->image }}"
                                                                alt="{{ $item->name }}" class="img-rounded">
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
                                                        type="button" id="sellGiftCard" data-toggle="modal"
                                                        data-target="#gcModal" title=""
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
                    @if ($item->logo)
                        <img src="{{ @App::make('url')->to('/') . $item->logo }}" class="img-rounded img-thumbnail">
                    @else
                        <img src="{{ asset('admin/images') }}/no_image.png" class="img-rounded img-thumbnail">
                    @endif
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
                    @if ($item->cover_photo)
                        <img src="{{ @App::make('url')->to('/') . $item->cover_photo }}"
                            class="img-rounded img-thumbnail">
                    @else
                        <img src="{{ asset('admin/images') }}/no_image.png" class="img-rounded img-thumbnail">
                    @endif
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
                    @if ($item->cover_photo)
                        <img src="{{ @App::make('url')->to('/') . $item->cover_photo }}"
                            class="img-rounded img-thumbnail">
                    @else
                        <img src="{{ asset('admin/images') }}/no_image.png" class="img-rounded img-thumbnail">
                    @endif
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


    <div class="modal" id="cmModal" tabindex="-1" role="dialog" aria-labelledby="cmModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" tabindex="-1"><span aria-hidden="true">
                            <i class="fa fa-2x">×</i></span>
                        <span class="sr-only">Close</span>
                    </button>
                    <h4 class="modal-title" id="cmModalLabel"></h4>
                </div>
                <div class="modal-body" id="pr_popover_content">
                    <div class="form-group">
                        <label for="icomment">Comment</label>
                        <textarea name="comment" cols="40" rows="10" class="form-control" id="icomment" style="height:80px;"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="iordered">Ordered</label><select name="ordered" class="form-control" id="iordered">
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
                                <select name="ptax" id="ptax" class="form-control pos-input-tip">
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
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true" tabindex="-1"><i
                            class="fa fa-2x">×</i></button>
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
                            <input type="text" name="gccard_no" value="" class="form-control" id="gccard_no">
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
                        <input type="text" name="gccustomer" value="" class="form-control" id="gccustomer"
                            tabindex="-1" title="Customer" style="display: none;">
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
                                <select name="mtax" id="mtax" class="form-control pos-input-tip">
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
                    <button type="button" class="btn btn-primary" id="addItemManually" tabindex="-1">Submit</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade in" id="sckModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" tabindex="-1"><span aria-hidden="true">
                            <i class="fa fa-2x">×</i></span><span class="sr-only">Close</span>
                    </button>
                    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                        onclick="window.print();" tabindex="-1">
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
                        <label for="taxes">Order Tax</label>
                        <select name="taxes" id="taxes_id" class="form-control pos-input-tip">
                            <option value="">No Tax</option>
                            @foreach ($data['taxes'] as $item)
                                <option value="{{ $item->id }}">{{ $item->rate }}</option>
                            @endforeach
                        </select>
                        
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
                    <button type="button" class="btn btn-primary" tabindex="-1">Submit</button>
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

    {{-- Start Customer Modal --}}
    <div class="modal fade" id="modalCustomerADD" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Customer</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input
                        fields.</p>
                </div>

                <div class="modal-body mx-3 ">
                    <div class="md-form mb-4">
                        <label for="name">Name *</label>
                        <input type="text" name="name" id="name" class="form-control validate" required>
                        @error('name')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="md-form mb-4">
                        <label for="phone">Phone *</label>
                        <input type="text" name="phone" id="phone" class="form-control validate" required>
                        <span id="phone_error"></span>
                        @error('phone')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="md-form mb-4">
                        <label for="email">Email Address</label>
                        <input type="email" name="email" id="email" class="form-control validate">
                        <span id="email_error"></span>
                        @error('email')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="md-form mb-4">
                        <label for="address">Address</label>
                        <input type="text" name="address" id="address" Class="form-control validate">
                        @error('address')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-center">
                    <button class="btn btn-primary" onclick="saveCustomer()">Add Customer</button>
                </div>

            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    {{-- Start Edit Modal --}}
    <div class="modal fade" id="modalCustomerEdit">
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

                {{-- Start Update Modal --}}
                <div id="UpdateCustomerFormModal"> </div>
                <div class="modal-footer d-flex justify-content-center">
                    <button class="btn btn-primary" onclick="updateCustomer()">Update Customer</button>
                </div>
                {{-- End Update Modal --}}

            </div>
        </div>
    </div>
    {{-- End Edit Modal --}}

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
    </div>
    {{-- End Show Modal --}}
@endsection


@push('scripts')
    <script>
        $("#customer_id").select2();

        function productByChange(id, type) {
            // console.log(id);
            $.ajax({
                    url: '{{ URL::route('admin.pos.get_products') }}',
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
					if(warehouse_id==1){
						var web_id = $('#web_id').val();
					}else{
						var web_id=0;
					}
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
                            web_id: web_id,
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
								if(web_id==2){
									$('#cart_quantity').val(1);
									var unit_price = response.price_2;
									var offer_price = response.offer_price_2;
									var quantity = response.quantity;
									// var tax_rate = response.tax_rate;

									var offer_start_date = Date.parse(response.offer_start_date_2);
									var offer_end_date = Date.parse(response.offer_end_date_2);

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
												<i class="fa fa-times" style="opacity:0.5; filter:alpha(opacity=50);" onClick="removeRow(${response.product_id})"><i>
											</td>
										</tr>`);
										var ntitems = titems + 1;
										$('#titems').html(ntitems);
										$('#titem').val(ntitems);

										sales_get_total_amount_quantity();
									}
								}else{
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
												<i class="fa fa-times" style="opacity:0.5; filter:alpha(opacity=50);" onClick="removeRow(${response.product_id})"><i>
											</td>
										</tr>`);
										var ntitems = titems + 1;
										$('#titems').html(ntitems);
										$('#titem').val(ntitems);

										sales_get_total_amount_quantity();
									}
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
				if(warehouse_id==1){
					var web_id = $('#web_id').val();
				}else{
					var web_id=0;
				}
                var customer_id = $('#customer_id').val();
                var titems = parseInt($('#titem').val());
                // console.log(titems);
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.pos.search_product_details') }}',
                    data: {
                        id: product_id,
                        warehouse_id: warehouse_id,
                        web_id: web_id,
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
                                        <i class="fa fa-times" style="opacity:0.5; filter:alpha(opacity=50);" onClick="removeRow(${response.product_id})"><i>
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

        function addProduct(productId) {
            var product_id = productId;
            var warehouse_id = $('#warehouse_id').val();
			if(warehouse_id==1){
				var web_id = $('#web_id').val();
			}else{
				var web_id=0;
			}
            
            var customer_id = $('#customer_id').val();
            var titems = parseInt($('#titem').val());
            // console.log(titems);
            if (warehouse_id == '') {

                alert('Please Select Warehouse');

            } else if (customer_id == '') {

                alert('Please Select Customer');
            } else {
                if (warehouse_id && customer_id) {
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.pos.search_product_details') }}',
                        data: {
                            id: product_id,
                            warehouse_id: warehouse_id,
                            web_id: web_id,
                            sale_quantity: 1,
                            customer_id: customer_id,
                            type: 1
                        },
                        success: function(response) {
                            
                            $("#add_item").val('');
                            if (response.data == 0) {
                                alert(response.msg);
                            } else {
								if(web_id=2){
									$('#cart_quantity').val(1);
									var unit_price = response.price_2;
									var offer_price = response.offer_price_2;
									var quantity = response.quantity;

									var offer_start_date = Date.parse(response.offer_start_date_2);
									var offer_end_date = Date.parse(response.offer_end_date_2);

									if (offer_price > 0 && offer_start_date <= Date.now() &&
										offer_end_date >= Date.now()) {
										var discount = unit_price - offer_price;
										var sale_price = offer_price;
										var sub_total = sale_price;
									} else {
										var sale_price = unit_price;
										var discount = 0;
										var sub_total = sale_price;
									}
									var ckdup = $('#checkDuplicate_' + response.product_id + '').val();
									if (ckdup) {
										var oldQty = $('#quantity_' + response.product_id + '').val();
										oldQty++;
										var total_amount = sale_price * oldQty;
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
											<i class="fa fa-times" style="opacity:0.5; filter:alpha(opacity=50);" onClick="removeRow(${response.product_id})"><i>
										</td>
									</tr>`);
										var ntitems = titems + 1;
										$('#titems').html(ntitems);
										$('#titem').val(ntitems);

										sales_get_total_amount_quantity();
									}
								}else{
									$('#cart_quantity').val(1);
									var unit_price = response.price;
									var offer_price = response.offer_price;
									var quantity = response.quantity;

									var offer_start_date = Date.parse(response.offer_start_date);
									var offer_end_date = Date.parse(response.offer_end_date);

									if (offer_price > 0 && offer_start_date <= Date.now() &&
										offer_end_date >= Date.now()) {
										var discount = unit_price - offer_price;
										var sale_price = offer_price;
										var sub_total = sale_price;
									} else {
										var sale_price = unit_price;
										var discount = 0;
										var sub_total = sale_price;
									}
									var ckdup = $('#checkDuplicate_' + response.product_id + '').val();
									if (ckdup) {
										var oldQty = $('#quantity_' + response.product_id + '').val();
										oldQty++;
										var total_amount = sale_price * oldQty;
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
											<i class="fa fa-times" style="opacity:0.5; filter:alpha(opacity=50);" onClick="removeRow(${response.product_id})"><i>
										</td>
									</tr>`);
										var ntitems = titems + 1;
										$('#titems').html(ntitems);
										$('#titem').val(ntitems);

										sales_get_total_amount_quantity();
									}
								}
                                

                            }
                            sales_get_total_amount_quantity();
                        },
                        dataType: 'json',
                        maxResults: 10,
                        delay: 100
                    });
                }
            }
        }

        function removeRow(id) {
            // console.log(id);
            var titems = parseInt(0);
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.pos.product_delete') }}',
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
                                    <i class="fa fa-times" style="opacity:0.5; filter:alpha(opacity=50);" onClick="removeRow(${value.product_id})"><i>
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

                        $("#item_count").html(total_qty);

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
			if(warehouse_id==1){
				var web_id = $('#web_id').val();
			}else{
				var web_id=0;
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
                        web_id: web_id,
                        sale_price: sale_price,
                        sale_quantity: quantity,
                        type: 2
                    },
                    success: function(result) {
						if(web_id==2){
							var tier_quantity_three = result.tier_quantity_three;
							var tier_quantity_two = result.tier_quantity_two;
							var tier_quantity_one = result.tier_quantity_one;
							var tax_rate = result.tax_rate;

							var offer_start_date = Date.parse(result.offer_start_date_2);
							var offer_end_date = Date.parse(result.offer_end_date_2);

							if (quantity >= tier_quantity_three && tier_quantity_three > 0) {
								var sale_price = result.tier_price_three;

							} else if (quantity >= tier_quantity_two && tier_quantity_two > 0) {
								var sale_price = result.tier_price_two;

							} else if (quantity >= tier_quantity_one && tier_quantity_one > 0) {
								var sale_price = result.tier_price_one;

							} else {
								
								var sale_price = $("#net_price_" + id + "").val();

							}
							var unit_price = result.price_2;
							var discount_price = (quantity * unit_price) - (sale_price * quantity);
							var total_product_price = sale_price * quantity;
							var sub_total = total_product_price;
							$("#net_price_" + id + "").val(sale_price);
							$("#discount_" + id + "").html(discount_price);
							$("#subTotal_" + id + "").html(sub_total);
						}else{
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
								
								var sale_price = $("#net_price_" + id + "").val();

							}
							var unit_price = result.price;
							var discount_price = (quantity * unit_price) - (sale_price * quantity);
							var total_product_price = sale_price * quantity;
							var sub_total = total_product_price;
							$("#net_price_" + id + "").val(sale_price);
							$("#discount_" + id + "").html(discount_price);
							$("#subTotal_" + id + "").html(sub_total);
						}
                        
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
                url: '{{ URL::route('admin.pos.get_total_amount_quantity') }}',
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
                    $("#g_total").val(result.sale_amount);

                    $("#item_count").html(result.sale_quantity);
                    $("#twt").html(result.sale_amount);
                    $("#balance").html(result.sale_amount);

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
            $("#g_total").val(grand_total);
            $("#twt").html(grand_total);
            $("#balance").html(grand_total);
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
            $("#shipping").val(shipping_charge);

            var order_discount = parseInt($("#order_discount").val());
            // console.log(order_discount);
            $("#tds").html(order_discount);
            $("#ord_discount").val(order_discount);

            grandTotal();
            paidAmount();

        }

        function checkValue() {
            var cart_quantity = $('#cart_quantity').val();
            if (cart_quantity == 0) {
                // alert('Select Mimimum One Product!');
                $('#paymentModalContent').html(
                    `<div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            <div class="modal-body">
                                <button type="button" class="bootbox-close-button close" data-dismiss="modal"
                                    aria-hidden="true">
                                    <i class="fa fa-2x">×</i>
                                </button>
                                <div class="bootbox-body">Please add product before payment. Thank you!</div>
                            </div>
                            <div class="modal-footer">
                                <button data-bb-handler="ok" type="button" data-dismiss="modal"
                                    class="btn btn-primary">OK</button>
                            </div>
                        </div>
                    </div>`
                );
                return false;
            }
        }

        function checkSuspendValue() {
            var cart_quantity = $('#cart_quantity').val();
            if (cart_quantity == 0) {
                // alert('Select Mimimum One Product!');
                $('#suspendModalContent').html(
                    `<div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            <div class="modal-body">
                                <button type="button" class="bootbox-close-button close" data-dismiss="modal"
                                    aria-hidden="true">
                                    <i class="fa fa-2x">×</i>
                                </button>
                                <div class="bootbox-body">Please add product before payment. Thank you!</div>
                            </div>
                            <div class="modal-footer">
                                <button data-bb-handler="ok" type="button" data-dismiss="modal"
                                    class="btn btn-primary">OK</button>
                            </div>
                        </div>
                    </div>`
                );
                return false;
            }
        }

        function saveSuspend() {
            var reference_note = $('#reference_note').val();
            var customer_id = $('#customer_id').val();
            var warehouse_id = $('#warehouse_id').val();
            var sales_total_qty = $('#sales_total_qty').val();
            var g_total = $('#g_total').val();
            // console.log(reference_note);
            $.ajax({
                type: "get",
                url: "{{ route('admin.pos.suspend_store') }}",
                data: {
                    reference_note,
                    customer_id,
                    warehouse_id,
                    sales_total_qty,
                    g_total,
                },
                dataType: "json",
                success: function(response) {
                    console.log(response.html);
                    $('#suspendModal').modal('hide');
                    $('#response_message').html(response.html);
                    window.location.reload();
                }
            });
        }

        function removePaymentSection(i) {

            // var currentPayment = parseInt($('#total_payment').val());
            // var minusPayment = parseInt($('#amount_' + i).val());

            // netPayment = currentPayment - minusPayment;

            // $('#total_payment').val(netPayment);
            // $('#total_paying').html(netPayment);

            // var grand_total = parseInt($('#g_total').val());
            // var balance = 0;
            // balance = grand_total - netPayment;
            // $('#balance').html(balance);

            $('.well_' + i).remove();
            $('#close_' + i).remove();
            var total_payment_number = $('#total_payment_number').val();
            $('#total_payment_number').val(parseInt(total_payment_number)-1);
            paymentCalculation(1);
        }

        var inc = 1;

        function addMorePayment() {
            var totalPayment = 0;
            for (let index = 1; index <= inc; index++) {
                totalPayment = parseInt($('#amount_'+index+'').val());
                // alert(totalPayment);
                if (!totalPayment) {
                    alert('Please add amount value!!');
                    return false;
                }
            }
            inc++;
            // alert(inc);
            $('#multi-payment').append(
                `<button type="button"  id="close_${inc}" onClick="removePaymentSection(${inc})" class="close close-payment" style="margin: -10px 0px 0 0;">
                        <i class="fa fa-2x">×</i>
                </button>
                <div class="well well-sm well_${inc}">
                    <div class="payment">
                        <input type="hidden" id="increment_${inc}" name="increment" value="${inc}">
                        <div class="row">
                            <div class="col-sm-5">
                                <div class="form-group">
                                    <label for="amount_${inc}">Amount *</label>
                                    <input name="amount[]" type="number" id="amount_${inc}" onkeyup="paymentCalculation(${inc})" 
                                    onclick="paymentCalculation(${inc})" class="form-control"  value="0" required>
                                </div>
                            </div>
                            <div class="col-sm-5 col-sm-offset-1">
                                <div class="form-group">
                                    <label for="paid_by_${inc}">Paying by</label>
                                    <select name="paid_by[]" id="paid_by_${inc}" onchange="payingBy(${inc})"
                                        class="form-control paid_by">
                                        <option value="Cash">Cash</option>
                                        <option value="Bkash">Bkash</option>
                                        <option value="Nagad">Nagad</option>
                                        <option value="Rocket">Rocket</option>
                                        <option value="Gift Card">Gift Card</option>
                                        <option value="Credit Card">Credit Card</option>
                                        <option value="Cheque">Cheque</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-11">
                                <div class="form-group">
                                    <span id="changable-field_${inc}"></span>

                                    <label for="payment_note">Payment Note</label>
                                    <textarea name="note[]" id="payment_note_${inc}"
                                        class="pa form-control kb-text payment_note ui-keyboard-input ui-widget-content ui-corner-all"
                                        aria-haspopup="true" role="textbox"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`
            );
            var total_payment_number = $('#total_payment_number').val();
            $('#total_payment_number').val(parseInt(total_payment_number)+1);
            // console.log(total_number_payment);
        }

        function payingBy(inc) {
            var paid_by = document.getElementById('paid_by_' + inc).value;
            // alert(paid_by);
            var ht = '';
            if (paid_by == 'Credit Card') {
                ht = `<div class="pcc_${inc}">
                        <div class="form-group">
                            <input name="pcc_no[]" type="text" id="pcc_no_${inc}" class="form-control" placeholder="Credit Card No" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input name="pcc_holder[]" type="text" id="pcc_holder_${inc}" class="form-control" placeholder="Holder Name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" name="phone[]" id="phone_${inc}" class="form-control" placeholder="Phone Number" required>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" id="cheque_no_${inc}" name="cheque_no[]" value="">
                        <input type="hidden" id="gift_card_no_${inc}" name="gift_card_no[]" value="">
                        <input type="hidden" id="mobile_banking_${inc}" name="mobile_banking[]" value="">
                    </div>`;
                $("#changable-field_" + inc).html(ht);
            } else if (paid_by == 'Cheque') {
                ht = `<div class="pcheque_${inc}">
                        <div class="form-group">
                            <label for="cheque_no_${inc}">Cheque No *</label>
                            <input name="cheque_no[]" type="text" id="cheque_no_${inc}" class="form-control cheque_no" required>
                        </div>
                        <input type="hidden" id="pcc_no_${inc}" name="pcc_no[]" value="">
                        <input type="hidden" id="pcc_holder_${inc}" name="pcc_holder[]" value="">
                        <input type="hidden" id="phone_${inc}" name="phone[]" value="">
                        <input type="hidden" id="gift_card_no_${inc}" name="gift_card_no[]" value="">
                        <input type="hidden" id="mobile_banking_${inc}" name="mobile_banking[]" value="">
                    </div>`;
                $("#changable-field_" + inc).html(ht);
            } else if (paid_by == 'Gift Card') {
                ht = `<div class="form-group gc_${inc}">
                            <label for="gift_card_no_${inc}">Gift Card No *</label>
                            <input name="gift_card_no[]" type="text" id="gift_card_no_${inc}"
                                class="pa form-control" required>
                            <input type="hidden" id="pcc_no_${inc}" name="pcc_no[]" value="">
                            <input type="hidden" id="pcc_holder_${inc}" name="pcc_holder[]" value="">
                            <input type="hidden" id="phone_${inc}" name="phone[]" value="">
                            <input type="hidden" id="cheque_no_${inc}" name="cheque_no[]" value="">
                            <input type="hidden" id="mobile_banking_${inc}" name="mobile_banking[]" value="">
                        </div>`;
                $("#changable-field_" + inc).html(ht);
            } else if (paid_by == 'Bkash' || paid_by == 'Nagad' || paid_by == 'Rocket') {
                ht = `<div class="form-group">
                        <label for="mobile_banking__${inc}">Transaction No *</label>   
                        <input name="mobile_banking[]" type="number" id="mobile_banking_${inc}" class="form-control" placeholder="Enter Transaction Number" required>
                        <input type="hidden" id="pcc_no_${inc}" name="pcc_no[]" value="">
                        <input type="hidden" id="pcc_holder_${inc}" name="pcc_holder[]" value="">
                        <input type="hidden" id="phone_${inc}" name="phone[]" value="">
                        <input type="hidden" id="cheque_no_${inc}" name="cheque_no[]" value="">
                        <input type="hidden" id="gift_card_no_${inc}" name="gift_card_no[]" value="">
                    </div>`;
                $("#changable-field_" + inc).html(ht);
            } else {
                ht = ``;
                $("#changable-field_" + inc).html(ht);
            }
        }


        function paymentCalculation(i) {
            // alert(i);
            setTimeout(() => {
                var total_payment_number = $('#total_payment_number').val();
                var totalPayment = 0;
                for (let index = 1; index <= total_payment_number; index++) {
                    totalPayment+=parseInt($('#amount_'+index+'').val());
                }
                // alert(totalPayment);
                // $("input[class *= 'pa']").each(function() {
                //     totalPayment += +$(this).val();
                // });
                $(".pa").each(function() {
                    totalPayment += +$(this).val();
                });
                $('#total_payment').val(totalPayment);
                $('#total_paying').html(totalPayment);

                var grand_total = parseInt($('#g_total').val());
                var balance = parseInt(0);
                balance = grand_total - totalPayment;

                $('#balance').html(balance);

            }, 500);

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

        // For customer
        $("#phone").keyup(function() {
            var phone = $(this).val();

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.data') }}",
                data: {
                    table_name: 'customers',
                    colum_name: 'phone',
                    colum_value: phone
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function(res) {
                    // console.log(res);
                    if (res == 0) {
                        $("#phone_error").html(' ');
                    } else {
                        $("#phone_error").html('<b style="color:red;">' + 'It has already been used!' +
                            '</b><br/>');
                    }

                }
            });

        });

        function saveCustomer() {
            // $('#saleCuatomerForm').submit();
            var name = $('#name').val();
            var email = $('#email').val();
            var phone = $('#phone').val();
            var address = $('#address').val();
            $.ajax({
                type: "get",
                url: "{{ route('admin.customer.store_from_pos') }}",
                data: {
                    name,
                    email,
                    phone,
                    address,
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response);
                    // window.location.reload();
                    // $("#cform")[0].reset();
                    $('#modalCustomerADD').modal('hide');
                    $('#customer_section').html('');
                    $('#replace_customer_section').html(response.html);

                    document.getElementById('name').value = '';
                    document.getElementById('email').value = '';
                    document.getElementById('phone').value = '';
                    document.getElementById('address').value = '';
                }
            });
        }

        function getCustomer() {
            var customerId = $("#customer_id").children("option:selected").val();
            $("#getCustomerId").val(customerId);
            // alert(customerId);
            if (customerId == '' || customerId == null) {
                alert('Select Any Customer');
            } else {
                $.ajax({
                        url: '{{ URL::route('admin.customer.edit_store_from_pos', 'customerId') }}',
                        type: 'GET',
                        data: {
                            id: customerId
                        },

                    })

                    .done(function(data) {

                        $("#UpdateCustomerFormModal").html(data.html);
                        // console.log(data);

                    })
                    .fail(function(jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })

                $.ajax({
                        url: '{{ URL::route('admin.customers.show', 'customerId') }}',
                        type: 'GET',
                        data: {
                            id: customerId,

                        },

                    })

                    .done(function(data) {

                        $("#customer_details_content").html(data.html);
                        // console.log(data);

                    })
                    .fail(function(jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })
            }
        }

        function updateCustomer() {
            // $('#saleCuatomerForm').submit();
            var name = $('#edit_name').val();
            var email = $('#edit_email').val();
            var phone = $('#edit_phone').val();
            var password = $('#edit_password').val();
            var address = $('#edit_address').val();
            var district_id = $('#edit_district_id option:selected').val();
            var area_id = $('#edit_area_id option:selected').val();
            var zip = $('#edit_postal').val();
            var customer_id = $('#getCustomerId').val();
            $.ajax({
                type: "POST",
                url: "{{ route('admin.customer.update_store_from_sale') }}",
                data: {
                    id: customer_id,
                    name: name,
                    email: email,
                    phone: phone,
                    password: password,
                    address: address,
                    district_id: district_id,
                    area_id: area_id,
                    zip: zip

                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function(response) {
                    // console.log(response);
                    $('#modalCustomerEdit').modal('hide');
                    $('#customer_section').html('');
                    $('#replace_customer_section').html(response.html);
                }
            });
        }


        function getAreaEdit() {
            var district_id = $('#edit_district_id').val();
            // console.log(district_id_modal);
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response.area);
                    var ht = `<select class="form-control" name="area_id" id="edit_area_id" required>
                    <option value="">Selecet Area</option>`;
                    $.each(response.area, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        // console.log(value);
                    });
                    ht += `</select>`;
                    $('#ar_modal').hide();
                    $('#area_modal').html(ht);

                }
            });
        }
		
		function show_online_option(){
			var warehouse_id=$('#warehouse_id').val();
			var we_option_html=`<select name="web_id" id="web_id" required="required"
                                                class="form-control pos-input-tip">
                                                    <option value="">Select Warehouse</option>
                                                    <option value="1">Savers Hall</option>
                                                    <option value="2">Eurasia Supplies</option>
                                            </select>`;
			if(warehouse_id==1){
				$('#show_web_option').html(we_option_html);
			}else{
				$('#show_web_option').html('');
			}
		}
    </script>
@endpush
