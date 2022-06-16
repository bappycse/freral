@extends('admin.layouts.master')
@section('title')
    Sales List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">List Sales</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    @include('admin.alert_message')
    <div class="box">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-heart">
                </i>Sales (All Warehouses)
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title=""
                                data-original-title="Actions">
                            </i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="{{ route('admin.sales.add') }}">
                                    <i class="fa fa-plus-circle"></i> Add Sale </a>
                            </li>
                            <li>
                                <a href="#" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Export to Excel file </a>
                            </li>
                            <li>
                                <a href="#" id="combine" data-action="combine">
                                    <i class="fa fa-file-pdf-o"></i> Combine to pdf </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#" class="bpo" title="<b>Delete Sales</b>"
                                    data-content="<p>Are you sure?</p><button type='button' class='btn btn-danger' id='delete' data-action='delete'>Yes I'm sure</a> <button class='btn bpo-close'>No</button>"
                                    data-html="true" data-placement="left">
                                    <i class="fa fa-trash-o"></i> Delete Sales </a>
                            </li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i
                                class="icon fa fa-building-o tip" data-placement="left" title=""
                                data-original-title="Warehouses"></i></a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li><a href=""><i class="fa fa-building-o"></i> All Warehouses</a></li>
                            <li class="divider"></li>
                            <li><a href="/6"><i class="fa fa-building"></i>Azan Wholesale</a></li>
                            <li><a href="/7"><i class="fa fa-building"></i>Eurasia Supplies</a></li>
                            <li><a href="/8"><i class="fa fa-building"></i>Shop Eurasia Supplies</a></li>
                            <li><a href="/9"><i class="fa fa-building"></i>Eurasia SKS Shop</a></li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-list-alt tip"
                                data-placement="left" title="" data-original-title="Sales"></i></a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li><a href="?shop=yes"><i class="fa fa-shopping-cart"></i> Shop Sales</a></li>
                            <li><a href="?shop=no"><i class="fa fa-heart"></i> Staff Sales</a></li>
                            <li class="active"><a href=""><i class="fa fa-list-alt"></i> All Sales</a></li>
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
                        {{-- <form id="filter-form" action="{{ route('admin.sales.index') }}" method="GET">
                            <table class="table">
                                <th style="width: 15%">
                                    <select name="per_page" id="per_page" class="form-control">
                                        <option value="">Select One</option>
                                        <option value="10" {{ $per_page == '10' ? 'selected' : '' }}>10</option>
                                        <option value="20" {{ $per_page == '20' ? 'selected' : '' }}>20</option>
                                        <option value="50" {{ $per_page == '50' ? 'selected' : '' }}>50</option>
                                        <option value="100" {{ $per_page == '100' ? 'selected' : '' }}>100
                                        </option>
                                    </select>
                                </th>

                                <th> </th>
                                <th style="width: 25%">
                                    <input type="text" id="keyword" name="keyword" class="form-control"
                                        placeholder="Search" onkeyup="getProductsByFilter()" value="{{ @$keyword }}">
                                </th>
                            </table>
                        </form> --}}
                        <table id="example" class="table table-bordered table-hover table-striped dataTable">
                            <thead>
                                <tr role="row">
                                    <th>SL</th>
                                    <th style="">Order Date</th>
                                    <th style="width: 180px;">Order ID</th>
                                    <th style="">Reference No</th>
                                    <th style="">Biller</th>
                                    <th style="">Customer</th>
                                    <th style="">Warehouse</th>
                                    <th style="width: 150px;">Sale Status</th>
                                    <th style="">Quantity</th>
                                    <th style="">Grand Total</th>
                                    <th style="">Paid</th>
                                    <th style="">Due</th>
                                    <th style="">Payment Status</th>
                                    <th style="width: 70px; text-align: center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                @foreach ($orders as $item)
                                    <tr>
                                        <td onClick="saleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            @php
                                                $i = $orders->perPage() * ($orders->currentPage() - 1);
                                            @endphp
                                            {{-- {{ $i }} --}}
                                            {{ $loop->iteration + $i }}
                                        </td>
                                        <td onClick="saleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            @php
                                                $date = \Carbon\Carbon::parse($item->order_date);
                                            @endphp
                                            {{ $date->format('Y-m-d') }}
                                        </td>
                                        <td onClick="saleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            @php
                                                $extrastr = $item->id;
                                                if (strlen($item->id) < 6) {
                                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                            } @endphp
                                            ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                                        </td>
                                        <td onClick="saleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">{{ $item->reference_no }}</td>
                                        <td onClick="saleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">{{ Auth::user()->name }}</td>
                                        <td onClick="saleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            <strong>Name:&nbsp;</strong>{{ $item->customer ? $item->customer->name : '' }}&nbsp;&nbsp;
                                            <strong>Phone:&nbsp;</strong>{{ $item->customer ? $item->customer->phone : '' }}
                                            <br>
                                            <strong>Addr:&nbsp;</strong>{{ $item->customer ? $item->customer->address : '' }}

                                        </td>
                                        <td class="text-center" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ ucfirst($item->warehouse ? $item->warehouse->name : '') }}</td>
                                        <td class="text-center">
                                            <div class="text-center">
                                                <form action="{{ route('admin.change.order_status') }}"
                                                    id="changeOrderStatus" method="GET">
                                                    @csrf
                                                    <select name="order_status" id="order_status_{{ $item->id }}"
                                                        onchange="changeOrderStatus({{ $item->id }})"
                                                        class="form-control">
                                                        @if ($item->order_status == 6)
                                                            <option class="text-warning" value="6">Partial-Delivered
                                                            </option>
                                                        @elseif($item->order_status == 5)
                                                            <option class="text-success" value="5">Delivered
                                                            </option>
                                                        @elseif($item->order_status == 4)
                                                            <option class="text-info" value="4" selected>Shipped
                                                            </option>
                                                            <option class="text-success" value="5">Delivered
                                                            </option>
                                                            <option class="text-warning" value="6">Partial-Delivered
                                                            </option>
                                                        @elseif($item->order_status == 3)
                                                            <option class="text-success" value="2">Confirm
                                                            </option>
                                                            <option class="text-warning" value="3" selected>Hold
                                                            </option>
                                                            <option class="text-info" value="4">Shipped
                                                            </option>
                                                            <option class="text-success" value="5">Delivered
                                                            </option>
                                                            <option class="text-warning" value="6">Partial-Delivered
                                                            </option>
                                                        @elseif($item->order_status == 2)
                                                            <option class="text-success" value="2" selected>Confirm
                                                            </option>
                                                            <option class="text-info" value="4">Shipped
                                                            </option>
                                                            <option class="text-success" value="5">Delivered
                                                            </option>
                                                            <option class="text-warning" value="6">Partial-Delivered
                                                            </option>
                                                        @elseif($item->order_status == 1)
                                                            <option class="text-info" value="1" selected>Pending
                                                            </option>
                                                            <option class="text-success" value="2">Confirm
                                                            </option>
                                                            <option class="text-warning" value="3">Hold
                                                            </option>
                                                            <option class="text-info" value="4">Shipped
                                                            </option>
                                                            <option class="text-success" value="5">Delivered
                                                            </option>
                                                            <option class="text-warning" value="6">Partial-Delivered
                                                            </option>
                                                        @else
                                                            <option class="text-danger" value="0">Canceled</option>
                                                        @endif

                                                    </select>
                                                </form>
                                                {{-- @if ($item->order_status == 0)
                                                    <span class="row_status label label-danger">{{ 'Cancel' }}</span>
                                                @elseif ($item->order_status == 1)
                                                    <span class="row_status label label-info">{{ 'Pending' }}</span>
                                                @elseif ($item->order_status == 2)
                                                    <span class="row_status label label-info">{{ 'Confirm' }}</span>
                                                @elseif ($item->order_status == 3)
                                                    <span class="row_status label label-info">{{ 'Hold' }}</span>
                                                @elseif ($item->order_status == 4)
                                                    <span class="row_status label label-info">{{ 'Shipped' }}</span>
                                                @elseif ($item->order_status == 5)
                                                    <span class="row_status label label-success">{{ 'Delivered' }}</span>
                                                @elseif ($item->order_status == 6)
                                                    <span
                                                        class="row_status label label-warning">{{ 'Partial-Delivered' }}</span>
                                                @endif --}}

                                            </div>
                                        </td>

                                        <td class="text-center" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">{{ $item->total_qty }}
                                        </td>
                                        <td class="text-right" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            <div class="text-right">{{ $item->grand_total }}</div>
                                        </td>
                                        <td class="text-right" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">{{ $item->paid }}
                                        </td>
                                        <td class="text-right" onClick="saleDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">{{ $item->due }}</td>
                                        <td onClick="saleDetails({{ $item->id }})" data-toggle="modal"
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
                                        </td>

                                        <td>
                                            <div class="text-center">
                                                <div class="btn-group text-left">
                                                    <button type="button"
                                                        class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                        data-toggle="dropdown">Actions <span
                                                            class="caret"></span></button>
                                                    <ul class="dropdown-menu pull-right" role="menu">
                                                        <li>
                                                            <a href="{{ route('admin.sales.view', $item->id) }}"><i
                                                                    class="fa fa-file-text-o"></i> Sale Details</a>
                                                        </li>
                                                        @if ($item->order_status == 4 || $item->order_status == 5 || $item->order_status == 6)
                                                        @else
                                                            <li><a href="{{ route('admin.sales.edit', $item->id) }}"
                                                                    class="sledit"> <i class="fa fa-edit"></i>Edit
                                                                    Sale</a>
                                                            </li>
                                                        @endif
                                                        <li>
                                                            <a href=""><i class="fa fa-plus-circle"></i> Duplicate
                                                                Sale</a>
                                                        </li>
                                                        <li><a href=""
                                                                onClick="paymentDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#payment"><i
                                                                    class="fa fa-money"></i> View Payments</a></li>
                                                        <li><a href="" data-toggle="modal"
                                                                data-target="#addPaymentForm"
                                                                onClick="addPayment({{ $item->id }})"><i
                                                                    class="fa fa-money"></i> Add Payment</a></li>
                                                        <li><a href="" data-toggle="modal"
                                                                data-target="#myModal"><i class="fa fa-archive"></i>
                                                                Packing List</a></li>
                                                        <li><a href="" data-toggle="modal"
                                                                data-target="#myModal"><i class="fa fa-truck"></i> Add
                                                                Delivery</a></li>

                                                        <li><a href="{{ route('admin.sales.generatePDF', $item->id) }}"><i
                                                                    class="fa fa-file-pdf-o"></i> Download as PDF</a>
                                                        </li>
                                                        <li><a href="" data-toggle="modal"
                                                                data-target="#myModal"><i class="fa fa-envelope"></i>
                                                                Email Sale </a>
                                                        </li>
                                                        @if ($item->order_status == 4 || $item->order_status == 5 || $item->order_status == 0)
                                                        @else
                                                            <li><a href="{{ route('admin.sales.return', $item->id) }}">
                                                                    <i class="fa fa-angle-double-left"></i> Return Sale</a>
                                                            </li>
                                                        @endif
                                                        @if ($item->payment_status == 1 || $item->payment_status == 2 || $item->order_status == 4 || $item->order_status == 5 || $item->order_status == 6)
                                                        @else
                                                            <li>
                                                                <a class="" href="#"
                                                                    onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $item->id }}').submit();}">
                                                                    <i class="fa fa-trash-o"></i> Delete Product
                                                                </a>
                                                                <form method="POST" id="delete-form-{{ $item->id }}"
                                                                    action="{{ route('admin.sales.destroy', [$item->id]) }}">
                                                                    {{ csrf_field() }}
                                                                    <input type="hidden" name="_method" value="DELETE">
                                                                </form>
                                                            </li>
                                                        @endif

                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                        {{-- {{ $orders->links() }} --}}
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

    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <span id="details_content"></span>

            </div>
        </div>
    </div>
@endsection


@push('scripts')
    <script>
        function getProductsByFilter() {
            setTimeout(() => {
                $('#filter-form').submit();
            }, 2000);
        }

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
                    $("#old_due_amount").val(data.due);
                    $("#paid_amount").val(data.paid);
                    $("#total_amount").val(data.total_amount);
                    $("#customerId").val(data.customer_id);
                    $("#sId").val(data.id);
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

        function amount_null() {
            document.getElementById("amount").value = "";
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

        function changeOrderStatus(orderId) {
            var order_status = $(`#order_status_${orderId} option:selected`).val();
            // alert(orderId);
            var result = confirm("Are You Sure?");
            if (result) {
                $.ajax({
                        url: '{{ URL::route('admin.change.order_status') }}',
                        type: 'GET',
                        data: {
                            order_id: orderId,
                            order_status: order_status
                        },

                    })
                    .done(function(data) {
                        // window.location.reload();
                        // console.log(data);

                    })
                    .fail(function(jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })
            }

        }
        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });


        });
    </script>
    <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
@endpush
