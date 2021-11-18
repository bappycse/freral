@extends('admin.layouts.master')

@section('title')
    Add Product
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Quotation</a></li>
                <li class="active">Add Quotation</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Quotation</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">

                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>
                    <form action="http://localhost/azanholesale/admin/quotes/add" data-toggle="validator" role="form"
                        enctype="multipart/form-data" method="post" accept-charset="utf-8" novalidate="novalidate"
                        class="bv-form"><button type="submit" class="bv-hidden-submit"
                            style="display: none; width: 0px; height: 0px;" tabindex="-1"></button>
                        <input type="hidden" name="token" value="d230a57cbe40deeb7fdc77cfbefd0d26">


                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="qudate">Date *</label> <input type="text" name="date" value=""
                                            class="form-control input-tip datetime" id="qudate" required="required"
                                            data-original-title="" title="" data-bv-field="date">
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="date"
                                            data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                            value</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="quref">Reference No</label> <input type="text" name="reference_no"
                                            value="" class="form-control input-tip" id="quref" data-original-title=""
                                            title="">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="qubiller">Biller *</label>
                                        <div class="select2-container form-control input-tip select" id="s2id_qubiller"
                                            style="width:100%;" data-original-title="" title=""><a href="javascript:void(0)"
                                                class="select2-choice" tabindex="-1"> <span class="select2-chosen"
                                                    id="select2-chosen-1">Rasel Mahmud- ES</span><abbr
                                                    class="select2-search-choice-close"></abbr> <span class="select2-arrow"
                                                    role="presentation"><b role="presentation"></b></span></a><label
                                                for="s2id_autogen1" class="select2-offscreen">Biller</label><input
                                                class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                                role="button" aria-labelledby="select2-chosen-1" id="s2id_autogen1">
                                            <div class="select2-drop select2-display-none select2-with-searchbox">
                                                <div class="select2-search"> <label for="s2id_autogen1_search"
                                                        class="select2-offscreen">Biller</label> <input type="text"
                                                        autocomplete="off" autocorrect="off" autocapitalize="off"
                                                        spellcheck="false" class="select2-input" role="combobox"
                                                        aria-expanded="true" aria-autocomplete="list"
                                                        aria-owns="select2-results-1" id="s2id_autogen1_search"
                                                        placeholder=""> </div>
                                                <ul class="select2-results" role="listbox" id="select2-results-1"> </ul>
                                            </div>
                                        </div><select name="biller" id="qubiller" data-placeholder="Select Biller"
                                            required="required" class="form-control input-tip select"
                                            style="width: 100%; display: none;" tabindex="-1" title=""
                                            data-original-title="Biller" data-bv-field="biller">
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
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="biller"
                                            data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                            value</small>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="qutax2">Order Tax *</label>
                                        <div class="select2-container form-control input-tip select" id="s2id_qutax2"
                                            style="width:100%;" data-original-title="" title=""><a href="javascript:void(0)"
                                                class="select2-choice" tabindex="-1"> <span class="select2-chosen"
                                                    id="select2-chosen-2">No Tax</span><abbr
                                                    class="select2-search-choice-close"></abbr> <span class="select2-arrow"
                                                    role="presentation"><b role="presentation"></b></span></a><label
                                                for="s2id_autogen2" class="select2-offscreen">Order Tax</label><input
                                                class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                                role="button" aria-labelledby="select2-chosen-2" id="s2id_autogen2">
                                            <div class="select2-drop select2-display-none select2-with-searchbox">
                                                <div class="select2-search"> <label for="s2id_autogen2_search"
                                                        class="select2-offscreen">Order Tax</label> <input type="text"
                                                        autocomplete="off" autocorrect="off" autocapitalize="off"
                                                        spellcheck="false" class="select2-input" role="combobox"
                                                        aria-expanded="true" aria-autocomplete="list"
                                                        aria-owns="select2-results-2" id="s2id_autogen2_search"
                                                        placeholder=""> </div>
                                                <ul class="select2-results" role="listbox" id="select2-results-2"> </ul>
                                            </div>
                                        </div><select name="order_tax" id="qutax2" data-placeholder="Select Order Tax"
                                            required="required" class="form-control input-tip select"
                                            style="width: 100%; display: none;" tabindex="-1" title=""
                                            data-original-title="Order Tax" data-bv-field="order_tax">
                                            <option value=""></option>
                                            <option value="1" selected="selected">No Tax</option>
                                            <option value="2">VAT @10%</option>
                                            <option value="3">GST @6%</option>
                                            <option value="4">VAT @20%</option>
                                            <option value="5">VAT@2</option>
                                        </select>
                                        <small class="help-block" data-bv-validator="notEmpty" data-bv-for="order_tax"
                                            data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                            value</small>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="qudiscount">Discount</label> <input type="text" name="discount" value=""
                                            class="form-control input-tip" id="qudiscount" data-original-title="" title="">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="qushipping">Shipping</label> <input type="text" name="shipping" value=""
                                            class="form-control input-tip" id="qushipping" data-original-title="" title="">

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="qustatus">Status</label>
                                        <div class="select2-container form-control input-tip" id="s2id_qustatus"
                                            data-original-title="" title=""><a href="javascript:void(0)"
                                                class="select2-choice" tabindex="-1"> <span class="select2-chosen"
                                                    id="select2-chosen-3">Pending</span><abbr
                                                    class="select2-search-choice-close"></abbr> <span class="select2-arrow"
                                                    role="presentation"><b role="presentation"></b></span></a><label
                                                for="s2id_autogen3" class="select2-offscreen">Status</label><input
                                                class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                                role="button" aria-labelledby="select2-chosen-3" id="s2id_autogen3">
                                            <div class="select2-drop select2-display-none select2-with-searchbox">
                                                <div class="select2-search"> <label for="s2id_autogen3_search"
                                                        class="select2-offscreen">Status</label> <input type="text"
                                                        autocomplete="off" autocorrect="off" autocapitalize="off"
                                                        spellcheck="false" class="select2-input" role="combobox"
                                                        aria-expanded="true" aria-autocomplete="list"
                                                        aria-owns="select2-results-3" id="s2id_autogen3_search"
                                                        placeholder=""> </div>
                                                <ul class="select2-results" role="listbox" id="select2-results-3"> </ul>
                                            </div>
                                        </div><select name="status" class="form-control input-tip" id="qustatus"
                                            tabindex="-1" title="" style="display: none;" data-original-title="Status">
                                            <option value="pending">Pending</option>
                                            <option value="sent">Sent</option>
                                        </select>

                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="qusupplier">Supplier</label>
                                        <div class="select2-container form-control" id="s2id_qusupplier"
                                            style="width:100%;"><a href="javascript:void(0)"
                                                class="select2-choice select2-default" tabindex="-1"> <span
                                                    class="select2-chosen" id="select2-chosen-8">Select Supplier</span><abbr
                                                    class="select2-search-choice-close"></abbr> <span class="select2-arrow"
                                                    role="presentation"><b role="presentation"></b></span></a><label
                                                for="s2id_autogen8" class="select2-offscreen">Supplier</label><input
                                                class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                                role="button" aria-labelledby="select2-chosen-8" id="s2id_autogen8">
                                            <div class="select2-drop select2-display-none select2-with-searchbox">
                                                <div class="select2-search"> <label for="s2id_autogen8_search"
                                                        class="select2-offscreen">Supplier</label> <input type="text"
                                                        autocomplete="off" autocorrect="off" autocapitalize="off"
                                                        spellcheck="false" class="select2-input" role="combobox"
                                                        aria-expanded="true" aria-autocomplete="list"
                                                        aria-owns="select2-results-8" id="s2id_autogen8_search"
                                                        placeholder=""> </div>
                                                <ul class="select2-results" role="listbox" id="select2-results-8"> </ul>
                                            </div>
                                        </div><input type="hidden" name="supplier" value="" id="qusupplier"
                                            class="form-control" style="width: 100%; display: none;"
                                            placeholder="Select Supplier" tabindex="-1" title="Supplier">
                                        <input type="hidden" name="supplier_id" value="" id="supplier_id"
                                            class="form-control">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="document">Attach Document</label> <span
                                            class="file-input file-input-new">
                                            <input id="document" type="file" data-browse-label="Browse ..." name="document"
                                                data-show-upload="false" data-show-preview="false"
                                                class="form-control file">
                                            {{-- <div class="input-group ">
                                                <div tabindex="-1" class="form-control file-caption  kv-fileinput-caption">
                                                    <div class="file-caption-name"></div>
                                                </div>
                                                <div class="input-group-btn">
                                                    <button type="button"
                                                        class="btn btn-default btn-danger fileinput-remove fileinput-remove-button"
                                                        tabindex="-1"><i class="fa fa-ban-circle"></i> Remove</button>

                                                    <div class="btn btn-primary btn-file"> <i
                                                            class="fa fa-folder-open"></i> &nbsp;Browse ... <input
                                                            id="document" type="file" data-browse-label="Browse ..."
                                                            name="document" data-show-upload="false"
                                                            data-show-preview="false" class="form-control file"></div>
                                                </div>
                                            </div> --}}
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="panel panel-warning">
                                        <div class="panel-heading">Please select these before adding any product</div>
                                        <div class="panel-body" style="padding: 5px;">

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="quwarehouse">Warehouse *</label>
                                                    <div class="select2-container form-control input-tip select"
                                                        id="s2id_quwarehouse" style="width:100%;" data-original-title=""
                                                        title=""><a href="javascript:void(0)" class="select2-choice"
                                                            tabindex="-1"> <span class="select2-chosen"
                                                                id="select2-chosen-4">Eurasia Supplies</span><abbr
                                                                class="select2-search-choice-close"></abbr> <span
                                                                class="select2-arrow" role="presentation"><b
                                                                    role="presentation"></b></span></a><label
                                                            for="s2id_autogen4"
                                                            class="select2-offscreen">Warehouse</label><input
                                                            class="select2-focusser select2-offscreen" type="text"
                                                            aria-haspopup="true" role="button"
                                                            aria-labelledby="select2-chosen-4" id="s2id_autogen4">
                                                        <div
                                                            class="select2-drop select2-display-none select2-with-searchbox">
                                                            <div class="select2-search"> <label for="s2id_autogen4_search"
                                                                    class="select2-offscreen">Warehouse</label> <input
                                                                    type="text" autocomplete="off" autocorrect="off"
                                                                    autocapitalize="off" spellcheck="false"
                                                                    class="select2-input" role="combobox"
                                                                    aria-expanded="true" aria-autocomplete="list"
                                                                    aria-owns="select2-results-4" id="s2id_autogen4_search"
                                                                    placeholder=""> </div>
                                                            <ul class="select2-results" role="listbox"
                                                                id="select2-results-4"> </ul>
                                                        </div>
                                                    </div><select name="warehouse" id="quwarehouse"
                                                        class="form-control input-tip select"
                                                        data-placeholder="Select Warehouse" required="required"
                                                        style="width: 100%; display: none;" tabindex="-1" title=""
                                                        data-original-title="Warehouse" data-bv-field="warehouse">
                                                        <option value=""></option>
                                                        <option value="6">Azan Wholesale</option>
                                                        <option value="7" selected="selected">Eurasia Supplies</option>
                                                        <option value="8">Shop Eurasia Supplies</option>
                                                        <option value="9">Eurasia SKS Shop</option>
                                                    </select>
                                                    <small class="help-block" data-bv-validator="notEmpty"
                                                        data-bv-for="warehouse" data-bv-result="NOT_VALIDATED"
                                                        style="display: none;">Please enter/select a value</small>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="qucustomer">Customer *</label>
                                                    <div class="input-group">
                                                        <div class="select2-container form-control input-tip"
                                                            id="s2id_qucustomer" title="" style="width:100%;"><a
                                                                href="javascript:void(0)"
                                                                class="select2-choice select2-default" tabindex="-1"> <span
                                                                    class="select2-chosen" id="select2-chosen-9">Select
                                                                    Customer</span><abbr
                                                                    class="select2-search-choice-close"></abbr> <span
                                                                    class="select2-arrow" role="presentation"><b
                                                                        role="presentation"></b></span></a><label
                                                                for="s2id_autogen9" class="select2-offscreen">Customer
                                                                *</label><input class="select2-focusser select2-offscreen"
                                                                type="text" aria-haspopup="true" role="button"
                                                                aria-labelledby="select2-chosen-9" id="s2id_autogen9">
                                                            <div
                                                                class="select2-drop select2-display-none select2-with-searchbox">
                                                                <div class="select2-search"> <label
                                                                        for="s2id_autogen9_search"
                                                                        class="select2-offscreen">Customer *</label> <input
                                                                        type="text" autocomplete="off" autocorrect="off"
                                                                        autocapitalize="off" spellcheck="false"
                                                                        class="select2-input" role="combobox"
                                                                        aria-expanded="true" aria-autocomplete="list"
                                                                        aria-owns="select2-results-9"
                                                                        id="s2id_autogen9_search" placeholder=""> </div>
                                                                <ul class="select2-results" role="listbox"
                                                                    id="select2-results-9"> </ul>
                                                            </div>
                                                        </div><input type="text" name="customer" value="" id="qucustomer"
                                                            data-placeholder="Select Customer" required="required"
                                                            class="form-control input-tip"
                                                            style="width: 100%; display: none;" data-original-title=""
                                                            title="Customer *" data-bv-field="customer" tabindex="-1">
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
                                                            <a href="http://localhost/azanholesale/admin/customers/add"
                                                                id="add-customer" class="external"
                                                                data-toggle="modal" data-target="#myModal" tabindex="-1">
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


                                <div class="col-md-12" id="sticker" style="width: 1261px; z-index: 2;">
                                    <div class="well well-sm">
                                        <div class="form-group" style="margin-bottom:0;">
                                            <div class="input-group wide-tip">
                                                <div class="input-group-addon"
                                                    style="padding-left: 10px; padding-right: 10px;">
                                                    <i class="fa fa-2x fa-barcode addIcon"></i>
                                                </div>
                                                <input type="text" name="add_item" value=""
                                                    class="form-control input-lg ui-autocomplete-input" id="add_item"
                                                    placeholder="Please add products to order list" autocomplete="off">
                                                <div class="input-group-addon"
                                                    style="padding-left: 10px; padding-right: 10px;">
                                                    <a href="#" id="addManually" class="tip" title=""
                                                        data-original-title="Add Product Manually" tabindex="-1"><i
                                                            class="fa fa-2x fa-plus-circle addIcon" id="addIcon"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-12">
                                    <div class="control-group table-group">
                                        <label class="table-label">Order Items *</label>

                                        <div class="controls table-controls">
                                            <table id="quTable"
                                                class="table items table-striped table-bordered table-condensed table-hover sortable_table">
                                                <thead>
                                                    <tr>
                                                        <th class="col-md-4">Product (Code - Name)</th>
                                                        <th class="col-md-1">Net Unit Price</th>
                                                        <th class="col-md-1">Quantity</th>
                                                        <th class="col-md-1">Discount</th>
                                                        <th class="col-md-2">Product Tax</th>
                                                        <th>Subtotal (<span class="currency">BDT</span>)
                                                        </th>
                                                        <th style="width: 30px !important; text-align: center;"><i
                                                                class="fa fa-trash-o"
                                                                style="opacity:0.5; filter:alpha(opacity=50);"></i></th>
                                                    </tr>
                                                </thead>
                                                <tbody class="ui-sortable"></tbody>
                                                <tfoot></tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <input type="hidden" name="total_items" value="" id="total_items" required="required"
                                    data-bv-field="total_items">

                                <div class="row" id="bt">
                                    <div class="col-sm-12">
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="qunote">Note</label>
                                                <div class="redactor_box">
                                                    <ul class="redactor_toolbar" id="redactor_toolbar_1">
                                                        <div class="redactor_dropdown redactor_dropdown_box_formatting"
                                                            style="display: none;"><a href="#" class=" redactor_dropdown_p"
                                                                tabindex="-1">Normal text</a><a href="#"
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
                                                                class="redactor_btn redactor_btn_unorderedlist"></a></li>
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
                                                    <div class="redactor_form-control redactor_editor"
                                                        contenteditable="true" dir="ltr" style="min-height: 100px;">
                                                        <p>​</p>
                                                    </div><textarea name="note" cols="40" rows="10" class="form-control"
                                                        id="qunote" style="margin-top: 10px; height: 100px; display: none;"
                                                        dir="ltr"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-sm-12">
                                    <div class="fprom-group"><input type="submit" name="add_quote" value="Submit"
                                            id="add_quote" class="btn btn-primary"
                                            style="padding: 6px 15px; margin:15px 0;">
                                        <button type="button" class="btn btn-danger" id="reset"
                                            tabindex="-1">Reset</button>
                                    </div>
                                </div>
                                <small class="help-block" data-bv-validator="notEmpty" data-bv-for="total_items"
                                    data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                    value</small>
                            </div>
                        </div>
                        <div id="bottom-total" class="well well-sm"
                            style="margin-bottom: 0px; position: fixed; bottom: 0px; width: 1261px; z-index: 2;">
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

            </div>
        </div>
    </div>
@endsection
