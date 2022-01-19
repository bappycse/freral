{{ $result }}
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="print-only col-xs-12">
                        <img src="" alt="Rasel Mahmud- ES">
                    </div>
                    <div class="well well-sm">

                        {{-- <div class="col-xs-4 border-right">

                            <div class="col-xs-2"><i class="fa fa-3x fa-user padding010 text-muted"></i></div>
                            <div class="col-xs-10">
                                <h2 class="">{{ $result->name }}</h2>

                                {{ $order_detail->area->name }}<br>{{ $order_detail->district->district_name }}<br>
                                @if ($order_detail->country) {{ $order_detail->country->name }} @endif<p></p>Tel: {{ $order_detail->phone }}<br>Email:
                                {{ $order_detail->email }}
                            </div>
                            <div class="clearfix"></div>
                        </div> --}}

                        {{-- <div class="col-xs-4 border-right">

                            <div class="col-xs-2"><i class="fa fa-3x fa-building padding010 text-muted"></i></div>
                            <div class="col-xs-10">
                                <h2 class="">{{ Auth::user()->name }}</h2>

                                New DOHS Mohakhali<br>Dhaka Dhaka<br>
                                <p></p>Tel: 01800000000<br>Email: {{ Auth::user()->email }}
                            </div>
                            <div class="clearfix"></div>

                        </div> --}}

                        {{-- <div class="col-xs-4">
                            <div class="col-xs-2"><i class="fa fa-3x fa-building-o padding010 text-muted"></i></div>
                            @if ($order_detail->wharehouse)
                                <div class="col-xs-10">
                                    <h2 class="">{{ $order_detail->wharehouse->name }}</h2>
                                    {!! $order_detail->wharehouse->address !!}
                                    <br>
                                </div>
                            @endif

                            <div class="clearfix"></div>
                        </div> --}}
                        <div class="clearfix"></div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="clearfix"></div>
                   
                    <div class="clearfix"></div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped print-table order-table">

                            <thead>

                                <tr>
                                    <th>No.</th>
                                    <th>Name</th>
                                    <th>Quantity</th>
                                    <th style="text-align:center; vertical-align:middle;">Serial No</th>
                                    <th style="padding-right:20px;">Unit Price</th>
                                    <th style="padding-right:20px;">Subtotal</th>
                                </tr>

                            </thead>

                            <tbody>

                                    <tr>
                                        {{-- <td style="text-align:center; width:40px; vertical-align:middle;">
                                            {{ $loop->iteration }}</td> --}}
                                        <td style="vertical-align:middle;">
                                            {{ $result->product_name }}
                                            <br>
                                            {{-- <small> SKU: {{ $details->sku }} </small> --}}
                                        </td>
                                        {{-- <td style="width: 100px; text-align:center; vertical-align:middle;">
                                            {{ $details->quantity }}</td>
                                        <td>{{ $details->serial_no }}</td>
                                        <td style="text-align:right; width:120px; padding-right:10px;">
                                            {{ $details->unit_price }} </td>
                                        <td style="text-align:right; width:120px; padding-right:10px;">
                                            @php
                                                $sub_total = $details->quantity * $details->unit_price;
                                                $grand_total += $sub_total;
                                            @endphp
                                            {{ $sub_total }}
                                        </td> --}}
                                    </tr>
                               

                            </tbody>
                            <tfoot>
                                {{-- <tr>
                                    <td colspan="5" style="text-align:right; padding-right:10px;">Total (BDT)
                                    </td>
                                    <td style="text-align:right; padding-right:10px;">{{ $grand_total }}</td>
                                </tr> --}}


                                {{-- <tr>
                                    <td colspan="5" style="text-align:right; padding-right:10px;;">Order Discount (BDT)</td>
                                    <td style="text-align:right; padding-right:10px;">
                                        <small>({{ $order_detail->order_items[0]->discount }})
                                        </small>
                                        @php
                                            $discount = $order_detail->order_items[0]->discount;
                                        @endphp
                                        {{ $discount }}
                                    </td>
                                </tr> --}}
                                {{-- <tr>
                                    <td colspan="5" style="text-align:right; padding-right:10px;">Order Tax (BDT)</td>
                                    <td style="text-align:right; padding-right:10px;">
                                        @php
                                            $tax = $order_detail->order_items[0]->item_tax;
                                        @endphp
                                        {{ $tax }}
                                    </td>
                                </tr> --}}
                                {{-- <tr>
                                    <td colspan="5" style="text-align:right; padding-right:10px;;">Shipping (BDT)</td>
                                    <td style="text-align:right; padding-right:10px;">
                                        @php
                                            $shipping = $order_detail->shipping_value;
                                        @endphp
                                        {{ $shipping }}
                                    </td>
                                </tr> --}}
                                {{-- <tr>
                                    <td colspan="5" style="text-align:right; font-weight:bold;">Total Amount (BDT)
                                    </td>
                                    <td style="text-align:right; padding-right:10px; font-weight:bold;">
                                        @php
                                            $total = $grand_total + $shipping + $tax - $discount;
                                        @endphp
                                        {{ $total }}

                                    </td>
                                </tr> --}}
                                {{-- <tr>
                                    <td colspan="5" style="text-align:right; font-weight:bold;">Paid (BDT)
                                    </td>
                                    <td style="text-align:right; font-weight:bold;">
                                        @php
                                            $paid = $order_detail->paid;
                                        @endphp
                                        {{ $paid }}
                                    </td>
                                </tr> --}}
                                {{-- <tr>
                                    <td colspan="5" style="text-align:right; font-weight:bold;">Balance (BDT)
                                    </td>
                                    <td style="text-align:right; font-weight:bold;">{{ $total - $paid }}</td>
                                </tr> --}}

                            </tfoot>
                        </table>
                    </div>

                    <div class="row">
                        <div class="col-xs-6">

                        </div>

                        {{-- <div class="col-xs-6">
                            <div class="well well-sm">
                                <p>Created by: {{ Auth::user()->name }} </p>
                                <p>Date: {{ Auth::user()->created_at }}</p>
                            </div>
                        </div> --}}
                    </div>

                    <div id="payment_buttons" class="row text-center padding10 no-print">

                        <div class="col-xs-6 text-center">
                            <form action="" method="post">
                                <input type="hidden" name="cmd" value="_xclick">
                                <input type="hidden" name="business" value="mypaypal@paypal.com">
                                <input type="hidden" name="item_name" value="SALE6010">
                                <input type="hidden" name="item_number" value="6457">
                                <input type="hidden" name="image_url" value="">
                                <input type="hidden" name="amount" value="2389.4">
                                <input type="hidden" name="no_shipping" value="1">
                                <input type="hidden" name="no_note" value="1">
                                <input type="hidden" name="currency_code" value="BDT">
                                <input type="hidden" name="bn" value="FC-BuyNow">
                                <input type="hidden" name="rm" value="2">
                                <input type="hidden" name="return" value="">
                                <input type="hidden" name="cancel_return" value="">
                                <input type="hidden" name="notify_url" value=">
                                                    <input type=" hidden" name="custom" value="SALE6010__2389.4__0">
                                <button type="submit" name="submit" class="btn btn-primary btn-lg btn-block"><i
                                        class="fa fa-money"></i> Pay by Paypal</button>
                            </form>
                        </div>


                        <div class="col-xs-6 text-center">
                            <form action="" method="post">
                                <input type="hidden" name="pay_to_email" value="testaccount2@moneybookers.com">
                                <input type="hidden" name="status_url" value="">
                                <input type="hidden" name="cancel_url" value="">
                                <input type="hidden" name="return_url" value="">
                                <input type="hidden" name="language" value="EN">
                                <input type="hidden" name="ondemand_note" value="SALE6010">
                                <input type="hidden" name="merchant_fields" value="item_name,item_number">
                                <input type="hidden" name="item_name" value="SALE6010">
                                <input type="hidden" name="item_number" value="6457">
                                <input type="hidden" name="amount" value="2389.4">
                                <input type="hidden" name="currency" value="BDT">
                                <input type="hidden" name="detail1_description" value="SALE6010">
                                <input type="hidden" name="detail1_text"
                                    value="Payment for the sale invoice SALE6010: 2389.4000(+ fee: 0) = 2,389.40">
                                <input type="hidden" name="logo_url" value="">
                                <button type="submit" name="submit" class="btn btn-primary btn-lg btn-block"><i
                                        class="fa fa-money"></i> Pay by Skrill</button>
                            </form>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>
            </div>
            <div class="buttons">
                <div class="btn-group btn-group-justified">
                    <div class="btn-group">
                        <a href="" data-toggle="modal" data-target="#myModal" class="tip btn btn-primary tip" title=""
                            data-original-title="View Payments">
                            <i class="fa fa-money"></i> <span class="hidden-sm hidden-xs">View Payments</span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a href="" data-toggle="modal" data-target="#myModal" class="tip btn btn-primary tip" title=""
                            data-original-title="Add Payment">
                            <i class="fa fa-money"></i> <span class="hidden-sm hidden-xs">Add Payment</span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a href="" data-toggle="modal" data-target="#myModal" class="tip btn btn-primary tip" title=""
                            data-original-title="Email">
                            <i class="fa fa-envelope-o"></i> <span class="hidden-sm hidden-xs">Email</span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a href="" class="tip btn btn-primary" title="" data-original-title="Download as PDF">
                            <i class="fa fa-download"></i> <span class="hidden-sm hidden-xs">PDF</span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a href="" data-toggle="modal" data-target="#myModal" class="tip btn btn-primary tip" title=""
                            data-original-title="Add Delivery">
                            <i class="fa fa-truck"></i> <span class="hidden-sm hidden-xs">Add Delivery</span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a href="" class="tip btn btn-warning tip sledit" title="" data-original-title="Edit">
                            <i class="fa fa-edit"></i> <span class="hidden-sm hidden-xs">Edit</span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a href="#" class="tip btn btn-danger bpo" title=""
                            data-content="<div style='width:150px;'><p>Are you sure?</p><a class='btn btn-danger' href='http://localhost/azanholesale/admin/sales/delete/6457'>Yes I'm sure</a> <button class='btn bpo-close'>No</button></div>"
                            data-html="true" data-placement="top" data-original-title="<b>Delete Sale</b>"><i
                                class="fa fa-trash-o"></i>
                            <span class="hidden-sm hidden-xs">Delete</span>
                        </a>
                    </div>
                    <!--<div class="btn-group"><a href="http://localhost/azanholesale/admin/sales/excel/6457" class="tip btn btn-primary"  title="Download as Excel"><i class="fa fa-download"></i> Excel</a></div>-->
                </div>
            </div>
        </div>
    </div>

