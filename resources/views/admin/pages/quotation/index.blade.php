@extends('admin.layouts.master')
@section('title')
    Expense Quotation List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Quotation</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Quotations (All Warehouses)
            </h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('quotations-create')
                            <li>
                                <a href="{{ route('admin.quotations.create') }}">
                                    <i class="fa fa-plus"></i> Add Quotation </a>
                            </li>
                            @endcan
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-excel-o"></i>Export to Excel file </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-pdf-o"></i>Download to
                                    Pdf file </a>
                            </li>
                            <li class="divider"></li>

                        </ul>
                    </li>
                </ul>
            </div>
        </div>

        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the table below to navigate
                        or filter the results. You can download the table as
                        excel and pdf.</p>
                    @include('admin.alert_message')
                    <div class="table-responsive">
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>Sl</th>
                                    <th>Date</th>
                                    <th>Reference No</th>
                                    <th>Biller</th>
                                    <th>Customer</th>
                                    <th>Supllier</th>
                                    <th>Warehouse</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($quotes as $quote)
                                    <tr>
                                        <td class="text-center" onClick="quotationDetails({{ $quote->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="text-center" onClick="quotationDetails({{ $quote->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $quote->quotation_date }}
                                        </td>
                                        <td class="text-center" onClick="quotationDetails({{ $quote->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $quote->reference_no }}
                                        </td>
                                        <td class="text-center" onClick="quotationDetails({{ $quote->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ ucfirst($quote->biller->name) }}
                                        </td>
                                        <td class="text-center" onClick="quotationDetails({{ $quote->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $quote->customer ? ucfirst($quote->customer->name) : '' }}
                                        </td>
                                        <td class="text-center" onClick="quotationDetails({{ $quote->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $quote->supplier ? ucfirst($quote->supplier->name) : '' }}
                                        </td>
                                        <td class="text-center" onClick="quotationDetails({{ $quote->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $quote->warehouse ? ucfirst($quote->warehouse->name) : '' }}
                                        </td>
                                        <td class="text-center" onClick="quotationDetails({{ $quote->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @if ($quote->order_status == 1)
                                                <span class="row_status label label-info">{{ 'Pending' }}</span>
                                            @elseif($quote->order_status == 2)
                                                <span class="row_status label label-seccess">{{ 'Sent' }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="text-center">
                                                <div class="btn-group text-left"><button type="button"
                                                        class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                        data-toggle="dropdown">Actions <span class="caret"></span></button>
                                                    <ul class="dropdown-menu pull-right" role="menu">
                                                        <li>
                                                            <a href="{{ route('admin.quotations.show', $quote->id) }}"><i
                                                                    class="fa fa-file-text-o"></i> Quotation
                                                                Details</a>
                                                        </li>
                                                        @can('quotations-edit')
                                                        <li>
                                                            <a href="{{ route('admin.quotations.edit', $quote->id) }}"><i
                                                                    class="fa fa-edit"></i> Edit Quotation</a>
                                                        </li>
                                                        @endcan
                                                        @if ($quote->customer_id)
                                                            <li>
                                                                <a
                                                                    href="{{ route('admin.add_sale_by_quotation', $quote->id) }}"><i
                                                                        class="fa fa-heart"></i> Create Sale</a>
                                                            </li>
                                                        @endif
                                                        @if ($quote->supplier_id)
                                                            <li>
                                                                <a
                                                                    href="{{ route('admin.add_purchase_by_quotation', $quote->id) }}"><i
                                                                        class="fa fa-star"></i> Create Purchase</a>
                                                            </li>
                                                        @endif
                                                        <li>
                                                            <a
                                                                href="{{ route('admin.quotation.generatePDF', $quote->id) }}"><i
                                                                    class="fa fa-file-pdf-o"></i> Download as
                                                                PDF</a>
                                                        </li>
                                                        <li>
                                                            <a href="" data-toggle="modal" data-target="#myModal"><i
                                                                    class="fa fa-envelope"></i>
                                                                Email Quotation</a>
                                                        </li>
                                                        @can('quotations-delete')
                                                                <li>
                                                            <a class="" href="#" class="po"
                                                                title="<b>Delete Quotation</b>" rel="popover"
                                                                onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $quote->id }}').submit(); }">
                                                                <i class="fa fa-trash-o"></i> Delete Quotation
                                                            </a>
                                                            <form method="POST" id="delete-form-{{ $quote->id }}"
                                                                action="{{ route('admin.quotations.destroy', [$quote->id]) }}">
                                                                {{ csrf_field() }}
                                                                <input type="hidden" name="_method" value="DELETE">
                                                            </form>
                                                        </li>
                                                        @endcan
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>

                                    </tr>
                                @empty
                                    <span>Data Not Found</span>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <span id="quotation_details_content"></span>

            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        function quotationDetails(id) {
            // console.log(saletId);
            $.ajax({
                    url: '{{ URL::route('admin.quotation.modal.view') }}',
                    type: 'GET',
                    data: {
                        quotation_id: id
                    },

                })

                .done(function(data) {

                    $("#quotation_details_content").html(data.html);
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
