@extends('admin.layouts.master')
@section('title')
    Sales Item Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Sales Item Report</a></li>
                <li class="active">Add Sales Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Sales Item Report
            </h2>
        </div>
        <div class="box-content">

            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the input fields for query your report as you want </p>
                    @include('admin.alert_message')


                    <div class="row">
                        <form action="{{ route('admin.report.get_item') }}" method="post" enctype="multipart/form-data">

                            @csrf
                            <div class="col-md-3">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="start_date">Form </label>
                                    <input type="date" name="start_date" id="start_date" class="form-control validate"
                                        value="" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="end_date">To </label>
                                    <input type="date" name="end_date" id="end_date" class="form-control validate"
                                        value="{{ date('Y-m-d') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="warehouse_id">Warehouse</label>
                                    <select name="warehouse_id" id="warehouse_id" class="form-control select">
                                        <option value="">All</option>
                                        @foreach ($warehouses as $item)
                                            <option value="{{ $item->id }}">{{ ucfirst($item->name) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="order_status">Sales Item
                                        Type</label>
                                    <select name="order_status" id="order_status" class="form-control select">
                                        <option value="">Select Type</option>
                                        <option class="text-info" value="1">Pending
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
                                        <option class="text-danger" value="0">Canceled
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="md-form mb-4">

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for=""> </label>
                                    <input type="submit" class="btn btn-info btn-block form-control" value="Search">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="md-form mb-4">
                                </div>
                            </div>
                        </form>
                    </div>
                    <br>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
@endpush
