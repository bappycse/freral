@extends('admin.layouts.master')
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active"> <a href="">Sales</a></li>
                <li>Edit Sale</li>
            </ul>
        </div>
    </div>
    @include('admin.alert_message')
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Edit Sale</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please fill in the information below. The field labels marked with * are
                        required input fields.</p>
                    <form action="{{ route('admin.sales.update', $order->id) }}" method="POST"
                          onSubmit="return checkValue()">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="order_date">Date</label>
                                        <input type="date" name="order_date" readonly
                                               value="{{ $order->order_date }}" class="form-control input-tip"
                                               id="order_date" data-bv-field="order_date"> @error('order_date')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="reference_no">Reference No</label>
                                        <input type="text" name="reference_no" readonly
                                               value="{{ $order->reference_no }}" class="form-control input-tip"
                                               id="reference_no"> @error('reference_no')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="biller_id">Biller </label>
                                        <input name="biller_id" readonly type="hidden" class="form-control"
                                               value="{{ Auth::user()->id }}">
                                        <input type="text" class="form-control" value="{{ Auth::user()->name }}"
                                               readonly>
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <div class="col-md-12">
                                    <div class="panel panel-warning">
                                        <div class="panel-heading">Note: Warehouse & Customer not changeble</div>
                                        <div class="panel-body" style="padding: 5px;">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="">Customer </label>
                                                    <div class="input-group">
                                                        <input name="customer_id" id="customer_id" type="hidden"
                                                               class="form-control" value="{{ $order->customer_id }}">
                                                        <input type="text" name="customer_name" class="form-control"
                                                               value="{{ $order->customer ? $order->customer->name : $order->name }}"
                                                               readonly>

                                                        <div class="input-group-addon no-print"
                                                             style="padding: 2px 7px; border-left: 0;">
                                                            <a href="#"
                                                               onClick="customerView({{ $order->customer_id }})"
                                                               class="external" data-toggle="modal"
                                                               data-target="#customerModalView" tabindex="-1"> <i
                                                                    class="fa fa-eye" id="addIcon"
                                                                    style="font-size: 1.2em;"></i> </a>
                                                        </div>
                                                    </div>
                                                    @error('customer_id')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror

                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="warehouse_id">Warehouse </label>
                                                    <input name="warehouse_id" id="warehouse_id" type="hidden"
                                                           class="form-control" value="{{ $order->warehouse_id }}">
                                                    <input type="text" class="form-control"
                                                           value="{{ ucfirst($order->warehouse->name) }}" readonly>

                                                </div>
                                            </div>

                                            <div class="col-md-4 form-group" id="show_web_option">

                                                <label for="warehouse_id">shop </label>
                                                <select disabled name="web_id" id="web_id" required="required"
                                                        class="form-control pos-input-tip">
                                                    <option value="">Select Warehouse</option>
                                                    <option {{ $order->web_id == 1 ? 'selected' : '' }}
                                                            value="1">Savers Hall</option>
                                                    <option {{ $order->web_id == 2 ? 'selected' : '' }}
                                                            value="2">Eurasia Supplies</option>
                                                </select>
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
                                                        class="fa fa-barcode addIcon fa-2x"></i> </div>
                                                <input type="text" name="add_item" value=""
                                                       onclick="set_null();" id="add_item"
                                                       class="form-control ui-autocomplete-input input-lg"
                                                       placeholder="Please add products to order list" autocomplete="on">
                                                <div class="input-group-addon"
                                                     style="padding-left: 10px; padding-right: 10px;">
                                                    <a href="#" id="addManually" class="tip" title=""
                                                       data-original-title="Add Product Manually" tabindex="-1">
                                                        <i class="fa fa-plus-circle addIcon fa-2x" id="addIcon"> </i>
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
                                                   class="table items table-striped table-bordered table-condensed table-hover">
                                                <thead>
                                                <tr>
                                                    <th style="width: 50%">Product (Code - Name)</th>
                                                    <th style="width: 100px">L.&nbsp;P.Price</th>
                                                    <th style="width: 100px">Unit&nbsp;Price</th>
                                                    <th>Sale Price</th>
                                                    @if ($order->reseller_id != null)
                                                        <th>Customer Price</th>
                                                    @endif
                                                    <th>Quantity</th>
                                                    <th>Subtotal (<span class="currency">BDT</span>) </th>
                                                    <th style="width: 20px">Action</th>
                                                </tr>
                                                </thead>

                                                <tbody class="ui-sortable">


                                                </tbody>

                                                <tfoot>


                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="taxes_id">Order Tax </label>
                                        <select name="taxes_id" id="taxes_id" class="form-control"
                                                onChange="calculateTaxShippingDiscount()">
                                            <option value="">No Tax</option>

                                        </select>

                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="shipping_charge">Shipping</label>
                                        <input type="text" name="shipping_charge"
                                               value="{{ $order->shipping_charge }}"
                                               class="form-control input-tip set_null" id="shipping_charge"
                                               onKeyUp="calculateTaxShippingDiscount()">

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="payment_term">Order Discount</label>
                                        <input type="text" name="order_discount" id="order_discount"
                                               value="{{ $order->order_discount }}" min="0"
                                               class="form-control set_null" onKeyUp="calculateTaxShippingDiscount()">

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="paid">Paid Amount</label>
                                        <input type="text" name="paid" value="{{ $order->paid }}"
                                               class="form-control" id="paid" onKeyup="paidAmount()" readonly>
                                    </div>
                                </div>
                                @php
                                    $dueAmount =
                                        $order->taxes_value +
                                        $order->shipping_charge -
                                        $order->order_discount -
                                        $order->paid;
                                @endphp
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="due">Due Amount</label>
                                        <input type="text" name="due" id="due" value="{{ $dueAmount }}"
                                               class="form-control" readonly>

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="payment_status">Payment Status</label>
                                        <select name="payment_status" id="payment_status" class="form-control input-tip"
                                                required>
                                            @if ($order->payment_status == 0)
                                                <option value="0">Due</option>
                                            @elseif($order->payment_status == 1)
                                                <option value="1">Paid</option>
                                            @else
                                                <option value="2">Partial</option>
                                            @endif
                                        </select>

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="payment_term">Payment Term</label>
                                        <select name="payment_term" class="form-control input-tip select">
                                            <option value="Cash on Delivery"
                                                {{ $order->payment_term == 'Cash on Delivery' ? 'selected' : '' }}>
                                                Cash on
                                                Delivery</option>
                                            <option value="Cash"
                                                {{ $order->payment_term == 'Cash' ? 'selected' : '' }}>Cash
                                            </option>
                                            <option value="Online Payment"
                                                {{ $order->payment_term == 'Online Payment' ? 'selected' : '' }}>
                                                Online
                                                Payment</option>
                                        </select>

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="order_status">Sale Status</label>


                                        <span id="reason_for_cancel"></span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="attachment">Attach Document</label>
                                        <span class="file-input file-input-new">
                                            <input type="file" data-browse-label="Browse ..." name="attachment"
                                                   data-show-upload="false" data-show-preview="false"
                                                   class="form-control file">
                                        </span>
                                    </div>
                                </div>

                                <div class="clearfix"></div>

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="reseller_package_price">Select Packet</label>
                                        <select name="reseller_package_type" class="form-control input-tip" id="reseller_package_type_select">
                                            <option value=""></option>

                                        </select>

                                    </div>
                                </div>

                                <div class="col-sm-4" id="packet_price_wrapper" style="display: none ;">
                                    <div class="form-group">
                                        <label for="reseller_package_price">Packet Price</label>
                                        <input type="text" id="reseller_package_price" name="reseller_package_price" class="form-control" placeholder="Selected Packet Price" value="{{old('reseller_package_price',$order->reseller_package_price)}}" />
                                    </div>
                                </div>


                                <input type="hidden" name="total_items" value="" id="total_items"
                                       required="required" data-bv-field="total_items">

                                <div class="row" id="bt">
                                    <div class="col-md-12">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="sale_note">Sale Note</label>
                                                <div>
                                                    <textarea name="sale_note" cols="40" rows="10" class="form-control" id="sale_note" dir="ltr">
                                                        {{ $order->sale_note }}
                                                    </textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="staff_note">Staff Note</label>
                                                <div>
                                                    <textarea name="staff_note" cols="40" rows="10" class="form-control" id="staff_note" dir="ltr">{{ $order->staff_note }}</textarea>
                                                </div>

                                            </div>
                                        </div>


                                    </div>

                                </div>
                                <div class="col-md-12">
                                    <div class="fprom-group">
                                        <input type="submit" name="add_sale" value="Update" id=""
                                               class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;">
                                        <a href="{{ route('admin.update_sale_session_destroy') }}"
                                           class="btn btn-danger">Reset</a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @include('admin.pages.product.product_details_modal')

@endsection



