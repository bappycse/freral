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
                <li class="active">Purchase Report By Item</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box purchase-table">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Purchase Report By Item
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="#" class="toggle_up tip" title="" data-original-title="Hide Form">
                            <i class="icon fa fa-toggle-up"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="toggle_down tip" title="" data-original-title="Show Form">
                            <i class="icon fa fa-toggle-down"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="" class="tip" title="" data-original-title="Download as XLS">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="" class="tip" title="" data-original-title="Download as PDF">
                            <i class="icon fa fa-file-pdf-o"></i>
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
                    <p class="introtext">Please use the input fields for query your report as you want </p>
                    @include('admin.alert_message')

                    <div id="form" style="display: block;">

                        <form action="{{ route('admin.report.purchase_report') }}" method="GET">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="start_date">Start Date</label>
                                        <input type="date" name="start_date"value="" class="form-control"
                                            id="start_date">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="end_date">End Date</label>
                                        <input type="date" name="end_date" value="{{ date('Y-m-d') }}"
                                            class="form-control" id="end_date">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="warehouse_id">Warehouse</label>
                                        <select name="warehouse_id" id="warehouse_id" class="form-control">
                                            <option value="">All</option>
                                            @foreach ($warehouse as $item)
                                                <option value="{{ $item->id }}">{{ ucfirst($item->name) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="sub">&nbsp;</label>
                                        <input type="submit" id="sub" value="Submit"
                                            class="form-control btn btn-primary input-xs">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="clearfix"></div>
                    <div class="table-responsive">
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
                                    {{-- <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td class="text-center">
                                            @php
                                                $extrastr = $item->id;
                                                if (strlen($item->id) < 6) {
                                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                            } @endphp
                                            PRS-{{ date('Ymd', strtotime($item->purchase_date)) . '-' . $extrastr . $item->id }}
                                        </td>
                                        <td class="text-center">{{ $item->purchase_date }}</td>
                                        <td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                                        <td>
                                            {{ $item->user ? ucfirst($item->user->name) : '' }}
                                        </td>
                                        <td>
                                            {{ $item->supplier ? ucfirst($item->supplier->name) : '' }}
                                        </td>
                                        <td class="text-center">
                                            @if ($item->payment_status == 2)
                                                <span class="label label-warning">{{ 'Partial' }}</span>
                                            @elseif($item->payment_status == 0)
                                                <span class="label label-danger">{{ 'Due' }}</span>
                                            @elseif($item->payment_status == 1)
                                                <span class="label label-success">{{ 'Paid' }}</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            {{ $item->total_qty }}
                                            @php
                                                $quantity += $item->total_qty;
                                            @endphp
                                        </td>

                                        <td class="text-right">
                                            {{ number_format($item->total_amount, 2) }}
                                            @php
                                                $total_amount += $item->total_amount;
                                            @endphp
                                        </td>
                                    </tr> --}}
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
            html2canvas($('.purchase-table'), {
                onrendered: function(canvas) {
                    var a = document.createElement('a');
                    // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                    a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                    a.download = 'purchase-report.jpg';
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
