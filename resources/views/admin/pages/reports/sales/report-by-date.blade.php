@extends('admin.layouts.master')
@section('title')
    Sales Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Sales Report</a></li>
                <li class="active">Sales Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Sales Report
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">

                            <li>
                                <a href="#" data-toggle="modal" data-target="#">
                                    <i class="fa fa-plus"></i> Add/Update Sales Report by CSV </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.report.excel') }}" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Download to
                                    Excel file </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.report.pdf') }}" data-action="export_excel">
                                    <i class="fa fa-file-pdf-o
                                    "></i> Download to
                                    Pdf file </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#" id="delete" data-action="delete">
                                    <i class="fa fa-trash-o"></i> Delete
                                    Sales Report </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">

            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the input fields for query your report as you want </p>
                    @include('admin.alert_message')


                    <div class="row">
                        <table class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Order Id</th>
                                    <th>Date</th>
                                    <th>Warehouse</th>
                                    <th>Sold By</th>
                                    <th>Sold To</th>
                                    <th>Payment Type</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th>Discount</th>
                                    <th>Shipping Charge</th>
                                    <th>Tax</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $sub_total = null;
                                    $quantity = null;
                                    $discounts = null;
                                    $shipping_charge = null;
                                    $tax = null;
                                    $grand_total = null;
                                @endphp
                                @forelse ($data as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->id }}</td>
                                        <td>{{ $item->order_date }}</td>
                                        <td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                                        <td>{{ $item->user ? ucfirst($item->user->name) : '' }}</td>
                                        <td>{{ $item->customer ? ucfirst($item->customer->name) : '' }}</td>
                                        <td>
                                            @if ($item->payment_status == 2)
                                                <span class="payment_status label label-warning">{{ 'Partial' }}</span>
                                            @elseif($item->payment_status == 0)
                                                <span class="payment_status label label-danger">{{ 'Due' }}</span>
                                            @elseif($item->payment_status == 1)
                                                <span class="payment_status label label-success">{{ 'Paid' }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $item->order_items[0] ? $item->order_items[0]['quantity'] : '' }}
                                            @php
                                                $quantity += $item->order_items[0]['quantity'];
                                            @endphp
                                        </td>
                                        <td>
                                            {{ $item->sub_total }}
                                            @php
                                                $sub_total += $item->sub_total;
                                            @endphp
                                        </td>
                                        <td>
                                            {{ $item->discounts }}
                                            @php
                                                $discounts += $item->discounts;
                                            @endphp
                                        </td>
                                        <td>
                                            {{ $item->shipping_charge }}
                                            @php
                                                $shipping_charge += $item->shipping_charge;
                                            @endphp
                                        </td>
                                        <td>
                                            {{ $item->taxes_value }}
                                            @php
                                                $tax += $item->taxes_value;
                                            @endphp
                                        </td>
                                        <td>
                                            {{ $item->grand_total }}
                                            @php
                                                $grand_total += $item->grand_total;
                                            @endphp
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <th class="text-center" colspan="13">Data Not Found</th>
                                    </tr>
                                @endforelse
                            <tfoot>
                                <tr>
                                    <th colspan="7">TOTAL</th>
                                    <th>{{ $quantity }}</th>
                                    <th>{{ $sub_total }}</th>
                                    <th>{{ $discounts }}</th>
                                    <th>{{ $shipping_charge }}</th>
                                    <th>{{ $tax }}</th>
                                    <th>{{ $grand_total }}</th>
                                </tr>
                            </tfoot>
                        </table>

                        {{-- {{  $products->links()}} --}}
                    </div>
                    <br>

                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script></script>
    @endpush
@endsection
