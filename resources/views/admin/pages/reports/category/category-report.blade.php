@extends('admin.layouts.master')
@section('title')
    Category Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Category Report</a></li>
                <li class="active">Category Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box product-table">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-cubes"></i>Categories Report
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
                        <a href="#" id="xls" class="tip" title=""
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

                    <p class="introtext">Please customize the report below</p>

                    <div id="form" style="display: block;">

                        <form action="" method="post" accept-charset="utf-8">

                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="category_id">Category</label>
                                        <select name="category_id" class="form-control select input-xs" id="category_id">
                                            <option value="" selected="selected">Select Category</option>
                                            @foreach ($categories as $item)
                                                <option value="{{ $item->id }}">{{ ucfirst($item->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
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
                                        <label class="control-label" for="warehouse_id">Warehouse</label>
                                        <select name="warehouse_id" class="form-control select input-xs" id="warehouse_id"
                                            title="Warehouse">
                                            <option value="" selected="selected">Select Warehouse</option>
                                            @foreach ($warehouse as $item)
                                                <option value="{{ $item->id }}">{{ ucfirst($item->name) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="sub">&nbsp;</label>
                                        <input type="submit" id="sub" name="submit_report" value="Submit"
                                                class="form-control btn btn-primary input-xs">
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>

                    <div class="clearfix"></div>

                    <div class="table-responsive">

                        <table class="table table-striped table-bordered table-condensed table-hover reports-table">
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Purchased</th>
                                    <th>Sold</th>
                                    <th>Purchased Amount</th>
                                    <th>Sold Amount</th>
                                    <th>Profit and/or Loss</th>
                                </tr>
                            </thead>
                            @php
                                $total_sales = 0;
                                $total_sold_amount = 0;
                            @endphp
                            {{-- <tbody>
                                @foreach ($data['brand_report'] as $item)
                                    <tr>
                                        <td class="text-center">{{ $item->brand->brand_name }}</td>
                                        <td class="text-center"></td>
                                        <td class="text-center">
                                            {{ $item->total_sales }}
                                            @php
                                                $total_sales += $item->total_sales;
                                            @endphp
                                        </td>
                                        <td class="text-center"></td>
                                        <td class="text-right">
                                            <strong> {{ $item->total_sold_amount }}</strong>
                                            @php
                                                $total_sold_amount += $item->total_sold_amount;
                                            @endphp
                                        </td>
                                        <td class="text-right"></td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th class="text-right"></th>
                                    <th class="text-right"></th>
                                    <th class="text-right">{{ $total_sales }}</th>
                                    <th class="text-right"></th>
                                    <th class="text-right">{{ $total_sold_amount }}</th>
                                    <th class="text-right"></th>
                                </tr>
                            </tfoot> --}}
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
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
    </script>
@endpush
