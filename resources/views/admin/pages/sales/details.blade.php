@extends('admin.layouts.master')
@section('title')
    View Sale Details
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Sales</li>
                <li>View</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-file"></i>
                @if ($order_detail)
                    @php
                        $extrastr = $order_detail->id;
                        if (strlen($order_detail->id) < 6) {
                            $extrastr = substr('000000', 0, floor(6 - strlen($order_detail->id)));
                        }
                    @endphp
                    ORD-{{ date('Ymd', strtotime($order_detail->order_date)) . '-' . $extrastr . $order_detail->id }}
                @endif

            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="" data-original-title="Actions">
                            </i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="" class="sledit">
                                    <i class="fa fa-edit"></i> Edit Sale </a>
                            </li>
                            <li>
                                <a href="" data-target="#myModal" data-toggle="modal">
                                    <i class="fa fa-money"></i> View Payments </a>
                            </li>
                            <li>
                                <a href="" data-target="#myModal" data-toggle="modal">
                                    <i class="fa fa-dollar"></i> Add Payment </a>
                            </li>
                            <li>
                                <a href="" data-target="#myModal" data-toggle="modal">
                                    <i class="fa fa-envelope-o"></i> Send Email </a>
                            </li>
                            <li>
                                <a href="">
                                    <i class="fa fa-file-pdf-o"></i> Export to PDF file </a>
                            </li>
                            <li>
                                <a href="" data-target="#myModal" data-toggle="modal">
                                    <i class="fa fa-truck"></i> Add Delivery </a>
                            </li>
                            <li>
                                <a href="">
                                    <i class="fa fa-angle-double-left"></i> Return Sale </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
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
                                <h2 class="">{{ $order_detail->name ? $order_detail->name : '' }}</h2>
                                {{ $order_detail->area ? $order_detail->area->name : '(Area)' }}<br>{{ $order_detail->district ? $order_detail->district->district_name : '(District)' }}<br>
                                {{ $order_detail->country ? $order_detail->country->name : '(Country)' }}<p></p>Tel:
                                {{ $order_detail->phone }}<br>Email:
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

                            {!! $generator->getBarcode('ORD-' . date('Ymd', strtotime($order_detail->created_at)) . '-' . $order_detail->id, $generator::TYPE_CODE_128, 1, 50) !!}
                            {!! QrCode::size(100)->generate(route('admin.sales.view', $order_detail->id)) !!}
                        </div>
                        <div class="clearfix"></div>
                    </div>

                    <div class="col-xs-5">
                        <div class="col-xs-2"><i class="fa fa-3x fa-file-text-o padding010 text-muted"></i></div>
                        <div class="col-xs-10">
                            <h2 class="">Reference:{{ $order_detail->reference_no }}</h2>

                            <p style="font-weight:bold;">Date: {{ $order_detail->order_date }}</p>

                            <p style="font-weight:bold;">Sale Status:
                                {{ $order_detail->order_status == 1 ? 'Pending' : 'Completed' }}</p>

                            <p style="font-weight:bold;">
                                Payment Status :

                                @switch($order_detail->payment_status)
                                    @case(1)
                                        <span>Pending</span>
                                    @break

                                    @case(2)
                                        <span>Due</span>
                                    @break

                                    @case(3)
                                        <span>Partial</span>
                                    @break

                                    @case(4)
                                        <span>Paid</span>
                                    @break
                                @endswitch

                            </p>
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
                                    <th style="text-align:center">No.</th>
                                    <th style="text-align:center">Name</th>
                                    <th style="text-align:center">Quantity</th>
                                    {{-- <th style="text-align:center">Unit Price</th> --}}
                                    <th style="text-align:center">Sale Price</th>
                                    <th style="text-align:center">Subtotal</th>
                                </tr>

                            </thead>

                            <tbody>
                                @php
                                    $grand_total = 0;
                                    $sale_grand_total = 0;
                                @endphp
                                @forelse ($order_detail->order_items as $details)
                                    @if ($details->quantity > 0)
                                        <tr>
                                            <td style="text-align:center">
                                                {{ $loop->iteration }}</td>
                                            <td>
                                                {{ $details->product->name }}
                                                <br>
                                                <small> SKU: {{ $details->product->sku }} </small>

                                                @if ($details->serial_no)
                                                    <br>
                                                    <small> Serial: {{ $details->serial_no }} </small>
                                                @endif

                                            </td>
                                            <td style="text-align:center">
                                                {{ $details->quantity }}</td>
                                            {{-- <td style="text-align:center">{{ $details->unit_price }}</td> --}}
                                            <td style="text-align:right; width:120px; padding-right:10px;">
                                                {{ $details->price }} </td>
                                            <td style="text-align:right">
                                                @php
                                                    $sub_total = $details->quantity * $details->price;
                                                    $grand_total += $sub_total;
                                                    
                                                    $sub_sale_total = $details->quantity * $details->price;
                                                    $sale_grand_total += $sub_sale_total;
                                                @endphp
                                                {{ number_format($sub_total, 2) }}
                                            </td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                @endforelse
                                @if ($sales_return->isNotEmpty())
                                    <tr style="background: #f0ad4e30">
                                        <td></td>
                                        <td colspan="4"><strong> Returned Items</strong></td>
                                    </tr>
                                @endif

                                @php $return_total = 0; @endphp

                                @foreach ($sales_return as $return_item)
                                    @foreach ($return_item->product_return_item as $item)
                                        {{-- {{ $return_item->purchase_return_item }} --}}

                                        <tr>
                                            <td
                                                style="text-align:center; width:40px; vertical-align:middle;background: #f0ad4e30">
                                                {{ $loop->iteration }}</td>
                                            <td style="vertical-align:middle;background: #f0ad4e30">
                                                {{ $item->product->name }} <br>
                                                <small> SKU: {{ $item->product->sku }} </small>

                                            </td>
                                            <td
                                                style="width: 120px; text-align:center; vertical-align:middle;background: #f0ad4e30">
                                                {{ $item->quantity }}
                                            </td>
                                            <td
                                                style="text-align:right; width:120px; padding-right:10px;background: #f0ad4e30">
                                                {{ $item->price }} </td>
                                            <td
                                                style="text-align:right; width:120px; padding-right:10px;background: #f0ad4e30">

                                                -{{ number_format($item->total_amount, 2) }}
                                            </td>
                                        </tr>

                                        @php $return_total += $item->total_amount;  @endphp
                                    @endforeach
                                @endforeach
                            </tbody>
                            <tfoot>
                                @if ($sales_return->isNotEmpty())
                                    <tr>
                                        <td colspan="4" style="text-align:right; padding-right:10px;">Total Return (BDT)
                                        </td>
                                        <td style="text-align:right; padding-right:10px;">
                                            {{ number_format($return_total, 2) }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td colspan="4" style="text-align:right; padding-right:10px;">Unit Total (BDT)
                                    </td>
                                    <td style="text-align:right; padding-right:10px;">
                                        {{ number_format($grand_total, 2) }}
                                    </td>
                                </tr>
                                @php
                                    $order_discount = $order_detail->order_discount ? $order_detail->order_discount : 0;
                                @endphp
                                @if ($order_discount > 0)
                                    <tr>
                                        <td colspan="4" style="text-align:right; padding-right:10px;;">Order Discount (BDT)
                                        </td>
                                        <td style="text-align:right; padding-right:10px;">
                                            @php
                                                $total_discount = $grand_total - $sale_grand_total;
                                            @endphp
                                            {{ number_format($order_discount, 2) }}

                                        </td>
                                    </tr>
                                @endif
                                @php
                                    $tax = $order_detail->taxes_value ? $order_detail->taxes_value : 0;
                                @endphp
                                @if ($tax > 0)
                                    <tr>
                                        <td colspan="4" style="text-align:right; padding-right:10px;">Order Tax (BDT)</td>
                                        <td style="text-align:right; padding-right:10px;">

                                            {{ number_format($tax, 2) }}
                                        </td>
                                    </tr>
                                @endif
                                @php
                                    $shipping = $order_detail->shipping_charge ? $order_detail->shipping_charge : 0;
                                @endphp
                                @if ($shipping > 0)
                                    <tr>
                                        <td colspan="4" style="text-align:right; padding-right:10px;;">Shipping (BDT)</td>
                                        <td style="text-align:right; padding-right:10px;">

                                            {{ number_format($shipping, 2) }}
                                        </td>
                                    </tr>
                                @endif
                                <tr>
                                    <td colspan="4" style="text-align:right; font-weight:bold;">Total Amount (BDT)
                                    </td>
                                    <td style="text-align:right; padding-right:10px; font-weight:bold;">
                                        @php
                                            $total = $sale_grand_total + $shipping + $tax - ($order_detail->order_discount ? $order_detail->order_discount : 0);
                                        @endphp
                                        {{ number_format($total, 2) }}

                                    </td>
                                </tr>
                                @if ($order_detail->paid > 0)
                                    <tr>
                                        <td colspan="4" style="text-align:right; font-weight:bold;">Paid (BDT)
                                        </td>
                                        <td style="text-align:right; font-weight:bold;">

                                            {{ number_format($order_detail->paid, 2) }}
                                        </td>
                                    </tr>
                                @endif
                                @if ($order_detail->due > 0)
                                    <tr>
                                        <td colspan="4" style="text-align:right; font-weight:bold;"> Due Balance
                                            (BDT)
                                        </td>
                                        <td style="text-align:right; font-weight:bold;">
                                            {{ number_format($order_detail->due, 2) }}
                                        </td>
                                    </tr>
                                @endif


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
                                <input type="hidden" name="notify_url"
                                    value=">
                                                                                                                                        <input type=" hidden"
                                    name="custom" value="SALE6010__2389.4__0">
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
                        <a href="{{ route('admin.sales.generatePDF', $order_detail->id) }}" class="tip btn btn-primary"
                            title="" data-original-title="Download as PDF">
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
                        <a href="{{ route('admin.sales.edit', $order_detail->id) }}"
                            class="tip btn btn-warning tip sledit" title="" data-original-title="Edit">
                            <i class="fa fa-edit"></i> <span class="hidden-sm hidden-xs">Edit</span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a href="#" class="tip btn btn-danger bpo" title="" onclick="
                                                                                    var result = confirm('Are you sure you want to delete this record?');
                                                                                    if(result){
                                                                                    event.preventDefault();
                                                                                    document.getElementById('delete-form-{{ $order_detail->id }}').submit();
                                                                                    }" data-html="true"
                            data-placement="top" data-original-title="<b>Delete Sale</b>">
                            <i class="fa fa-trash-o"></i>
                            <span class="hidden-sm hidden-xs">Delete</span>
                        </a>
                        <form method="POST" id="delete-form-{{ $order_detail->id }}"
                            action="{{ route('admin.sales.destroy', [$order_detail->id]) }}">
                            {{ csrf_field() }}
                            <input type="hidden" name="_method" value="DELETE">
                        </form>
                    </div>
                    <!--<div class="btn-group"><a href="http://localhost/azanholesale/admin/sales/excel/6457" class="tip btn btn-primary"  title="Download as Excel"><i class="fa fa-download"></i> Excel</a></div>-->
                </div>
            </div>
        </div>
    </div>
@endsection
