@extends('admin.layouts.master')
@section('title')
    Pos Sales List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Pos List Sales</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    @include('admin.alert_message')
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-barcode"></i>POS Sales (All Warehouses) </h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip"
                                data-placement="left" title="" data-original-title="Actions"></i></a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li><a href="{{ route('admin.pos.sale.create') }}"><i class="fa fa-plus-circle"></i> Add
                                    Sale</a></li>
                            <li><a href="#" id="excel" data-action="export_excel"><i
                                        class="fa fa-file-excel-o"></i> Export to Excel file</a></li>
                            <li class="divider"></li>
                            {{-- <li><a href="#" class="bpo" title="<b>Delete Sales</b>"
                                    data-content="<p>Are you sure?</p><button type='button' class='btn btn-danger' id='delete' data-action='delete'>Yes I'm sure</a> <button class='btn bpo-close'>No</button>"
                                    data-html="true" data-placement="left"><i class="fa fa-trash-o"></i> Delete Sales</a>
                            </li> --}}
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i
                                class="icon fa fa-building-o tip" data-placement="left" title=""
                                data-original-title="Warehouses"></i></a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li><a href=""><i class="fa fa-building-o"></i> All
                                    Warehouses</a></li>
                            <li class="divider"></li>
                            <li><a href=""><i
                                        class="fa fa-building"></i>Eurasia Supplies</a></li>
                            <li><a href=""><i class="fa fa-building"></i>Shop
                                    Eurasia Supplies</a></li>
                            <li><a href=""><i
                                        class="fa fa-building"></i>Eurasia SKS Shop</a></li>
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

                        <table id="example" class="table table-bordered table-hover table-striped dataTable">
                            <thead>
                                <tr role="row">
                                    <th>Date</th>
                                    <th> Reference No</th>
                                    <th> Biller</th>
                                    <th> Customer</th>
                                    <th> Grand Total</th>
                                    <th> Paid </th>
                                    <th> Balance</th>
                                    <th> Sale Status</th>
                                    <th>Payment Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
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

        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });


        });
    </script>
@endpush
