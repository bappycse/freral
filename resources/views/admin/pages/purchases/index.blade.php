@extends('admin.layouts.master')
@section('title')
    Purchase List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Purchases</a></li>
                <li class="active">Purchase List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-star">
                </i>Purchases (All Warehouses)
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip"
                                data-placement="left" title="" data-original-title="Actions"></i></a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li><a href="{{ route('admin.purchase.create') }}"><i class="fa fa-plus"></i>Add
                                    Purchase</a>
                            </li>
                            <li><a href="#" id="excel" data-action="export_excel"><i class="fa fa-file-excel-o"></i> Export
                                    to Excel file </a>
                            </li>
                            <li><a href="#" id="excel" data-action="export_excel"><i class="fa fa-file-excel-o"></i> Combine
                                    to pdf </a>
                            </li>
                            <li class="divider"></li>
                            <li><a href="#" id="delete" data-action="delete"><i class="fa fa-trash-o"></i>Delete
                                    Purchases</a>
                            </li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-building-o tip" data-placement="left" title=""
                                data-original-title="Warehouses">
                            </i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="">
                                    <i class="fa fa-building-o">
                                    </i> All Warehouses
                                </a>
                            </li>
                            <li class="divider">
                            </li>
                            <li>
                                <a href="">
                                    <i class="fa fa-building">
                                    </i>Azan Wholesale
                                </a>
                            </li>
                            <li>
                                <a href="">
                                    <i class="fa fa-building">
                                    </i>Eurasia Supplies
                                </a>
                            </li>
                            <li>
                                <a href="">
                                    <i class="fa fa-building">
                                    </i>Shop Eurasia Supplies
                                </a>
                            </li>
                            <li>
                                <a href="">
                                    <i class="fa fa-building">
                                    </i>Eurasia SKS Shop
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
                    <div class="table-responsive">
                        <div id="POData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                            <table id="example"
                                class="table table-bordered table-hover table-striped reports-table dataTable">
                                <thead>
                                    <tr class="active" role="row">
                                        <th class="sorting"> Date </th>
                                        <th class="sorting"> Reference No </th>
                                        <th class="sorting"> Supplier </th>
                                        <th class="sorting"> Purchase Status </th>
                                        <th class="sorting"> Grand Total </th>
                                        <th class="sorting"> Paid </th>
                                        <th class="sorting"> Balance </th>
                                        <th class="sorting"> Payment Status </th>
                                        <th style="min-width: 30px; width: 12px; text-align: center;"
                                            class="sorting_disabled" role="columnheader" rowspan="1" colspan="1"
                                            aria-label="">
                                            <i class="fa fa-chain">
                                            </i>
                                        </th>
                                        <th style="width: 50px;" class="sorting_disabled" role="columnheader" rowspan="1"
                                            colspan="1" aria-label="Actions">Actions
                                        </th>
                                    </tr>
                                </thead>

                                <tbody role="alert" aria-live="polite" aria-relevant="all">

                                    @forelse ($purchases as $purchase)
                                        <tr>
                                            <td class=" sorting_1">{{ $purchase->order_date }}</td>
                                            <td class=" sorting_2">{{ $purchase->reference_no }} </td>
                                            <td class="">
                                                <strong>Company: </strong> {{ $purchase->supplier->company }} <br>
                                                <strong>Phone: </strong> {{ $purchase->supplier->phone }} <br>
                                                <strong>Address: </strong> {{ $purchase->supplier->address }}
                                            </td>
                                            <td class="">
                                                <div class="text-center">
                                                    <span class="row_status label label-success">
                                                        @if ($purchase->status == 1)
                                                            {{ 'Pending' }}
                                                        @else
                                                            {{ 'Complete' }}
                                                            @endif
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="">
                                                <div class="text-right">{{ $purchase->grand_total }}
                                                </div>
                                            </td>
                                            <td class="">
                                                <div class="text-right">0.00
                                                </div>
                                            </td>
                                            <td class="">
                                                <div class="text-right">50.00
                                                </div>
                                            </td>
                                            <td class="">
                                                <div class="text-center">
                                                    <span
                                                        class="payment_status label label-warning">
                                                      @if($purchase->payment_status == 1)
                                                        {{ 'Pending' }}
                                                        @elseif($purchase->payment_status == 2)
                                                          {{ 'Due' }}
                                                            @elseif($purchase->payment_status == 3)
                                                            {{ 'Partial' }}
                                                            @else
                                                            {{ 'Paid' }}
                                                            @endif
                                                    </span>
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
                                                                <a
                                                                    href="{{ route('admin.purchase.show', $purchase->id) }}">
                                                                    <i class="fa fa-file-text-o">
                                                                    </i> Purchase Details
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="" data-toggle="modal" data-target="#myModal">
                                                                    <i class="fa fa-money">
                                                                    </i> View Payments
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="" data-toggle="modal" data-target="#myModal">
                                                                    <i class="fa fa-money">
                                                                    </i> Add Payment
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="">
                                                                    <i class="fa fa-edit">
                                                                    </i> Edit Purchase
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a
                                                                    href="{{ route('admin.purchase.generatePDF', $purchase->id) }}">
                                                                    <i class="fa fa-file-pdf-o">
                                                                    </i> Download as PDF
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="" data-toggle="modal" data-target="#myModal">
                                                                    <i class="fa fa-envelope">
                                                                    </i> Email Purchase
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="">
                                                                    <i class="fa fa-print">
                                                                    </i> Print Barcodes
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="">
                                                                    <i class="fa fa-angle-double-left">
                                                                    </i> Return Purchase
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="#" class="po"
                                                                    title="<b>Delete Purchase</b>"
                                                                    data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/purchases/delete/2586'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                                                    rel="popover">
                                                                    <i class="fa fa-trash-o">
                                                                    </i> Delete Purchase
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
        </div>
    @endsection
    @push('scripts')
        <script>
            $(document).ready(function() {
                var table = $('#example').DataTable({
                    responsive: true
                });

                new $.fn.dataTable.FixedHeader(table);
            });
        </script>
        <script>
            (jQuery);
            $.extend(true, $.fn.dataTable.defaults, {
                "oLanguage": {
                    "sEmptyTable": "No data available in table",
                    "sInfo": "Showing _START_ to _END_ of _TOTAL_ entries",
                    "sInfoEmpty": "Showing 0 to 0 of 0 entries",
                    "sInfoFiltered": "(filtered from _MAX_ total entries)",
                    "sInfoPostFix": "",
                    "sInfoThousands": ",",
                    "sLengthMenu": "Show _MENU_ ",
                    "sLoadingRecords": "Loading...",
                    "sProcessing": "Processing...",
                    "sSearch": "Search",
                    "sZeroRecords": "No matching records found",
                    "oAria": {
                        "sSortAscending": ": activate to sort column ascending",
                        "sSortDescending": ": activate to sort column descending"
                    },
                    "oPaginate": {
                        "sFirst": "<< First",
                        "sLast": "Last >>",
                        "sNext": "Next >",
                        "sPrevious": "< Previous"
                    }
                }
            });
            // $.fn.modal.prototype.constructor.Constructor.DEFAULTS.backdrop = 'static';
        </script>
    @endpush
