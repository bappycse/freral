@extends('admin.layouts.master')
@section('title')
    Pos Sales List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Pos List Sales</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    @include('admin.alert_message')
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-barcode"></i>POS Sales (All Warehouses) </h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip"
                                data-placement="left" title="" data-original-title="Actions"></i></a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li><a href="{{ route('admin.pos.sale.create') }}"><i class="fa fa-plus-circle"></i> Add
                                    Sale</a></li>
                            <li><a href="#" id="excel" data-action="export_excel"><i
                                        class="fa fa-file-excel-o"></i> Export to Excel file</a></li>
                            <li class="divider"></li>
                            {{-- <li><a href="#" class="bpo" title="<b>Delete Sales</b>"
                                    data-content="<p>Are you sure?</p><button type='button' class='btn btn-danger' id='delete' data-action='delete'>Yes I'm sure</a> <button class='btn bpo-close'>No</button>"
                                    data-html="true" data-placement="left"><i class="fa fa-trash-o"></i> Delete Sales</a>
                            </li> --}}
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i
                                class="icon fa fa-building-o tip" data-placement="left" title=""
                                data-original-title="Warehouses"></i></a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li><a href="{{ route('admin.pos.sale.index') }}"><i class="fa fa-building-o"></i> All
                                    Warehouses</a></li>
                            <li class="divider"></li>
                            @foreach ($warehouses as $item)
                                <li><a href="{{ route('admin.pos.by_warehouse', $item->id) }}">
                                        <i class="fa fa-building"></i>{{ ucfirst($item->name) }}</a>
                                </li>
                            @endforeach

                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the table below to navigate or filter the results. You can download
                        the table as excel and pdf.</p>
                    <div class="">

                        <table id="example" class="table table-bordered table-hover table-striped dataTable">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Date</th>
                                    <th> Reference No</th>
                                    <th> Biller</th>
                                    <th> Customer</th>
                                    <th> Grand Total</th>
                                    <th> Paid </th>
                                    <th> Balance</th>
                                    <th> Sale Status</th>
                                    <th>Payment Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            @php
                                $grand_total = 0;
                                $paid = 0;
                                $balance = 0;
                            @endphp
                            <tbody>
                                @foreach ($pos_orders as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td onClick="posSaleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails"> @php
                                            $date = \Carbon\Carbon::parse($item->order_date);
                                        @endphp
                                            {{ $date->format('Y-m-d') }}</td>
                                        <td onClick="posSaleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">{{ $item->reference_no }}</td>
                                        <td onClick="posSaleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                                        <td onClick="posSaleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">{{ ucfirst($item->name) }}</td>
                                        <td class="text-right" onClick="posSaleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            @php
                                                $grand_total += $item->grand_total;
                                            @endphp
                                            {{ $item->grand_total }}
                                        </td>
                                        <td class="text-right" onClick="posSaleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            @php
                                                $paid += $item->paid;
                                            @endphp
                                            {{ $item->paid }}
                                        </td>
                                        <td class="text-right" onClick="posSaleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            @php
                                                $balance += $item->due;
                                            @endphp
                                            {{ $item->due }}</td>
                                        <td  onClick="posSaleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            <div class="text-center">

                                                @if ($item->payment_status == 2)
                                                    <span
                                                        class="payment_status label label-warning">{{ 'Partial' }}</span>
                                                @elseif($item->payment_status == 0)
                                                    <span
                                                        class="payment_status label label-danger">{{ 'Due' }}</span>
                                                @elseif($item->payment_status == 1)
                                                    <span
                                                        class="payment_status label label-success">{{ 'Paid' }}</span>
                                                @endif

                                            </div>
                                        <td onClick="posSaleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            <div class="text-center">
                                                @if ($item->order_status == 0)
                                                    <span class="label label-danger">{{ 'Canceled' }}</span>
                                                @elseif ($item->order_status == 1)
                                                    <span class="label label-info">{{ 'Pending' }}</span>
                                                @elseif ($item->order_status == 2)
                                                    <span class="label label-info">{{ 'Confirm' }}</span>
                                                @elseif ($item->order_status == 3)
                                                    <span class="label label-info">{{ 'Hold' }}</span>
                                                @elseif ($item->order_status == 4)
                                                    <span class="label label-info">{{ 'Shipped' }}</span>
                                                @elseif ($item->order_status == 5)
                                                    <span class="label label-success">{{ 'Delivered' }}</span>
                                                @elseif ($item->order_status == 6)
                                                    <span class="label label-warning">{{ 'Partial-Delivered' }}</span>
                                                @endif

                                            </div>
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                <div class="btn-group text-left"><button type="button"
                                                        class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                        data-toggle="dropdown">Actions <span class="caret"></span></button>
                                                    <ul class="dropdown-menu pull-right" role="menu">
                                                        <li><a href="http://localhost/azanholesale/admin/pos/?duplicate=2277"
                                                                class="duplicate_pos"><i class="fa fa-plus-square"></i>
                                                                Duplicate Sale</a></li>
                                                        <li><a href="{{ route('admin.pos.printReciept', $item->id) }}"><i
                                                                    class="fa fa-file-text-o"></i> View Receipt</a></li>
                                                        <li><a href="" onClick="posSaleDetails({{ $item->id }})" data-toggle="modal"
                                                            data-target="#modalDetails"><i
                                                                    class="fa fa-file-text-o"></i> Sale Details Modal</a>
                                                        </li>
                                                        <li><a href="http://localhost/azanholesale/admin/sales/view/2277"><i
                                                                    class="fa fa-file-text-o"></i> Sale Details</a></li>
                                                        <li><a href="http://localhost/azanholesale/admin/sales/payments/2277"
                                                                data-toggle="modal" data-target="#myModal"><i
                                                                    class="fa fa-money"></i> View Payments</a></li>
                                                        <li><a href="http://localhost/azanholesale/admin/pos/add_payment/2277"
                                                                data-toggle="modal" data-target="#myModal"><i
                                                                    class="fa fa-money"></i> Add Payment</a></li>
                                                        <li><a href="http://localhost/azanholesale/admin/sales/packaging/2277"
                                                                data-toggle="modal" data-target="#myModal"><i
                                                                    class="fa fa-archive"></i> Packing List</a></li>
                                                        <li><a href="http://localhost/azanholesale/admin/sales/add_delivery/2277"
                                                                data-toggle="modal" data-target="#myModal"><i
                                                                    class="fa fa-truck"></i> Add Delivery</a></li>
                                                        <li><a href="http://localhost/azanholesale/admin/sales/edit/2277"
                                                                class="sledit"><i class="fa fa-edit"></i> Edit Sale</a>
                                                        </li>
                                                        <li><a href="http://localhost/azanholesale/admin/#"
                                                                class="email_receipt" data-id="2277"
                                                                data-email-address=""><i class="fa fa-envelope"></i> Email
                                                                Sale</a></li>
                                                        <li><a
                                                                href="http://localhost/azanholesale/admin/sales/return_sale/2277"><i
                                                                    class="fa fa-angle-double-left"></i> Return Sale</a>
                                                        </li>
                                                        <li><a href="#" class="po" title="<b>Delete Sale</b>"
                                                                data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/sales/delete/2277'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                                                rel="popover"><i class="fa fa-trash-o"></i> Delete
                                                                Sale</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>Total</th>
                                    <th rowspan="1" colspan="5">
                                        <div class="text-right">
                                            {{ number_format($grand_total, 2) }}
                                        </div>
                                    </th>
                                    <th rowspan="1" colspan="1">
                                        <div class="text-right">{{ number_format($paid, 2) }}</div>
                                    </th>
                                    <th rowspan="1" colspan="1">
                                        <div class="text-right">{{ number_format($balance, 2) }}</div>
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <span id="details_content"></span>

            </div>
        </div>
    </div>
@endsection


@push('scripts')
    <script>
        
        function posSaleDetails(saletId) {
            // console.log(saletId);
            $.ajax({
                    url: '{{ URL::route('admin.pos.sale.show', 'saletId') }}',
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

        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });


        });
    </script>
@endpush
