@extends('admin.layouts.master')
@section('title')
    Return List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">List Returns</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-random"></i>Returns (All Warehouses)</h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title=""
                                data-original-title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('returns-create')
                            <li>
                                <a href="{{ route('admin.returns.create') }}"><i class="fa fa-plus-circle"></i>
                                    Add Return
                                </a>
                            </li>
                            @endcan
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-excel-o"></i> Export to Excel file
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-pdf-o"></i>Download to
                                    Pdf file </a>
                            </li>
                            <li class="divider"></li>

                        </ul>
                    </li>
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i
                                class="icon fa fa-building-o tip" data-placement="left" title=""
                                data-original-title="Warehouses"></i></a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li><a href="{{ route('admin.returns.index') }}"><i class="fa fa-building-o"></i> All
                                    Warehouses</a></li>
                            <li class="divider"></li>
                            @foreach ($warehouses as $item)
                                <li><a href="{{ route('admin.return.by_warehouse', $item->id) }}"><i class="fa fa-building">
                                        </i>{{ ucfirst($item->name) }}</a>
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
                    @include('admin.alert_message')

                    <form id="filter-form" action="{{ route('admin.returns.index') }}" method="GET">

                        <table class="table">
                            <tr>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Per Page </label>
                                        <select class="form-control" name="per_page" onChange="getProductsByFilter()"
                                            id="per_page">
                                            <option value="">Per Page</option>
                                            <option value="10" {{ request()->per_page == '10' ? 'selected' : '' }}>10
                                            </option>
                                            <option value="25" {{ request()->per_page == '25' ? 'selected' : '' }}>25
                                            </option>
                                            <option value="50" {{ request()->per_page == '50' ? 'selected' : '' }}>50
                                            </option>
                                            <option value="100" {{ request()->per_page == '100' ? 'selected' : '' }}>100
                                            </option>
                                        </select>
                                    </div>
                                </th>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="warehouse_id">Warehouse
                                        </label>
                                        <select name="warehouse_id" onchange="getProductsByFilter()" id="warehouse_id"
                                            class="form-control">
                                            <option value="">All</option>
                                            @foreach ($warehouses as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ $item->id == request()->warehouse_id ? 'selected' : '' }}>
                                                    {{ ucfirst($item->name) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </th>


                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Start Date </label>
                                        <input type="date" name="start_date" id="start_date"
                                            class="form-control validate"
                                            value="{{ request()->start_date ? request()->start_date : '' }}"
                                            onchange="getProductsByFilter()">
                                    </div>
                                </th>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="end_date">End Date </label>
                                        <input type="date" name="end_date" onchange="getProductsByFilter()"
                                            id="end_date" class="form-control"
                                            value="{{ request()->end_date ? request()->end_date : date('Y-m-d') }}">
                                    </div>
                                </th>
                                <th style="width: 300px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Search </label>
                                        <input type="text" name="keyword" value="{{ request()->keyword }}"
                                            onkeyup="getProductsByFilter()" id="keyword"
                                            class="form-control ui-autocomplete-input" placeholder="Search"
                                            autocomplete="on">
                                    </div>
                                </th>
                            </tr>
                        </table>

                    </form>


                    <div class="">
                        <div id="" class="" role="">
                            <div class="row">

                                <table id="examplee" class="table table-bordered table-hover table-striped dataTable">
                                    <thead>
                                        <tr role="row">
                                            <th>Sl</th>
                                            <th>Date</th>
                                            <th>Order No</th>
                                            <th>Biller</th>
                                            <th>Customer</th>
                                            <th>Warehouse</th>
                                            <th>Return note</th>
                                            <th>Resion for return</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                            <th style="width: 62px; text-align: center;" class="sorting_disabled">Actions
                                            </th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tbody>
                                            @php
                                                $total_amount = 0;
                                                $total_qty = 0;
                                            @endphp

                                            @foreach ($returns as $return)
                                                <tr>
                                                    <td>
                                                        {{-- {{ $i }} --}}
                                                        {{ $loop->iteration }}
                                                    </td>
                                                    <td onClick="returnProductDetails({{ $return->id }})"
                                                        data-toggle="modal" data-target="#modalDetails">
                                                        {{ $return->return_date }}</td>
                                                    <td onClick="returnProductDetails({{ $return->id }})"
                                                        data-toggle="modal" data-target="#modalDetails">
                                                        @if ($return->order)
                                                            @php
                                                                $extrastr = $return->order_id;
                                                                if (strlen($return->order_id) < 6) {
                                                                    $extrastr = substr(
                                                                        '000000',
                                                                        0,
                                                                        floor(6 - strlen($return->order_id)),
                                                                    );
                                                            } @endphp
                                                            ORD-{{ date('Ymd', strtotime($return->order->order_date)) . '-' . $extrastr . $return->order_id }}
                                                        @endif
                                                    </td>
                                                    <td class=""
                                                        onClick="returnProductDetails({{ $return->id }})"
                                                        data-toggle="modal" data-target="#modalDetails">
                                                        @if ($return->user)
                                                            {{ ucfirst($return->user->name) }}
                                                        @endif
                                                    </td>
                                                    <td class=""
                                                        onClick="returnProductDetails({{ $return->id }})"
                                                        data-toggle="modal" data-target="#modalDetails">
                                                        {{ ucfirst($return->customer ? $return->customer->name : '') }}
                                                    </td>
                                                    <td class=""
                                                        onClick="returnProductDetails({{ $return->id }})"
                                                        data-toggle="modal" data-target="#modalDetails">
                                                        {{ ucfirst($return->warehouse ? $return->warehouse->name : '') }}
                                                    </td>
                                                    <td class=""
                                                        onClick="returnProductDetails({{ $return->id }})"
                                                        data-toggle="modal" data-target="#modalDetails">
                                                        <div class="text-right">{!! $return->return_note !!}</div>
                                                    </td>
                                                    <td class=""
                                                        onClick="returnProductDetails({{ $return->id }})"
                                                        data-toggle="modal" data-target="#modalDetails">
                                                        {!! $return->reson_for_cancellation !!}</td>
                                                    <td class="text-right"
                                                        onClick="returnProductDetails({{ $return->id }})"
                                                        data-toggle="modal" data-target="#modalDetails">
                                                        <strong>{{ $return->total_qty }}</strong>
                                                    </td>
                                                    @php
                                                        $total_amount += $return->total_amount;
                                                        $total_qty += $return->total_qty;
                                                    @endphp
                                                    <td class="text-right"
                                                        onClick="returnProductDetails({{ $return->id }})"
                                                        data-toggle="modal" data-target="#modalDetails">
                                                        <strong>{{ $return->total_amount }}</strong>
                                                    </td>
                                                    <td class="">
                                                        <div class="text-center">
                                                            
                                                            <a href="{{ route('admin.returns.show', $return->id) }}"
                                                                class="tip" title=""
                                                                data-original-title="Return Details">
                                                                <i class="fa fa-file-text-o"></i>
                                                            </a>
                                                            @can('returns-delete')
                                                            <a href="#" class="tip" title=""
                                                                data-original-title="Delete Return"
                                                                onclick="var result = confirm('Are you sure you want to delete this record?');if(result){event.preventDefault();document.getElementById('delete-form-{{ $return->id }}').submit();}">
                                                                <i class="fa fa-trash-o"></i>
                                                            </a>
                                                            <form method="POST" id="delete-form-{{ $return->id }}"
                                                                action="{{ route('admin.returns.destroy', [$return->id]) }}">
                                                                {{ csrf_field() }}
                                                                <input type="hidden" name="_method" value="DELETE">
                                                            </form>
                                                            @endcan
                                                        </div>
                                                    </td>

                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="8" class="text-right">Total =</td>
                                                <td class="text-right">{{ $total_qty }}</td>
                                                <td class="text-right">{{ number_format($total_amount, 2) }}</td>
                                            </tr>
                                        </tfoot>
                                </table>
                                {{-- {{ $returns->links() }} --}}
                            </div>

                            <div class="row">
                                <div class="col-sm-6 col-md-6"></div>
                                <div class="text-right col-sm-6 col-md-6"> {{ $returns->links() }}</div>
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
                        <button type="button" class="btn btn-xs btn-default no-print pull-right"
                            style="margin-right:15px;" onclick="printModalContent()">
                            <i class="fa fa-print"></i> Print
                        </button>

                        <h4 class="modal-title" id="myModalLabel">Return Product Details</h4>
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
            function getProductsByFilter() {
                setTimeout(() => {
                    $('#filter-form').submit();
                }, 2000);
            }

            function getOrderByFilter() {
                setTimeout(() => {
                    $('#filter-form').submit();
                }, 2000);
            }

            // function returnProductDetails(Id) {
            //     // console.log(Id);
            //     $.ajax({
            //             url: '{{ URL::route('admin.return.modal', 'Id') }}',
            //             type: 'GET',
            //             data: {
            //                 id: Id
            //             },

            //         })

            //         .done(function(data) {

            //             $("#details_content").html(data.html);
            //             // console.log(data);

            //         })
            //         .fail(function(jqXHR, ajaxOptions, thrownError) {
            //             alert("server not responding....");
            //         })
            // };

            function returnProductDetails(Id) {
                $.ajax({
                    url: '{{ route('admin.return.modal', ':id') }}'.replace(':id', Id),
                    type: 'GET',
                    data: {
                        id: Id
                    },
                    success: function(data) {
                        $("#details_content").html(data.html);
                        $("#modalDetails").modal("show");
                        // console.log(data);

                    },
                    error: function() {
                        alert("Server not responding...");
                    }
                });
            }

            // Print only modal content
            function printModalContent() {
                var printContents = document.getElementById("modalDetails").innerHTML;
                var originalContents = document.body.innerHTML;

                document.body.innerHTML = printContents;
                window.print();
                document.body.innerHTML = originalContents;
                location.reload(); // Refresh the page to restore event listeners
            }

            $(document).ready(function() {
                var table = $('#example').DataTable({
                    responsive: true
                });


            });
        </script>
        <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
    @endpush
