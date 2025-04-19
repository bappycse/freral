@extends('admin.layouts.master')
@section('title')
    Customer Details
@endsection
@php
    $total_payment_without_order_id = 0;
@endphp
@forelse ($data['payment_without_order_id'] as $item)
    @php
        $total_payment_without_order_id += $item->amount;
    @endphp
    {{ number_format($item->amount, 2) }}

@empty
@endforelse
@php
    $total_return_without_order_id = 0;
@endphp
@forelse ($data['return_without_order_id'] as $item)
    @php
        $total_return_without_order_id += $item->total_amount;
    @endphp
    {{ number_format($item->total_amount, 2) }}

@empty
@endforelse
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="">Home</a></li>
                <li><a href="">Reports</a></li>
                <li><a href="">Customers Report</a></li>
                <li class="active">{{ $customer?->name }}</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 20/03/2022 16:03 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="alerts-con"></div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="small-box padding1010 col-sm-4 bblue">
                                <h3>{{ number_format(intval($data['total_amount']), 2) }}</h3>


                                <p>Net Sales Amount</p>
                            </div>
                            <div class="small-box padding1010 col-sm-4 bdarkGreen">
                                <h3>{{ number_format(intval($data['total_payment_amount']), 2) }}</h3>

                                <p>Total Payment</p>
                            </div>
                            <div class="small-box padding1010 col-sm-4 borange">
                                <h3>
                                    @php

                                        $total_due_amount = number_format(
                                            intval($data['total_amount']) -
                                                intval($data['total_payment_amount']) -
                                                $total_payment_without_order_id -
                                                $total_return_without_order_id,
                                            2,
                                        );
                                    @endphp
                                    {{ $total_due_amount }}
                                </h3>


                                @if ($total_due_amount < 0)
                                    <p>Advance Paid</p>
                                @else
                                    <p>Due Amount</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="small-box padding1010 bblue">
                                        <div class="inner clearfix">
                                            <a>
                                                <h3>{{ $data['total_sales'] }}</h3>

                                                <p>Total Sales</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="small-box padding1010 blightBlue">
                                        <div class="inner clearfix">
                                            <a>
                                                <h3>{{ $data['total_quotations'] }}</h3>

                                                <p>Total Quotations</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="small-box padding1010 borange">
                                        <div class="inner clearfix">
                                            <a>
                                                <h3>{{ $data['total_return'] }}</h3>

                                                <p>Total Returns</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <ul id="myTab" class="nav nav-tabs no-print">
                <li class="active"><a href="#sales-con" class="tab-grey">Sales</a></li>
                <li class=""><a href="#return-con" class="tab-grey">Return</a></li>
                <li class=""><a href="#payments-con" class="tab-grey">Balance</a></li>
            </ul>

            <div class="tab-content">
                <div id="sales-con" class="tab-pane active">

                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('#form').hide();
                            $('.toggle_down').click(function() {
                                $("#form").slideDown();
                                return false;
                            });
                            $('.toggle_up').click(function() {
                                $("#form").slideUp();
                                return false;
                            });
                        });
                    </script>

                    <div class="box sales-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-heart nb"></i>Customer Sales Report </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" class="toggle_up tip" title=""
                                            data-original-title="Hide Form">
                                            <i class="icon fa fa-toggle-up"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" class="toggle_down tip" title=""
                                            data-original-title="Show Form">
                                            <i class="icon fa fa-toggle-down"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="{{ route('admin.customer_sales_report_pdf.salesPDF', $customer->id) }}"
                                            class="tip" title="" data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="{{ route('admin.customer_sales_report_xlxs.salesXLXS', $customer->id) }}"
                                            class="tip" title="" data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="image" class="tip" title=""
                                            data-original-title="Save as Image">
                                            <i class="icon fa fa-file-picture-o"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p class="introtext">Please customize the report below</p>

                                    <div id="form" style="display: none;">

                                        <form action="{{ route('admin.customer.sales_report') }}" method="post"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                                            <div class="row">
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label class="control-label" for="warehouse">Warehouse</label>
                                                        <select name="warehouse_id" class="form-control select input-xs"
                                                            id="warehouse_id" data-placeholder="Select Warehouse"
                                                            tabindex="-1" title="Warehouse">
                                                            <option value="" selected="selected">Select Warehouse
                                                            </option>
                                                            @forelse ($data['warehouse'] as $item)
                                                                <option value="{{ $item->id }}">
                                                                    {{ ucfirst($item->name) }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label for="start_date">Start Date</label>
                                                        <input type="date" name="start_date" id="start_date"
                                                            class="form-control validate" value="" required>
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label for="end_date">End Date</label>
                                                        <input type="date" name="end_date" id="end_date"
                                                            class="form-control validate" value="{{ date('Y-m-d') }}">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <label for=""> &nbsp;</label>
                                                    <div class="controls">
                                                        <input type="submit" name="submit_sale_report" value="Submit"
                                                            class="btn btn-primary btn-block input-xs">
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="clearfix"></div>

                                    <div class="table-responsive">

                                        <table
                                            class="table table-bordered table-hover table-striped table-condensed reports-table reports-table ">
                                            <thead>
                                                <tr role="row">
                                                    <th>SL</th>
                                                    <th>Date</th>
                                                    <th>Order ID</th>
                                                    <th>Biller</th>
                                                    <th>Customer</th>
                                                    <th>Warehouse</th>
                                                    <th>Quantity</th>
                                                    <th>Grand Total</th>
                                                    <th>Paid</th>
                                                    <th>Due</th>
                                                    <th>Payment Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            @php
                                                $grand_qty = 0;
                                                $total = 0;
                                                $total_paid = 0;
                                                $total_due = 0;
                                            @endphp

                                            <tbody>
                                                @forelse ($data['sales'] as $item)
                                                    @if ($item->order_status != 0)
                                                        <tr>
                                                            <td class="text-center">{{ $loop->iteration }}</td>
                                                            <td class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ $item->order_date }}</td>
                                                            <td class="text-center" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $extrastr = $item->id;
                                                                    if (strlen($item->id) < 6) {
                                                                        $extrastr = substr(
                                                                            '000000',
                                                                            0,
                                                                            floor(6 - strlen($item->id)),
                                                                        );
                                                                } @endphp
                                                                ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                                                            </td>
                                                            <td class="text-center" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ $item->user ? ucfirst($item->user->name) : '' }}</td>
                                                            <td class="text-center" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ $item->customer ? ucfirst($item->customer->name) : $item->name }}
                                                            </td>
                                                            <td class="text-center" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ ucfirst($item->warehouse->name) }}</td>
                                                            <td class="text-right" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $grand_qty += $item->total_qty;
                                                                @endphp
                                                                <strong>{{ $item->total_qty }}</strong>
                                                            </td>
                                                            <td class="text-right" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $total += $item->grand_total;
                                                                @endphp
                                                                <strong>{{ $item->grand_total }}</strong>
                                                            </td>
                                                            <td class="text-right" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $total_paid += $item->paid;
                                                                @endphp
                                                                <strong>{{ $item->paid }}</strong>
                                                            </td>
                                                            <td class="text-right" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $total_due += $item->due;
                                                                @endphp
                                                                <strong>{{ $item->due }}</strong>
                                                            </td>
                                                            <td class="text-center" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                <div class="text-center">

                                                                    @if ($item->payment_status == 2)
                                                                        <span class="label label-warning">
                                                                            {{ 'Partial' }}</span>
                                                                    @elseif($item->payment_status == 0)
                                                                        <span class="label label-danger">
                                                                            {{ 'Due' }}</span>
                                                                    @elseif($item->payment_status == 1)
                                                                        <span class="label label-success">
                                                                            {{ 'Paid' }}</span>
                                                                    @endif

                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="text-center">
                                                                    <div class="btn-group text-left">
                                                                        <button type="button"
                                                                            class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                                            data-toggle="dropdown">Actions <span
                                                                                class="caret"></span></button>
                                                                        <ul class="dropdown-menu pull-right"
                                                                            role="menu">
                                                                            <li>
                                                                                <a
                                                                                    href="{{ route('admin.sales.view', $item->id) }}"><i
                                                                                        class="fa fa-file-text-o"></i> Sale
                                                                                    Details</a>
                                                                            </li>
                                                                            @if ($item->order_status == 0 || $item->order_status == 4 || $item->order_status == 5 || $item->order_status == 6)
                                                                            @else
                                                                                <li><a href="{{ route('admin.customer.customer_sales_edit', $item->id) }}"
                                                                                        class="sledit"> <i
                                                                                            class="fa fa-edit"></i>Edit
                                                                                        Sale</a>
                                                                                </li>
                                                                                <li><a href="#"
                                                                                        onClick="addressEdit({{ $item->id }})"
                                                                                        data-toggle="modal"
                                                                                        data-target="#modaladdressform"
                                                                                        class="sledit"> <i
                                                                                            class="fa fa-edit"></i>Edit
                                                                                        Order Address</a>
                                                                                </li>
                                                                            @endif
                                                                            {{-- <li>
																			<a href=""><i class="fa fa-plus-circle"></i> Duplicate
																				Sale</a>
																		</li> --}}
                                                                            <li><a href=""
                                                                                    onClick="paymentDetails({{ $item->id }})"
                                                                                    data-toggle="modal"
                                                                                    data-target="#payment"><i
                                                                                        class="fa fa-money"></i> View
                                                                                    Payments</a></li>
                                                                            @if ($item->payment_status == 1 || $item->order_status == 0)
                                                                            @else
                                                                                <li><a href="" data-toggle="modal"
                                                                                        data-target="#addPaymentForm"
                                                                                        onClick="addPayment({{ $item->id }})"><i
                                                                                            class="fa fa-money"></i> Add
                                                                                        Payment</a>
                                                                                </li>
                                                                            @endif
                                                                            <li><a href="{{ route('admin.sales.printInvoice', $item->id) }}"
                                                                                    target="_blank"><i
                                                                                        class="fa fa-print"></i> Print
                                                                                    invoice</a>
                                                                            </li>
                                                                            <li><a href="" data-toggle="modal"
                                                                                    data-target="#myModal"><i
                                                                                        class="fa fa-envelope"></i>
                                                                                    Email Sale </a>
                                                                            </li>
                                                                            @if ($item->order_status == 4 || $item->order_status == 5 || $item->order_status == 0 || $item->total_qty <= 0)
                                                                            @else
                                                                                <li><a
                                                                                        href="{{ route('admin.sales.return', $item->id) }}">
                                                                                        <i
                                                                                            class="fa fa-angle-double-left"></i>
                                                                                        Return Sale</a>
                                                                                </li>
                                                                            @endif

                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @empty
                                                    <tr>
                                                        <td colspan="11" class="text-center">No Data Found</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                            <tfoot class="">
                                                <tr class="active">
                                                    <th colspan="6" class="text-right">Total :</th>
                                                    <th class="text-right">{{ number_format($grand_qty, 2) }}
                                                    </th>
                                                    <th class="text-right">{{ number_format($total, 2) }}
                                                    </th>
                                                    <th class="text-right">{{ number_format($total_paid, 2) }}
                                                    </th>
                                                    <th class="text-right">{{ number_format($total_due, 2) }}</th>
                                                    <th></th>
                                                    <th></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="return-con" class="tab-pane">
                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('#return').hide();
                            $('.toggle_down').click(function() {
                                $("#return").slideDown();
                                return false;
                            });
                            $('.toggle_up').click(function() {
                                $("#return").slideUp();
                                return false;
                            });
                        });
                    </script>
                    <div class="box return-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-heart nb"></i>Customer Return Report </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" class="toggle_up tip" title=""
                                            data-original-title="Hide Form">
                                            <i class="icon fa fa-toggle-up"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" class="toggle_down tip" title=""
                                            data-original-title="Show Form">
                                            <i class="icon fa fa-toggle-down"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="{{ route('admin.customer_return_report_pdf.returnPDF', $customer->id) }}"
                                            class="tip" title="" data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="{{ route('admin.customer_return_report_xlxs.returnXLXS', $customer->id) }}"
                                            class="tip" title="" data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="image1" class="tip" title=""
                                            data-original-title="Save as Image">
                                            <i class="icon fa fa-file-picture-o"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p class="introtext">Please customize the report below</p>

                                    <div id="return" style="display: none;">

                                        <form action="{{ route('admin.customer.return_report') }}" method="post"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="customer_id" value="{{ $customer->id }}">
                                            <div class="row">
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label class="control-label" for="warehouse">Warehouse</label>
                                                        <select name="warehouse" class="form-control select input-xs"
                                                            id="warehouse" data-placeholder="Select Warehouse"
                                                            tabindex="-1" title="Warehouse">
                                                            <option value="" selected="selected">Select Warehouse
                                                            </option>
                                                            @forelse ($data['warehouse'] as $item)
                                                                <option value="{{ $item->id }}">
                                                                    {{ ucfirst($item->name) }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label for="start_date">Start Date</label>
                                                        <input type="date" name="start_date" class="form-control"
                                                            value="" id="start_date">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label for="end_date">End Date</label>
                                                        <input type="date" name="end_date" class="form-control"
                                                            value="{{ date('Y-m-d') }}" id="end_date">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <label for=""> &nbsp;</label>
                                                    <div class="controls">
                                                        <input type="submit" name="submit_sale_report" value="Submit"
                                                            class="btn btn-primary btn-block input-xs">
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-condensed table-hover table-striped">
                                            <thead>
                                                <tr>
                                                    <th>SL</th>
                                                    <th>Date</th>
                                                    <th>Order ID</th>
                                                    <th>Warehouse</th>
                                                    <th>Note</th>
                                                    <th>Resone for cancelation</th>
                                                    <th>Quantity</th>
                                                    <th>Amount</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @php
                                                    $total_return_qty = 0;
                                                    $total_return_amnt = 0;
                                                @endphp
                                                @forelse ($data['return'] as $item)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}</td>
                                                        <td class="text-center">{{ $item->return_date }}</td>
                                                        <td class="text-center">
                                                            @php
                                                                $ordId = '';
                                                                if ($item->order) {
                                                                    $extrastr = $item->order->id;
                                                                    if (strlen($item->order->id) < 6) {
                                                                        $extrastr = substr(
                                                                            '000000',
                                                                            0,
                                                                            floor(6 - strlen($item->order->id)),
                                                                        );
                                                                    }
                                                                    $ordId =
                                                                        'ORD-' .
                                                                        date(
                                                                            'Ymd',
                                                                            strtotime($item->order->order_date),
                                                                        ) .
                                                                        '-' .
                                                                        $extrastr .
                                                                        $item->order->id;
                                                                } else {
                                                                    $ordId =
                                                                        'ORDWOID-' .
                                                                        date('Ymd', strtotime($item->return_date)) .
                                                                        '-' .
                                                                        $extrastr .
                                                                        $item->id;
                                                                }
                                                            @endphp
                                                            {{ $ordId }}
                                                        </td>
                                                        <td class="text-center">{{ ucfirst($item->warehouse->name) }}</td>
                                                        <td>{!! $item->return_note !!}</td>
                                                        <td>{!! $item->reson_for_cancellation !!}</td>
                                                        <td class="text-right">
                                                            @php
                                                                $total_return_qty += $item->total_qty;
                                                            @endphp
                                                            <strong>{{ $item->total_qty }}</strong>
                                                        </td>
                                                        <td class="text-right">
                                                            @php
                                                                $total_return_amnt += $item->total_amount;
                                                            @endphp
                                                            <strong>{{ number_format($item->total_amount, 2) }}</strong>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="8">No data available in table</td>
                                                    </tr>
                                                @endforelse

                                            </tbody>

                                            <tfoot>
                                                <tr>
                                                    <th colspan="6" class="text-right">Total :</th>
                                                    <th class="text-right">{{ $total_return_qty }}</th>
                                                    <th class="text-right">{{ number_format($total_return_amnt, 2) }}</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="payments-con" class="tab-pane">

                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('#payform').hide();
                            $('.paytoggle_down').click(function() {
                                $("#payform").slideDown();
                                return false;
                            });
                            $('.paytoggle_up').click(function() {
                                $("#payform").slideUp();
                                return false;
                            });
                        });
                    </script>

                    <div class="box payments-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-money nb"></i>Customer Payments Report
                            </h2>
                            {{-- <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" class="paytoggle_up tip" title=""
                                            data-original-title="Hide Form">
                                            <i class="icon fa fa-toggle-up"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" class="paytoggle_down tip" title=""
                                            data-original-title="Show Form">
                                            <i class="icon fa fa-toggle-down"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div> --}}
                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="{{ route('admin.customer_balance_report_pdf.balancePDF', $customer->id) }}"
                                            class="tip" title="" data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="{{ route('admin.customer_balance_report_xlxs.balanceXLXS', $customer->id) }}"
                                            class="tip" title="" data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="image2" class="tip" title=""
                                            data-original-title="Save as Image">
                                            <i class="icon fa fa-file-picture-o"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p class="introtext">Please customize the report below</p>

                                    <div id="payform" style="display: none;">

                                        <form action="">
                                            <div class="row">
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label for="start_date">Start Date</label> <input type="date"
                                                            name="pay_start_date" value="" class="form-control"
                                                            id="start_date">
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label for="end_date">End Date</label>
                                                        <input type="date" name="pay_end_date"
                                                            value="{{ date('Y-m-d') }}" class="form-control"
                                                            id="end_date">
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label for=""> &nbsp;</label>
                                                        <div class="controls">
                                                            <input type="submit" name="submit_payment_report"
                                                                value="Submit" class="btn btn-primary btn-block input-xs">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="clearfix"></div>

                                    <div class="table-responsive">
                                        <table
                                            class="table table-bordered table-hover table-striped table-condensed reports-table reports-table dataTable">
                                            <thead>
                                                <tr>
                                                    <th>SL</th>
                                                    <th>Date</th>
                                                    <th>Order ID</th>
                                                    <th>Sales Amount</th>
                                                    <th>Return Amount</th>
                                                    <th>Net Sale Amount</th>
                                                    <th>Payment Amount</th>
                                                    <th>Due Amount</th>
                                                </tr>
                                            </thead>
                                            @php
                                                $total_order_amount = 0;
                                                $total_return_amount = 0;
                                                $total_net_order_cost = 0;
                                                $total_payment_amount = 0;
                                                $total_blance = 0;
                                            @endphp
                                            <tbody>
                                                @forelse ($data['sales'] as $item)
                                                    @if ($item->order_status != 0)
                                                        <tr>
                                                            <td class="text-center">{{ $loop->iteration }}</td>
                                                            <td class="text-center">{{ $item->order_date }}</td>
                                                            <td class="text-center">
                                                                @php
                                                                    $ordId = '';
                                                                    if ($item->id) {
                                                                        $extrastr = $item->id;
                                                                        if (strlen($item->id) < 6) {
                                                                            $extrastr = substr(
                                                                                '000000',
                                                                                0,
                                                                                floor(6 - strlen($item->id)),
                                                                            );
                                                                        }
                                                                        $ordId =
                                                                            'ORD-' .
                                                                            date('Ymd', strtotime($item->order_date)) .
                                                                            '-' .
                                                                            $extrastr .
                                                                            $item->id;
                                                                    } else {
                                                                        $ordId =
                                                                            'ORDWOID-' .
                                                                            date('Ymd', strtotime($item->return_date)) .
                                                                            '-' .
                                                                            $item->id;
                                                                    }
                                                                @endphp
                                                                {{ $ordId }}
                                                            </td>
                                                            <td class="text-right">
                                                                @php
                                                                    $order_return_amount = 0;
                                                                    if ($item->product_return) {
                                                                        $order_return_amount =
                                                                            $item->product_return->order_return_amount;
                                                                    }
                                                                    $item_order_amount =
                                                                        $item->grand_total + $order_return_amount;
                                                                    $total_order_amount +=
                                                                        $item->grand_total + $order_return_amount;
                                                                @endphp
                                                                {{ number_format($item_order_amount, 2) }}
                                                            </td>
                                                            <td class="text-right">
                                                                @php
                                                                    if ($item->product_return) {
                                                                        $order_return_amount =
                                                                            $item->product_return->order_return_amount;
                                                                        $total_return_amount += $order_return_amount;
                                                                    }
                                                                @endphp
                                                                {{ number_format($order_return_amount, 2) }}
                                                            </td>
                                                            <td class="text-right">
                                                                @php
                                                                    $net_order_cost = intval(
                                                                        $item_order_amount - $order_return_amount,
                                                                    );
                                                                    $total_net_order_cost += $net_order_cost;
                                                                @endphp
                                                                {{ number_format($net_order_cost, 2) }}
                                                            </td>
                                                            <td class="text-right">
                                                                @php
                                                                    $order_payment_amount = 0;
                                                                    if ($item->customer_payment) {
                                                                        $order_payment_amount =
                                                                            $item->customer_payment
                                                                                ->order_payment_amount;
                                                                        $total_payment_amount += $order_payment_amount;
                                                                    }
                                                                @endphp
                                                                {{ number_format($order_payment_amount, 2) }}
                                                            </td>
                                                            <td class="text-right">
                                                                @php
                                                                    $balance = intval(
                                                                        $net_order_cost - $order_payment_amount,
                                                                    );
                                                                    $total_blance += $balance;
                                                                @endphp
                                                                {{ number_format($balance, 2) }}
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @empty
                                                    <tr>
                                                        <td colspan="8" class="text-center">No Data Found</td>
                                                    </tr>
                                                @endforelse
                                                <tr>
                                                    <th colspan="3"></th>
                                                    <th class="text-right">{{ number_format($total_order_amount, 2) }}
                                                    </th>
                                                    <th class="text-right">{{ number_format($total_return_amount, 2) }}
                                                    </th>
                                                    <th class="text-right">{{ number_format($total_net_order_cost, 2) }}
                                                    </th>
                                                    <th class="text-right">{{ number_format($total_payment_amount, 2) }}
                                                    </th>
                                                    <th class="text-right">{{ number_format($total_blance, 2) }}
                                                    </th>
                                                </tr>

                                                <tr>
                                                    <th colspan="8">Following the return value without order id</th>
                                                </tr>
                                                @forelse ($data['return_without_order_id'] as $item)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}</td>
                                                        <td class="text-center">{{ $item->return_date }}</td>
                                                        <td>
                                                            @php
                                                                $ordId = '';
                                                                if ($item->id) {
                                                                    $extrastr = $item->id;
                                                                    if (strlen($item->id) < 6) {
                                                                        $extrastr = substr(
                                                                            '000000',
                                                                            0,
                                                                            floor(6 - strlen($item->id)),
                                                                        );
                                                                    }
                                                                    $ordId =
                                                                        'ORDWOID-' .
                                                                        date('Ymd', strtotime($item->return_date)) .
                                                                        '-' .
                                                                        $extrastr .
                                                                        $item->id;
                                                                }
                                                            @endphp
                                                            {{ $ordId }}
                                                        </td>
                                                        <td></td>
                                                        <td class="text-right">

                                                            {{ number_format($item->total_amount, 2) }}
                                                        </td>
                                                        <td></td>
                                                        <td></td>
                                                        <td class="text-right">{{ number_format($item->total_amount, 2) }}
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="8"></td>
                                                    </tr>
                                                @endforelse

                                                <tr>
                                                    <th colspan="8">Following the customer payment without order id</th>
                                                </tr>
                                                @forelse ($data['payment_without_order_id'] as $item)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}</td>
                                                        <td class="text-center">{{ $item->date }}</td>
                                                        <td>

                                                        </td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td class="text-right">

                                                            {{ number_format($item->amount, 2) }}
                                                        </td>
                                                        <td class="text-right">{{ number_format($item->amount, 2) }}
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="8"></td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th class="text-right" colspan="3">Total :</th>
                                                    <th class="text-right">
                                                        {{ number_format($total_order_amount, 2) }}
                                                    </th>
                                                    <th class="text-right">
                                                        {{ number_format($total_return_amount + $total_return_without_order_id, 2) }}
                                                    </th>
                                                    <th class="text-right">
                                                        {{ number_format($total_net_order_cost - $total_return_without_order_id, 2) }}
                                                    </th>
                                                    <th class="text-right">
                                                        {{ number_format($total_payment_amount + $total_payment_without_order_id, 2) }}
                                                    </th>
                                                    <th class="text-right">
                                                        {{ number_format($total_order_amount - $total_return_amount - $total_return_without_order_id - $total_payment_amount - $total_payment_without_order_id, 2) }}
                                                    </th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>
            <script type="text/javascript">
                $(document).ready(function() {
                    // $('#image').click(function(event) {
                    //     event.preventDefault();
                    //     html2canvas($('.sales-table'), {
                    //         onrendered: function(canvas) {
                    //             openImg(canvas.toDataURL());
                    //         }
                    //     });
                    //     return false;
                    // });
                    $('#image').click(function() {
                        html2canvas($('.sales-table'), {
                            onrendered: function(canvas) {
                                var a = document.createElement('a');
                                // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                                a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg",
                                    "image/octet-stream");
                                a.download = 'sales-report.jpg';
                                a.click();
                            }
                        });
                    });
                    // $('#image1').click(function(event) {
                    //     event.preventDefault();
                    //     html2canvas($('.return-table'), {
                    //         onrendered: function(canvas) {
                    //             openImg(canvas.toDataURL());
                    //         }
                    //     });
                    //     return false;
                    // });
                    $('#image1').click(function() {
                        html2canvas($('.return-table'), {
                            onrendered: function(canvas) {
                                var a = document.createElement('a');
                                // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                                a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg",
                                    "image/octet-stream");
                                a.download = 'return-report.jpg';
                                a.click();
                            }
                        });
                    });
                    // $('#image2').click(function(event) {
                    //     event.preventDefault();
                    //     html2canvas($('.payments-table'), {
                    //         onrendered: function(canvas) {
                    //             openImg(canvas.toDataURL());
                    //         }
                    //     });
                    //     return false;
                    // });
                    $('#image2').click(function() {
                        html2canvas($('.payments-table'), {
                            onrendered: function(canvas) {
                                var a = document.createElement('a');
                                // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                                a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg",
                                    "image/octet-stream");
                                a.download = 'payments-report.jpg';
                                a.click();
                            }
                        });
                    });
                });
            </script>
            <div class="clearfix"></div>
        </div>
    </div>
    </div>
    {{-- End Insert Modal --}}
    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <span id="details_content"></span>

            </div>
        </div>
    </div>
    {{-- Start Insert Modal --}}

    <div class="modal fade" id="addPaymentForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Payment</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                {{-- Start Add Payment --}}
                <form action="{{ route('admin.sales.payment') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <p>Please fill in the information below. The field labels marked with * are required input fields.
                        </p>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group has-feedback">
                                    <label for="date">Date *</label>
                                    <input type="date" name="date" value="{{ date('Y-m-d') }}"
                                        class="form-control" id="date">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="reference_no">Reference No</label>
                                    <input type="text" name="reference_no" value="" class="form-control"
                                        id="reference_no">
                                </div>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <div id="payments">

                            <div class="well well-sm well_1">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="payment">
                                                <div class="form-group has-feedback">
                                                    <label for="amount">Amount *</label>
                                                    <input name="amount" type="number" id="amount" value=""
                                                        class="form-control" onClick="amount_null()"
                                                        onkeyup="maxValue()">
                                                    <input type="hidden" id="old_due_amount" name="old_due_amount"
                                                        value="">
                                                    <input type="hidden" id="paid_amount" name="paid_amount"
                                                        value="">
                                                    <input type="hidden" id="total_amount" name="total_amount"
                                                        value="">
                                                    <input type="hidden" id="customerId" name="customer_id"
                                                        value="">
                                                    <input type="hidden" id="sId" name="sales_id" value="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group has-feedback">
                                                <label for="paid_by">Paying by *</label>
                                                <select name="paid_by" id="paid_by" class="form-control"
                                                    onchange="payingBy()">
                                                    <option value="cash">Cash</option>
                                                    <option value="Bkash">Bkash</option>
                                                    <option value="Nagad">Nagad</option>
                                                    <option value="Rocket">Rocket</option>
                                                    <option value="Bank Transfer">Bank Transfer</option>
                                                    <option value="gift_card">Gift Card</option>
                                                    <option value="CC">Credit Card</option>
                                                    <option value="Cheque">Cheque</option>
                                                    <option value="other">Other</option>
                                                </select>
                                            </div>
                                        </div>
                                        <span id="credit_card"></span>

                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                                <div class="clearfix"></div>
                            </div>

                        </div>
                        <div class="form-group">
                            <label for="attachment">Attachment</label>
                            <span class="file-input file-input-new">
                                <div class="input-group ">
                                    <div class="input-group-btn">
                                        <input id="attachment" type="file" data-browse-label="Browse ..."
                                            name="userfile" data-show-upload="false" data-show-preview="false"
                                            class="form-control file">
                                    </div>
                                </div>
                            </span>
                        </div>

                        <div class="form-group">
                            <label for="note">Note</label>
                            <div class="">
                                <textarea name="note" cols="40" rows="10" class="form-control" id="note" dir="ltr"></textarea>
                                <input type="hidden" id="customerlist" name="customerlist" value="yes">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" value="Add Payment" class="btn btn-primary">
                    </div>
                </form>
                {{-- End Add Payment --}}
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    {{-- Start Payment Details --}}
    <div class="modal fade" id="payment" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="myModalLabel">Payment Details</h4>
                </div>
                <div class="modal-body">

                    <span id="payment_content"></span>


                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('.tip').tooltip();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
    {{-- End Payment Details --}}
    @push('scripts')
        <script>
            function saleDetails(saletId) {
                // console.log(saletId);
                $.ajax({
                        url: '{{ URL::route('admin.sales.modal', 'saletId') }}',
                        type: 'GET',
                        data: {
                            id: saletId
                        },

                    })

                    .done(function(data) {

                        $("#details_content").html(data.html);
                        // console.log(data);

                    })
                    .fail(function(jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })
            }

            function addPayment(paymentId) {
                // console.log(paymentId);
                var paid_by = document.getElementById('paid_by').value;
                $.ajax({
                        url: '{{ URL::route('admin.sales.get', 'paymentId') }}',
                        type: 'GET',
                        data: {
                            id: paymentId
                        },

                    })

                    .done(function(data) {
                        $("#amount").val(data.due);
						$("#amount").attr("max", data.due); // Set the max value here
                        $("#old_due_amount").val(data.due);
                        $("#paid_amount").val(data.paid);
                        $("#total_amount").val(data.total_amount);
                        $("#customerId").val(data.customer_id);
                        $("#sId").val(data.id);
                        // console.log(data.id);
						maxValue(data.due);

                    })
                    .fail(function(jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })
            }

            function paymentDetails(salesId) {
                // console.log(salesId);
                $.ajax({
                        url: '{{ URL::route('admin.sales.histroy', 'salesId') }}',
                        type: 'GET',
                        data: {
                            id: salesId
                        },

                    })

                    .done(function(data) {

                        $("#payment_content").html(data.html);
                        // console.log(data);

                    })
                    .fail(function(jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })
            }

            $(window).on('load', function() {
                // Insert HTML content into a specific element
                $('#yourElementId').html('<p>This is the new HTML content!</p>');
            });
			function maxValue() {
				const amountInput = document.getElementById('amount');
				const max = parseFloat(amountInput.max);
				const value = parseFloat(amountInput.value);

				if (value > max) {
					amountInput.value = max;
					alert("Amount cannot exceed the due amount: " + max);
				}
			}
        </script>
    @endpush
@endsection
