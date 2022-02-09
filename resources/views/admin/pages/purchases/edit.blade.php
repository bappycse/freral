@extends('admin.layouts.master')
@section('title')
    Purchase Edit
@endsection
@section('content')

    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="http://localhost/azanwholesale/" tabindex="-1">Home</a></li>
                <li><a href="http://localhost/azanwholesale/admin/purchases" tabindex="-1">Purchases</a></li>
                <li class="active">Edit Purchase</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 14/11/2021 18:13 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="alerts-con"></div>
            <script type="text/javascript">
                var count = 1,
                    an = 1,
                    po_edit = true,
                    product_variant = 0,
                    DT = 1,
                    DC = 'BDT',
                    shipping = 0,
                    product_tax = 0,
                    invoice_tax = 0,
                    total_discount = 0,
                    total = 0,
                    tax_rates = [{
                        "id": "1",
                        "name": "No Tax",
                        "code": "NT",
                        "rate": "0.0000",
                        "type": "2"
                    }, {
                        "id": "2",
                        "name": "VAT @10%",
                        "code": "VAT10",
                        "rate": "10.0000",
                        "type": "1"
                    }, {
                        "id": "3",
                        "name": "GST @6%",
                        "code": "GST",
                        "rate": "6.0000",
                        "type": "1"
                    }, {
                        "id": "4",
                        "name": "VAT @20%",
                        "code": "VT20",
                        "rate": "20.0000",
                        "type": "1"
                    }, {
                        "id": "5",
                        "name": "VAT@2",
                        "code": "VAT2",
                        "rate": "2.0000",
                        "type": "1"
                    }],
                    poitems = {},
                    audio_success = new Audio('http://localhost/azanwholesale/themes/default/admin/assets/sounds/sound2.mp3'),
                    audio_error = new Audio('http://localhost/azanwholesale/themes/default/admin/assets/sounds/sound3.mp3');
                $(window).bind("load", function() {
                    $(".rec_con").show();
                });
                $(document).ready(function() {
                    $(".rec_con").show();
                    $('#postatus').change(function() {
                        var st = $(this).val();
                        if (st == 'received' || st == 'partial') {
                            $(".rec_con").show();
                        } else {
                            $(".rec_con").hide();
                        }
                    });
                    localStorage.setItem('podate', '27/09/2021 12:17');
                    localStorage.setItem('posupplier', '22');
                    localStorage.setItem('poref', 'PO2478');
                    localStorage.setItem('powarehouse', '7');
                    localStorage.setItem('postatus', 'received');
                    localStorage.setItem('ponote', '');
                    localStorage.setItem('podiscount', '');
                    localStorage.setItem('potax2', '1');
                    localStorage.setItem('poshipping', '0.0000');
                    localStorage.setItem('popayment_term', '0');
                    if (parseFloat(localStorage.getItem('potax2')) >= 1 || localStorage.getItem('podiscount').length >= 1 ||
                        parseFloat(localStorage.getItem('poshipping')) >= 1) {
                        localStorage.setItem('poextras', '1');
                    }
                    localStorage.setItem('poitems', JSON.stringify({
                        "3379920": {
                            "id": 3379920,
                            "item_id": "5781",
                            "label": "Test Product  (00000000000)",
                            "row": {
                                "id": "5781",
                                "code": "00000000000",
                                "name": "Test Product ",
                                "unit": "5",
                                "cost": "10.00",
                                "alert_quantity": "0.0000",
                                "image": "no_image.png",
                                "category_id": "136",
                                "subcategory_id": null,
                                "cf1": "",
                                "cf2": "",
                                "cf3": "",
                                "cf4": "",
                                "cf5": "",
                                "cf6": "",
                                "quantity": "15.0000",
                                "tax_rate": "1",
                                "track_quantity": "1",
                                "warehouse": null,
                                "barcode_symbology": "code128",
                                "tax_method": "1",
                                "type": "standard",
                                "supplier1": "0",
                                "supplier1price": null,
                                "supplier2": null,
                                "supplier2price": null,
                                "supplier3": null,
                                "supplier3price": null,
                                "supplier4": null,
                                "supplier4price": null,
                                "supplier5": null,
                                "supplier5price": null,
                                "promotion": null,
                                "promo_price": null,
                                "start_date": null,
                                "end_date": null,
                                "supplier1_part_no": "",
                                "supplier2_part_no": null,
                                "supplier3_part_no": null,
                                "supplier4_part_no": null,
                                "supplier5_part_no": null,
                                "sale_unit": "5",
                                "purchase_unit": "5",
                                "brand": "334",
                                "slug": "test-product",
                                "featured": "1",
                                "weight": "0.0000",
                                "hsn_code": null,
                                "views": "14",
                                "hide": "0",
                                "second_name": "",
                                "hide_pos": "0",
                                "expiry": "",
                                "base_quantity": "5.0000",
                                "base_unit": "5",
                                "base_unit_cost": "0.0000",
                                "qty": "5.0000",
                                "oqty": "5.0000",
                                "supplier_part_no": null,
                                "received": "5.0000",
                                "quantity_balance": 5,
                                "discount": "0",
                                "option": null,
                                "real_unit_cost": "10.0000"
                            },
                            "tax_rate": {
                                "id": "1",
                                "name": "No Tax",
                                "code": "NT",
                                "rate": "0.0000",
                                "type": "2"
                            },
                            "units": [{
                                "id": "5",
                                "code": "1",
                                "name": "Pcs",
                                "base_unit": null,
                                "operator": null,
                                "unit_value": null,
                                "operation_value": null
                            }],
                            "options": false
                        }
                    }));

                    $(document).on('change', '#podate', function(e) {
                        localStorage.setItem('podate', $(this).val());
                    });
                    if (podate = localStorage.getItem('podate')) {
                        $('#podate').val(podate);
                    }
                    ItemnTotals();
                    $("#add_item").autocomplete({
                        source: 'http://localhost/azanwholesale/admin/purchases/suggestions',
                        minLength: 1,
                        autoFocus: false,
                        delay: 250,
                        response: function(event, ui) {
                            if ($(this).val().length >= 16 && ui.content[0].id == 0) {
                                bootbox.alert(
                                    'No matching result found! Product might be out of stock in the selected warehouse.',
                                    function() {
                                        $('#add_item').focus();
                                    });
                                $(this).removeClass('ui-autocomplete-loading');
                                $(this).val('');
                            } else if (ui.content.length == 1 && ui.content[0].id != 0) {
                                ui.item = ui.content[0];
                                $(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
                                $(this).autocomplete('close');
                                $(this).removeClass('ui-autocomplete-loading');
                            } else if (ui.content.length == 1 && ui.content[0].id == 0) {
                                bootbox.alert(
                                    'No matching result found! Product might be out of stock in the selected warehouse.',
                                    function() {
                                        $('#add_item').focus();
                                    });
                                $(this).removeClass('ui-autocomplete-loading');
                                $(this).val('');
                            }
                        },
                        select: function(event, ui) {
                            event.preventDefault();
                            if (ui.item.id !== 0) {
                                var row = add_purchase_item(ui.item);
                                if (row)
                                    $(this).val('');
                            } else {
                                bootbox.alert(
                                    'No matching result found! Product might be out of stock in the selected warehouse.'
                                );
                            }
                        }
                    });

                    $(document).on('click', '#addItemManually', function(e) {
                        if (!$('#mcode').val()) {
                            $('#mError').text('Product Code is required');
                            $('#mError-con').show();
                            return false;
                        }
                        if (!$('#mname').val()) {
                            $('#mError').text('Product Name is required');
                            $('#mError-con').show();
                            return false;
                        }
                        if (!$('#mcategory').val()) {
                            $('#mError').text('Product Category is required');
                            $('#mError-con').show();
                            return false;
                        }
                        if (!$('#munit').val()) {
                            $('#mError').text('Product Unit is required');
                            $('#mError-con').show();
                            return false;
                        }
                        if (!$('#mcost').val()) {
                            $('#mError').text('Product Cost is required');
                            $('#mError-con').show();
                            return false;
                        }
                        if (!$('#mprice').val()) {
                            $('#mError').text('Product Price is required');
                            $('#mError-con').show();
                            return false;
                        }

                        var msg, row = null,
                            product = {
                                type: 'standard',
                                code: $('#mcode').val(),
                                name: $('#mname').val(),
                                tax_rate: $('#mtax').val(),
                                tax_method: $('#mtax_method').val(),
                                category_id: $('#mcategory').val(),
                                unit: $('#munit').val(),
                                cost: $('#mcost').val(),
                                price: $('#mprice').val()
                            };

                        $.ajax({
                            type: "get",
                            async: false,
                            url: site.base_url + "products/addByAjax",
                            data: {
                                token: "yPwH9ThLr3B1oXF7jkWE",
                                product: product
                            },
                            dataType: "json",
                            success: function(data) {
                                if (data.msg == 'success') {
                                    row = add_purchase_item(data.result);
                                } else {
                                    msg = data.msg;
                                }
                            }
                        });
                        if (row) {
                            $('#mModal').modal('hide');
                        } else {
                            $('#mError').text(msg);
                            $('#mError-con').show();
                        }
                        return false;

                    });
                    $(window).bind('beforeunload', function(e) {
                        $.get('http://localhost/azanwholesale/admin/welcome/set_data/remove_pols/1');
                        if (count > 1) {
                            var message = "You will loss data!";
                            return message;
                        }
                    });
                    $('#reset').click(function(e) {
                        $(window).unbind('beforeunload');
                    });
                    $('#edit_pruchase').click(function() {
                        $(window).unbind('beforeunload');
                        $('form.edit-po-form').submit();
                    });

                });
            </script>

            <div class="box">
                <div class="box-header">
                    <h2 class="blue"><i class="fa-fw fa fa-edit"></i>Edit Purchase</h2>
                </div>
                <div class="box-content">
                    <div class="row">
                        <div class="col-lg-12">

                            <p class="introtext">Please fill in the information below. The field labels marked with
                                * are required input fields.</p>
                            <form action="http://localhost/azanwholesale/admin/purchases/edit/2586" data-toggle="validator"
                                role="form" class="edit-po-form bv-form" enctype="multipart/form-data" method="post"
                                accept-charset="utf-8" novalidate="novalidate"><button type="submit"
                                    class="bv-hidden-submit" style="display: none; width: 0px; height: 0px;"
                                    tabindex="-1"></button>
                                <input type="hidden" name="token" value="fa9ea494c5ea19c72d9cf1a4d6ce4074">


                                <div class="row">
                                    <div class="col-lg-12">

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="podate">Date *</label> <input type="text" name="date"
                                                    value="27/09/2021 12:17" class="form-control input-tip datetime"
                                                    id="podate" required="required" data-original-title="" title=""
                                                    data-bv-field="date">
                                                <small class="help-block" data-bv-validator="notEmpty"
                                                    data-bv-for="date" data-bv-result="NOT_VALIDATED"
                                                    style="display: none;">Please enter/select a value</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="poref">Reference No *</label> <input type="text"
                                                    name="reference_no" value="PO2478" class="form-control input-tip"
                                                    id="poref" required="required" data-original-title="" title=""
                                                    data-bv-field="reference_no">
                                                <small class="help-block" data-bv-validator="notEmpty"
                                                    data-bv-for="reference_no" data-bv-result="NOT_VALIDATED"
                                                    style="display: none;">Please enter/select a value</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="powarehouse">Warehouse *</label>
                                                <div class="select2-container form-control input-tip select"
                                                    id="s2id_powarehouse" style="width:100%;" data-original-title=""
                                                    title=""><a href="javascript:void(0)" class="select2-choice"
                                                        tabindex="-1"> <span class="select2-chosen"
                                                            id="select2-chosen-1">Eurasia Supplies</span><abbr
                                                            class="select2-search-choice-close"></abbr> <span
                                                            class="select2-arrow" role="presentation"><b
                                                                role="presentation"></b></span></a><label
                                                        for="s2id_autogen1"
                                                        class="select2-offscreen">Warehouse</label><input
                                                        class="select2-focusser select2-offscreen" type="text"
                                                        aria-haspopup="true" role="button"
                                                        aria-labelledby="select2-chosen-1" id="s2id_autogen1">
                                                    <div class="select2-drop select2-display-none select2-with-searchbox">
                                                        <div class="select2-search"> <label for="s2id_autogen1_search"
                                                                class="select2-offscreen">Warehouse</label> <input
                                                                type="text" autocomplete="off" autocorrect="off"
                                                                autocapitalize="off" spellcheck="false"
                                                                class="select2-input" role="combobox" aria-expanded="true"
                                                                aria-autocomplete="list" aria-owns="select2-results-1"
                                                                id="s2id_autogen1_search" placeholder=""> </div>
                                                        <ul class="select2-results" role="listbox" id="select2-results-1">
                                                        </ul>
                                                    </div>
                                                </div><select name="warehouse" id="powarehouse"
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
                                                <label for="postatus">Status *</label>
                                                <div class="select2-container form-control input-tip select"
                                                    id="s2id_postatus" style="width:100%;" data-original-title="" title="">
                                                    <a href="javascript:void(0)" class="select2-choice" tabindex="-1"> <span
                                                            class="select2-chosen"
                                                            id="select2-chosen-2">Received</span><abbr
                                                            class="select2-search-choice-close"></abbr> <span
                                                            class="select2-arrow" role="presentation"><b
                                                                role="presentation"></b></span></a><label
                                                        for="s2id_autogen2" class="select2-offscreen">Status</label><input
                                                        class="select2-focusser select2-offscreen" type="text"
                                                        aria-haspopup="true" role="button"
                                                        aria-labelledby="select2-chosen-2" id="s2id_autogen2">
                                                    <div class="select2-drop select2-display-none select2-with-searchbox">
                                                        <div class="select2-search"> <label for="s2id_autogen2_search"
                                                                class="select2-offscreen">Status</label> <input type="text"
                                                                autocomplete="off" autocorrect="off" autocapitalize="off"
                                                                spellcheck="false" class="select2-input" role="combobox"
                                                                aria-expanded="true" aria-autocomplete="list"
                                                                aria-owns="select2-results-2" id="s2id_autogen2_search"
                                                                placeholder=""> </div>
                                                        <ul class="select2-results" role="listbox" id="select2-results-2">
                                                        </ul>
                                                    </div>
                                                </div><select name="status" id="postatus"
                                                    class="form-control input-tip select" data-placeholder="Select Status"
                                                    required="required" style="width: 100%; display: none;" tabindex="-1"
                                                    title="" data-original-title="Status" data-bv-field="status">
                                                    <option value="received" selected="selected">Received</option>
                                                    <option value="partial">Partial</option>
                                                    <option value="pending">Pending</option>
                                                    <option value="ordered">Ordered</option>
                                                </select>
                                                <small class="help-block" data-bv-validator="notEmpty"
                                                    data-bv-for="status" data-bv-result="NOT_VALIDATED"
                                                    style="display: none;">Please enter/select a value</small>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="document">Attach Document</label> <span
                                                    class="file-input file-input-new">
                                                    <input id="document" type="file"
                                                    data-browse-label="Browse ..." name="document"
                                                    data-show-upload="false" data-show-preview="false"
                                                    class="form-control file">
                                                    {{-- <div class="input-group ">
                                                        <div tabindex="-1"
                                                            class="form-control file-caption  kv-fileinput-caption">
                                                            <div class="file-caption-name"></div>
                                                        </div>
                                                        <div class="input-group-btn">
                                                            <button type="button"
                                                                class="btn btn-default btn-danger fileinput-remove fileinput-remove-button"
                                                                tabindex="-1"><i class="fa fa-ban-circle"></i>
                                                                Remove</button>

                                                            <div class="btn btn-primary btn-file"> <i
                                                                    class="fa fa-folder-open"></i> &nbsp;Browse ...
                                                                <input id="document" type="file"
                                                                    data-browse-label="Browse ..." name="document"
                                                                    data-show-upload="false" data-show-preview="false"
                                                                    class="form-control file">
                                                            </div>
                                                        </div>
                                                    </div> --}}
                                                </span>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="panel panel-warning">
                                                <div class="panel-heading">Please select these before adding any
                                                    product</div>
                                                <div class="panel-body" style="padding: 5px;">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="posupplier">Supplier</label>
                                                            <div class="input-group">
                                                                <div class="select2-container select2-container-disabled form-control"
                                                                    id="s2id_posupplier" style="width:100%;"><a
                                                                        href="javascript:void(0)" class="select2-choice"
                                                                        tabindex="-1"> <span class="select2-chosen"
                                                                            id="select2-chosen-8"></span><abbr
                                                                            class="select2-search-choice-close"></abbr>
                                                                        <span class="select2-arrow" role="presentation"><b
                                                                                role="presentation"></b></span></a><label
                                                                        for="s2id_autogen8"
                                                                        class="select2-offscreen">Supplier</label><input
                                                                        class="select2-focusser select2-offscreen"
                                                                        type="text" aria-haspopup="true" role="button"
                                                                        aria-labelledby="select2-chosen-8"
                                                                        id="s2id_autogen8" disabled="">
                                                                    <div
                                                                        class="select2-drop select2-display-none select2-with-searchbox">
                                                                        <div class="select2-search"> <label
                                                                                for="s2id_autogen8_search"
                                                                                class="select2-offscreen">Supplier</label>
                                                                            <input type="text" autocomplete="off"
                                                                                autocorrect="off" autocapitalize="off"
                                                                                spellcheck="false" class="select2-input"
                                                                                role="combobox" aria-expanded="true"
                                                                                aria-autocomplete="list"
                                                                                aria-owns="select2-results-8"
                                                                                id="s2id_autogen8_search" placeholder="">
                                                                        </div>
                                                                        <ul class="select2-results" role="listbox"
                                                                            id="select2-results-8"> </ul>
                                                                    </div>
                                                                </div><input type="hidden" name="supplier" value="22"
                                                                    id="posupplier" class="form-control"
                                                                    style="width: 100%; display: none;"
                                                                    placeholder="Select Supplier" tabindex="-1"
                                                                    title="Supplier" readonly="">

                                                                <div class="input-group-addon"
                                                                    style="padding-left: 10px; padding-right: 10px;">
                                                                    <a href="#" id="removeReadonly" tabindex="-1">
                                                                        <i class="fa fa-unlock" id="unLock"></i>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <input type="hidden" name="supplier_id" value=""
                                                                id="supplier_id" class="form-control">
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="clearfix"></div>
                                        </div>

                                        <div class="col-md-12" id="sticker"
                                            style="width: 1581px; z-index: 2; top: 0px;">
                                            <div class="well well-sm">
                                                <div class="form-group" style="margin-bottom:0;">
                                                    <div class="input-group wide-tip">
                                                        <div class="input-group-addon"
                                                            style="padding-left: 10px; padding-right: 10px;">
                                                            <i class="fa fa-barcode addIcon fa-2x"></i>
                                                        </div>
                                                        <input type="text" name="add_item" value=""
                                                            class="form-control ui-autocomplete-input input-lg"
                                                            id="add_item" placeholder="Please add products to order list"
                                                            autocomplete="off" tabindex="1">
                                                        <div class="input-group-addon"
                                                            style="padding-left: 10px; padding-right: 10px;">
                                                            <a href="#" id="addManually" tabindex="-1"><i
                                                                    class="fa fa-plus-circle addIcon fa-2x"
                                                                    id="addIcon"></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="clearfix"></div>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="control-group table-group">
                                                <label class="table-label">Order Items</label>

                                                <div class="controls table-controls">
                                                    <table id="poTable"
                                                        class="table items table-striped table-bordered table-condensed table-hover sortable_table">
                                                        <thead>
                                                            <tr>
                                                                <th class="col-md-4">Product (Code - Name)</th>
                                                                <th class="col-md-1">Net Unit Cost</th>
                                                                <th class="col-md-1">Quantity</th>
                                                                <th class="col-md-1 rec_con">Received</th>
                                                                <th class="col-md-1">Discount</th>
                                                                <th class="col-md-1">Product Tax</th>
                                                                <th>Subtotal (<span class="currency">BDT</span>)
                                                                </th>
                                                                <th style="width: 30px !important; text-align: center;">
                                                                    <i class="fa fa-trash-o"
                                                                        style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="ui-sortable">
                                                            <tr id="row_3379920" class="row_3379920 warning"
                                                                data-item-id="3379920">
                                                                <td><input name="product_id[]" type="hidden"
                                                                        class="rid" value="5781"><input
                                                                        name="product[]" type="hidden"
                                                                        class="rcode" value="00000000000"><input
                                                                        name="product_name[]" type="hidden"
                                                                        class="rname" value="Test Product "><input
                                                                        name="product_option[]" type="hidden"
                                                                        class="roption" value="null"><input
                                                                        name="part_no[]" type="hidden"
                                                                        class="rpart_no" value=""><span
                                                                        class="sname"
                                                                        id="name_3379920">00000000000 - Test Product
                                                                        <span class="label label-default"></span></span>
                                                                    <i class="pull-right fa fa-edit tip edit" id="3379920"
                                                                        data-item="3379920" title="Edit"
                                                                        style="cursor:pointer;"></i>
                                                                </td>
                                                                <td class="text-right"><input
                                                                        class="form-control input-sm text-right rcost"
                                                                        name="net_cost[]" type="hidden" id="cost_3379920"
                                                                        value="10"><input class="rucost"
                                                                        name="unit_cost[]" type="hidden" value="10"><input
                                                                        class="realucost" name="real_unit_cost[]"
                                                                        type="hidden" value="10.0000"><input type="number"
                                                                        class="form-control text-right scost"
                                                                        id="scost_3379920" value="10.00"></td>
                                                                <td><input name="quantity_balance[]" type="hidden"
                                                                        class="rbqty" value="5"><input
                                                                        class="form-control text-center rquantity"
                                                                        name="quantity[]" type="text" tabindex="2" value="5"
                                                                        data-id="3379920" data-item="3379920"
                                                                        id="quantity_3379920"
                                                                        onclick="this.select();"><input
                                                                        name="product_unit[]" type="hidden"
                                                                        class="runit" value="5"><input
                                                                        name="product_base_quantity[]" type="hidden"
                                                                        class="rbase_quantity" value="5.0000"></td>
                                                                <td class="rec_con"><input name="ordered_quantity[]"
                                                                        type="hidden" class="oqty"
                                                                        value="5.0000"><input
                                                                        class="form-control text-center received"
                                                                        name="received[]" type="text" value="5"
                                                                        data-id="3379920" data-item="3379920"
                                                                        id="received_3379920"
                                                                        onclick="this.select();"><input
                                                                        name="received_base_quantity[]" type="hidden"
                                                                        class="rrbase_quantity" value="5.0000"></td>
                                                                <td class="text-right"><input
                                                                        class="form-control input-sm rdiscount"
                                                                        name="product_discount[]" type="hidden"
                                                                        id="discount_3379920" value="0"><span
                                                                        class="text-right sdiscount text-danger"
                                                                        id="sdiscount_3379920">0.00</span></td>
                                                                <td class="text-right"><input
                                                                        class="form-control input-sm text-right rproduct_tax"
                                                                        name="product_tax[]" type="hidden"
                                                                        id="product_tax_3379920" value="1"><span
                                                                        class="text-right sproduct_tax"
                                                                        id="sproduct_tax_3379920"> 0.00</span></td>
                                                                <td class="text-right"><span
                                                                        class="text-right ssubtotal"
                                                                        id="subtotal_3379920">50.00</span></td>
                                                                <td class="text-center"><i
                                                                        class="fa fa-times tip podel" id="3379920"
                                                                        title="Remove" style="cursor:pointer;"></i></td>
                                                            </tr>
                                                        </tbody>
                                                        <tfoot>
                                                            <tr id="tfoot" class="tfoot active">
                                                                <th colspan="2">Total</th>
                                                                <th class="text-center">5.00</th>
                                                                <th class="rec_con"></th>
                                                                <th class="text-right">0.00</th>
                                                                <th class="text-right">0.00</th>
                                                                <th class="text-right">50.00</th>
                                                                <th class="text-center"><i class="fa fa-trash-o"
                                                                        style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                                </th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="clearfix"></div>
                                        <input type="hidden" name="total_items" value="" id="total_items"
                                            required="required" data-bv-field="total_items">

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <div class="icheckbox_square-blue checked" aria-checked="true"
                                                    aria-disabled="false" style="position: relative;"><input type="checkbox"
                                                        class="checkbox" id="extras" value=""
                                                        style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"><ins
                                                        class="iCheck-helper"
                                                        style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins>
                                                </div>
                                                <label for="extras" class="padding05">More Options</label>
                                            </div>
                                            <div class="row" id="extras-con" style="">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="potax2">Order Tax</label>
                                                        <div class="select2-container form-control input-tip select"
                                                            id="s2id_potax2" style="width:100%;" data-original-title=""
                                                            title=""><a href="javascript:void(0)" class="select2-choice"
                                                                tabindex="-1"> <span class="select2-chosen"
                                                                    id="select2-chosen-3">No
                                                                    Tax</span><abbr
                                                                    class="select2-search-choice-close"></abbr> <span
                                                                    class="select2-arrow" role="presentation"><b
                                                                        role="presentation"></b></span></a><label
                                                                for="s2id_autogen3" class="select2-offscreen">Order
                                                                Tax</label><input
                                                                class="select2-focusser select2-offscreen" type="text"
                                                                aria-haspopup="true" role="button"
                                                                aria-labelledby="select2-chosen-3" id="s2id_autogen3">
                                                            <div
                                                                class="select2-drop select2-display-none select2-with-searchbox">
                                                                <div class="select2-search"> <label
                                                                        for="s2id_autogen3_search"
                                                                        class="select2-offscreen">Order Tax</label>
                                                                    <input type="text" autocomplete="off" autocorrect="off"
                                                                        autocapitalize="off" spellcheck="false"
                                                                        class="select2-input" role="combobox"
                                                                        aria-expanded="true" aria-autocomplete="list"
                                                                        aria-owns="select2-results-3"
                                                                        id="s2id_autogen3_search" placeholder="">
                                                                </div>
                                                                <ul class="select2-results" role="listbox"
                                                                    id="select2-results-3"> </ul>
                                                            </div>
                                                        </div><select name="order_tax" id="potax2"
                                                            class="form-control input-tip select"
                                                            style="width: 100%; display: none;" tabindex="-1" title=""
                                                            data-original-title="Order Tax">
                                                            <option value="" selected="selected"></option>
                                                            <option value="1">No Tax</option>
                                                            <option value="2">VAT @10%</option>
                                                            <option value="3">GST @6%</option>
                                                            <option value="4">VAT @20%</option>
                                                            <option value="5">VAT@2</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="podiscount">Discount (5/5%)</label> <input type="text"
                                                            name="discount" value="" class="form-control input-tip"
                                                            id="podiscount" data-original-title="" title="">
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="poshipping">Shipping</label> <input type="text"
                                                            name="shipping" value="" class="form-control input-tip"
                                                            id="poshipping" data-original-title="" title="">
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="popayment_term">Payment Term</label> <input type="text"
                                                            name="payment_term" value="" class="form-control tip"
                                                            data-trigger="focus" data-placement="top" title=""
                                                            id="popayment_term"
                                                            data-original-title="Please type the number of days (integer) only">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="clearfix"></div>
                                            <div class="form-group">
                                                <label for="ponote">Note</label>
                                                <div class="redactor_box">
                                                    <ul class="redactor_toolbar" id="redactor_toolbar_1">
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
                                                    <div class="redactor_form-control redactor_editor"
                                                        contenteditable="true" dir="ltr" style="min-height: 100px;">
                                                        <p>​</p>
                                                    </div><textarea name="note" cols="40" rows="10" class="form-control"
                                                        id="ponote" style="margin-top: 10px; height: 100px; display: none;"
                                                        dir="ltr"></textarea>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-md-12">
                                            <div class="from-group"><input type="submit" name="edit_pruchase"
                                                    value="Submit" id="edit_pruchase" class="btn btn-primary"
                                                    style="padding: 6px 15px; margin:15px 0;">
                                                <button type="button" class="btn btn-danger" id="reset"
                                                    tabindex="-1">Reset</button>
                                            </div>
                                        </div>
                                        <small class="help-block" data-bv-validator="notEmpty"
                                            data-bv-for="total_items" data-bv-result="NOT_VALIDATED"
                                            style="display: none;">Please enter/select a value</small>
                                    </div>
                                </div>
                                <div id="bottom-total" class="well well-sm"
                                    style="margin-bottom: 0px; position: fixed; bottom: 0px; width: 1581px; z-index: 2;">
                                    <table class="table table-bordered table-condensed totals" style="margin-bottom:0;">
                                        <tbody>
                                            <tr class="warning">
                                                <td>Items <span class="totals_val pull-right" id="titems">1
                                                        (5.00)</span></td>
                                                <td>Total <span class="totals_val pull-right" id="total">50.00</span>
                                                </td>
                                                <td>Order Discount <span class="totals_val pull-right" id="tds">0.00</span>
                                                </td>
                                                <td>Order Tax <span class="totals_val pull-right" id="ttax2">0.00</span>
                                                </td>
                                                <td>Shipping <span class="totals_val pull-right" id="tship">0.00</span>
                                                </td>
                                                <td>Grand Total <span class="totals_val pull-right"
                                                        id="gtotal">50.00</span></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                            </form>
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
                                                    class="select2-chosen" id="select2-chosen-4"></span><abbr
                                                    class="select2-search-choice-close"></abbr> <span
                                                    class="select2-arrow" role="presentation"><b
                                                        role="presentation"></b></span></a><label for="s2id_autogen4"
                                                class="select2-offscreen"></label><input
                                                class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                                role="button" aria-labelledby="select2-chosen-4" id="s2id_autogen4">
                                            <div class="select2-drop select2-display-none select2-with-searchbox">
                                                <div class="select2-search"> <label for="s2id_autogen4_search"
                                                        class="select2-offscreen"></label> <input type="text"
                                                        autocomplete="off" autocorrect="off" autocapitalize="off"
                                                        spellcheck="false" class="select2-input" role="combobox"
                                                        aria-expanded="true" aria-autocomplete="list"
                                                        aria-owns="select2-results-4" id="s2id_autogen4_search"
                                                        placeholder=""> </div>
                                                <ul class="select2-results" role="listbox" id="select2-results-4">
                                                </ul>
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
                                    <label for="pquantity" class="col-sm-4 control-label">Quantity</label>

                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="pquantity">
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
                                        <input type="text" class="form-control" id="pdiscount">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="pcost" class="col-sm-4 control-label">Unit Cost</label>

                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" id="pcost">
                                    </div>
                                </div>
                                <table class="table table-bordered table-striped">
                                    <tbody>
                                        <tr>
                                            <th style="width:25%;">Net Unit Cost</th>
                                            <th style="width:25%;"><span id="net_cost"></span></th>
                                            <th style="width:25%;">Product Tax</th>
                                            <th style="width:25%;"><span id="pro_tax"></span></th>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="panel panel-default">
                                    <div class="panel-heading">Calculate Unit Cost</div>
                                    <div class="panel-body">

                                        <div class="form-group">
                                            <label for="pcost" class="col-sm-4 control-label">Subtotal</label>
                                            <div class="col-sm-8">
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="psubtotal">
                                                    <div class="input-group-addon" style="padding: 2px 8px;">
                                                        <a href="#" id="calculate_unit_price" class="tip"
                                                            title="" data-original-title="Calculate Unit Cost"
                                                            tabindex="-1">
                                                            <i class="fa fa-calculator"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" id="punit_cost" value="">
                                <input type="hidden" id="old_tax" value="">
                                <input type="hidden" id="old_qty" value="">
                                <input type="hidden" id="old_cost" value="">
                                <input type="hidden" id="row_id" value="">
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" id="editItem" tabindex="-1">Submit</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal" id="mModal" tabindex="-1" role="dialog" aria-labelledby="mModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" tabindex="-1"><span
                                    aria-hidden="true"><i class="fa fa-2x">×</i></span><span
                                    class="sr-only">Close</span></button>
                            <h4 class="modal-title" id="mModalLabel">Add Standard Product</h4>
                        </div>
                        <div class="modal-body" id="pr_popover_content">
                            <div class="alert alert-danger" id="mError-con" style="display: none;">
                                <!--<button data-dismiss="alert" class="close" type="button">×</button>-->
                                <span id="mError"></span>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label for="mcode">Product Code</label> *
                                        <input type="text" class="form-control" id="mcode">
                                    </div>
                                    <div class="form-group">
                                        <label for="mname">Product Name</label> *
                                        <input type="text" class="form-control" id="mname">
                                    </div>
                                    <div class="form-group">
                                        <label for="mcategory">Category</label> *
                                        <div class="select2-container form-control select" id="s2id_mcategory"
                                            style="width:100%"><a href="javascript:void(0)"
                                                class="select2-choice select2-default" tabindex="-1"> <span
                                                    class="select2-chosen" id="select2-chosen-5">Select
                                                    Category</span><abbr class="select2-search-choice-close"></abbr>
                                                <span class="select2-arrow" role="presentation"><b
                                                        role="presentation"></b></span></a><label for="s2id_autogen5"
                                                class="select2-offscreen">Category</label><input
                                                class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                                role="button" aria-labelledby="select2-chosen-5" id="s2id_autogen5">
                                            <div class="select2-drop select2-display-none select2-with-searchbox">
                                                <div class="select2-search"> <label for="s2id_autogen5_search"
                                                        class="select2-offscreen">Category</label> <input type="text"
                                                        autocomplete="off" autocorrect="off" autocapitalize="off"
                                                        spellcheck="false" class="select2-input" role="combobox"
                                                        aria-expanded="true" aria-autocomplete="list"
                                                        aria-owns="select2-results-5" id="s2id_autogen5_search"
                                                        placeholder=""> </div>
                                                <ul class="select2-results" role="listbox" id="select2-results-5">
                                                </ul>
                                            </div>
                                        </div><select name="category" class="form-control select" id="mcategory"
                                            placeholder="Select Category" style="width: 100%; display: none;" tabindex="-1"
                                            title="Category">
                                            <option value="" selected="selected"></option>
                                            <option value="167">Baby Care</option>
                                            <option value="173">Beauty Care</option>
                                            <option value="170">Body Care</option>
                                            <option value="176">Dental Care</option>
                                            <option value="171">Eye Care</option>
                                            <option value="172">Face Care</option>
                                            <option value="178">Female Hygiene</option>
                                            <option value="133">Food Supplement</option>
                                            <option value="177">Food's</option>
                                            <option value="136">Gift Set</option>
                                            <option value="168">Hair Care</option>
                                            <option value="191">Hand Care</option>
                                            <option value="197">Home &amp; Lifestyle</option>
                                            <option value="175">Lip's</option>
                                            <option value="174">Men's</option>
                                            <option value="179">Personal Care</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="munit">Unit</label> *
                                        <input type="text" class="form-control" id="munit">
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6">
                                    <div class="form-group">
                                        <label for="mcost">Cost</label> *
                                        <input type="text" class="form-control" id="mcost">
                                    </div>
                                    <div class="form-group">
                                        <label for="mprice">Price</label> *
                                        <input type="text" class="form-control" id="mprice">
                                    </div>

                                    <div class="form-group">
                                        <label for="mtax">Product Tax</label>
                                        <div class="select2-container form-control input-tip select" id="s2id_mtax"
                                            style="width:100%;" data-original-title="" title=""><a href="javascript:void(0)"
                                                class="select2-choice select2-default" tabindex="-1"> <span
                                                    class="select2-chosen" id="select2-chosen-6"></span><abbr
                                                    class="select2-search-choice-close"></abbr> <span
                                                    class="select2-arrow" role="presentation"><b
                                                        role="presentation"></b></span></a><label for="s2id_autogen6"
                                                class="select2-offscreen">Product Tax</label><input
                                                class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                                role="button" aria-labelledby="select2-chosen-6" id="s2id_autogen6">
                                            <div class="select2-drop select2-display-none select2-with-searchbox">
                                                <div class="select2-search"> <label for="s2id_autogen6_search"
                                                        class="select2-offscreen">Product Tax</label> <input type="text"
                                                        autocomplete="off" autocorrect="off" autocapitalize="off"
                                                        spellcheck="false" class="select2-input" role="combobox"
                                                        aria-expanded="true" aria-autocomplete="list"
                                                        aria-owns="select2-results-6" id="s2id_autogen6_search"
                                                        placeholder=""> </div>
                                                <ul class="select2-results" role="listbox" id="select2-results-6">
                                                </ul>
                                            </div>
                                        </div><select name="mtax" id="mtax" class="form-control input-tip select"
                                            style="width: 100%; display: none;" tabindex="-1" title=""
                                            data-original-title="Product Tax">
                                            <option value="" selected="selected"></option>
                                            <option value="1">No Tax</option>
                                            <option value="2">VAT @10%</option>
                                            <option value="3">GST @6%</option>
                                            <option value="4">VAT @20%</option>
                                            <option value="5">VAT@2</option>
                                        </select>
                                    </div>
                                    <div class="form-group all">
                                        <label for="mtax_method">Tax Method</label>
                                        <div class="select2-container form-control select" id="s2id_mtax_method"
                                            style="width:100%"><a href="javascript:void(0)" class="select2-choice"
                                                tabindex="-1"> <span class="select2-chosen"
                                                    id="select2-chosen-7">Inclusive</span><abbr
                                                    class="select2-search-choice-close"></abbr> <span
                                                    class="select2-arrow" role="presentation"><b
                                                        role="presentation"></b></span></a><label for="s2id_autogen7"
                                                class="select2-offscreen">Tax Method</label><input
                                                class="select2-focusser select2-offscreen" type="text" aria-haspopup="true"
                                                role="button" aria-labelledby="select2-chosen-7" id="s2id_autogen7">
                                            <div class="select2-drop select2-display-none select2-with-searchbox">
                                                <div class="select2-search"> <label for="s2id_autogen7_search"
                                                        class="select2-offscreen">Tax Method</label> <input type="text"
                                                        autocomplete="off" autocorrect="off" autocapitalize="off"
                                                        spellcheck="false" class="select2-input" role="combobox"
                                                        aria-expanded="true" aria-autocomplete="list"
                                                        aria-owns="select2-results-7" id="s2id_autogen7_search"
                                                        placeholder=""> </div>
                                                <ul class="select2-results" role="listbox" id="select2-results-7">
                                                </ul>
                                            </div>
                                        </div><select name="tax_method" class="form-control select" id="mtax_method"
                                            placeholder="Select Tax Method" style="width: 100%; display: none;"
                                            tabindex="-1" title="Tax Method">
                                            <option value="0">Inclusive</option>
                                            <option value="1">Exclusive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>


                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" id="addItemManually"
                                tabindex="-1">Submit</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>

@endsection
@push('select2_scripts')
<script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
    
@endpush
