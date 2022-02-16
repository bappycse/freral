@extends('admin.layouts.master') @section('title') Add Transfer @endsection @section('content')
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
                                    <input type="date" name="order_date" value="{{date('Y-m-d')}}" class="form-control input-tip "
                                        id="order_date" data-bv-field="order_date">
                                        @error('order_date')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="warehouse_id">From Warehouse</label>
                                    <select name="warehouse_id" id="warehouse_id" required="required"
                                        class="form-control" onChange="getWarehouse()">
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
                                    <label for="to_warehouse_id">To Warehouse</label>
                                    <span id="to_warehouse_1">
                                        <select class="form-control"  name="to_warehouse_id">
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
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="reference_no">Reference No</label>
                                    <input type="text" name="reference_no" value="" class="form-control input-tip"
                                        id="reference_no">@error('reference_no')
                                    <div class="alert alert-danger">{{ $message }}</div>@enderror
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

                            <div class="col-md-12" id="sticker" style="width: 1197px; z-index: 2; top: 0px;">
                                <div class="well well-sm">
                                    <div class="form-group" style="margin-bottom:0;">
                                        <div class="input-group wide-tip">
                                            <div class="input-group-addon"
                                                style="padding-left: 10px; padding-right: 10px;"> <i
                                                    class="fa fa-barcode addIcon fa-2x"></i>
                                            </div>
                                            <input type="text" name="add_item" value=""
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
                                                    <th class="col-md-2">Product (Code - Name)</th>
                                                    <th class="col-md-2">SKU</th>
                                                    <th class="col-md-2">Quantity</th>
                                                    <th class="col-md-2">Available Quantity</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="ui-sortable">
                                                @php
                                                    
                                                    $qty = 0;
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
                                                            $sale_quantity = $session_transfer_list[$key]['sale_quantity'];
                                                            
                                                            if ($session_transfer_list[$key]['sale_quantity'] > 0) {
                                                                $qty += $session_transfer_list[$key]['sale_quantity'];
                                                                $total_qty += $session_transfer_list[$key]['quantity'];
                                                            } else {
                                                                $qty += $session_transfer_list[$key]['sale_quantity'];
                                                                $total_qty += $session_transfer_list[$key]['quantity'];
                                                            }
                                                        @endphp
                                                        <tr>
                                                            <th class="col-md-4">{{ $product_name }}
                                                                <input type="hidden" value="{{ $product_id }}"
                                                                    name="product_id[]">
                                                            </th>
                                                            <th class="col-md-4">{{ $sku }}
                                                                <input type="hidden" value="{{ $sku }}"
                                                                    name="sku[]">
                                                            </th>
                                                            <th class="col-md-1">
                                                                <input type="number" name="sale_quantity"
                                                                    value="{{ $sale_quantity }}" min="0"
                                                                    max="{{ $quantity }}"
                                                                    onKeyup="maxMumQuentityCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                    onChange="maxMumQuentityCheck({{ $product_id }},{{ $warehouse_id }})"
                                                                    id="quantity_{{ $product_id }}"
                                                                    class="form-control">
                                                            </th>
                                                            <th class="col-md-4">{{ $quantity }}
                                                                <input type="hidden" value="{{ $quantity }}"
                                                                    name="quantity">
                                                            </th>
                                                            <th style="width: 30px !important; text-align: center;"> <i
                                                                    class="fa fa-trash-o"
                                                                    style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                            </th>
                                                        </tr>
                                                    @endforeach

                                                @else
                                                    @php
                                                        $qty = 0;
                                                        $cart_quantity = 0;
                                                        $total_qty = 0;
                                                    @endphp
                                                @endif
                                            </tbody>
                                            <tfoot>
                                                <tr id="tfoot" class="tfoot active">
                                                    <th></th>
                                                    <th></th>
                                                    <th class="text-left">{{ $qty }}
                                                        <input type="hidden" name="quantity1"
                                                            value="{{ $qty }}">
                                                    </th>
                                                    <th class="text-left">{{ $total_qty }}
                                                        <input type="hidden" name="quantity"
                                                            value="{{ $total_qty }}">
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
                                                <textarea name="note" cols="40" rows="10" class="form-control"
                                                    id="note" dir="ltr"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="fprom-group">
                                    <input type="submit" name="add_sale" value="Submit" id="" class="btn btn-primary"
                                        style="padding: 6px 15px; margin:15px 0;">
                                    <button type="button" class="btn btn-danger" id="reset" tabindex="-1">Reset</button>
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
        </div>{{-- Start Insert Modal --}}
        <div class="modal fade" id="modalCustomerADD" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 font-weight-bold">Add Customer</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span
                                aria-hidden="true">&times;</span>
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
        </div>{{-- End Insert Modal --}}
    </div>
</div>
</div>@endsection @push('scripts')
<script>
    $("#supplier_id").select2();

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
            var to_warehouse_id = $('#to_warehouse_id').val();
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.transfer.details') }}',
                data: {
                    product_id: product_id,
                    warehouse_id: warehouse_id,
                    to_warehouse_id: to_warehouse_id,
                    sale_quantity: 1,
                    // supplier_id: supplier_id,
                },
                success: function(response) {
                    // alert(response);
                    if (response == 0) {
                        alert('ok');
                    } else {
                        $('#cart_quantity').val(1);
                        var quantity = response.quantity;


                        $('.ui-sortable').prepend(` <tr>
                            <th class="col-md-4">${response.name}</th>
                            <th class="col-md-1">${response.sku}</th>
                            <th class="col-md-1"><input type="number" name="quantity" value="1" min="0" max="${response.quantity}" onKeyup="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})" onChange="maxMumQuentityCheck(${response.product_id},${response.warehouse_id})" id="quantity_${response.product_id}" class="form-control" ></th>
                            <th class="col-md-1">${response.quantity}</th>
                            <th style="width: 30px !important; text-align: center;">
                            <i class="fa fa-trash-o"
                            style="opacity:0.5; filter:alpha(opacity=50);"></i>
                            </th>
                            </tr>
	`);
                    }
                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });

        }
    });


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
                sale_quantity: quantity,
            },
            success: function(result) {
                // console.log();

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
                console.log(response);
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
</script>
@endpush

@push('select2_scripts')
<script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>

@endpush
