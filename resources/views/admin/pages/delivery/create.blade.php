@extends('admin.layouts.master')
 @section('title') Add Sales @endsection
  @section('content')
<div class="row">
    <div class="col-sm-12 col-md-12">
        <ul class="breadcrumb">
            <li><a href="#">Home</a></li>
            <li class="active">Add Sales</li>
            <li class="right_log hidden-xs"> Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021
                    15:11 )</span> </li>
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
                @include('admin.alert_message')
                <form action="{{ route('admin.delivery.store') }}" enctype="multipart/form-data" method="post"
                    onSubmit="return checkValue()">
                    @csrf
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="order_date">Date</label>
                                    <input type="date" name="order_date" value="" class="form-control input-tip "
                                        id="order_date" data-bv-field="order_date"> @error('order_date')
                                    <div class="alert alert-danger">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="biller_id">Delivery Man </label>
                                   <select name="" id=""  class="form-control">
                                       <option value="">Select Delivery Man</option>
                                       @forelse ($delivery_man as $item)
                                       <option value="{{   $item->id}}">{{  $item->name}}</option>
                                       @empty
                                           
                                       @endforelse
                                      
                                   </select>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                            <div class="col-md-12" id="sticker" style="width: 1197px; z-index: 2; top: 0px;">
                                <div class="well well-sm">
                                    <div class="form-group" style="margin-bottom:0;">
                                        <div class="input-group wide-tip">
                                            <div class="input-group-addon"
                                                style="padding-left: 10px; padding-right: 10px;"> <i
                                                    class="fa fa-barcode addIcon fa-2x"></i> </div>
                                            <input type="text" name="add_item" value=""
                                                class="form-control ui-autocomplete-input input-lg" id="add_item"
                                                placeholder="Please add products to order list" autocomplete="on">
                                            <div class="input-group-addon"
                                                style="padding-left: 10px; padding-right: 10px;">
                                                <a href="#" id="addManually" class="tip" title=""
                                                    data-original-title="Add Product Manually" tabindex="-1"> <i
                                                        class="fa fa-plus-circle addIcon fa-2x" id="addIcon"></i> </a>
                                            </div>
                                            <div class="input-group-addon"
                                                style="padding-left: 10px; padding-right: 10px;">
                                                <a href="#" id="sellGiftCard" class="tip" title=""
                                                    data-original-title="Sell Gift Card" tabindex="-1"> <i
                                                        class="fa fa-credit-card addIcon fa-2x" id="addIcon"></i> </a>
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
                                                    <th> Subtotal (<span class="currency">BDT</span>) </th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="ui-sortable">
                                            </tbody>
                                            <tfoot>
                                                <tr id="tfoot" class="tfoot active">
                                                    <th colspan="2">Total</th>
                                                </tr>

                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                            <div class="col-md-12">
                                <div class="fprom-group"><input type="submit" name="add_sale" value="Submit" id=""
                                        class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;">
                                    <button type="button" class="btn btn-danger" id="reset"
                                        tabindex="-1">Reset</button>
                                </div>
                            </div>
                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="total_items"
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
@push('scripts')
<script>
    $("#customer_id").select2();

    $("#add_item").autocomplete({

        minLength: 1,
        source: function(request, response) {
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.delivery.order') }}',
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
            var customer_id = $('#customer_id').val();
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.delivery.search_order_details') }}',
                data: {
                    id: product_id,
                    warehouse_id: warehouse_id,
                    sale_quantity: 1,
                    customer_id: customer_id,
                },
                success: function(response) {
                    alert(response);
                    if (response == 0) {
                        alert('ok');
                    } else {
                        $('#cart_quantity').val(1);
                        var unit_price = response.price;
                        var offer_price = response.offer_price;
                        var quantity = response.quantity;
                        var tax_rate = response.tax_rate;

                        var offer_start_date = Date.parse(response.offer_start_date);
                        var offer_end_date = Date.parse(response.offer_end_date);

                        if (offer_price > 0 && offer_start_date <= Date.now() &&
                            offer_end_date >=
                            Date.now()) {
                            var discount = unit_price - offer_price;
                            var sale_price = offer_price;
                            var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                            var sub_total = sale_price + tax_value;
                        } else {
                            var sale_price = unit_price;
                            var discount = 0;
                            var tax_value = Math.ceil((sale_price / 100) * tax_rate);
                            var sub_total = sale_price + tax_value;
                        }
                        $('.ui-sortable').prepend(` <tr>
                        <th class="col-md-4">${response.id}</th>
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


    function maxMumQuentityCheck(salePrice, id, warehouse_id) {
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
            url: '{{ URL::route('admin.product.search_product_details') }}',
            data: {
                id: id,
                warehouse_id: warehouse_id,
                sale_quantity: quantity
            },
            success: function(result) {
                //alert('here');
                var tier_quantity_three = result.tier_quantity_three;
                var tier_quantity_two = result.tier_quantity_two;
                var tier_quantity_one = result.tier_quantity_one;
                var tax_rate = result.tax_rate;


                if (quantity >= tier_quantity_three) {
                    var sale_price = result.tier_price_three;

                } else if (quantity >= tier_quantity_two) {
                    var sale_price = result.tier_price_two;

                } else if (quantity >= tier_quantity_one) {
                    var sale_price = result.tier_price_one;

                } else {
                    var sale_price = salePrice;
                }
                //alert(sale_price);

                var unit_price = result.price;
                var discount_price = quantity * unit_price - sale_price * quantity;
                var total_product_price = sale_price * quantity;
                var tax_value = Math.ceil((total_product_price / 100) * tax_rate);
                var sub_total = total_product_price + tax_value;
                // alert(discount_price);
                $("#net_price_" + id + "").val(sale_price);
                $("#discount_" + id + "").html(discount_price);
                $("#subTotal_" + id + "").html(sub_total);
                $("#tax_" + id + "").html(tax_value + '(' + tax_rate + ')');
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
</script>

@endpush
