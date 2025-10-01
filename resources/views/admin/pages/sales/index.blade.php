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
                            @can('sales-create')
                                <li>
                                    <a href="{{ route('admin.sales.add') }}">
                                        <i class="fa fa-plus-circle"></i> Add Sale </a>
                                </li>
                            @endcan
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-excel-o"></i> Export to Excel file </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-pdf-o"></i>Download to Pdf file </a>
                            </li>
                            <li class="divider"></li>
                        </ul>
                    </li>

                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i
                                class="icon fa fa-building-o tip" data-placement="left" title=""
                                data-original-title="Warehouses"></i></a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li><a href="{{ route('admin.sales.index') }}"><i class="fa fa-building-o"></i> All
                                    Warehouses</a></li>
                            <li class="divider"></li>
                            @foreach ($warehouses as $item)
                                <li><a href="{{ route('admin.sale.by_warehouse', $item->id) }}">
                                        <i class="fa fa-building"></i>{{ ucfirst($item->name) }}</a>
                                </li>
                            @endforeach

                        </ul>
                    </li>
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#" onclick="return false;">
                            <i class="icon fa fa-building-o tip" data-placement="left" title=""
                                data-original-title="Reseller List"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus"
                            style="height:250px;overflow-y: auto;padding: 0px 10px;" role="menu"
                            aria-labelledby="dLabel">
                            <li>
                                <input type="text" id="resellerSearch" class="form-control"
                                    placeholder="Search Reseller..." style="margin: 10px; width: 90%;"
                                    onkeyup="filterResellers(event)" />
                            </li>
                            <li class="divider"></li>
                            <li><a href="{{ route('admin.sales.index') }}"><i class="fa fa-building-o"></i> All Reseller</a>
                            </li>
                            <li class="divider"></li>
                            <div id="resellerList">
                                @foreach ($resellerstore as $item)
                                    <li class="reseller-item">
                                        <a href="{{ route('admin.sale.by_reseller', $item->reseller_id) }}">
                                            <i class="fa fa-building"></i>{{ ucfirst($item->store_name) }}
                                        </a>
                                    </li>
                                @endforeach
                            </div>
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
                        <form id="filter-form" action="{{ route('admin.sales.index') }}" method="GET">

                            <table class="table">
                                <tr>
                                    <th style="width: 255px">
                                        <select class="form-control" name="per_page" onChange="getProductsByFilter()"
                                            id="per_page">
                                            <option value="">Per Page</option>
                                            <option value="10" {{ $per_page == '10' ? 'selected' : '' }}>10</option>
                                            <option value="25" {{ $per_page == '25' ? 'selected' : '' }}>25</option>
                                            <option value="50" {{ $per_page == '50' ? 'selected' : '' }}>50</option>
                                            <option value="100" {{ $per_page == '100' ? 'selected' : '' }}>100</option>
                                        </select>
                                    </th>
                                    <th></th>
                                    <th style="width: 300px">
                                        <input type="text" name="keyword" value="" onclick="set_null();"
                                            id="keyword" class="form-control ui-autocomplete-input"
                                            placeholder="Search" autocomplete="on" style="display: block !important;">
                                    </th>
                                </tr>
                            </table>

                        </form>
                        <table id="example" class="table table-bordered table-hover table-striped dataTable">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th style="">Order Date</th>
                                    <th style="width: 180px;">Order ID</th>
                                    <th style="">Reference No</th>
                                    <th style="">Biller</th>
                                    <th style="">Customer</th>
                                    <th style="">Warehouse</th>
                                    <th style="">Sale Status</th>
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
                                            {{ $loop->iteration }}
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
                                            @if ($item->reseller_order_id)
                                                Reseller Order Id:{{ $item->reseller_order_id }}
                                            @endif
                                        </td>
                                        <td onClick="saleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">{{ $item->reference_no }}</td>
                                        <td onClick="saleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">{{ $item->user ? $item->user->name : '' }}</td>
                                        <td onClick="saleDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            {{ ucfirst($item->name) }} <br>
                                            {{ $item->phone }} <br>
                                            @if ($item->email)
                                                {{ $item->email }},<br>
                                            @endif
                                            <p>
                                                @if ($item->address)
                                                    {{ $item->address }},
                                                @endif
                                                @if ($item->area)
                                                    {{ $item->area->name }},
                                                @endif
                                                @if ($item->district)
                                                    {{ $item->district->district_name }}
                                                @endif
                                            </p>

                                        </td>

                                        @if ($item->web_id == 1)
                                            <td class="text-center" onClick="saleDetails({{ $item->id }})"
                                                data-toggle="modal" data-target="#modalDetails">
                                                SaversHall
                                            </td>
                                        @elseif($item->web_id == 2)
                                            <td class="text-center" onClick="saleDetails({{ $item->id }})"
                                                data-toggle="modal" data-target="#modalDetails">
                                                EurasiaSupplies
                                            </td>
                                        @else
                                            @if ($item->reseller_id != null)
                                                @php
                                                    $resellerstore = App\Models\ResellerStore::where(
                                                        'reseller_id',
                                                        $item->reseller_id,
                                                    )->first();

                                                @endphp
                                                <td class="text-center" onClick="saleDetails({{ $item->id }})"
                                                    data-toggle="modal" data-target="#modalDetails">
                                                    {{ $resellerstore->store_name }}
                                                </td>
                                            @else
                                                <td class="text-center" onClick="saleDetails({{ $item->id }})"
                                                    data-toggle="modal" data-target="#modalDetails">
                                                    {{ ucfirst($item->warehouse ? $item->warehouse->name : '') }}
                                                </td>
                                            @endif
                                        @endif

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
                                                            <option class="text-danger" value="0">Canceled</option>
                                                        @else
                                                            <option class="text-danger" value="0">Canceled</option>
                                                        @endif

                                                    </select>
                                                </form>
                                                @if ($item->order_status == 0)
                                                    <span class="label label-danger">{{ 'Canceled' }}</span>
                                                @elseif ($item->order_status == 1)
                                                    <span class="label label-info">
                                                        @if ($item->print_status == 1)
                                                            <b style="color:red">{{ 'Pending' }}</b>
                                                        @else
                                                            {{ 'Pending' }}
                                                        @endif
                                                    </span>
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

                                                @if ($item->payment_status == 2 && $item->due != 0)
                                                    <span
                                                        class="payment_status label label-warning">{{ 'Partial' }}</span>
                                                @elseif($item->payment_status == 0)
                                                    <span
                                                        class="payment_status label label-danger">{{ 'Due' }}</span>
                                                @elseif($item->payment_status == 1 || $item->due == 0)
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
                                                        @if ($item->order_status == 0 || $item->order_status == 4 || $item->order_status == 5 || $item->order_status == 6)
                                                        @else
                                                            @can('sales-edit')
                                                                <li><a href="{{ route('admin.sales.edit', $item->id) }}"
                                                                        class="sledit"> <i class="fa fa-edit"></i>Edit
                                                                        Sale</a>
                                                                </li>
                                                            @endcan
                                                            <li><a href="#"
                                                                    onClick="addressEdit({{ $item->id }})"
                                                                    data-toggle="modal" data-target="#modaladdressform"
                                                                    class="sledit"> <i class="fa fa-edit"></i>Edit
                                                                    Order Address</a>
                                                            </li>
                                                        @endif
                                                        {{-- <li>
                                                            <a href=""><i class="fa fa-plus-circle"></i> Duplicate
                                                                Sale</a>
                                                        </li> --}}
                                                        <li><a href=""
                                                                onClick="paymentDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#payment"><i
                                                                    class="fa fa-money"></i> View Payments</a></li>
                                                        @if ($item->payment_status == 1 || $item->order_status == 0)
                                                        @else
                                                            <li><a href="" data-toggle="modal"
                                                                    data-target="#addPaymentForm"
                                                                    onClick="addPayment({{ $item->id }})"><i
                                                                        class="fa fa-money"></i> Add Payment</a>
                                                            </li>
                                                        @endif
                                                        {{-- <li><a href="" data-toggle="modal"
                                                                data-target="#myModal"><i class="fa fa-archive"></i>
                                                                Packing List</a></li>
                                                        <li><a href="" data-toggle="modal"
                                                                data-target="#myModal"><i class="fa fa-truck"></i> Add
                                                                Delivery</a></li> --}}
                                                        <li>
                                                            <a href="{{ route('admin.sales.sendParcel', $item->id) }}">
                                                                <i class="fa fa-file-text-o"></i> Send to RedX
                                                            </a>

                                                        </li>

                                                        <li><a href="{{ route('admin.sales.generatePDF', $item->id) }}"><i
                                                                    class="fa fa-file-pdf-o"></i> Download as PDF</a>
                                                        </li>

                                                        @if ($item->reseller_id != '')
                                                            <li><a href="{{ route('admin.sales.printResellerInvoice', $item->id) }}"
                                                                    target="_blank"><i class="fa fa-print"></i> Reseller
                                                                    Invoice</a>
                                                            </li>
                                                            <li><a href="{{ route('admin.sales.printCustomerInvoice', $item->id) }}"
                                                                    target="_blank"><i class="fa fa-print"></i> Customer
                                                                    Invoice</a>
                                                            </li>
                                                            @if ($item->reseller_id == 1)
                                                                <li><a href="{{ route('admin.sales.printInvoice', $item->id) }}"
                                                                        target="_blank"><i class="fa fa-print"></i> Print
                                                                        invoice</a>
                                                                </li>
                                                            @endif
                                                        @else
                                                            <li><a href="{{ route('admin.sales.printInvoice', $item->id) }}"
                                                                    target="_blank"><i class="fa fa-print"></i> Print
                                                                    invoice</a>
                                                            </li>
                                                            <li><a href="{{ route('admin.sales.printStoreInvoice', $item->id) }}"
                                                                    target="_blank"><i class="fa fa-print"></i> Print
                                                                    Store
                                                                    invoice</a>
                                                            </li>
                                                        @endif

                                                        <li><a href="" data-toggle="modal"
                                                                data-target="#myModal"><i class="fa fa-envelope"></i>
                                                                Email Sale </a>
                                                        </li>
                                                        @if ($item->order_status == 4 || $item->order_status == 5 || $item->order_status == 0 || $item->total_qty <= 0)
                                                        @else
                                                            <li><a href="{{ route('admin.sales.return', $item->id) }}">
                                                                    <i class="fa fa-angle-double-left"></i> Return Sale</a>
                                                            </li>
                                                        @endif
                                                        @if (
                                                            $item->order_status == 0 ||
                                                                $item->payment_status == 1 ||
                                                                $item->payment_status == 2 ||
                                                                $item->order_status == 4 ||
                                                                $item->order_status == 5 ||
                                                                $item->order_status == 6)
                                                        @else
                                                            @can('sales-delete')
                                                                <li>
                                                                    <a class="" href="#"
                                                                        onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $item->id }}').submit();}">
                                                                        <i class="fa fa-trash-o"></i> @php  $item->order_status  @endphp Delete
                                                                        Sales
                                                                    </a>
                                                                    <form method="POST" id="delete-form-{{ $item->id }}"
                                                                        action="{{ route('admin.sales.destroy', [$item->id]) }}">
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
                        </table>
                        <div class="row">
                            <div class="col-sm-6 col-md-6"></div>
                            <div class="text-right col-sm-6 col-md-6"> {{ $orders->links() }}</div>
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

    <div class="modal fade" id="modaladdressform" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <span id="addressdetails_content"></span>

            </div>
        </div>
    </div>
