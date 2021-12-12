    @extends('admin.layouts.master')

    @section('title')
        Add Purchase
    @endsection
    @section('content')
        <div class="row">
            <div class="col-sm-12 col-md-12">
                <ul class="breadcrumb">
                    <li><a href="#">Home</a></li>
                    <li><a href="#">Purchases</a></li>
                    <li class="active"></li>
                    <li class="right_log hidden-xs">List Purchases
                        Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
                </ul>
            </div>
        </div>
        <div class="box">
            <div class="box-header">
                <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add Purchase</h2>
            </div>
            <div class="box-content">
                <div class="row">
                    <div class="col-lg-12">

                        <p class="introtext">Please fill in the information below. The field labels marked with * are
                            required input fields.</p>
                        <form action="{{ route('admin.purchase.store') }}" enctype="multipart/form-data" method="post">
                            @csrf




                            <div class="row">
                                <div class="col-lg-12">

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="podate">Date</label>
                                            <input type="date" name="date" value="" id=""
                                                class="form-control input-tip ">
                                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="date"
                                                data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                                value</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="poref">Reference No</label> <input type="text" name="reference_no"
                                                value="" class="form-control input-tip" id="poref" data-original-title=""
                                                title="">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="warehouse_id">Warehouse </label>
                                            <select name="warehouse_id" id="warehouse_id"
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
                                            <label for="postatus">Status *</label>
                                            <select name="status" id="postatus" class="form-control input-tip select"
                                                data-placeholder="Select Status" data-original-title="Status"
                                                data-bv-field="status">
                                                <option value="received">Received</option>
                                                <option value="pending">Pending</option>
                                                <option value="ordered">Ordered</option>
                                            </select>
                                            <small class="help-block" data-bv-validator="notEmpty" data-bv-for="status"
                                                data-bv-result="NOT_VALIDATED" style="display: none;">Please enter/select a
                                                value</small>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="document">Attach Document</label> <span
                                                class="file-input file-input-new">
                                                <input id="document" type="file" data-browse-label="Browse ..."
                                                    name="document" data-show-upload="false" data-show-preview="false"
                                                    class="form-control file">
                                                {{-- <div class="input-group ">
                        <div tabindex="-1" class="form-control file-caption  kv-fileinput-caption">
                            <div class="file-caption-name"></div>
                        </div>
                        <div class="input-group-btn">
                            <button type="button"
                                class="btn btn-default btn-danger fileinput-remove fileinput-remove-button"
                                tabindex="-1"><i class="fa fa-ban-circle"></i> Remove</button>

                            <div class="btn btn-primary btn-file"> <i class="fa fa-folder-open"></i>
                                &nbsp;Browse ... <input id="document" type="file"
                                    data-browse-label="Browse ..." name="document"
                                    data-show-upload="false" data-show-preview="false"
                                    class="form-control file"></div>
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
                                                        <label for="posupplier">Supplier</label>
                                                        <div class="input-group">
                                                            <select name="supplier_id" id="" data-placeholder="Select Supplier"
                                                                class="form-control input-tip select">
                                                                @forelse ($suppliers as $supplier)
                                                                    <option value=""></option>
                                                                    <option value="{{ $supplier->id }}">
                                                                        {{ $supplier->name }}</option>
                                                                @empty
                                                                    <span>Do</span>
                                                                @endforelse

                                                            </select>
                                                           <div class="input-group-addon no-print"
                                                                style="padding: 2px 5px; border-left: 0;">
                                                                <a href="#" id="view-supplier" class="external"
                                                                    data-toggle="modal" data-target="#myModal"
                                                                    tabindex="-1">
                                                                    <i class="fa fa-2x fa-user" id="addIcon"></i>
                                                                </a>
                                                            </div>
                                                            <div class="input-group-addon no-print"
                                                                style="padding: 2px 5px;">
                                                                <a href=""
                                                                    id="add-supplier" class="external"
                                                                    data-toggle="modal" data-target="#myModal"
                                                                    tabindex="-1">
                                                                    <i class="fa fa-2x fa-plus-circle" id="addIcon"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>


                                    <div class="col-md-12" id="sticker" style="width: 1261px; z-index: 2; top: 0px;">
                                        <div class="well well-sm">
                                            <div class="form-group" style="margin-bottom:0;">
                                                <div class="input-group wide-tip">
                                                    <div class="input-group-addon"
                                                        style="padding-left: 10px; padding-right: 10px;">
                                                        <i class="fa fa-barcode addIcon fa-2x"></i>
                                                    </div>
                                                    <input type="text" name="add_item" value=""
                                                        class="form-control ui-autocomplete-input input-lg" id="add_item"
                                                        placeholder="Please add products to order list" autocomplete="off">
                                                    <div class="input-group-addon"
                                                        style="padding-left: 10px; padding-right: 10px;">
                                                        <a href="" id="addManually1" tabindex="-1"><i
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
                                                            <th class="col-md-1">Discount</th>
                                                            <th class="col-md-1">Product Tax</th>
                                                            <th>Subtotal (<span class="currency">BDT</span>)
                                                            </th>
                                                            <th style="width: 30px !important; text-align: center;"><i
                                                                    class="fa fa-trash-o"
                                                                    style="opacity:0.5; filter:alpha(opacity=50);"></i></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="ui-sortable">
                                                        @php
                                                    
                                                        $pr = 0;
                                                        $offer_pr = 0;
                                                        $qty = 0;
                                                        $disc = 0;
                                                        $s_total = 0;
                                                        $total_tax = 0;
                                                        
                                                    @endphp
                                                    @if (Session::has('cart_product_list'))
    
                                                        @foreach (Session::get('cart_product_list') as $key => $value)
    
                                                            @php
                                                                $cart_product_list = Session::get('cart_product_list');
                                                                $product_name = $cart_product_list[$key]['name'];
                                                                $product_price = $cart_product_list[$key]['price'];
                                                                $product_tax_rate = $cart_product_list[$key]['tax_rate'];
                                                                $product_id = $cart_product_list[$key]['product_id'];
                                                                $warehouse_id = $cart_product_list[$key]['warehouse_id'];
                                                                $quantity = $cart_product_list[$key]['quantity'];
                                                                $sale_quantity = $cart_product_list[$key]['sale_quantity'];
                                                                
                                                                if ($cart_product_list[$key]['offer_price'] > 0) {
                                                                    $discount = ($cart_product_list[$key]['price'] - $cart_product_list[$key]['offer_price']) * $cart_product_list[$key]['sale_quantity'];
                                                                    $tax_value = ceil(($cart_product_list[$key]['offer_price'] / 100) * $cart_product_list[$key]['tax_rate'] * $cart_product_list[$key]['sale_quantity']);
                                                                    $total_sale = $cart_product_list[$key]['offer_price'] * $cart_product_list[$key]['sale_quantity'];
                                                                    $sub_total = $total_sale + $tax_value;
                                                                    $sale_price = $cart_product_list[$key]['offer_price'];
                                                                
                                                                    $pr += $cart_product_list[$key]['price'];
                                                                    $offer_pr += $cart_product_list[$key]['offer_price'];
                                                                    $qty += $cart_product_list[$key]['sale_quantity'];
                                                                    $disc += $discount;
                                                                    $s_total += $sub_total;
                                                                    $total_tax += $tax_value;
                                                                } else {
                                                                    $discount = 0;
                                                                    $tax_value = ceil(($cart_product_list[$key]['price'] / 100) * $cart_product_list[0]['tax_rate'] * $cart_product_list[$key]['sale_quantity']);
                                                                    $total_sale = $cart_product_list[$key]['price'] * $cart_product_list[$key]['sale_quantity'];
                                                                    $sub_total = $total_sale + $tax_value;
                                                                    $sale_price = $cart_product_list[$key]['price'];
                                                                
                                                                    $pr += $cart_product_list[$key]['price'];
                                                                    $offer_pr += $cart_product_list[$key]['offer_price'];
                                                                    $qty += $cart_product_list[$key]['sale_quantity'];
                                                                    $disc += $discount;
                                                                    $s_total += $sub_total;
                                                                    $total_tax += $tax_value;
                                                                }
                                                                
                                                            @endphp
                                                            <tr>
                                                                <th class="col-md-4">{{ $product_name }}
                                                                    <input type="hidden" value="{{ $product_id }}"
                                                                        name="product_id[]">
                                                                </th>
                                                                <th class="col-md-1">
                                                                    {{ $product_price }}
                                                                    <input type="hidden" name="unit_price[]"
                                                                        value="{{ $product_price }}">
                                                                </th>
                                                                <th class="col-md-1">
                                                                    <input type="number" name="quantity[]"
                                                                        value="{{ $sale_quantity }}" min="0"
                                                                        max="{{ $quantity }}"
                                                                        onKeyup="maxMumQuentityCheck({{ $sale_price }},{{ $product_id }},{{ $warehouse_id }})"
                                                                        onchange="maxMumQuentityCheck({{ $sale_price }},{{ $product_id }},{{ $warehouse_id }})"
                                                                        id="quantity_{{ $product_id }}"
                                                                        class="form-control">
                                                                </th>
                                                                <th class="col-md-1"
                                                                    id="discount_{{ $product_id }}">{{ $discount }}
                                                                    <input type="hidden" name="discount"
                                                                        value="{{ $discount }}">
                                                                </th>
                                                                <th class="col-md-1" id="tax_{{ $product_id }}">
                                                                    {{ $tax_value }}({{ $product_tax_rate }})
                                                                    <input type="hidden" name="tax_value"
                                                                        value=" {{ $tax_value }}">
                                                                    <input type="hidden" name="product_tax_rate"
                                                                        value=" {{ $product_tax_rate }}">
                                                                </th>
                                                                <th id="subTotal_{{ $product_id }}">
                                                                    {{ $sub_total }}
                                                                    <input type="hidden" name="sub_total"
                                                                        value="{{ $sub_total }}">
                                                                </th>
                                                                <th style="width: 30px !important; text-align: center;">
                                                                    <i class="fa fa-trash-o"
                                                                        style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                                </th>
                                                            </tr>
    
                                                        @endforeach
    
                                                    @else
                                                        @php
                                                            
                                                            $pr = 0;
                                                            $offer_pr = 0;
                                                            $qty = 0;
                                                            $disc = 0;
                                                            $s_total = 0;
                                                            $total_tax = 0;
                                                            
                                                        @endphp
    
                                                    @endif
                                                    </tbody>
                                                    <tfoot>
                                                        <tr id="tfoot" class="tfoot active">
                                                            <th colspan="1">Total</th>
                                                            <th class="">{{ $pr }} <input type="hidden"
                                                                    name="total_price" value="{{ $pr }}"></th>
                                                            <th class="text-right">{{ $qty }}
                                                                <input type="hidden" name="quantity"
                                                                    value="{{ $qty }}">
                                                            </th>
                                                            <th class="text-right">{{ $disc }}
                                                                <input type="hidden" name="discounts"
                                                                    value="{{ $disc }}">
                                                            </th>
                                                            <th class="text-right">{{ $total_tax }}
                                                                <input type="hidden" name="tax_s" value="{{ $total_tax }}">
                                                            </th>
                                                            <th class="text-right">{{ $s_total }}
                                                                <input type="hidden" name="sub_total_amount"
                                                                    value="{{ $s_total }}">
                                                            </th>
                                                            <th class="">
                                                                <i class="fa fa-trash-o"
                                                                    style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                                                    <input type="hidden" id="cart_quantity" value="0" name="cart_quantity">
                                                            </th>
                                                        </tr>
        
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                    <input type="hidden" name="total_items" value="" id="total_items"
                                        data-bv-field="total_items">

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
                                                    <select name="order_tax" class="form-control input-tip">
                                                        <option value="1">No Tax</option>
                                                        @forelse ($taxes as $item)
                                                            <option value="2">VAT@ {{ $item->rate }}%</option>
                                                        @empty

                                                        @endforelse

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
                                            <div class="">
                                                <textarea name="note" cols="40" rows="10" class="form-control" id="ponote"
                                                    dir="ltr"></textarea>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-md-12">
                                        <div class="from-group"><input type="submit" value="Submit" id=""
                                                class="btn btn-primary">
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
                url: '{{ URL::route('admin.product.search_purchase_details') }}',
                data: {
                    id: product_id,
                    warehouse_id: warehouse_id,
                    sale_quantity: 1,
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
                        <th class="col-md-4">${response.name}</th>
                        <th class="col-md-1">${unit_price}</th>
                        <th class="col-md-1"><input type="number" name="quantity" value="1" min="0" max="${response.quantity}" onKeyup="maxMumQuentityCheck(${sale_price},${response.id},${response.warehouse_id})" onchange="maxMumQuentityCheck(${sale_price},${response.id},${response.warehouse_id})" id="quantity_${response.id}" class="form-control" ></th>
                        <th class="col-md-1" id="discount_${response.id}">${discount}</th>
                        <th class="col-md-1" id="tax_${response.id}">${tax_value}(${tax_rate})</th>
                        <th id="subTotal_${response.id}">${sub_total}</th>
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
        var cart_quantity = 1;
            var cart_quantity = $('#cart_quantity').val();
            if(cart_quantity == 0){
                alert('Select Mimimum One Product in the cart');
                return false;
            }
        }
</script>

@endpush
