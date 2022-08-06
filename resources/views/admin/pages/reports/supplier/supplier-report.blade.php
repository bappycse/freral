@extends('admin.layouts.master')
@section('title')
    Supplier Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Supplier Report</a></li>
                <li class="active">Supplier Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box supplier-table">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-users"></i>Suppliers</h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="{{ route('admin.report.all_supplier_report_pdf') }}" class="tip" title=""
                            data-original-title="Download as PDF">
                            <i class="icon fa fa-file-pdf-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="{{ route('admin.report.all_supplier_report_excel') }}" class="tip" title=""
                            data-original-title="Download as XLS">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="#" id="image" class="tip" title="" data-original-title="Save as Image">
                            <i class="icon fa fa-file-picture-o"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">

                    <p class="introtext">Please click view report to check the customer report.</p>

                    <div class="table-responsive">
                        <div id="CusData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                            <table id="example"
                                class="table table-bordered table-condensed table-hover table-striped reports-table dataTable"
                                aria-describedby="CusData_info">
                                <thead>
                                    <tr class="primary" role="row">
                                        <th> Name</th>
                                        <th>Phone</th>
                                        <th>Email Address</th>
                                        <th>Total Purchase</th>
                                        <th>Total Amount</th>
                                        <th> Paid</th>
                                        <th> Balance</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                @php
                                    $total_purchase = 0;
                                    $grand_total_amount = 0;
                                    $paid_total_amount = 0;
                                    $balance = 0;
                                @endphp
                                <tbody>
                                    @foreach ($data['supplier_report'] as $item)
                                        @if ($item->purchas)
                                            <tr>
                                                <td class="">
                                                    {{ $item->name ? ucfirst($item->name) : '' }}</td>
                                                <td class="text-right">{{ $item->phone ? $item->phone : '' }}
                                                </td>
                                                <td class="text-right">{{ $item->email ? $item->email : '' }}
                                                </td>
                                                <td class="text-right">
                                                    {{ number_format($item->purchas->total_sales, 2) }}
                                                    @php
                                                        $total_purchase += $item->purchas->total_sales;
                                                    @endphp
                                                </td>
                                                <td class="text-right">
                                                    {{ number_format($item->purchas->grand_total_amount, 2) }}
                                                    @php
                                                        $grand_total_amount += $item->purchas->grand_total_amount;
                                                    @endphp
                                                </td>
                                                <td class="text-right">
                                                    {{ number_format($item->purchas->paid_total_amount, 2) }}
                                                    @php
                                                        $paid_total_amount += $item->purchas->paid_total_amount;
                                                    @endphp
                                                </td>
                                                <td class="text-right">
                                                    {{ number_format($item->purchas->grand_total_amount - $item->purchas->paid_total_amount, 2) }}
                                                    @php
                                                        $balance += $item->purchas->grand_total_amount - $item->purchas->paid_total_amount;
                                                    @endphp
                                                </td>
                                                <td class="text-center">
                                                    <a class="tip" title=""
                                                        href="{{ route('admin.supplier.details', $item->id) }}"
                                                        data-original-title="View Report"><span
                                                            class="label label-primary">View
                                                            Report</span></a>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th class="text-right" colspan="3">Total :</th>
                                        <th class="text-right"> {{ $total_purchase }}
                                        </th>
                                        <th class="text-right">
                                            {{ $grand_total_amount }}
                                        </th>
                                        <th class="text-right">
                                            {{ $paid_total_amount }}
                                        </th>
                                        <th class="text-right">
                                            {{ $balance }}
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>
    <script type="text/javascript">
        // $(document).ready(function() {
        //     $('#image').click(function(event) {
        //         event.preventDefault();
        //         html2canvas($('.supplier-table'), {
        //             onrendered: function(canvas) {
        //                 openImg(canvas.toDataURL());
        //             }
        //         });
        //         return false;
        //     });
        // });
        $('#image').click(function() {
            html2canvas($('.supplier-table'), {
                onrendered: function(canvas) {
                    var a = document.createElement('a');
                    // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                    a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                    a.download = 'supplier-report.jpg';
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
@endpush
