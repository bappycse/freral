@extends('admin.layouts.master')
@section('title')
    Delivery List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li>
                    <a href="#">Home
                    </a>
                </li>
                <li class="active">Deliveries
                </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1
                    <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )
                    </span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-truck">
                </i>Deliveries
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
                                <a href="{{ route('admin.delivery.create') }}" >
                                    <i class="fa fa-file-excel-o">
                                    </i> Add Delivery
                                </a>
                            </li>
                            <li>
                                <a href="#" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-excel-o">
                                    </i> Export to Excel file
                                </a>
                            </li>
                            <li class="divider">
                            </li>
                            <li>
                                <a href="#" class="bpo" title="<b>Delete Deliveries</b>"
                                    data-content="<p>Are you sure?</p><button type='button' class='btn btn-danger' id='delete' data-action='delete'>Yes I'm sure</a> <button class='btn bpo-close'>No</button>"
                                    data-html="true" data-placement="left">
                                    <i class="fa fa-trash-o">
                                    </i> Delete Deliveries
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the table below to navigate or filter the results. You can download
                        the table as excel and pdf.
                    </p>
                    @include('admin.alert_message')
                    <div id="DOData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                        <table id="DOData" class="table table-bordered table-hover table-striped table-condensed dataTable"
                            aria-describedby="DOData_info">
                            <thead>
                                <tr role="row">
                                    <th>SL</th>
                                    <th class="sorting_desc" role="columnheader" tabindex="0" aria-controls="DOData"
                                        rowspan="1" colspan="1" aria-label="Date: activate to sort column ascending"
                                        style="width: 137px;">Date
                                    </th>
                                    <th class="sorting" role="columnheader" tabindex="0" aria-controls="DOData"
                                        rowspan="1" colspan="1"
                                        aria-label="Delivery Reference No: activate to sort column ascending"
                                        style="width: 142px;">Product Order
                                    </th>
                                    <th class="sorting" role="columnheader" tabindex="0" aria-controls="DOData"
                                        rowspan="1" colspan="1"
                                        aria-label="Sale Reference No: activate to sort column ascending"
                                        style="width: 142px;">Delivery Man
                                    </th>
                                    {{-- <th class="sorting" role="columnheader" tabindex="0" aria-controls="DOData" rowspan="1" colspan="1" aria-label="Customer: activate to sort column ascending" style="width: 142px;">Customer
                </th>
                <th class="sorting" role="columnheader" tabindex="0" aria-controls="DOData" rowspan="1" colspan="1" aria-label="Address: activate to sort column ascending" style="width: 383px;">Address
                </th> --}}
                                    <th class="sorting" role="columnheader" tabindex="0" aria-controls="DOData"
                                        rowspan="1" colspan="1" aria-label="Status: activate to sort column ascending"
                                        style="width: 57px;">Status
                                    </th>
                                    <th style="min-width: 30px; width: 18px; text-align: center;" class="sorting_disabled"
                                        role="columnheader" rowspan="1" colspan="1" aria-label="">
                                        <i class="fa fa-chain">
                                        </i>
                                    </th>
                                    <th style="width: 50px; text-align: center;" class="sorting_disabled"
                                        role="columnheader" rowspan="1" colspan="1" aria-label="Actions">Actions
                                    </th>
                                </tr>
                            </thead>
                            <tfoot class="dtFilter">
                            </tfoot>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @forelse ($delivery as $item)
                                    {{-- {{ $item }} --}}
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class=" sorting_1">{{ $item->product_order->order_date }}
                                        </td>
                                        <td class="">
                                            @php
                                                $extrastr = $item->product_order_id;
                                                
                                                if (strlen($item->product_order_id) < 6) {
                                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->product_order_id)));
                                                }
                                                
                                            @endphp
                                            ORD-{{ date('Ymd', strtotime($item->product_order->order_date)) . '-' . $extrastr . $item->product_order_id }}
                                        </td>
                                        <td class="">{{ $item->user->name }}
                                        </td>
                                        {{-- <td class="">Rasel 
                </td>
                <td class="">
                  <p>mohakhali Dohs Dhaka   Bangladesh
                    <br>Tel: 01855102220 Email:
                  </p>
                </td> --}}
                                        <td class="">
                                            <div class="text-center">
                                                
                                                    @if ($item->product_order->order_status == 1)
                                                    <span class="label label-info">
                                                    {{ 'Pending' }} 
                                                </span>
                                                    @elseif($item->product_order->order_status == 5)
                                                    <span class="label label-success">
                                                        {{ 'Delivered' }}
                                                    </span>
                                                        @elseif($item->product_order->order_status == 6)
                                                        <span class="label label-warning">
                                                            {{ 'Partial' }}
                                                        </span>
                                                        @elseif($item->product_order->order_status == 0)
                                                        <span class="label label-danger">
                                                        {{ 'Cancel' }}
                                                    </span>
                                                    @endif
                                             
                                                
                                            </div>
                                        </td>
                                        <td class="">
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                <div class="btn-group text-left">
                                                    <button type="button"
                                                        class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                        data-toggle="dropdown">Actions
                                                        <span class="caret">
                                                        </span>
                                                    </button>
                                                    <ul class="dropdown-menu pull-right" role="menu">
                                                        <li>
                                                            <a href="#" onclick="deliveryDetails({{ $item->product_order_id }})"
                                                                data-toggle="modal" data-target="#modalDeliveryDetails"
                                                                class="tip"
                                                                data-original-title="Delivery Details"><i
                                                                    class="fa fa-file-text-o"></i>Delivery Details
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="#"
                                                                data-toggle="modal" data-target="#myModal">
                                                                <i class="fa fa-edit">
                                                                </i> Edit Delivery
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="#">
                                                                <i class="fa fa-file-pdf-o">
                                                                </i> Download as PDF
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="#" class="po"
                                                                title="<b>Delete Delivery</b>"
                                                                data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanwholesale/admin/sales/delete_delivery/1'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                                                rel="popover">
                                                                <i class="fa fa-trash-o">
                                                                </i> Delete Delivery
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty

                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Modal Start --}}
    <div class="modal fade" id="modalDeliveryDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true" >
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" style="height: 700px;
            overflow: scroll;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                        onclick="window.print();">
                        <i class="fa fa-print"></i> Print </button>
                    <h4 class="modal-title" id="myModalLabel">Delivery Details</h4>
                </div>
                <div class="modal-body">

                    <span id="details_content"></span>

                    <div class="buttons">
                        <div class="btn-group btn-group-justified">
                            <div class="btn-group">
                                <a href="#"
                                    class="tip btn btn-primary" title="" data-original-title="Print Barcode/Label">
                                    <i class="fa fa-print"></i>
                                    <span class="hidden-sm hidden-xs">Print Barcode/Label</span>
                                </a>
                            </div>
                            <div class="btn-group">
                                <a href="#" class="tip btn btn-primary"
                                    title="" data-original-title="PDF">
                                    <i class="fa fa-download"></i>
                                    <span class="hidden-sm hidden-xs">PDF</span>
                                </a>
                            </div>
                            <div class="btn-group">
                                <a href="#"
                                    class="tip btn btn-warning tip" title="" data-original-title="Edit Product">
                                    <i class="fa fa-edit"></i>
                                    <span class="hidden-sm hidden-xs">Edit</span>
                                </a>
                            </div>
                            <div class="btn-group">
                                <a href="#" class="tip btn btn-danger bpo" title=""
                                    data-content="<div style='width:150px;'><p>Are you sure?</p><a class='btn btn-danger' href='http://localhost/azanwholesale/admin/products/delete/370'>Yes I'm sure</a> <button class='btn bpo-close'>No</button></div>"
                                    data-html="true" data-placement="top" data-original-title="<b>Delete Product</b>">
                                    <i class="fa fa-trash-o"></i>
                                    <span class="hidden-sm hidden-xs">Delete</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('.tip').tooltip();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
     {{-- Modal End --}}
@endsection
@push('scripts')
    <script>
        function deliveryDetails(orderId) {
            console.log(orderId);
            $.ajax({
                    url: '{{ URL::route('admin.delivery.show', 'orderId') }}',
                    type: 'GET',
                    data: {
                        id: orderId
                    },

                })

                .done(function(data) {

                    $("#details_content").html(data.html);
                    console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }
    </script>
@endpush
