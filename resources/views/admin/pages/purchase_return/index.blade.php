@extends('admin.layouts.master')
@section('title')
    Purchase Return List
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
            <h2 class="blue"><i class="fa-fw fa fa-random"></i>Returns (All Warehouses) </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title=""
                                data-original-title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('purchase-return-create')
                             <li>
                                <a href="{{ route('admin.purchase-return.create') }}"><i class="fa fa-plus-circle"></i>
                                    Add Return
                                </a>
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
                            <li><a href="#"><i class="fa fa-building-o"></i> All
                                    Warehouses</a></li>
                            <li class="divider"></li>
                            <li><a href="#"><i class="fa fa-building"></i>Azan
                                    Wholesale</a></li>
                            <li><a href="#"><i class="fa fa-building"></i>Eurasia Supplies</a></li>
                            <li><a href="#"><i class="fa fa-building"></i>Shop
                                    Eurasia Supplies</a></li>
                            <li><a href="#"><i class="fa fa-building"></i>Eurasia SKS Shop</a></li>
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
                    <div class="table-responsive">
                        {{-- <form id="filter-form" action="{{ route('admin.purchase-return.index') }}" method="GET">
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
                        </form> --}}
                        <div id="" class="" role="">
                            <div class="row">

                                <table id="example" class="table table-bordered table-hover table-striped">
                                    <thead>
                                        <tr role="row">
                                            <th>Sl</th>
                                            <th>Date</th>
                                            <th>Purchase No</th>
                                            <th>Biller</th>
                                            <th>Supplier</th>
                                            <th>Warehouse</th>
                                            <th>Purchase note</th>
                                            <th>Total Qty</th>
                                            <th>Total Amount</th>
                                            <th style="width: 62px; text-align: center;" class="sorting_disabled">Actions
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($returns_purchases as $return)
                                            <tr>
                                                <td class="text-center">
                                                    {{-- @php
                                                        $i = $returns_purchases->perPage() * ($returns_purchases->currentPage() - 1);
                                                    @endphp --}}
                                                    {{-- {{ $i }} --}}
                                                    {{-- {{ $loop->iteration + $i }} --}}
                                                    {{ $loop->iteration }}
                                                </td>
                                                <td class="text-center" onClick="PurchaseReturnDetails({{ $return->id }})"
                                                    data-toggle="modal" data-target="#modalDetails">
                                                    {{ $return->purchase_return_date }}</td>
                                                <td class="text-center" onClick="PurchaseReturnDetails({{ $return->id }})"
                                                    data-toggle="modal" data-target="#modalDetails">
                                                    @if ($return->purchase_id)
                                                        @php
                                                            $extrastr = $return->purchase_id;
                                                            if (strlen($return->purchase_id) < 6) {
                                                                $extrastr = substr('000000', 0, floor(6 - strlen($return->purchase_id)));
                                                        } @endphp
                                                        PRS-{{ date('Ymd', strtotime($return->purchase_id)) . '-' . $extrastr . $return->purchase_id }}
                                                    @endif
                                                </td>
                                                <td class="" onClick="PurchaseReturnDetails({{ $return->id }})"
                                                    data-toggle="modal" data-target="#modalDetails">
                                                    @if ($return->user)
                                                        {{ $return->user->name }}
                                                    @endif
                                                </td>
                                                <td class="" onClick="PurchaseReturnDetails({{ $return->id }})"
                                                    data-toggle="modal" data-target="#modalDetails">
                                                    {{ $return->supplier->name }}</td>
                                                <td class="text-center"
                                                    onClick="PurchaseReturnDetails({{ $return->id }})"
                                                    data-toggle="modal" data-target="#modalDetails">
                                                    {{ ucfirst($return->warehouse->name) }}</td>
                                                <td class="" onClick="PurchaseReturnDetails({{ $return->id }})"
                                                    data-toggle="modal" data-target="#modalDetails">
                                                    <div class="text-right">{!! $return->purchase_return_note !!}</div>
                                                </td>
                                                <td class="text-right" onClick="PurchaseReturnDetails({{ $return->id }})"
                                                    data-toggle="modal" data-target="#modalDetails">
                                                    <strong>{{ $return->total_qty }}</strong>
                                                </td>
                                                <td class="text-right" onClick="PurchaseReturnDetails({{ $return->id }})"
                                                    data-toggle="modal" data-target="#modalDetails">
                                                    <strong>{{ $return->total_amount }}</strong>
                                                </td>
                                                <td class="">
                                                    <div class="text-center">

                                                        <a href="{{ route('admin.purchase-return.show', $return->id) }}"
                                                            class="tip" title=""
                                                            data-original-title="Return Details">
                                                            <i class="fa fa-file-text-o"></i>
                                                        </a>
                                                        @can('purchase-return-delete')
                                                        <a href="#" class="tip" title=""
                                                            data-original-title="Delete Return"
                                                            onclick="var result =confirm('Are you sure you want to delete this record?');if(result){event.preventDefault();document.getElementById('delete-form-{{ $return->id }}').submit();}">
                                                            <i class="fa fa-trash-o"></i>
                                                        </a>
                                                        <form method="POST" id="delete-form-{{ $return->id }}"
                                                            action="{{ route('admin.purchase-return.destroy', [$return->id]) }}">
                                                            {{ csrf_field() }}
                                                            <input type="hidden" name="_method" value="DELETE">
                                                        </form>
                                                        @endcan
                                                    </div>
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
								<div class="row">
									<div class="col-sm-6 col-md-6"></div>
									<div class="text-right col-sm-6 col-md-6"> {{ $returns_purchases->links() }}</div>
								</div>
                                {{-- {{ $returns_purchases->links() }} --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Start Modal --}}
        <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <button type="button" class="btn btn-xs btn-default no-print pull-right"
                            style="margin-right:15px;" onclick="window.print();">
                            <i class="fa fa-print"></i> Print </button>
                        <h4 class="modal-title" id="myModalLabel">Purchase Return Details</h4>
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
        {{-- End Modal --}}
    @endsection
    @push('scripts')
        <script>
            function PurchaseReturnDetails(pReturntId) {
                // console.log(pReturntId);
                $.ajax({
                        url: '{{ URL::route('admin.purchasereturn.modal', 'pReturntId') }}',
                        type: 'GET',
                        data: {
                            id: pReturntId
                        },

                    })

                    .done(function(data) {

                        $("#details_content").html(data.html);
                        // console.log(data);

                    })
                    .fail(function(jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })
            };
            $(document).ready(function() {
                var table = $('#example').DataTable({
                    responsive: true
                });


            });
        </script>
        <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
    @endpush
