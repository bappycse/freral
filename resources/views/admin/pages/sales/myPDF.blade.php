<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-file"></i>{{ $order_detail->id }}</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="print-only col-xs-12">
                    <img src="" alt="Rasel Mahmud- ES">
                </div>
                <div class="well well-sm">

                    <div class="col-xs-4 border-right">

                        <div class="col-xs-2"><i class="fa fa-3x fa-user padding010 text-muted"></i></div>
                        <div class="col-xs-10">
                            <h2 class="">{{ $order_detail->name }}</h2>
                            @if($order_detail->area)
                            {{ $order_detail->area->name }}
                            @endif
                            <br>
                            @if($order_detail->district)
                            {{ $order_detail->district->district_name }}
                            @endif
                            <br>
                            @if ($order_detail->country) {{ $order_detail->country->name }} @endif<p></p>Tel: {{ $order_detail->phone }}<br>Email:
                            {{ $order_detail->email }}
                        </div>
                        <div class="clearfix"></div>
                    </div>

                    <div class="col-xs-4 border-right">

                        <div class="col-xs-2"><i class="fa fa-3x fa-building padding010 text-muted"></i></div>
                        <div class="col-xs-10">
                            <h2 class="">{{ Auth::user()->name }}</h2>

                            New DOHS Mohakhali<br>Dhaka Dhaka<br>
                            <p></p>Tel: 01800000000<br>Email: {{ Auth::user()->email }}
                        </div>
                        <div class="clearfix"></div>

                    </div>

                    <div class="col-xs-4">
                        <div class="col-xs-2"><i class="fa fa-3x fa-building-o padding010 text-muted"></i></div>
                        @if ($order_detail->warehouse)
                            <div class="col-xs-10">
                                <h2 class="">{{ $order_detail->warehouse->name }}</h2>
                                {!! $order_detail->warehouse->address !!}
                                <br>
                            </div>
                        @endif

                        <div class="clearfix"></div>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="clearfix"></div>
                <div class="clearfix"></div>
                <div class="col-xs-7 pull-right">
                    <div class="col-xs-12 text-right order_barcodes">
                        @php
                            $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                        @endphp

                        {!! $generator->getBarcode('ORD-' . date('Ymd', strtotime($order_detail->created_at)) . '-' . $order_detail->id, $generator::TYPE_CODE_128) !!}
                        {!! QrCode::size(100)->generate(route('admin.sales.view', $order_detail->id)) !!}
                    </div>
                    <div class="clearfix"></div>
                </div>

                <div class="col-xs-5">
                    <div class="col-xs-2"><i class="fa fa-3x fa-file-text-o padding010 text-muted"></i></div>
                    <div class="col-xs-10">
                        <h2 class="">Reference:{{ $order_detail->reference_no }}</h2>

                        <p style="font-weight:bold;">Date: {{ $order_detail->created_at }}</p>

                        <p style="font-weight:bold;">Sale Status: {{ $order_detail->sale_status }}</p>

                        <p style="font-weight:bold;">Payment Status : {{ $order_detail->payment_status }}</p>
                        <p style="font-weight:bold;">
                            <a href="" title="" class="tip" data-original-title="Attachment">
                                <i class="fa fa-chain"></i>
                            </a>
                        </p>
                        <p>Due Date: 10/12/2021</p>
                        <p>&nbsp;</p>
                    </div>
                    <div class="clearfix"></div>
                </div>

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
                            @php
                                $grand_total = null;
                            @endphp
                            @foreach ($order_detail->order_items as $details)

                                <tr>
                                    <td style="text-align:center; width:40px; vertical-align:middle;">
                                        {{ $loop->iteration }}</td>
                                    <td style="vertical-align:middle;">
                                        {{ $details->product->name }}
                                        <br>
                                        <small> SKU: {{ $details->product->sku }} </small>
                                    </td>
                                    <td style="width: 100px; text-align:center; vertical-align:middle;">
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
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" style="text-align:right; padding-right:10px;">Total (BDT)
                                </td>
                                <td style="text-align:right; padding-right:10px;">{{ $grand_total }}</td>
                            </tr>


                            <tr>
                                <td colspan="5" style="text-align:right; padding-right:10px;;">Order Discount (BDT)</td>
                                <td style="text-align:right; padding-right:10px;">
                                    <small>({{ $order_detail->order_items[0]->discount }})
                                    </small>
                                    @php
                                        $discount = $order_detail->order_items[0]->discount;
                                    @endphp
                                    {{ $discount }}
                                </td>
                            </tr>
                            <tr>
                                <td colspan="5" style="text-align:right; padding-right:10px;">Order Tax (BDT)</td>
                                <td style="text-align:right; padding-right:10px;">
                                    @php
                                        $tax = $order_detail->order_items[0]->item_tax;
                                    @endphp
                                    {{ $tax }}
                                </td>
                            </tr>
                            <tr>
                                <td colspan="5" style="text-align:right; padding-right:10px;;">Shipping (BDT)</td>
                                <td style="text-align:right; padding-right:10px;">
                                    @php
                                        $shipping = $order_detail->shipping_value;
                                    @endphp
                                    {{ $shipping }}
                                </td>
                            </tr>
                            <tr>
                                <td colspan="5" style="text-align:right; font-weight:bold;">Total Amount (BDT)
                                </td>
                                <td style="text-align:right; padding-right:10px; font-weight:bold;">
                                    @php
                                        $total = $grand_total + $shipping + $tax - $discount;
                                    @endphp
                                    {{ $total }}

                                </td>
                            </tr>
                            <tr>
                                <td colspan="5" style="text-align:right; font-weight:bold;">Paid (BDT)
                                </td>
                                <td style="text-align:right; font-weight:bold;">
                                    @php
                                        $paid = $order_detail->paid;
                                    @endphp
                                    {{ $paid }}
                                </td>
                            </tr>
                            <tr>
                                <td colspan="5" style="text-align:right; font-weight:bold;">Balance (BDT)
                                </td>
                                <td style="text-align:right; font-weight:bold;">{{ $total - $paid }}</td>
                            </tr>

                        </tfoot>
                    </table>
                </div>

                <div class="row">
                    <div class="col-xs-6">

                    </div>

                    <div class="col-xs-6">
                        <div class="well well-sm">
                            <p>Created by: {{ Auth::user()->name }} </p>
                            <p>Date: {{ Auth::user()->created_at }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
