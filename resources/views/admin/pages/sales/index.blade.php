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
                            <i class="icon fa fa-tasks tip" data-placement="left" title="" data-original-title="Actions">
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
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-building-o tip"
                                data-placement="left" title="" data-original-title="Warehouses"></i></a>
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
                    <div class="table-responsive">
                        <div>
                            <div>
                                <form action="{{ route('admin.sales.index') }}" method="GET">
                                    <table class="table table-bordered">
                                        <th style="width: 10%">
                                            <select name="per_page" id="per_page" class="form-control">
                                                <option value="">Select One</option>
                                                <option value="10" {{ $per_page == '10' ? 'selected' : '' }}>5</option>
                                                <option value="20" {{ $per_page == '20' ? 'selected' : '' }}>20</option>
                                                <option value="50" {{ $per_page == '50' ? 'selected' : '' }}>50</option>
                                                <option value="100" {{ $per_page == '100' ? 'selected' : '' }}>100
                                                </option>
                                            </select>
                                        </th>

                                        <th style="width: 15%">
                                            <select name="column_name" id="column_name" class="form-control">
                                                <option value="id" {{ $column_name == 'id' ? 'selected' : '' }}>Order Id
                                                </option>
                                                <option value="phone" {{ $column_name == 'phone' ? 'selected' : '' }}>
                                                    Phone
                                                </option>
                                                <option value="reference_no"
                                                    {{ $column_name == 'reference_no' ? 'selected' : '' }}>Reference No
                                                </option>
                                            </select>
                                        </th>
                                        <th style="width: 20.5%">
                                            <input type="text" id="keyword" name="keyword" class="form-control"
                                                placeholder="Order ID | Phone | Reference No" value="{{ @$keyword }}">
                                        </th>
                                        <th style="width: 10%">
                                            <input type="submit" class="btn btn-info btn-block" value="Search">
                                        </th>
                                        <th> </th>
                                    </table>
                                </form>
                            </div>
                            <table class="table table-bordered table-hover table-striped dataTable">
                                <thead>
                                    <tr role="row">
                                        <th>SL</th>
                                        <th style="">Order Date</th>
                                        <th style="">Order ID</th>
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
                                        <th style="width: 78px; text-align: center;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody">
                                    @forelse ($orders as $item)
                                        <tr class="invoice_link renull" id="6456" data-return-id="null">
                                            <td>{{ $loop->iteration }}</td>
                                            <td onClick="saleDetails({{ $item->id }})" data-toggle="modal" data-target="#modalDetails">
                                                @php
                                                    $date = \Carbon\Carbon::parse($item->order_date);
                                                @endphp
                                                {{ $date->format('Y-m-d') }}
                                            </td>
                                            <td onClick="saleDetails({{ $item->id }})" data-toggle="modal" data-target="#modalDetails">
                                                @php
                                                    $extrastr = $item->id;
                                                    if (strlen($item->id) < 6) {
                                                        $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                                } @endphp
                                                ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                                            </td>
                                            <td onClick="saleDetails({{ $item->id }})" data-toggle="modal" data-target="#modalDetails">{{ $item->reference_no }}</td>
                                            <td onClick="saleDetails({{ $item->id }})" data-toggle="modal" data-target="#modalDetails">{{ Auth::user()->name }}</td>
                                            <td onClick="saleDetails({{ $item->id }})" data-toggle="modal" data-target="#modalDetails">
                                                <strong>Name:&nbsp;</strong>{{ $item->customer ? $item->customer->name : '' }}&nbsp;&nbsp;
                                                <strong>Phone:&nbsp;</strong>{{ $item->customer ? $item->customer->phone : '' }}
                                                <br>
                                                <strong>Addr:&nbsp;</strong>{{ $item->customer ? $item->customer->address : '' }}

                                            </td>
                                            <td onClick="saleDetails({{ $item->id }})" data-toggle="modal" data-target="#modalDetails">{{ ucfirst($item->warehouse ? $item->warehouse->name : '') }}</td>
                                            <td>
                                                <div class="text-center">
                                                    <span class="row_status label label-success">
                                                        @if ($item->order_status == 1)
                                                            {{ 'Pending' }}
                                                        @else
                                                            {{ 'Complete' }}
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>
                                    
                                            <td>{{ $item->order_items[0]->quantity }}</td>
                                            <td>
                                                <div class="text-right">{{ $item->grand_total }}</div>
                                            </td>
                                            <td>{{ $item->paid }}</td>
                                            <td>{{ $item->due }}</td>
                                            <td>
                                                <div class="text-center">
                                                    <span class="payment_status label label-success">
                                                        @if ($item->payment_status == 1)
                                                            {{ 'Pending' }}
                                                        @elseif($item->payment_status == 2)
                                                            {{ 'Due' }}
                                                        @elseif($item->payment_status == 3)
                                                            {{ 'Partial' }}
                                                        @else
                                                            {{ 'Paid' }}
                                                        @endif
                                                    </span>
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
                                                            <li><a href="{{ route('admin.sales.view', $item->id) }}"><i
                                                                        class="fa fa-file-text-o"></i> Sale Details</a></li>
                                                            <li><a href="{{ route('admin.sales.edit', $item->id) }}"
                                                                    class="sledit"><i class="fa fa-edit"></i>
                                                                    Edit Sale</a></li>
                                                            <li><a href=""><i class="fa fa-plus-circle"></i> Duplicate
                                                                    Sale</a></li>
                                                            <li><a href="" data-toggle="modal" data-target="#myModal"><i
                                                                        class="fa fa-money"></i> View Payments</a></li>
                                                            <li><a href="" data-toggle="modal" data-target="#myModal"><i
                                                                        class="fa fa-money"></i> Add Payment</a></li>
                                                            <li><a href="" data-toggle="modal" data-target="#myModal"><i
                                                                        class="fa fa-archive"></i> Packing List</a></li>
                                                            <li><a href="" data-toggle="modal" data-target="#myModal"><i
                                                                        class="fa fa-truck"></i> Add Delivery</a></li>

                                                            <li><a
                                                                    href="{{ route('admin.sales.generatePDF', $item->id) }}"><i
                                                                        class="fa fa-file-pdf-o"></i> Download as PDF</a>
                                                            </li>
                                                            <li><a href="" data-toggle="modal" data-target="#myModal"><i
                                                                        class="fa fa-envelope"></i> Email Sale</a></li>
                                                            <li><a href="{{ route('admin.sales.return',$item->id) }}"><i
                                                                        class="fa fa-angle-double-left"></i> Return
                                                                    Sale</a></li>
                                                            <li>
                                                                <a class="" href="#" onclick="
                                                            var result = confirm('Are you sure you want to delete this record?');
                                                            if(result){
                                                            event.preventDefault();
                                                            document.getElementById('delete-form-{{ $item->id }}').submit();
                                                            }">
                                                    <i class="fa fa-trash-o"></i> Delete Product
                                                </a>
                                                <form method="POST" id="delete-form-{{ $item->id }}"
                                                    action="{{ route('admin.sales.destroy',[$item->id]) }}">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" name="_method" value="DELETE">
                                                </form></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td>No Data!!!</td>
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                            {{ $orders->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                        onclick="window.print();">
                        <i class="fa fa-print"></i> Print </button>
                    <h4 class="modal-title" id="myModalLabel">Sale Details</h4>
                </div>
                <div class="modal-body">

                    <span id="details_content"></span>


                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('.tip').tooltip();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('scripts')
    <script>
        function getDataWithFilter() {
            per_page = $("#per_page").val();
            column_name = $("#column_name").val();
            keyword = $("#keyword").val();

            $.ajax({
                    url: '{{ URL::route('admin.sale.filter') }}',
                    type: 'GET',
                    data: {
                        per_page: per_page,
                        keyword: keyword,
                        column_name: column_name,
                    },

                })

                .done(function(data) {

                    $("#tbody").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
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
    </script>
@endpush
