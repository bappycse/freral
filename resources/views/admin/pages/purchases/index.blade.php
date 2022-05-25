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
                    @include('admin.alert_message')
                    <div class="table-responsive">
                        <form id="filter-form" action="{{ route('admin.purchase.index') }}" method="GET">
                            <table class="table">
                                <th style="width: 15%">
                                    <select name="per_page" id="per_page" class="form-control">
                                        <option value="">Select One</option>
                                        <option value="10" {{ $per_page == '10' ? 'selected' : '' }}>5</option>
                                        <option value="20" {{ $per_page == '20' ? 'selected' : '' }}>20</option>
                                        <option value="50" {{ $per_page == '50' ? 'selected' : '' }}>50</option>
                                        <option value="100" {{ $per_page == '100' ? 'selected' : '' }}>100
                                        </option>
                                    </select>
                                </th>
                                <th> </th>
                                <th style="width: 15%">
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
                                <th style="width: 15%">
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
                                    <input type="text" id="keyword" name="keyword" class="form-control"
                                        placeholder="Search" onkeyup="getProductsByFilter()" value="{{ @$keyword }}">
                                </th>
                            </table>
                        </form>
                        <table id="example" class="table table-bordered table-hover table-striped reports-table dataTable">
                            <thead>
                                <tr class="active">
                                    <th style="width: 30px; text-align: center;">Sl</th>
                                    <th> Date </th>
                                    <th> ID </th>
                                    <th> Reference No </th>
                                    <th> Warehouse </th>
                                    <th> Supplier </th>
                                    <th> Purchase Status </th>
                                    <th> Grand Total </th>
                                    <th> Paid </th>
                                    <th> Due </th>
                                    <th> Payment Status </th>
                                    <th style="width: 50px;">Actions </th>
                                </tr>
                            </thead>

                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @forelse ($purchases as $purchase)
                                    <tr>
                                        <td>
                                            @php
                                                $i = $purchases->perPage() * ($purchases->currentPage() - 1);
                                            @endphp
                                            {{-- {{ $i }} --}}
                                            {{ $loop->iteration + $i }}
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
                                            PRS-{{ date('Ymd', strtotime($purchase->order_date)) . '-' . $extrastr . $purchase->id }}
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
                                        <td class="">
                                            <div class="text-center">
                                                <span class="row_status label label-success">
                                                    @switch($purchase->status)
                                                        @case('0')
                                                            {{ 'Returned' }}
                                                        @break

                                                        @case('1')
                                                            {{ 'Pending' }}
                                                        @break

                                                        @case('2')
                                                            {{ 'Partial' }}
                                                        @break

                                                        @case('3')
                                                            {{ 'Recived' }}
                                                        @break

                                                        @default
                                                    @endswitch
                                                </span>
                                            </div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">
                                                <strong>{{ $purchase->total_amount }}</strong>
                                            </div>
                                        </td>
                                        <td class="">
                                            <div class="text-right"> <strong>{{ $purchase->paid }}</strong>
                                            </div>
                                        </td>
                                        <td class="">
                                            <div class="text-right">
                                                <strong>{{ $purchase->total_amount - $purchase->paid }}</strong>
                                            </div>
                                        </td>
                                        <td class="">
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
                                                            <a href="{{ route('admin.purchase.edit', $purchase->id) }}">
                                                                <i class="fa fa-edit">
                                                                </i> Edit Purchase
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="" data-toggle="modal" data-target="#myModal">
                                                                <a href="" onClick="paymentDetails({{ $purchase->id }})"
                                                                    data-toggle="modal" data-target="#payment">
                                                                    <i class="fa fa-money">
                                                                    </i> View Payments
                                                                </a>
                                                        </li>
                                                        <li>
                                                            <a href="" data-toggle="modal" data-target="#addPaymentForm">
                                                                <i class="fa fa-money">
                                                                </i> Add Payment
                                                            </a>
                                                        </li>

                                                        <li>
                                                            <a
                                                                href="{{ route('admin.purchase.generatePDF', $purchase->id) }}">
                                                                <i class="fa fa-file-pdf-o">
                                                                </i> Download as PDF
                                                            </a>
                                                        </li>
                                                        {{-- <li>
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
                                                        </li> --}}
                                                        @php
                                                            $puchase_return = \App\Models\PurchaseReturn::where('purchase_id', $purchase->id)->first();
                                                        @endphp
                                                        @if ($puchase_return)
                                                        @else
                                                            <li>

                                                                <a
                                                                    href="{{ route('admin.purchase-return.add.byId', $purchase->id) }}">
                                                                    <i class="fa fa-angle-double-left">
                                                                    </i> Return Purchase
                                                                </a>
                                                            </li>
                                                        @endif
                                                        <li>
                                                            <a class="" href="#" class="po"
                                                                title="<b>Delete Purchase</b>" rel="popover" onclick="
                                                                                                                var result = confirm('Are you sure you want to delete this record?');
                                                                                                                if(result){
                                                                                                                event.preventDefault();
                                                                                                                document.getElementById('delete-form-{{ $purchase->id }}').submit();
                                                                                                                }">
                                                                <i class="fa fa-trash-o">
                                                                </i> Delete Purchase
                                                            </a>
                                                            <form method="POST" id="delete-form-{{ $purchase->id }}"
                                                                action="{{ route('admin.purchase.destroy', [$purchase->id]) }}">
                                                                {{ csrf_field() }}
                                                                <input type="hidden" name="_method" value="DELETE">
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                        <tr>
                                            <td class="text-center">
                                                No Data Available
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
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
                    <form action="{{ route('admin.purchase.payment', $purchases[0]->id) }}" method="post"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <p>Please fill in the information below. The field labels marked with * are required input fields.
                            </p>

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group has-feedback">
                                        <label for="date">Date *</label>
                                        <input type="date" name="date" value="{{ date('Y-m-d') }}" class="form-control"
                                            id="date">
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
                                                        <label for="amount_1">Amount *</label>
                                                        <input name="amount" type="text" id="amount"
                                                            value="{{ $purchases[0]->due }}" class="form-control"
                                                            onClick="amount_null()">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group has-feedback">
                                                    <label for="paid_by_1">Paying by *</label>
                                                    <select name="paid_by" id="paid_by" class="form-control"
                                                        onchange="payingBy()">
                                                        <option value="cash">Cash</option>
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
                                            <input id="attachment" type="file" data-browse-label="Browse ..." name="userfile"
                                                data-show-upload="false" data-show-preview="false" class="form-control file">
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
        <div class="modal fade" id="payment" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
    @endsection
    @push('scripts')
        <script>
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

            function paymentDetails(paymenttId) {
                console.log(paymenttId);
                $.ajax({
                        url: '{{ URL::route('admin.purchase.paymnent', 'paymenttId') }}',
                        type: 'GET',
                        data: {
                            id: paymenttId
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
                                        <div class="col-md-3">
                                            <div class="form-group">
                                            <select name="pcc_type" id="pcc_type_1" class="form-control pcc_type" placeholder="Card Type">
                                                    <option value="Visa">Visa</option>
                                                    <option value="MasterCard">MasterCard</option>
                                                    <option value="Amex">Amex</option>
                                                    <option value="Discover">Discover</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <input name="pcc_month" type="number" id="pcc_month_1" class="form-control" placeholder="Month" required>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
        
                                                <input name="pcc_year" type="number" id="pcc_year_1" class="form-control" placeholder="Year" required>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
        
                                                <input name="pcc_ccv" type="text" id="pcc_cvv2_1" class="form-control" placeholder="CVV2" required>
                                            </div>
                                        </div>
                                    </div>`;
                    $("#credit_card").html(ht);
                } else if (paid_by == 'Cheque') {
                    ht = `<div class="form-group"><label for="cheque_no_1">Cheque No</label>   
                <input name="cheque_no" type="number" id="cheque_no" class="form-control cheque_no" required placeholder="Enter Cheque Number">
                            </div>`;
                    $("#credit_card").html(ht);
                } else {
                    ht = '';
                    $("#credit_card").html(ht);
                }
            }
        </script>
    @endpush
