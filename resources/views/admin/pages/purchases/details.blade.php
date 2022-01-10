@extends('admin.layouts.master')
@section('title')
    Purchase details
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="http://localhost/azanwholesale/">Home</a></li>
                <li><a href="http://localhost/azanwholesale/admin/purchases">Purchases</a></li>
                <li class="active">View</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 14/11/2021 18:13 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="alerts-con"></div>
            <div class="box">
                <div class="box-header">
                    <h2 class="blue"><i class="fa-fw fa fa-file"></i>{{ $purchase_details->id }}</h2>

                    <div class="box-icon">
                        <ul class="btn-tasks">
                            <li class="dropdown">
                                <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                                    <i class="icon fa fa-tasks tip" data-placement="left" title=""
                                        data-original-title="Actions"></i>
                                </a>
                                <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                                    <li>
                                        <a href="http://localhost/azanwholesale/admin/purchases/payments/2586"
                                            data-target="#myModal" data-toggle="modal">
                                            <i class="fa fa-money"></i> View Payments </a>
                                    </li>
                                    <li>
                                        <a href="http://localhost/azanwholesale/admin/purchases/add_payment/2586"
                                            data-target="#myModal" data-toggle="modal">
                                            <i class="fa fa-money"></i> Add Payment </a>
                                    </li>
                                    <li>
                                        <a href="http://localhost/azanwholesale/admin/purchases/edit/2586">
                                            <i class="fa fa-edit"></i> Edit Purchase </a>
                                    </li>
                                    <li>
                                        <a href="http://localhost/azanwholesale/admin/purchases/email/2586">
                                            <i class="fa fa-envelope-o"></i> Send Email </a>
                                    </li>
                                    <li>
                                        <a href="http://localhost/azanwholesale/admin/purchases/pdf/2586">
                                            <i class="fa fa-file-pdf-o"></i> Export to PDF file </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="box-content">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="clearfix"></div>
                            <div class="print-only col-xs-12">
                                <img src="http://localhost/azanwholesale/assets/uploads/logos/logo2.png"
                                    alt="Azan Wholesale">
                            </div>
                            <div class="well well-sm">

                                <div class="col-xs-4 border-right">
                                    <div class="col-xs-2"><i class="fa fa-3x fa-building padding010 text-muted"></i>
                                    </div>
                                    <div class="col-xs-10">
                                        <h2 class="">{{ $purchase_details->supplier->name }}</h2>
                                        Attn: {{ $purchase_details->supplier->name }}
                                        <br> <br>
                                        <p></p>Tel:{{ $purchase_details->supplier->phone }}
                                        <br>Email:{{ $purchase_details->supplier->email }}
                                    </div>
                                    <div class="clearfix"></div>
                                </div>

                                <div class="col-xs-4">
                                    <div class="col-xs-2"><i class="fa fa-3x fa-truck padding010 text-muted"></i>
                                    </div>
                                    <div class="col-xs-10">
                                        <h2 class="">{{ $purchase_details->warehouse->name }}</h2>
                                        {{ $purchase_details->supplier->company }}
                                        <p>{{ $purchase_details->supplier->address }},
                                            {{ $purchase_details->supplier->city }},
                                            {{ $purchase_details->supplier->state }},{{ $purchase_details->supplier->postal }}
                                        </p><br>
                                    </div>
                                    <div class="clearfix"></div>

                                </div>

                                <div class="col-xs-4 border-left">

                                    <div class="col-xs-2"><i
                                            class="fa fa-3x fa-file-text-o padding010 text-muted"></i></div>
                                    <div class="col-xs-10">
                                        <h2 class="">Reference: {{ $purchase_details->reference_no }}</h2>
                                        <p style="font-weight:bold;">Date: {{ $purchase_details->order_date }}</p>
                                        <p style="font-weight:bold;">Status:
                                            @if ($purchase_details->order_status == 1)
                                                Pending
                                            @elseif($purchase_details->order_status == 2)
                                                Complete
                                            @else
                                                Cancel
                                            @endif
                                        </p>
                                        <p style="font-weight:bold;">Payment Status:
                                            @if ($purchase_details->order_status == 1)
                                                Pending
                                            @elseif($purchase_details->order_status == 2)
                                                Paid
                                            @elseif($purchase_details->order_status == 3)
                                                Partial
                                            @else
                                                Due
                                            @endif
                                        </p>
                                    </div>
                                    <div class="col-xs-12 order_barcodes">
                                        @php
                                            $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                                        @endphp

                                        {!! $generator->getBarcode('ORD-' . date('Ymd', strtotime($purchase_details->created_at)) . '-' . $purchase_details->id, $generator::TYPE_CODE_128) !!}
                                        {!! QrCode::size(100)->generate(route('admin.purchase.show', $purchase_details->id)) !!}
                                    </div>
                                    <div class="clearfix"></div>


                                </div>
                                <div class="clearfix"></div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-striped print-table order-table">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Description</th>
                                            <th>Quantity</th>
                                            <th style="padding-right:20px;">Unit Cost</th>
                                            <th style="padding-right:20px;">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $grand_total = null;
                                        @endphp
                                        @foreach ($purchase_details->purchase_items as $item)
                                            <tr>
                                                <td style="text-align:center; width:40px; vertical-align:middle;">
                                                    {{ $loop->iteration }}</td>
                                                <td style="vertical-align:middle;">
                                                    {{ $item->product_name }} </td>
                                                <td style="width: 120px; text-align:center; vertical-align:middle;">
                                                    {{ $item->quantity }}
                                                </td>
                                                <td style="text-align:right; width:120px; padding-right:10px;">
                                                    {{ $item->price }} </td>
                                                <td style="text-align:right; width:120px; padding-right:10px;">
                                                    @php
                                                        $sub_total = $item->quantity * $item->price;
                                                        $grand_total += $sub_total;
                                                    @endphp
                                                    {{ $sub_total }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" style="text-align:right; font-weight:bold;">Total Amount
                                                (BDT)
                                            </td>
                                            <td style="text-align:right; padding-right:10px; font-weight:bold;">
                                                {{ $grand_total }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" style="text-align:right; font-weight:bold;">Paid (BDT)
                                            </td>
                                            <td style="text-align:right; font-weight:bold;">
                                                @php
                                                    $paid = $purchase_details->paid;
                                                @endphp
                                                {{ $paid }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" style="text-align:right; font-weight:bold;">Balance (BDT)
                                            </td>
                                            <td style="text-align:right; font-weight:bold;">
                                                @php
                                                    $balance = $grand_total - $paid;
                                                @endphp
                                                {{ $balance }}
                                            </td>
                                        </tr>

                                    </tfoot>
                                </table>

                            </div>

                            <div class="row">
                                <div class="col-xs-7">
                                </div>

                                <div class="col-xs-4 col-xs-offset-1">
                                    <div class="well well-sm">
                                        <p>Created by : {{ Auth::user()->name }} </p>

                                        <p>Date: {{ $purchase_details->order_date }} </p>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>


                    <div class="buttons">
                        <div class="btn-group btn-group-justified">
                            <div class="btn-group">
                                <a href="http://localhost/azanwholesale/admin/purchases/payments/2586" data-toggle="modal"
                                    data-target="#myModal" class="tip btn btn-primary tip" title=""
                                    data-original-title="View Payments">
                                    <i class="fa fa-money"></i> <span class="hidden-sm hidden-xs">View
                                        Payments</span>
                                </a>
                            </div>
                            <div class="btn-group">
                                <a href="http://localhost/azanwholesale/admin/purchases/add_payment/2586"
                                    class="tip btn btn-primary tip" title="" data-target="#myModal" data-toggle="modal"
                                    data-original-title="Add Payment">
                                    <i class="fa fa-money"></i> <span class="hidden-sm hidden-xs">Add Payment</span>
                                </a>
                            </div>
                            <div class="btn-group">
                                <a href="http://localhost/azanwholesale/admin/purchases/email/2586" data-toggle="modal"
                                    data-target="#myModal" class="tip btn btn-primary tip" title=""
                                    data-original-title="Email">
                                    <i class="fa fa-envelope-o"></i> <span class="hidden-sm hidden-xs">Email</span>
                                </a>
                            </div>
                            <div class="btn-group">
                                <a href="http://localhost/azanwholesale/admin/purchases/pdf/2586"
                                    class="tip btn btn-primary" title="" data-original-title="Download as PDF">
                                    <i class="fa fa-download"></i> <span class="hidden-sm hidden-xs">PDF</span>
                                </a>
                            </div>
                            <div class="btn-group">
                                <a href="http://localhost/azanwholesale/admin/purchases/edit/2586"
                                    class="tip btn btn-warning tip" title="" data-original-title="Edit">
                                    <i class="fa fa-edit"></i> <span class="hidden-sm hidden-xs">Edit</span>
                                </a>
                            </div>
                            <div class="btn-group">
                                <a href="#" class="tip btn btn-danger bpo" title=""
                                    data-content="<div style='width:150px;'><p>Are you sure?</p><a class='btn btn-danger' href='http://localhost/azanwholesale/admin/purchases/delete/2586'>Yes I'm sure</a> <button class='btn bpo-close'>No</button></div>"
                                    data-html="true" data-placement="top" data-original-title="<b>Delete Purchase</b>">
                                    <i class="fa fa-trash-o"></i> <span class="hidden-sm hidden-xs">Delete</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
@endsection
