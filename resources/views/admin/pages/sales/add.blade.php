@extends('admin.layouts.master')
@section('title')
    Add Sales
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Add Sales</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Sale</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">

                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>
                    <form action="{{ route('admin.sales.store') }}" enctype="multipart/form-data" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="order_date">Date</label>
                                        <input type="date" name="order_date" value="" class="form-control input-tip "
                                            id="order_date" required="required" data-bv-field="order_date" required>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="reference_no">Reference No</label>
                                        <input type="text" name="reference_no" value="" class="form-control input-tip"
                                            id="reference_no" required>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="biller_id">Biller </label>
                                        <select name="biller_id" required class="form-control input-tip select">
                                            <option value="24">{{ $billers->name }}</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="clearfix"></div>
                                <div class="col-md-12">
                                    <div class="panel panel-warning">
                                        <div class="panel-heading">Please select these before adding any product</div>
                                        <div class="panel-body" style="padding: 5px;">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="warehouse_id">Warehouse </label>
                                                    <select name="warehouse_id" id="warehouse_id" required="required"
                                                        class="form-control input-tip select">
                                                        @foreach ($warehouses as $warehouse)
                                                            <option value="{{ $warehouse->id }}">{{ $warehouse->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="">Customer </label>
                                                    <div class="input-group">
                                                        <select name="" id="customer_id" class="form-control select">
                                                            <option value="">Select Customer</option>
                                                            @foreach ($customers as $customer)
                                                                <option value="{{ $customer->id }}">
                                                                    {{ $customer->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="input-group-addon no-print"
                                                            style="padding: 2px 8px; border-left: 0;">
                                                            <a href="#" id="toogle-customer-read-attr"
                                                                class="external" tabindex="-1">
                                                                <i class="fa fa-pencil" id="addIcon"
                                                                    style="font-size: 1.2em;"></i>
                                                            </a>
                                                        </div>
                                                        <div class="input-group-addon no-print"
                                                            style="padding: 2px 7px; border-left: 0;">
                                                            <a href="#" id="view-customer" class="external"
                                                                data-toggle="modal" data-target="#myModal" tabindex="-1">
                                                                <i class="fa fa-eye" id="addIcon"
                                                                    style="font-size: 1.2em;"></i>
                                                            </a>
                                                        </div>
                                                        <div class="input-group-addon no-print" style="padding: 2px 8px;">
                                                            <a href="" id="add-customer" class="external"
                                                                data-toggle="modal" data-target="#modalCustomerADD"
                                                                tabindex="-1">
                                                                <i class="fa fa-plus-circle" id="addIcon"
                                                                    style="font-size: 1.2em;"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <small class="help-block" data-bv-validator="notEmpty"
                                                        data-bv-for="customer" data-bv-result="NOT_VALIDATED"
                                                        style="display: none;">Please enter/select a value</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>


                                <div class="col-md-12" id="sticker" style="width: 1197px; z-index: 2; top: 0px;">
                                    <div class="well well-sm">
                                        <div class="form-group" style="margin-bottom:0;">
                                            <div class="input-group wide-tip">
                                                <div class="input-group-addon"
                                                    style="padding-left: 10px; padding-right: 10px;">
                                                    <i class="fa fa-barcode addIcon fa-2x"></i>
                                                </div>
                                                <input type="text" name="add_item" value=""
                                                    class="form-control ui-autocomplete-input input-lg" id="add_item"
                                                    placeholder="Please add products to order list" autocomplete="on">
                                                <div class="input-group-addon"
                                                    style="padding-left: 10px; padding-right: 10px;">
                                                    <a href="#" id="addManually" class="tip" title=""
                                                        data-original-title="Add Product Manually" tabindex="-1">
                                                        <i class="fa fa-plus-circle addIcon fa-2x" id="addIcon"></i>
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
                                                class="table items table-striped table-bordered table-condensed table-hover sortable_table">
                                                <thead>
                                                    <tr>
                                                        <th class="col-md-4">Product (Code - Name)</th>
                                                        <th class="col-md-2">Serial No</th>
                                                        <th class="col-md-1">Unit Price</th>
                                                        <th class="col-md-1">Sale Price</th>
                                                        <th class="col-md-1">Quantity</th>
                                                        <th class="col-md-1">Discount</th>
                                                        <th class="col-md-1">Product Tax</th>
                                                        <th>
                                                            Subtotal (<span class="currency">BDT</span>)
                                                        </th>
                                                        <th style="width: 30px !important; text-align: center;">
                                                            <i class="fa fa-trash-o"
                                                                style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody class="ui-sortable"></tbody>
                                                <tfoot>
                                                    <tr id="tfoot" class="tfoot active">
                                                        <th colspan="2">Total</th>
                                                        <th class="text-center">0.00</th>
                                                        <th class="text-right">0.00</th>
                                                        <th class="text-right">0.00</th>
                                                        <th class="text-right">0.00</th>
                                                        <th class="text-right"></th>
                                                        <th class="text-right">0.00</th>
                                                        <th class="text-center"><i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);"></i></th>
                                                     </tr>
                                                    
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="taxes_value">Order Tax </label>
                                        <select name="taxes_value" required="required"
                                            class="form-control input-tip select">
                                            <option value="">No Tax</option>
                                            @foreach ($taxes as $tax)
                                                <option value="24">{{ $tax->rate }}</option>
                                            @endforeach


                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="discount_amount">Order Discount</label>
                                        <input type="text" name="discount_amount" value="" class="form-control input-tip">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="shipping_value">Shipping</label>
                                        <input type="text" name="shipping_value" value="" class="form-control input-tip"
                                            id="shipping_value">

                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="attachment">Attach Document</label> <span
                                            class="file-input file-input-new">
                                            <input type="file" data-browse-label="Browse ..." name="attachment"
                                                data-show-upload="false" data-show-preview="false"
                                                class="form-control file">
                                    </div>
                                    </span>
                                </div>
                            </div>

                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="sale_status">Sale Status</label>

                                    <select name="sale_status" required="required" class="form-control input-tip select">
                                        <option value=""></option>
                                        <option value="24">Rasel Mahmud- Azan</option>
                                        <option value="142" selected="selected">Rasel Mahmud- ES</option>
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
                                    <small class="help-block" data-bv-validator="notEmpty" data-bv-for="sale_status"
                                        data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                        value</small>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="payment_term">Payment Term</label>
                                    <input type="text" name="payment_term" value="" class="form-control tip"
                                        data-trigger="focus" data-placement="top" title=""
                                        data-original-title="Please type the number of days (integer) only">

                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label for="payment_status">Payment Status</label>
                                    <select name="payment_status" required class="form-control input-tip select">
                                        <option value=""></option>
                                        <option value="24">Rasel Mahmud- Azan</option>
                                        <option value="142" selected="selected">Rasel Mahmud- ES</option>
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

                                    <small class="help-block" data-bv-validator="notEmpty" data-bv-for="payment_status"
                                        data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                        value</small>
                                </div>
                            </div>
                            <div class="clearfix"></div>

                            <div id="payments" style="display: none;">
                                <div class="col-md-12">
                                    <div class="well well-sm well_1">
                                        <div class="col-md-12">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="payment_reference_no">Payment Reference No</label>
                                                        <input type="text" name="payment_reference_no" value=""
                                                            class="form-control tip" id="payment_reference_no"
                                                            data-original-title="" title="">
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="payment">
                                                        <div class="form-group ngc">
                                                            <label for="amount_1">Amount</label> <input name="amount-paid"
                                                                type="text" id="amount_1"
                                                                class="pa form-control kb-pad amount">
                                                        </div>
                                                        <div class="form-group gc" style="display: none;">
                                                            <label for="gift_card_no">Gift Card No</label> <input
                                                                name="gift_card_no" type="text" id="gift_card_no"
                                                                class="pa form-control kb-pad">

                                                            <div id="gc_details"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label for="paid_by_1">Paying by</label>
                                                        <div class="select2-container form-control paid_by"
                                                            id="s2id_paid_by_1"><a href="javascript:void(0)"
                                                                class="select2-choice" tabindex="-1"> <span
                                                                    class="select2-chosen"
                                                                    id="select2-chosen-7">Cash</span><abbr
                                                                    class="select2-search-choice-close"></abbr> <span
                                                                    class="select2-arrow" role="presentation"><b
                                                                        role="presentation"></b></span></a><label
                                                                for="s2id_autogen7" class="select2-offscreen">Paying
                                                                by</label><input class="select2-focusser select2-offscreen"
                                                                type="text" aria-haspopup="true" role="button"
                                                                aria-labelledby="select2-chosen-7" id="s2id_autogen7">
                                                            <div
                                                                class="select2-drop select2-display-none select2-with-searchbox">
                                                                <div class="select2-search"> <label
                                                                        for="s2id_autogen7_search"
                                                                        class="select2-offscreen">Paying by</label>
                                                                    <input type="text" autocomplete="off" autocorrect="off"
                                                                        autocapitalize="off" spellcheck="false"
                                                                        class="select2-input" role="combobox"
                                                                        aria-expanded="true" aria-autocomplete="list"
                                                                        aria-owns="select2-results-7"
                                                                        id="s2id_autogen7_search" placeholder="">
                                                                </div>
                                                                <ul class="select2-results" role="listbox"
                                                                    id="select2-results-7"> </ul>
                                                            </div>
                                                        </div><select name="paid_by" id="paid_by_1"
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
                                            <div class="clearfix"></div>
                                            <div class="pcc_1" style="display:none;">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <input name="pcc_no" type="text" id="pcc_no_1"
                                                                class="form-control" placeholder="Credit Card No">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <input name="pcc_holder" type="text" id="pcc_holder_1"
                                                                class="form-control" placeholder="Holder Name">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <div class="select2-container form-control pcc_type"
                                                                id="s2id_pcc_type_1"><a href="javascript:void(0)"
                                                                    class="select2-choice" tabindex="-1"> <span
                                                                        class="select2-chosen"
                                                                        id="select2-chosen-8">Visa</span><abbr
                                                                        class="select2-search-choice-close"></abbr>
                                                                    <span class="select2-arrow" role="presentation"><b
                                                                            role="presentation"></b></span></a><label
                                                                    for="s2id_autogen8"
                                                                    class="select2-offscreen"></label><input
                                                                    class="select2-focusser select2-offscreen" type="text"
                                                                    aria-haspopup="true" role="button"
                                                                    aria-labelledby="select2-chosen-8" id="s2id_autogen8">
                                                                <div
                                                                    class="select2-drop select2-display-none select2-with-searchbox">
                                                                    <div class="select2-search"> <label
                                                                            for="s2id_autogen8_search"
                                                                            class="select2-offscreen"></label> <input
                                                                            type="text" autocomplete="off" autocorrect="off"
                                                                            autocapitalize="off" spellcheck="false"
                                                                            class="select2-input" role="combobox"
                                                                            aria-expanded="true" aria-autocomplete="list"
                                                                            aria-owns="select2-results-8"
                                                                            id="s2id_autogen8_search" placeholder="">
                                                                    </div>
                                                                    <ul class="select2-results" role="listbox"
                                                                        id="select2-results-8"> </ul>
                                                                </div>
                                                            </div><select name="pcc_type" id="pcc_type_1"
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
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <input name="pcc_month" type="text" id="pcc_month_1"
                                                                class="form-control" placeholder="Month">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">

                                                            <input name="pcc_year" type="text" id="pcc_year_1"
                                                                class="form-control" placeholder="Year">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">

                                                            <input name="pcc_ccv" type="text" id="pcc_cvv2_1"
                                                                class="form-control" placeholder="CVV2">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="pcheque_1" style="display:none;">
                                                <div class="form-group"><label for="cheque_no_1">Cheque No</label>
                                                    <input name="cheque_no" type="text" id="cheque_no_1"
                                                        class="form-control cheque_no">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="payment_note_1">Payment Note</label>
                                                <div class="redactor_box">
                                                    <ul class="redactor_toolbar" id="redactor_toolbar_3">
                                                        <div class="redactor_dropdown redactor_dropdown_box_formatting"
                                                            style="display: none;"><a href="#" class=" redactor_dropdown_p"
                                                                tabindex="-1">Normal
                                                                text</a><a href="#"
                                                                class="redactor_format_pre redactor_dropdown_pre"
                                                                tabindex="-1">Code</a><a href="#"
                                                                class="redactor_format_h3 redactor_dropdown_h3"
                                                                tabindex="-1">Header 3</a><a href="#"
                                                                class="redactor_format_h4 redactor_dropdown_h4"
                                                                tabindex="-1">Header 4</a></div>
                                                        <li><a href="javascript:;" title="Formatting" tabindex="-1"
                                                                class="redactor_btn redactor_btn_formatting"></a></li>
                                                        <li class="redactor_separator"></li>
                                                        <li><a href="javascript:;" title="Align text to the left"
                                                                tabindex="-1"
                                                                class="redactor_btn redactor_btn_alignleft"></a></li>
                                                        <li><a href="javascript:;" title="Center text" tabindex="-1"
                                                                class="redactor_btn redactor_btn_aligncenter"></a></li>
                                                        <li><a href="javascript:;" title="Align text to the right"
                                                                tabindex="-1"
                                                                class="redactor_btn redactor_btn_alignright"></a></li>
                                                        <li><a href="javascript:;" title="Justify text" tabindex="-1"
                                                                class="redactor_btn redactor_btn_justify"></a></li>
                                                        <li class="redactor_separator"></li>
                                                        <li><a href="javascript:;" title="Bold" tabindex="-1"
                                                                class="redactor_btn redactor_btn_bold"></a></li>
                                                        <li><a href="javascript:;" title="Italic" tabindex="-1"
                                                                class="redactor_btn redactor_btn_italic"></a></li>
                                                        <li><a href="javascript:;" title="Underline" tabindex="-1"
                                                                class="redactor_btn redactor_btn_underline"></a></li>
                                                        <li class="redactor_separator"></li>
                                                        <li><a href="javascript:;" title="• Unordered List" tabindex="-1"
                                                                class="redactor_btn redactor_btn_unorderedlist"></a>
                                                        </li>
                                                        <li><a href="javascript:;" title="1. Ordered List" tabindex="-1"
                                                                class="redactor_btn redactor_btn_orderedlist"></a></li>
                                                        <li class="redactor_separator"></li>
                                                        <div class="redactor_dropdown redactor_dropdown_box_link"
                                                            style="display: none;"><a href="#"
                                                                class=" redactor_dropdown_link" tabindex="-1">Insert
                                                                link</a><a href="#" class=" redactor_dropdown_unlink"
                                                                tabindex="-1">Unlink</a></div>
                                                        <li><a href="javascript:;" title="Link" tabindex="-1"
                                                                class="redactor_btn redactor_btn_link"></a></li>
                                                        <li class="redactor_separator"></li>
                                                        <li><a href="javascript:;" title="HTML" tabindex="-1"
                                                                class="redactor_btn redactor_btn_html"></a></li>
                                                    </ul>
                                                    <div class="redactor_pa redactor_form-control redactor_kb-text redactor_payment_note redactor_editor"
                                                        contenteditable="true" dir="ltr" style="min-height: 100px;">
                                                        <p>?</p>
                                                    </div><textarea name="payment_note" id="payment_note_1"
                                                        class="pa form-control kb-text payment_note" dir="ltr"
                                                        style="display: none;"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                            </div>

                            <input type="hidden" name="total_items" value="" id="total_items" required="required"
                                data-bv-field="total_items">

                            <div class="row" id="bt">
                                <div class="col-md-12">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="sale_note">Sale Note</label>
                                            <div class="redactor_box">
                                                <textarea name="note" cols="40" rows="10" class="form-control"
                                                    id="sale_note" style="margin-top: 10px; height: 100px; display: none;"
                                                    dir="ltr">
                                                    </textarea>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="staff_note">Staff Note</label>
                                            <div class="redactor_box">
                                                <textarea name="staff_note" cols="40" rows="10" class="form-control"
                                                    id="staff_note" style="margin-top: 10px; height: 100px; display: none;"
                                                    dir="ltr"></textarea>
                                            </div>

                                        </div>
                                    </div>


                                </div>

                            </div>
                            <div class="col-md-12">
                                <div class="fprom-group"><input type="submit" name="add_sale" value="Submit" id=""
                                        class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;">
                                    <button type="button" class="btn btn-danger" id="reset" tabindex="-1">Reset</button>
                                </div>
                            </div>
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="total_items"
                                data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                value</small>
                        </div>
                </div>
                <div id="bottom-total" class="well well-sm"
                    style="margin-bottom: 0px; position: fixed; bottom: 0px; width: 1197px; z-index: 2;">
                    <table class="table table-bordered table-condensed totals" style="margin-bottom:0;">
                        <tbody>
                            <tr class="warning">
                                <td>Items <span class="totals_val pull-right" id="titems">0</span></td>
                                <td>Total <span class="totals_val pull-right" id="total">0.00</span></td>
                                <td>Order Discount <span class="totals_val pull-right" id="tds">0.00</span></td>
                                <td>Order Tax <span class="totals_val pull-right" id="ttax2">0.00</span></td>
                                <td>Shipping <span class="totals_val pull-right" id="tship">0.00</span></td>
                                <td>Grand Total <span class="totals_val pull-right" id="gtotal">0.00</span></td>
                            </tr>
                        </tbody>
                       
                    </table>
                </div>

                </form>
            </div>
            {{-- Start Insert Modal --}}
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
                        <form action="" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="modal-body mx-3 col-md-6">

                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="">Customer Group</label>
                                    <select name="" id="type" class="form-control">
                                        <option value="retailer">Gold</option>
                                        <option value="wholesaler">Sliver</option>
                                        <option value="shop">Platinum</option>
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="">Company</label>
                                    <input type="text" id="" name="" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="name">Name</label>
                                    <input type="text" name="name" id="name" class="form-control validate" required>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="">Vat Number</label>
                                    <input type="text" name="" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="">GST Number</label>
                                    <input type="text" name="" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="email">Email Address</label>
                                    <input type="email" name="email" id="email" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="phone">Phone</label>
                                    <input type="text" name="phone" id="phone" class="form-control validate" required>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="password">Password</label>
                                    <input type="password" name="password" id="password" class="form-control validate"
                                        value="12345">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="address">Address</label>
                                    <input type="text" name="address" id="address" Class="form-control validate" required>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="city">City</label>
                                    <input type="text" name="city" id="city" class="form-control validate" required>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="state">State</label>
                                    <input type="text" name="state" id="state" class="form-control validate">
                                </div>

                            </div>

                            <div class="modal-body mx-3 col-md-6">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="type">Price Group</label>
                                    <select name="type" id="type" class="form-control">
                                        <option value="retailer">Retailer</option>
                                        <option value="wholesaler">Wholesaler</option>
                                        <option value="shop">Shop</option>
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="">Postal Code</label>
                                    <input type="text" name="" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="country">Country</label>
                                    <input type="text" name="country" class="form-control validate" value="Bangladesh"
                                        readonly>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="">Customer Custom Field 1</label>
                                    <input type="text" name="" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="">Customer Custom Field 2</label>
                                    <input type="text" name="" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="">Customer Custom Field 3</label>
                                    <input type="text" name="" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="">Customer Custom Field 4</label>
                                    <input type="text" name="" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="">Customer Custom Field 5</label>
                                    <input type="text" name="" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="">Customer Custom Field 6</label>
                                    <input type="text" name="" class="form-control validate">
                                </div>

                            </div>
                            <div class="modal-footer">

                                <div class="modal-footer d-flex justify-content-center">
                                    <button class="btn btn-primary">Add Customer</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            {{-- End Insert Modal --}}
        </div>
    </div>
    </div>
@endsection
@push('scripts')
<script>
    $("#customer_id").select2();

    $("#add_item").autocomplete({

        minLength: 2,
        source: function(request, response) {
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

           
        },

        // response: function(event, ui){
        // ui.content.push({value: 'Near Me',data: 'Near Me',lat: '',lng: ''});
        // },
        //minLength: 2,
        autoFocus: true,
        open: function(event) {},
        close: function() {},
        focus: function(event, ui) {

        },
        open: function() {
            //$('.ui-autocomplete').prepend('<li class="ui-menu-item"><div id="ui-id-45644" tabindex="-1" style="color:#2eaae1;" class="ui-menu-item-wrapper" onclick="getLocation();"><i class="fas fa-location-arrow" style="margin-top:3px"></i> Near Me</div></li>');
        },
        select: function(event, ui) {



            var product_id = ui.item.data;
            var warehouse_id = $('#warehouse_id').val();
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.product.search_product_details') }}',
                data: {
                    id: product_id,
                    warehouse_id: warehouse_id
                },
                success: function(response) {
                    var unit_price = response.product_prices[0].price;
                    var offer_price = response.product_prices[0].offer_price;
                    var quantity = response.product_prices[0].quantity;
                    var tax_rate = response.tax_rate;



                    var offer_start_date = Date.parse(response.product_prices[0]
                        .offer_start_date);
                    var offer_end_date = Date.parse(response.product_prices[0].offer_end_date);

                    if (offer_price > 0 && offer_start_date <= Date.now() && offer_end_date >=
                        Date.now()) {
                        var discount = unit_price - offer_price;
                        var sale_price = offer_price;
                        var tax_value = Math.ceil((sale_price/100)*tax_rate);
                        var sub_total = sale_price+tax_value;
                    } else {
                        var sale_price = unit_price;
                        var discount = 0;
                        var tax_value = Math.ceil((sale_price/100)*tax_rate);
                        var sub_total = sale_price+tax_value;
                    }
                    $('.ui-sortable').prepend(` <tr>
                                                    <th class="col-md-4">${response.name}</th>
                                                    <th class="col-md-2"><input type="text" name="serial_no" id="serial_no_${response.id}" value="" class="form-control"></th>
                                                    <th class="col-md-1">${unit_price}</th>
                                                    <th class="col-md-1"><input type="number" id="net_price_${response.id}" name="net_price" value="${sale_price}" class="form-control"  ></th>
                                                    <th class="col-md-1"><input type="number" name="quantity" value="1" min="0" max="${response.product_prices[0].quantity}" onKeyup="maxMumQuentityCheck(${sale_price},${response.id},${response.product_prices[0].warehouse_id})" id="quantity_${response.id}" class="form-control" ></th>
                                                    <th class="col-md-1" id="discount_${response.id}">${discount}</th>
                                                    <th class="col-md-1" id="tax_${response.id}">${tax_value}(${tax_rate})</th>
                                                    <th id="subTotal_${response.id}">
                                                       ${sub_total}
                                                    </th>
                                                    <th style="width: 30px !important; text-align: center;">
                                                        <i class="fa fa-trash-o"
                                                            style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                    </th>
                                                </tr>
                                            `);
                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
            // $('#add_item').get(0).reset()
            // $('#add_item').trigger("reset");
            // document.querySelector("#add_item").value = "";
            // $(this).val('');
            // document.getElementById("#add_item").reset();  
            // $('#add_item').data().autocomplete.term = null;

        }
    });
    

    function maxMumQuentityCheck(salePrice,id,warehouse_id) {
        var max = parseInt($("#quantity_" + id + "").attr('max'));
        var min = parseInt($("#quantity_" + id + "").attr('min'));
        // alert('pk');
        if ($("#quantity_" + id + "").val() > max) {
            $("#quantity_" + id + "").val(max);
            alert('Maximun Value is ' + max + '');
        } else if ($("#quantity_"+ id + "").val() < min) {
            $("#quantity_"+id+"").val(min);
            
        }
        var quantity=$("#quantity_" + id + "").val();
        $.ajax({
                type: "get",
                url: '{{ URL::route('admin.product.search_product_details') }}',
                data: {
                    id: id,
                    warehouse_id: warehouse_id
                },
                success: function(result) {
                    //alert('here');
                    var tier_quantity_three = result.product_prices[0].tier_quantity_three;
                    var tier_quantity_two = result.product_prices[0].tier_quantity_two;
                    var tier_quantity_one = result.product_prices[0].tier_quantity_one;
                    if (quantity >= tier_quantity_three) {
                       var sale_price = result.product_prices[0].tier_price_three;
                    } else if (quantity >= tier_quantity_two) {
                       var sale_price = result.product_prices[0].tier_price_two;
                    } else if (quantity >= tier_quantity_one) {
                       var sale_price = result.product_prices[0].tier_price_one;
                    } else  {
                       var sale_price = salePrice;
                    }
                    //alert(sale_price);

                    var unit_price = result.product_prices[0].price;
                    var discount_price=quantity*unit_price-sale_price;
                    var sub_total = quantity*sale_price;
                    // alert(discount_price);
                    $("#net_price_" + id + "").val(sale_price);
                    $("#discount_" + id + "").html(discount_price);
                    $("#subTotal_" + id + "").html(sub_total);
                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        

    }

    
</script>

@endpush
