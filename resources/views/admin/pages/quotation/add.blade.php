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
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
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
                    <p class="introtext">Please fill in the information below. The field labels marked with * are required
                        input fields.
                    </p>
                    <form action="" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('POST')

                        <div class="row">
                            <div class="col-lg-12">

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="date">Date *</label>
                                        <input type="date" name="date" value="{{ date('Y-m-d') }}"
                                            class="form-control" id="date" required>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="reference_no">Reference No</label>
                                        <input type="text" name="reference_no" class="form-control" id="reference_no">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="biller">Biller *</label>
                                        <input name="biller_id" type="hidden" class="form-control"
                                            value="{{ $biller->id }}">
                                        <input type="text" class="form-control" value="{{ $biller->name }}" readonly>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="taxes_id">Order Tax *</label>
                                        <select name="taxes_id" id="taxes_id" class="form-control" required>
                                            <option value="">No Tax</option>
                                            @foreach ($taxes as $tax)
                                                <option value="{{ $tax->id }}">
                                                    {{ $tax->rate }}</option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="taxes_value" id="tax_value" value="">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="discount">Discount</label>
                                        <input type="text" name="discount" class="form-control" id="discount">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="shipping_charge">Shipping</label>
                                        <input type="text" name="shipping_charge" class="form-control"
                                            id="shipping_charge">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="qustatus">Status</label>
                                        <select name="status" class="form-control" id="qustatus">
                                            <option value="pending">Pending</option>
                                            <option value="sent">Sent</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="supplier_id">Supplier</label>

                                        <select name="supplier_id" id="supplier_id" data-placeholder="Select Supplier"
                                            required="required" class="form-control input-tip select">
                                            @forelse ($supplier as $suppliers)
                                                <option value=""></option>
                                                <option value="{{ $suppliers->id }}">{{ $suppliers->name }}</option>
                                            @empty
                                                <span>Data not found!</span>
                                            @endforelse

                                        </select>

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="attachment">Attach Document</label> <span
                                            class="file-input file-input-new">
                                            <input type="file" data-browse-label="Browse ..." name="attachment"
                                                data-show-upload="false" data-show-preview="false"
                                                class="form-control file">
                                        </span>
                                    </div>
                                </div>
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
                                                            <option value="{{ $warehouse->id }}">{{ ucfirst($warehouse->name) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="">Customer </label>
                                                    <div class="input-group">
                                                        <select name="" id="customer_id"
                                                            class="form-control select">
                                                            <option value="">Select Customer</option>
                                                            @foreach ($customers as $customer)
                                                                <option value="{{ $customer->id }}">
                                                                    {{ $customer->name }} - {{ $customer->phone }}
                                                                </option>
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
                                                                data-toggle="modal" data-target="#myModal"
                                                                tabindex="-1">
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
                                                            class="fa fa-2x fa-plus-circle addIcon"
                                                            id="addIcon"></i></a>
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
                                                class="table items table-striped table-bordered table-condensed table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Product (Code - Name)</th>
                                                        <th>Net Unit Price</th>
                                                        <th>Quantity</th>
                                                        <th>Discount</th>
                                                        <th>Product Tax</th>
                                                        <th>Subtotal (<span class="currency">BDT</span>)
                                                        </th>
                                                        <th style="width: 30px !important; text-align: center;">
                                                            <i class="fa fa-trash-o"
                                                                style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody class="ui-sortable"></tbody>
                                                <tfoot></tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="total_items" value="" id="total_items"
                                    required="required" data-bv-field="total_items">
                                <div class="row" id="bt">
                                    <div class="col-sm-12">
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <label for="qunote">Note</label>
                                                <div>
                                                    <textarea name="note" cols="40" rows="10" class="form-control" id="qunote"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="fprom-group">
                                        <input type="submit" name="add_quote" value="Submit" id="add_quote"
                                            class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;">
                                        <button type="button" class="btn btn-danger" id="reset"
                                            tabindex="-1">Reset</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="bottom-total" class="well well-sm"
                            style="margin-bottom: 0px; position: fixed; bottom: 0px; width: 1261px; z-index: 2;">
                            <table class="table table-bordered table-condensed totals" style="margin-bottom:0;">
                                <tbody>
                                    <tr class="warning">
                                        <td>Items <span class="totals_val pull-right" id="titems">0</span></td>
                                        <td>Total <span class="totals_val pull-right" id="total">0.00</span></td>
                                        <td>Order Discount <span class="totals_val pull-right" id="tds">0.00</span>
                                        </td>
                                        <td>Order Tax <span class="totals_val pull-right" id="ttax2">0.00</span></td>
                                        <td>Shipping <span class="totals_val pull-right" id="tship">0.00</span></td>
                                        <td>Grand Total <span class="totals_val pull-right" id="gtotal">0.00</span>
                                        </td>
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
@push('scripts')
    <script>
        $("#customer_id").select2();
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
        url: '{{ URL::route('admin.product.search_product_details') }}',
        data: {
            id: product_id,
            warehouse_id: warehouse_id,
            sale_quantity: 1,
            customer_id: customer_id,
            type: 1
        },
        success: function(response) {
            // console.log(response);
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
                        <td class="text-center">${unit_price}</td>
                        <td>
                            <input type="number" id="net_price_${response.product_id}" name="net_price" value="${sale_price}" class="form-control" 
                            onKeyup="salePriceCheck(${ response.product_id },${response.warehouse_id})" onChange="salePriceCheck(${ response.product_id },${response.warehouse_id})">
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
    </script>
@endpush
@push('select2_scripts')
    <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
@endpush
