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
                            @can('purchase-create')
                            <li><a href="{{ route('admin.purchase.create') }}"><i class="fa fa-plus"></i>Add
                                    Purchase</a>
                            </li>
                            @endcan
                            <li><a href="#"><i class="fa fa-file-excel-o"></i> Export
                                    to Excel file </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-pdf-o"></i>Download to
                                    Pdf file </a>
                            </li>
                            <li class="divider"></li>
                        </ul>
                    </li>
                    {{-- <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-building-o tip" data-placement="left" title=""
                                data-original-title="Warehouses">
                            </i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="{{ route('admin.purchase.index') }}">
                                    <i class="fa fa-building-o">
                                    </i> All Warehouses
                                </a>
                            </li>
                            <li class="divider">
                            </li>
                            @foreach ($warehouses as $item)
                                <li>
                                    <a href="{{ route('admin.purchase.by_warehouse', $item->id) }}">
                                        <i class="fa fa-building">
                                        </i>{{ ucfirst($item->name) }}
                                    </a>
                                </li>
                            @endforeach

                        </ul>
                    </li> --}}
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
                    <div class="mobile-responsive-table">
                        <form id="filter-form" action="{{ route('admin.purchase.index') }}" method="GET">
                            <table class="table">
                                <th style="width: 15%; min-width: 100px">
                                    <select name="per_page" id="per_page" class="form-control"
                                        onchange="getProductsByFilter()">
                                        <option value="">Select One</option>
                                        <option value="10" {{ $per_page == '10' ? 'selected' : '' }}>10</option>
                                        <option value="20" {{ $per_page == '20' ? 'selected' : '' }}>20</option>
                                        <option value="50" {{ $per_page == '50' ? 'selected' : '' }}>50</option>
                                        <option value="100" {{ $per_page == '100' ? 'selected' : '' }}>100
                                        </option>
                                    </select>
                                </th>
                                <th> </th>
                                <th style="width: 15%; min-width: 150px">
                                    <select name="warehouse_id" id="warehouse_id" onchange="getProductsByFilter()"
                                        class="form-control">
                                        <option value="">Select Warehouse</option>
                                        @forelse ($warehouses as $item)
                                            <option value="{{ $item->id }}"
                                                {{ $item->id == $warehouse_id ? 'selected' : '' }}>
                                                {{ ucfirst($item->name) }}
                                            </option>
                                        @empty
                                            <option value="">Data not Found!</option>
                                        @endforelse
                                        </option>
                                    </select>
                                </th>
                                <th style="width: 15%;  min-width: 150px">
                                    <select name="supplier_id" id="supplier_id" onchange="getProductsByFilter()"
                                        class="form-control">
                                        <option value="">Select Supplier</option>
                                        @forelse ($suppliers as $item)
                                            <option value="{{ $item->id }}"
                                                {{ $item->id == $supplier_id ? 'selected' : '' }}> {{ $item->name }}
                                            </option>
                                        @empty
                                            <option value="">Data not Found!</option>
                                        @endforelse
                                    </select>
                                </th>

                                <th style="width: 20%">
                                    <input type="date" name="start_date" id="start_date" class="form-control validate"
                                        value="{{ request()->start_date != null ? request()->start_date : '' }}"
                                        onchange="getProductsByFilter()">
                                </th>

                                <th>
                                    To
                                </th>
                                <th style="width: 20%">
                                    <input type="date" name="end_date" id="end_date" class="form-control"
                                        value="{{ request()->end_date != null ? request()->end_date : date('Y-m-d') }}"
                                        onchange="getProductsByFilter()">
                                </th>
                                <th style="width: 20%; min-width: 150px">
                                    <input type="text" id="keyword" name="keyword" class="form-control"
                                        placeholder="Search" onkeyup="getProductsByFilter()" value="{{ @$keyword }}">
                                </th>
                            </table>
                        </form>

                        <table id="examplee"
                            class="table table-bordered table-hover table-striped reports-table table-condensed">
                            <thead>
                                <tr class="active" role="row">
                                    <th>SL</th>
                                    <th> Date </th>
                                    <th> ID </th>
                                    <th> Reference No </th>
                                    <th> Warehouse </th>
                                    <th> Supplier </th>
                                    <th> Purchase Status </th>
                                    <th>Quantity</th>
                                    <th> Sub Total </th>
                                    <th> Discount </th>
                                    <th> Grand Total </th>
                                    <th> Paid </th>
                                    <th> Due </th>
                                    <th> Payment Status </th>
                                    <th style="width: 50px;" class="sorting_disabled" role="columnheader" rowspan="1"
                                        colspan="1" aria-label="Actions">Actions
                                    </th>
                                </tr>
                            </thead>

                            @php
                                $total_quantity = 0;
                                $total_purchase = 0;
                                $total_paid = 0;
                                $total_discount = 0;
                                $total_grand_purchase = 0;
                            @endphp
                            <tbody role="alert" aria-live="polite" aria-relevant="all">

                                @foreach ($purchases as $purchase)
                                    <tr>
                                        <td>
                                            {{-- @php
                                                $i = $purchases->perPage() * ($purchases->currentPage() - 1);
                                            @endphp
                                            {{ $i }}
                                            {{ $loop->iteration + $i }} --}}

                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="text-center" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $purchase->purchase_date }}
                                        </td>
                                        <td class="text-center" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @php
                                                $extrastr = $purchase->id;
                                                if (strlen($purchase->id) < 6) {
                                                    $extrastr = substr('000000', 0, floor(6 - strlen($purchase->id)));
                                                }
                                            @endphp
                                            PRS-{{ date('Ymd', strtotime($purchase->purchase_date)) . '-' . $extrastr . $purchase->id }}
                                        </td>
                                        <td class="text-center" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">{{ $purchase->reference_no }}
                                        </td>
                                        <td class="text-center" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ ucfirst($purchase->warehouse->name) }} </td>
                                        <td class="" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <strong>Company: </strong> {{ $purchase->supplier->company }} <br>
                                            <strong>Phone: </strong> {{ $purchase->supplier->phone }} <br>
                                            <strong>Address: </strong> {{ $purchase->supplier->address }}
                                        </td>
                                        <td class="" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <div class="text-center">
                                                @if ($purchase->status == 0)
                                                    <span class="row_status label label-danger">{{ 'Returned' }}</span>
                                                @elseif($purchase->status == 1)
                                                    <span class="row_status label label-info">{{ 'Pending' }}</span>
                                                @elseif($purchase->status == 2)
                                                    <span class="row_status label label-warning">
                                                        {{ 'Partial Returned' }}</span>
                                                @elseif($purchase->status == 3)
                                                    <span
                                                        class="row_status label label-success">{{ 'Received' }}</span>
                                                @else
                                                @endif
                                            </div>
                                        </td>
                                        <td class="" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <div class="text-right">
                                                <strong>{{ $purchase->total_qty }}</strong>
                                            </div>
                                            @php
                                                $total_quantity += $purchase->total_qty;
                                                $total_purchase += $purchase->total_amount;
                                                $total_paid += $purchase->paid;
                                                $total_discount += $purchase->discount_amount;
                                                $total_grand_purchase +=
                                                    $purchase->total_amount - $purchase->discount_amount;
                                            @endphp
                                        </td>
                                        <td class="" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <div class="text-right">
                                                <strong>{{ $purchase->total_amount }}</strong>
                                            </div>
                                        </td>
                                        <td class="" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <div class="text-right">
                                                <strong>{{ $purchase->discount_amount }}</strong>
                                            </div>
                                        </td>
                                        <td class="" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <div class="text-right">
                                                <strong>{{ $purchase->total_amount - $purchase->discount_amount }}</strong>
                                            </div>
                                        </td>
                                        <td class="" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <div class="text-right"> <strong>{{ $purchase->paid }}</strong>
                                            </div>
                                        </td>
                                        <td class="" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <div class="text-right">
                                                <strong>{{ $purchase->total_amount - $purchase->discount_amount - $purchase->paid }}</strong>
                                            </div>
                                        </td>
                                        <td class="" onClick="purchaseDetails({{ $purchase->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <div class="text-center">

                                                @if ($purchase->payment_status == 1)
                                                    <span
                                                        class="payment_status label label-success">{{ 'Paid' }}</span>
                                                @elseif($purchase->payment_status == 2)
                                                    <span
                                                        class="payment_status label label-warning">{{ 'Partial' }}</span>
                                                @else
                                                    <span
                                                        class="payment_status label label-danger">{{ 'Due' }}</span>
                                                @endif

                                            </div>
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
                                                            <a href="{{ route('admin.purchase.show', $purchase->id) }}">
                                                                <i class="fa fa-file-text-o">
                                                                </i> Purchase Details
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href=""
                                                                onClick="paymentDetails({{ $purchase->id }})"
                                                                data-toggle="modal" data-target="#payment">
                                                                <i class="fa fa-money">
                                                                </i> View Payments
                                                            </a>
                                                        </li>
                                                        @if ($purchase->payment_status == 1 || $purchase->status == 0)
                                                        @else
                                                            <li>
                                                                <a href="" data-toggle="modal"
                                                                    data-target="#addPaymentForm"
                                                                    onClick="addPayment({{ $purchase->id }})">
                                                                    <i class="fa fa-money">
                                                                    </i> Add Payment
                                                                </a>

                                                            </li>
                                                        @endif
                                                        @if ($purchase->payment_status == 1 || $purchase->status == 0 || $purchase->status == 2)
                                                        @else
                                                        @can('purchase-edit') 
                                                        <li>
                                                            <a
                                                            href="{{ route('admin.purchase.edit', $purchase->id) }}">
                                                            <i class="fa fa-edit">
                                                            </i> Edit Purchase
                                                        </a>
                                                    </li>
                                                    @endcan
                                                        @endif

                                                        @php
                                                            $supplier = $purchase->supplier;
                                                        @endphp
                                                        <li>
                                                            <a href="#"
                                                                onclick="editSupplierPayment({{ $purchase->id }})"
                                                                data-toggle="modal"
                                                                data-target="#modalEditSupplierPayment" class="tip"
                                                                data-original-title="Supplier payment">
                                                                <i class="fa fa-edit"></i>Edit Supplier Payment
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
                                                            <a
                                                                href="{{ route('admin.purchase.printInvoice', $purchase->id) }}">
                                                                <i class="fa fa-print">
                                                                </i> Print Purchase Invoice
                                                            </a>
                                                        </li>

                                                        @if ($purchase->payment_status == 1 || $purchase->status == 0)
                                                        @else
                                                            <li>
                                                                <a
                                                                    href="{{ route('admin.purchase-return.add.byId', $purchase->id) }}">
                                                                    <i class="fa fa-angle-double-left"> </i> Return
                                                                    Purchase
                                                                </a>
                                                            </li>
                                                        @endif

                                                        @if (
                                                            $purchase->payment_status == 1 ||
                                                                $purchase->payment_status == 2 ||
                                                                $purchase->status == 0 ||
                                                                $purchase->status == 2)
                                                        @else
                                                        @can('purchase-delete')
                                                            <li>
                                                                <a class="" href="#" class="po"
                                                                    title="<b>Delete Purchase</b>" rel="popover"
                                                                    onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $purchase->id }}').submit(); }">
                                                                    <i class="fa fa-trash-o"></i> Delete Purchase
                                                                </a>
                                                                <form method="POST" id="delete-form-{{ $purchase->id }}"
                                                                    action="{{ route('admin.purchase.destroy', [$purchase->id]) }}">
                                                                    {{ csrf_field() }}
                                                                    <input type="hidden" name="_method" value="DELETE">
                                                                </form>
                                                            </li>
                                                            @endcan
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="7" class="text-right">Total=</td>
                                    <td class="text-right">{{ $total_quantity }}</td>
                                    <td class="text-right">{{ $total_purchase }}</td>
                                    <td class="text-right">{{ $total_discount }}</td>
                                    <td class="text-right">{{ $total_grand_purchase }}</td>
                                    <td class="text-right">{{ $total_paid }}</td>
                                    <td class="text-right">{{ $total_purchase - $total_discount - $total_paid }}</td>
                                    <td class="text-right"><br></td>
                                    <td class="text-right"><br></td>
                                </tr>
                            </tfoot>
                        </table>


                        @hasanyrole('SuperAdmin')
                            <div>
                                <table class="table table-bordered table-hover table-striped reports-table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th class="text-center">Quantity</th>
                                            <th class="text-center">Sub Total (TK)</th>
                                            <th class="text-center">Discount Total (TK)</th>
                                            <th class="text-center">Grand Total (TK)</th>
                                            <th class="text-center">Paid (TK)</th>
                                            <th class="text-center">Due (TK)</th>
                                        </tr>
                                    </thead>
                                    @php
                                        $report_quantity = 0;
                                        $report_total_amount = 0;
                                        $report_total_paid = 0;
                                        $report_total_discount_amount = 0;
                                        $report_total_net_amount = 0;
                                        $report_total_due = 0;
                                    @endphp
                                    @foreach ($total_data as $report_data)
                                        @php
                                            $report_quantity += $report_data->total_qty;
                                            $report_total_amount += $report_data->total_amount;
                                            $report_total_paid += $report_data->paid;
                                            $report_total_discount_amount += $report_data->discount_amount;
                                            $report_total_net_amount =
                                                $report_total_amount - $report_total_discount_amount;
                                            $report_total_due =
                                                $report_total_amount -
                                                $report_total_discount_amount -
                                                $report_total_paid;

                                        @endphp
                                    @endforeach
                                    <tbody>
                                        <tr>
                                            <th>TOTAL</th>
                                            <th class="text-center">{{ $report_quantity }}</th>
                                            <th class="text-center">{{ number_format($report_total_amount, 2) }}</th>
                                            <th class="text-center">{{ number_format($report_total_discount_amount, 2) }}</th>
                                            <th class="text-center">{{ number_format($report_total_net_amount, 2) }}</th>
                                            <th class="text-center">{{ number_format($report_total_paid, 2) }}</th>
                                            <th class="text-center"> {{ number_format($report_total_due, 2) }}</th>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @endhasanyrole

                        <div class="row">
                            <div class="col-sm-6 col-md-6"></div>
                            <div class="text-right col-sm-6 col-md-6"> {{ $purchases->links() }}</div>
                        </div>

                    </div>
                </div>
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
                <form action="{{ route('admin.purchase.payment') }}" method="post" enctype="multipart/form-data">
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
                                                    <input type="hidden" id="supplierId" name="supplier_id"
                                                        value="">
                                                    <input type="hidden" id="pId" name="purchase_id"
                                                        value="">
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

    {{-- Start Purcchase Details --}}
    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <span id="details_content"></span>

            </div>
        </div>
    </div>
    {{-- End Purcchase Details --}}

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


    <!-- Start Edit Supplier payment Modal -->
    <div class="modal fade" id="modalEditSupplierPayment" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">

            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Edit Supplier Payments</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div id="editPayments">

                </div>

            </div>
        </div>
    </div>


