<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Print Product Order
    </title>
    <link rel="shortcut icon" href="{{ asset('admin') }}/images/pdf/favicon.ico" />
    {{-- <style type="text/css">
        .discount_div {
            background: url("{{ asset('admin') }}/images/pdf/discount-background.png");
            width: 421px;
            height: 95px;
            text-align: center;
        }

        .addressHead {
            text-align: right !important;
        }

        /*=====Table Data=========*/
        .tableHead {
            font-family: Tahoma, Geneva, sans-serif;
            font-size: 18px;
            color: #515151;
            line-height: 22px;
            text-transform: capitalize;
            font-weight: normal;
            text-align: left;
        }

        .addressHead {
            font-family: Tahoma, Geneva, sans-serif;
            font-size: 12px;
            color: #515151;

            line-height: 16px;

            text-transform: capitalize;

            font-weight: normal;

            text-align: left;

            font-weight: bold;

        }

        .addressHead span {

            font-weight: normal;

            text-transform: none;

        }

        .tableText {

            font-family: Tahoma, Geneva, sans-serif;

            font-size: 15px;

            color: #515151;

            line-height: 22px;

            text-transform: capitalize;

            font-weight: normal;

            text-align: left;

        }

        .pone {

            background: none;

            border: none;

            font-family: Tahoma, Geneva, sans-serif;

            font-size: 15px;

            color: #515151;

            line-height: 22px;

            text-transform: capitalize;

            font-weight: normal;

            text-align: center;

        }

        /*=====logo======*/

        a.ComName {

            font-family: Tahoma, Geneva, sans-serif;

            font-size: 20px;

            color: #515151;

            line-height: 50px;

            text-transform: capitalize;

            font-weight: normal;

        }

        a.ComName:hover {

            text-decoration: underline;

        }

        /*=====Table border=========*/

        .borderLt {

            border-left: 1px solid #7f7f7f;

            border-top: 1px solid #7f7f7f;

        }

        .borderRb {

            border-right: 1px solid #7f7f7f;

            border-bottom: 1px solid #7f7f7f;

        }

        .borderT {

            border-top: 1px solid #7f7f7f;

        }

        .borderB {

            border-bottom: 1px solid #7f7f7f;

        }

        .borderL {

            border-left: 1px solid #7f7f7f;

        }

        .borderR {

            border-right: 1px solid #7f7f7f;

        }

        /*=====Table padding=========*/

        .padding3x10 {
            padding: 3px 10px;
        }

        .padding15x10 {
            padding: 15px 10px;
        }

        .bodyTable {

            width: 900px;

            margin: 0 auto;

        }



        .companyLink {

            font-family: Tahoma, Geneva, sans-serif;

            font-size: 15px;

            line-height: 22px;

            color: #515151;

        }

        .companyLink:hover {

            text-decoration: underline;

        }
    </style> --}}
</head>

