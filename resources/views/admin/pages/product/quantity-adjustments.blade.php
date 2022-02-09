@extends('admin.layouts.master')

@section('title')
    Quantity Adjustment
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Products</a></li>
                <li class="active">Quantity Adjustment</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-filter"></i>Quantity Adjustments (All Warehouses)</h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title=""
                                data-original-title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="{{ route('admin.quantity_adjustments.create') }}">
                                    <i class="fa fa-plus-circle"></i> Add Adjustment</a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-plus-circle"></i> Add Adjustment by CSV</a>
                            </li>
                            <li>
                                <a href="#" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Export to Excel file</a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#" class="bpo" title="<b>Delete Products</b>"
                                    data-content="<p>Are you sure?</p><button type='button' class='btn btn-danger' id='delete' data-action='delete'>Yes I'm sure</a> <button class='btn bpo-close'>No</button>"
                                    data-html="true" data-placement="left">
                                    <i class="fa fa-trash-o"></i> Delete Products</a>
                            </li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-building-o tip"
                                data-placement="left" title="" data-original-title="Warehouses"></i></a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li><a href="#"><i class="fa fa-building-o"></i> All Warehouses</a></li>
                            <li class="divider"></li>
                            <li><a href="#"><i class="fa fa-building"></i>Azan Wholesale</a></li>
                            <li><a href="#"><i class="fa fa-building"></i>Eurasia Supplies</a></li>
                            <li><a href="#"><i class="fa fa-building"></i>Shop Eurasia Supplies</a></li>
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
                    <div class="table-responsive">
                        <div id="dmpData_wrapper" class="dataTables_wrapper form-inline" role="grid">

                            <table class="table table-bordered table-condensed table-hover table-striped dataTable"
                                aria-describedby="dmpData_info">
                                <thead>
                                    <tr class="primary" role="row">
                                        <th style="width: 198px;">Date</th>
                                        <th style="width: 198px;">Reference No</th>
                                        <th style="width: 198px;">Warehouse</th>
                                        <th style="width: 198px;">Created by</th>
                                        <th style="width: 273px;">Note</th>
                                        <th style="min-width: 30px; width: 18px; text-align: center;"><i
                                                class="fa fa-chain"></i></th>
                                        <th style="min-width: 75px; text-align: center; width: 63px;">Actions</th>
                                    </tr>
                                </thead>
                                <tfoot>

                                </tfoot>
                                <tbody>
                                    <tr>
                                        <td>27/09/2021 18:52:00</td>
                                        <td>3405</td>
                                        <td>Eurasia Supplies</td>
                                        <td>Jasim Uddin</td>
                                        <td></td>
                                        <td></td>
                                        <td>
                                            <div class="text-center"><a href="#" class="tip" title=""
                                                    data-original-title="Edit Adjustment"><i class="fa fa-edit"></i></a>
                                                <a href="#" class="tip po" title=""
                                                    data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='#'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                                    rel="popover" data-original-title="<b>Delete Adjustment</b>"><i
                                                        class="fa fa-trash-o"></i></a></div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')

@endpush