@endsection


@push('scripts')
    <script>
        // Prevent dropdown from closing when interacting with the search box
        document.getElementById('resellerSearch').addEventListener('click', function(event) {
            event.stopPropagation();
        });

        // Filter function for searching resellers
        function filterResellers(event) {
            const searchInput = event.target.value.toLowerCase();
            const resellerItems = document.querySelectorAll('.reseller-item');

            resellerItems.forEach(item => {
                const text = item.textContent.toLowerCase();
                if (text.includes(searchInput)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }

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

        function addressEdit(saletId) {
            // console.log(saletId);
            $.ajax({
                    url: '{{ URL::route('admin.sales.orderaddressmodal', 'saletId') }}',
                    type: 'GET',
                    data: {
                        id: saletId
                    },

                })

                .done(function(data) {

                    $("#addressdetails_content").html(data.html);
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
                    $("#total_amount").val(data.grand_total);
                    $("#customerId").val(data.customer_id);
                    $("#sId").val(data.id);
                    // console.log(data.id);
                    maxValue(data.due);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function getorderArea() {
            var district_id = $('#orderdistrict_id').val();
            // console.log(district_id);
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response.area);
                    var ht = `<select class="form-control" name="area_id" required>`;
                    $.each(response.area, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        //console.log(value);
                    });
                    ht += `</select>`;
                    $('#orderar').html('');
                    $('#orderarea').html(ht);

                }
            });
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

        function maxValue() {
            const amountInput = document.getElementById('amount');
            const max = parseFloat(amountInput.max);
            const value = parseFloat(amountInput.value);

            if (value > max) {
                amountInput.value = max;
                alert("Amount cannot exceed the due amount: " + max);
            }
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
                        window.location.reload();
                        // console.log(data);

                    })
                    .fail(function(jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })
            }

        }
        // $(document).ready(function() {
        // var table = $('#example').DataTable({
        // responsive: true
        // });


        // });
    </script>
@endpush
