@extends('admin.layouts.master')
@section('title')
    Purchase Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Purchase Report</a></li>
                <li class="active">Purchase Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">

        <div class="box-content">

            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the input fields for query your report as you want </p>
                    @include('admin.alert_message')
                    <div class="row">
                        <form action="{{ route('admin.report.report_by_product') }}" method="post"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="col-md-12" id="sticker" style="width: 1197px; z-index: 2; top: 0px;">
                                <div class="well well-sm">
                                    <div class="form-group" style="margin-bottom:0;">
                                        <div class="input-group wide-tip">
                                            <div class="input-group-addon" style="padding-left: 10px; padding-right: 10px;">
                                                <i class="fa fa-barcode addIcon fa-2x"></i>
                                            </div>
                                            <input type="text" name="add_item" value="" onchange="set_null();"
                                                onclick="set_null();" class="form-control ui-autocomplete-input input-lg"
                                                id="add_item" placeholder="Enter Product Name or SKU for Search"
                                                autocomplete="on">
                                            <div class="input-group-addon" style="padding-left: 10px; padding-right: 10px;">
                                                <a href="#" id="addManually" class="tip" title=""
                                                    data-original-title="Search Product" tabindex="-1"> <i
                                                        class="fa fa-search addIcon fa-2x" id="addIcon"></i>
                                                </a>
                                                {{-- <input type="submit" class="btn btn-info btn-block" value="Search"> --}}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                            </div>
                            {{-- <div class="col-md-3">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="product">Product Name </label>
                                    <input type="text" name="product" id="product" class="form-control validate"
                                        placeholder="Enter Product Name" value="" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="">&nbsp;&nbsp;&nbsp;</label>
                                    <input type="submit" class="btn btn-info btn-block" value="Search">
                                </div>
                            </div> --}}

                        </form>
                    </div>
                    <div class="clearfix"></div>
                    <div class="table-responsive">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Products Purchase Report
                            </h2>
                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                                        </a>
                                        <ul class="dropdown-menu pull-right tasks-menus" role="menu"
                                            aria-labelledby="dLabel">

                                            <li>
                                                <a href="#" data-toggle="modal" data-target="#">
                                                    <i class="fa fa-plus"></i> Add/Update Product Report by CSV </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('admin.report.report_all_product_excel') }}"
                                                    data-action="export_excel">
                                                    <i class="fa fa-file-excel-o"></i> Export to
                                                    Excel file </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('admin.report.report_all_product_pdf') }}"
                                                    data-action="export_pdf">
                                                    <i
                                                        class="fa fa-file-pdf-o
                                                "></i>
                                                    Download to Pdf file </a>
                                            </li>
                                            <li class="divider"></li>
                                            <li>
                                                <a href="#" id="delete" data-action="delete">
                                                    <i class="fa fa-trash-o"></i> Delete
                                                    Product Report </a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <table class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Purchase ID</th>
                                    <th>Date</th>
                                    <th>Warehouse</th>
                                    <th>Purchased By</th>
                                    <th>Purchased To</th>
                                    <th>Payment Type</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $quantity = 0;
                                    $total_amount = 0;
                                @endphp
                                @forelse ($data as $item)
                                    <tr>
                                        <td class="text-center" onClick="purchaseDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">{{ $loop->iteration }}</td>
                                        <td class="text-center" onClick="purchaseDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @php
                                                $extrastr = $item->id;
                                                if (strlen($item->id) < 6) {
                                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                            } @endphp
                                            PRS-{{ date('Ymd', strtotime($item->purchase_date)) . '-' . $extrastr . $item->id }}
                                        </td>
                                        <td class="text-center" onClick="purchaseDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">{{ $item->purchase_date }}</td>
                                        <td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                                        <td onClick="purchaseDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            {{ $item->user ? ucfirst($item->user->name) : '' }}
                                        </td>
                                        <td onClick="purchaseDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            {{ $item->supplier ? ucfirst($item->supplier->name) : '' }}
                                        </td>
                                        <td class="text-center" onClick="purchaseDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @if ($item->payment_status == 2)
                                                <span class="label label-warning">{{ 'Partial' }}</span>
                                            @elseif($item->payment_status == 0)
                                                <span class="label label-danger">{{ 'Due' }}</span>
                                            @elseif($item->payment_status == 1)
                                                <span class="label label-success">{{ 'Paid' }}</span>
                                            @endif
                                        </td>
                                        <td class="text-right" onClick="purchaseDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $item->total_qty }}
                                            @php
                                                $quantity += $item->total_qty;
                                            @endphp
                                        </td>

                                        <td class="text-right" onClick="purchaseDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ number_format($item->total_amount, 2) }}
                                            @php
                                                $total_amount += $item->total_amount;
                                            @endphp
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <th class="text-center" colspan="13">Data Not Found</th>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="7">TOTAL</th>
                                    <th class="text-right">{{ $quantity }}</th>
                                    <th class="text-right">{{ number_format($total_amount, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- modal --}}
    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <span id="details_content"></span>

            </div>
        </div>
    </div>
    {{-- end modal --}}
@endsection
@push('scripts')
    <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#form').hide();
            $('.toggle_down').click(function() {
                $("#form").slideDown();
                return false;
            });
            $('.toggle_up').click(function() {
                $("#form").slideUp();
                return false;
            });
        });
        // $(document).ready(function() {
        //     $('#image').click(function(event) {
        //         event.preventDefault();
        //         html2canvas($('.brand-table'), {
        //             onrendered: function(canvas) {
        //                 openImg(canvas.toDataURL());
        //             }
        //         });
        //         return false;
        //     });
        // });
        $('#image').click(function() {
            html2canvas($('.brand-table'), {
                onrendered: function(canvas) {
                    var a = document.createElement('a');
                    // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                    a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                    a.download = 'brand-report.jpg';
                    a.click();
                }
            });
        });

        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });


        });
    </script>
    <script>
        function purchaseDetails(prsId) {
            // console.log(prsId);
            $.ajax({
                    url: '{{ URL::route('admin.purchase.modal', 'prsId') }}',
                    type: 'GET',
                    data: {
                        id: prsId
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
