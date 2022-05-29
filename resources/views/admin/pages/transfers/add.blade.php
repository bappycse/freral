@extends('admin.layouts.master') @section('title')
    Add Transfer
    @endsection @section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a>
                </li>
                <li class="active">Add Transfer</li>
                <li class="right_log hidden-xs">Your IP Address ::1 <span class="hidden-sm">( Last login at:
                        04/11/2021
                        15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Transfer</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>
                    @include('admin.alert_message')
                    <form action="{{ route('admin.transfer.store') }}" enctype="multipart/form-data" method="post"
                        onSubmit="return checkValue()">
                        @csrf
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="order_date">Date</label>
                                        <input type="date" name="order_date" value="{{ date('Y-m-d') }}"
                                            class="form-control input-tip " id="order_date" data-bv-field="order_date">
                                        @error('order_date')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="reference_no">Reference No</label>
                                        <input type="text" name="reference_no" value="" class="form-control input-tip"
                                            id="reference_no">
                                        @error('reference_no')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="tostatus">Status</label>
                                        <select name="status" id="tostatus" class="form-control input-tip select"
                                            data-placeholder="Select Status" required="required" style="width: 100%;"
                                            tabindex="-1" title="" data-original-title="Status" data-bv-field="status">
                                            <option value="completed">Completed</option>
                                            <option value="pending">Pending</option>
                                            <option value="sent">Sent</option>
                                        </select> <small class="help-block" data-bv-validator="notEmpty"
                                            data-bv-for="status" data-bv-result="NOT_VALIDATED">Please enter/select a
                                            value</small>
                                    </div>
                                </div>

                                <div class="clearfix"></div>
                                <div class="col-md-12">
                                    <div class="panel panel-warning">
                                        <div class="panel-heading">Please select these before adding any product</div>
                                        <div class="panel-body" style="padding: 5px;">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="warehouse_id">From Warehouse <span
                                                            style="color: red">*</span></label>
                                                    <select name="warehouse_id" id="warehouse_id" class="form-control"
                                                        onChange="getWarehouse()">
                                                        @if (Session::has('from_warehouse_id'))
                                                            @foreach (Session::get('from_warehouse_id') as $key => $value)
                                                                @php
                                                                    $warehouse = Session::get('from_warehouse_id');
                                                                    $warehouse_id = $warehouse['warehouse_id'];
                                                                @endphp
                                                                @foreach ($warehouses as $item)
                                                                    @if ($warehouse_id == $item->id)
                                                                        <option value="{{ $warehouse_id }}">
                                                                            {{ $item->name }}</option>
                                                                    @endif
                                                                @endforeach
                                                            @endforeach
                                                        @else
                                                            <option value="">Select Warehouse</option>
                                                            @foreach ($warehouses as $item)
                                                                <option value="{{ $item->id }}">{{ $item->name }}
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    </select>

                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="to_warehouse_id">To Warehouse <span
                                                            style="color: red">*</span></label>
                                                    <span id="to_warehouse_1">
                                                        <select class="form-control" name="to_warehouse_id">
                                                            @if (Session::has('to_warehouse_id'))
                                                                @foreach (Session::get('to_warehouse_id') as $key => $value)
                                                                    @php
                                                                        $warehouse = Session::get('to_warehouse_id');
                                                                        $warehouse_id = $warehouse['warehouse_id'];
                                                                    @endphp
                                                                    @foreach ($warehouses as $item)
                                                                        @if ($warehouse_id == $item->id)
                                                                            <option value="{{ $warehouse_id }}">
                                                                                {{ $item->name }}</option>
                                                                        @endif
                                                                    @endforeach
                                                                @endforeach
                                                            @else
                                                                <option value="">Select Warehouse</option>
                                                            @endif
                                                        </select>
                                                    </span>
                                                    <span id="to_warehouse_2">

                                                    </span>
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
                                                    style="padding-left: 10px; padding-right: 10px;"> <i
                                                        class="fa fa-barcode addIcon fa-2x"></i>
                                                </div>
                                                <input type="text" name="add_item" value="" onclick="set_null();"
                                                    class="form-control ui-autocomplete-input input-lg" id="add_item"
                                                    placeholder="Please add products to order list" autocomplete="on">
                                                <div class="input-group-addon"
                                                    style="padding-left: 10px; padding-right: 10px;">
                                                    <a href="#" id="addManually" class="tip" title=""
                                                        data-original-title="Add Product Manually" tabindex="-1"> <i
                                                            class="fa fa-plus-circle addIcon fa-2x" id="addIcon"></i>
                                                    </a>
                                                </div>
                                                <div class="input-group-addon"
                                                    style="padding-left: 10px; padding-right: 10px;">
                                                    <a href="#" id="sellGiftCard" class="tip" title=""
                                                        data-original-title="Sell Gift Card" tabindex="-1"> <i
                                                            class="fa fa-credit-card addIcon fa-2x" id="addIcon"></i>
                                                    </a>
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
                                            <table id="slTable"
                                                class="table items table-striped table-bordered table-condensed table-hover sortable_table">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 40%">Product (Code - Name)</th>
                                                        <th style="width: 25%">SKU</th>
                                                        <th style="width: 15%">Available Qty</th>
                                                        <th style="width: 10%">Quantity</th>
                                                        <th style="width: 10%">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="ui-sortable">
                                                    @php
                                                        //  $session_transfer_list = Session::get('session_transfer_list');
                                                        //  print_r($session_transfer_list);
                                                        $total_qty = 0;
                                                    @endphp

                                                    @if (Session::has('session_transfer_list'))
                                                        @php
                                                            $cart_quantity = 1;
                                                        @endphp
                                                        @foreach (Session::get('session_transfer_list') as $key => $value)
                                                            @php
                                                                $session_transfer_list = Session::get('session_transfer_list');
                                                                
                                                                $product_name = $session_transfer_list[$key]['name'];
                                                                $sku = $session_transfer_list[$key]['sku'];
                                                                $product_id = $session_transfer_list[$key]['product_id'];
                                                                $warehouse_id = $session_transfer_list[$key]['warehouse_id'];
                                                                $quantity = $session_transfer_list[$key]['quantity'];
                                                                $transfer_quantity = $session_transfer_list[$key]['transfer_quantity'];
                                                                
                                                                if ($session_transfer_list[$key]['transfer_quantity'] > 0) {
                                                                    $total_qty += $session_transfer_list[$key]['transfer_quantity'];
                                                                } else {
                                                                    $total_qty += $session_transfer_list[$key]['transfer_quantity'];
                                                                }
                                                            @endphp
                                                            <tr>
                                                                <th class="text-left">{{ $product_name }}
                                                                    <input type="hidden" value="{{ $product_id }}"
                                                                        id="checkDuplicate_{{ $product_id }}"
                                                                        name="product_id[]">
                                                                </th>
                                                                <th class="text-left">{{ $sku }}
                                                                    <input type="hidden" value="{{ $sku }}"
                                                                        name="sku[]">
                                                                </th>
                                                                <th class="text-center">{{ $quantity }}
                                                                    <input type="hidden" value="{{ $quantity }}"
                                                                        name="quantity">
                                                                </th>
                                                                <th>
                                                                    <input type="number" name="transfer_quantity"
                                                                        value="{{ $transfer_quantity }}" min="0"
                                                                        max="{{ $quantity }}"
                                                                        onKeyup="maxMumQuentityCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        onChange="maxMumQuentityCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                        id="quantity_{{ $product_id }}"
                                                                        class="form-control">
                                                                </th>
                                                                <th style="width: 30px !important; text-align: center;"> <i
                                                                        class="fa fa-trash-o"
                                                                        onclick="delete_transfer_items({{ $product_id }})"
                                                                        style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                                </th>
                                                            </tr>
                                                        @endforeach
                                                    @else
                                                        @php
                                                            $total_qty = 0;
                                                            $cart_quantity = 0;
                                                        @endphp
                                                    @endif
                                                </tbody>
                                                <tfoot>
                                                    <tr id="tfoot" class="tfoot active">
                                                        <th colspan="3" class="text-right"> <strong>Total
                                                                Quantity : </strong></th>

                                                        <th class="text-right">
                                                            <strong id="total_transfer_qty">{{ $total_qty }}</strong>
                                                            <input type="hidden" name="total_quantity"
                                                                id="transfer_total_qty" value="{{ $total_qty }}">
                                                        </th>
                                                        <th class="text-center"> <i class="fa fa-trash-o"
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
                                <div class="clearfix"></div>
                                <input type="hidden" name="total_items" value="" id="total_items" required="required"
                                    data-bv-field="total_items">
                                <div class="row" id="bt">
                                    <div class="col-md-12">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="note">Note</label>
                                                <div>
                                                    <textarea name="note" cols="40" rows="10" class="form-control" id="note" dir="ltr"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="fprom-group">
                                        <input type="submit" name="add_sale" value="Submit" id="" class="btn btn-primary"
                                            style="padding: 6px 15px; margin:15px 0;">
                                        <a href="{{ route('admin.transfer.details') }}" class="btn btn-danger" id="reset"
                                            tabindex="-1">Reset</a>
                                    </div>
                                </div> <small class="help-block" data-bv-validator="notEmpty" data-bv-for="total_items"
                                    data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                    value
                                </small>
                            </div>
                        </div>
                </div>
                <div id="bottom-total" class="well well-sm"
                    style="margin-bottom: 0px; position: fixed; bottom: 0px; width: 1197px; z-index: 2;">
                    <table class="table table-bordered table-condensed totals" style="margin-bottom:0;">
                        <tbody>
                            <tr class="warning">
                                <td>Items <span class="totals_val pull-right" id="titems">0</span>
                                </td>
                                <td>Total <span class="totals_val pull-right" id="total">0.00</span>
                                </td>
                                <td>Order Discount <span class="totals_val pull-right" id="tds">0.00</span>
                                </td>
                                <td>Order Tax <span class="totals_val pull-right" id="ttax2">0.00</span>
                                </td>
                                <td>Shipping <span class="totals_val pull-right" id="tship">0.00</span>
                                </td>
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
        $("#supplier_id").select2();

        $("#add_item").autocomplete({

            minLength: 2,
            source: function(request, response) {
                var warehouse_id = $('#warehouse_id').val();
                var to_warehouse_id = $('#to_warehouse_id').val();
                if (warehouse_id == '') {

                    alert('Please Select Form Warehouse');

                } else if (to_warehouse_id == '') {

                    alert('Please Select To Warehouse');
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
                var to_warehouse_id = $('#to_warehouse_id').val();
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.transfer.details') }}',
                    data: {
                        product_id: product_id,
                        warehouse_id: warehouse_id,
                        to_warehouse_id: to_warehouse_id,
                        transfer_quantity: 1,
                        type: 1
                    },
                    success: function(response) {
                        // cosole.log(response);
                        if (response == 0) {
                            alert('ok');
                        } else {
                            $('#cart_quantity').val(1);
                            var quantity = response.quantity;

                            var ckdup = $('#checkDuplicate_' + response.product_id + '').val();
                            // alert(ckdup);
                            if (ckdup) {
                                var oldQty = $('#quantity_' + response.product_id + '').val();
                                oldQty++;
                                $('#quantity_' + response.product_id + '').val(oldQty);
                                // count_purchase_total(response.id);
                                // alert(response.id);
                            } else {
                                $('.ui-sortable').prepend(`<tr>
                                    <th class="col-md-4">${response.name} <input type="hidden" id="checkDuplicate_${response.product_id}" value="${response.product_id}"></th>
                                    <th class="col-md-1">${response.sku}</th>
                                    <th class="col-md-1">${response.quantity}</th>
                                    <th class="col-md-1"><input type="number" name="quantity" id="quantity_${response.product_id}" onKeyup="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})" onChange="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})" value="1" min="0" max="${response.quantity}"  class="form-control" ></th>
                                    <th style="width: 30px !important; text-align: center;">
                                    <i class="fa fa-trash-o"
                                    onclick="delete_transfer_items(${response.product_id})"
                                    style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                    </th>
                                </tr>`);
                            }
                        }
                        get_cart_total_quantity();
                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });

            }
        });

        function get_cart_total_quantity() {
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.get_total_quantity') }}',
                data: {},
                success: function(result) {
                    // alert(result.quantity);
                    $("#total_transfer_qty").html(result.quantity);
                    $("#transfer_total_qty").val(result.quantity);

                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }

        function maxMumQuentityCheck(id, warehouse_id) {
            var max = parseInt($("#quantity_" + id + "").attr('max'));
            var min = parseInt($("#quantity_" + id + "").attr('min'));
            // alert('pk');
            if ($("#quantity_" + id + "").val() > max) {
                $("#quantity_" + id + "").val(max);
                alert('Maximun Value is ' + max + '');
            } else if ($("#quantity_" + id + "").val() < min) {
                $("#quantity_" + id + "").val(min);

            }
            var quantity = $("#quantity_" + id + "").val();
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.transfer.details') }}',
                data: {
                    product_id: id,
                    warehouse_id: warehouse_id,
                    transfer_quantity: quantity,
                    type: 2
                },
                success: function(result) {
                    get_cart_total_quantity();
                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }

        function checkValue() {
            var cart_quantity = $('#cart_quantity').val();
            if (cart_quantity == 0) {
                alert('Select Mimimum One Product in the cart');
                return false;
            }
        }

        function getWarehouse() {
            var warehouse_id = $('#warehouse_id').val();
            // alert(warehouse_id); 
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.transfer.towarehouse') }}',
                data: {
                    warehouse_id: warehouse_id,
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response);
                    var ht = `<select class="form-control" id="to_warehouse_id" name="to_warehouse_id">
                        <option value="">Selecet Warehouse</option>`;
                    $.each(response.warehouse, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        // console.log(value);
                    });
                    ht += `</select>`;
                    $('#to_warehouse_1').hide();
                    $('#to_warehouse_2').html(ht);

                }
            });
        }



        function delete_transfer_items(id) {
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.transfer_cart_product_delete') }}',
                data: {
                    product_id: id,
                },
                success: function(response) {
                    console.log(response)
                    $('.ui-sortable').html('');
                    var total_qty = 0;
                    $.each(response, function(key, value) {

                        $('.ui-sortable').prepend(`<tr>
                            <th class="col-md-4">${value.name} <input type="hidden" id="checkDuplicate_${value.product_id}" value="${value.product_id}"></th>
                            <th class="col-md-1">${value.sku}</th>
                            <th class="col-md-1">${value.quantity}</th>
                            <th class="col-md-1"><input type="number" name="quantity" id="quantity_${value.product_id}" onKeyup="maxMumQuentityCheck(${value.product_id},${value.warehouse_id})" onChange="maxMumQuentityCheck(${value.product_id},${value.warehouse_id})" value="1" min="0" max="${value.transfer_quantity}"  class="form-control" ></th>
                            <th style="width: 30px !important; text-align: center;">
                            <i class="fa fa-trash-o"
                            onclick="delete_transfer_items(${value.product_id})"
                            style="opacity:0.5; filter:alpha(opacity=50);"></i>
                            </th>
                        </tr>`);

                        total_qty = total_qty + value.transfer_quantity;

                    });
                    $("#total_transfer_qty").html(total_qty);
                    $("#transfer_total_qty").html(total_qty);

                    // get_cart_total_quantity();
                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }


        // barcode scanner double enter preventDefault
        $(":input").keypress(function(event) {
            if (event.which == '10' || event.which == '13') {
                event.preventDefault();
            }
        });

        function set_null() {
            document.getElementById("add_item").value = "";
        }
    </script>
@endpush

@push('select2_scripts')
    <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
@endpush