<body>
    <table class="borderLt borderRb" width="950" align="center" border="0" cellspacing="0" cellpadding="5">
        <tr>
            <td align="center">
                <table class="bodyTable" cellpadding="0" cellspacing="0" width="100%">
                    <tr style="background:#CBCBCB;">
                        <td align="left">
                            <h1 style="margin-top: -10px;margin-left: 20px;">
                                <a href="" class="ComName">
                                    <img src="{{ asset('admin') }}/images/pdf/logo_new.png" />
                                </a>
                            </h1>
                        </td>
                        <td align="right" style="padding-right:10px">
                            <h3 class="addressHead">
                                <b style="font-size:18px;font-weight:800;">{{ $order_detail->wharehouse->name }}
                                </b>
                                <br />
                            </h3>
                            <h3 class="addressHead" style="line-height:16px;">
                                {!! $order_detail->wharehouse->address !!}
                                <br />Mohakhali, Dhaka 1206
                                <br /> Bangladesh
                                <br />
                                <br />Phone: 01889841414,   01889841415
                                <br />customerservice@eurasiasupplies.com
                            </h3>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <br />
                            <br />
                        </td>
                    </tr>
                    <tr>
                        <td align="left" valign="top" width="50%">
                            <table width="95%" border="0" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td class="borderLt borderR padding15x10 tableHead">Billing Address
                                    </td>
                                </tr>
                                <tr>
                                    <td class="borderLt borderRb padding15x10">{{ Auth::user()->name }}
                                        <br />
                                        Upazila agriculture officer Muksudpur, gopalgonj.
                                        <br />
                                        Gopalganj, Bangladesh
                                        <br />
                                        {{ Auth::user()->email }}
                                        <br />
                                        <br />
                                        01717606577
                                    </td>
                                </tr>
                            </table>
                        </td>
                        <td align="right" valign="top" width="50%">
                            <table width="95%" border="0" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td class="borderLt borderR padding15x10 tableHead">Shipping Address
                                    </td>
                                </tr>
                                <tr>
                                    <td class="borderLt borderRb padding15x10">{{ $order_detail->name }}
                                        <br />
                                        {{ $order_detail->area->name }}
                                        <br />
                                        {{ $order_detail->district->district_name }}
                                        <br />
                                        {{ $order_detail->country ? $order_detail->country->name : '' }}
                                        <br />
                                        <br />
                                        Tel: {{ $order_detail->phone }}
                                        <br>
                                        Email: {{ $order_detail->email }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" align="left" valign="top" width="50%">
                            <table width="100%" border="0" cellpadding="0" cellspacing="0" style="margin-top:20px;">
                                <tr>
                                    <td colspan="2" class="borderLt borderRb padding15x10">
                                        <b>Order ID: {{ $order_detail->id }}
                                        </b>
                                    </td>
                                    <td>
                        @php
                        $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                        @endphp

                        {!! $generator->getBarcode('ORD-' . date('Ymd', strtotime($order_detail->created_at)) . '-' . $order_detail->id, $generator::TYPE_CODE_128) !!}
                        {!! QrCode::size(100)->generate(route('admin.sales.view', $order_detail->id)) !!}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="borderLt borderRb padding15x10" align="left" valign="top" width="50%">
                                        <table>
                                            <tr>
                                                <td>Order Date:
                                                </td>
                                                <td>{{ $order_detail->created_at }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Expected Delivery:
                                                </td>
                                                <td>
                                                    2022-01-13
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Shipping Carrier:
                                                </td>
                                                <td>
                                                    Redx
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td class="borderLt borderRb padding15x10" align="left" valign="top" width="50%">
                                        <table>
                                            <tr>
                                                <td>Shipping Service:
                                                </td>
                                                <td>1
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Payment By:
                                                </td>
                                                <td>
                                                    Cash on delivery
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Payment Info:
                                                </td>
                                                <td>
                                                    <b>
                                                        Unpaid
                                                    </b>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">&nbsp;
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <table width="100%" border="0" cellpadding="0" cellspacing="0" id="list_table">
                                <thead>
                                <tr>
                                    <td width="8%" style="font-weight:bold;text-align:center;"
                                        class="borderLt padding15x10 tableText">SKU
                                    </td>
                                    <td width="35%" style="font-weight:bold;text-align:center;"
                                        class="borderLt padding15x10 tableText">Item
                                    </td>
                                    <td width="10%" style="font-weight:bold;text-align:center;"
                                        class="borderLt padding15x10 tableText">Packaging
                                    </td>
                                    <td width="13%" style="font-weight:bold;text-align:center;"
                                        class="borderLt padding15x10 tableText">Unit Price
                                    </td>
                                    <td width="13%" style="font-weight:bold;text-align:center;"
                                        class="borderLt padding15x10 tableText">Sell Price
                                    </td>
                                    <td width="8%" style="font-weight:bold;text-align:center;"
                                        class="borderLt padding15x10 tableText">Quantity
                                    </td>
                                    <td width="13%" style="font-weight:bold;text-align:center;"
                                        class="borderLt borderR padding15x10 tableText">Total Price
                                    </td>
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
                                <tr>
                                    <td colspan="4">
                                        This order is PROUDLY processed by
                                    </td>
                                    <td colspan="2" class="borderLt padding15x10 tableText">Shipping & Handling
                                    </td>
                                    <td class="borderLt borderR padding15x10" style="text-align:center;">
                                        0 ৳
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="4">
                                    </td>
                                    <td colspan="2" class="borderLt padding15x10 tableText">Tax
                                    </td>
                                    <td class="borderLt borderR padding15x10" style="text-align:center;">
                                        0.00 ৳
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="4">
                                        <!--div style="width:190px;height:25px;text-align:center;"></div-->
                                        <b>-----------------------------------
                                        </b>
                                    </td>
                                    <td colspan="2" class="borderLt borderB padding15x10 tableText">
                                        <b style="text-size:16px;">ORDER TOTAL
                                        </b>
                                    </td>
                                    <td class="borderLt borderRb padding15x10" style="text-align:center;">
                                        <b style="text-size:16px;">12097 ৳
                                        </b>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="7">
                                    </td>
                                </tr>
                                <tr style="text-align:center;color:red">
                                    <td align="right" valign="middle" colspan="7">
                                        <div class="discount_div">
                                            <b style="font-size:12px;position:relative;top:40px;">You saved 2942.00৳
                                                with this order!
                                            </b>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <b>Do you want to return your item?
                            </b>
                            <br />
                            Please read our return policy.
                            <a href="https://eurasiasupplies.com/terms-and-conditions/#answer4">
                                <b>https://eurasiasupplies.com/terms-and-conditions/#answer4
                                </b>
                            </a>
                            <br />
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <h4>Thank you for buying from
                                <a href="https://eurasiasupplies.com">EurasiaSupplies
                                </a>.
                            </h4>
                            <br />
                        </td>
                        <td>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>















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

                            {{ $order_detail->area->name }}<br>{{ $order_detail->district->district_name }}<br>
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
                        @if ($order_detail->wharehouse)
                            <div class="col-xs-10">
                                <h2 class="">{{ $order_detail->wharehouse->name }}</h2>
                                {!! $order_detail->wharehouse->address !!}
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