@endsection
@push('scripts')
    <script>
        //Edit Supplier Payment
        function editSupplierPayment(purchase_id) {
            $.ajax({
                url: `/admin/purchase/${purchase_id}/edit-payments`,
                type: "GET",
                data: {
                    ajax: true
                },
                success: function(response) {
                    $('#editPayments').html(response.html);
                    $('#modalEditSupplierPayment').modal('show');
                },
                error: function(xhr) {
                    toastr.error(xhr.responseJSON?.error || 'Error loading payments');
                }
            });
        }

        function getProductsByFilter() {
            $('#filter-form').submit();
        }

        function purchaseDetails(purchasetId) {
            // console.log(saletId);
            $.ajax({
                    url: '{{ URL::route('admin.purchase.modal', 'purchasetId') }}',
                    type: 'GET',
                    data: {
                        id: purchasetId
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

        function paymentDetails(paymentId) {
            console.log(paymentId);
            $.ajax({
                    url: '{{ URL::route('admin.payment.histroy', 'paymentId') }}',
                    type: 'GET',
                    data: {
                        id: paymentId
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

        function amount_null() {
            document.getElementById("amount").value = "";
        }


        function addPayment(paymentId) {
            // console.log(paymentId);
            var paid_by = document.getElementById('paid_by').value;
            $.ajax({
                    url: '{{ URL::route('admin.purchase.get', 'paymentId') }}',
                    type: 'GET',
                    data: {
                        id: paymentId
                    },

                })

                .done(function(data) {
                    $("#amount").val(data.due);
                    $("#old_due_amount").val(data.due);
                    $("#paid_amount").val(data.paid);
                    $("#total_amount").val(data.total_amount);
                    $("#supplierId").val(data.supplier_id);
                    $("#pId").val(data.id);
                    // console.log(data.id);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function payingBy() {
            var paid_by = document.getElementById('paid_by').value;
            // alert(paid_by);
            var ht = '';
            if (paid_by == 'CC') {
                ht = `<div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input name="pcc_no" type="number" id="pcc_no_1" class="form-control" placeholder="Credit Card No" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">

                                    <input name="pcc_holder" type="text" id="pcc_holder_1" class="form-control" placeholder="Holder Name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">

                                    <input name="phone" type="number" id="phone" class="form-control" placeholder="Phone Number" required>
                                </div>
                            </div>
                        </div>`;
                $("#credit_card").html(ht);
            } else if (paid_by == 'Cheque') {
                ht = `<div class="form-group"><label for="cheque_no_1">Cheque No</label>   
                <input name="cheque_no" type="number" id="cheque_no" class="form-control cheque_no" required placeholder="Enter Cheque Number">
                            </div>`;
                $("#credit_card").html(ht);
            } else if (paid_by == 'Bkash' || paid_by == 'Nagad' || paid_by == 'Rocket') {
                ht = `<div class="form-group"><label for="mobile_banking">Transaction No</label>   
                <input name="mobile_banking" type="number" id="mobile_banking" class="form-control" required placeholder="Enter Transaction Number">
                            </div>`;
                $("#credit_card").html(ht);
            } else {
                ht = '';
                $("#credit_card").html(ht);
            }
        }

        function maxValue() {
            var amount = parseInt($('#amount').val());
            var old_due_amount = parseInt($('#old_due_amount').val());
            if (old_due_amount < amount) {
                alert('Paid amount less than or equal' + ' ' + old_due_amount);
                $('#amount').val(old_due_amount);
            }


        }
        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });


        });
    </script>
@endpush
