@extends('admin.layouts.master')
@section('title')
    Brand Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Brand Report</a></li>
                <li class="active">Brand Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-cubes"></i>Brands Report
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

                        <form action="" method="post"accept-charset="utf-8">

                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="brand">Brand</label>
                                        <select name="brand" class="form-control select input-xs" id="brand">
                                            <option value="" selected="selected">Select Brand</option>
                                            <option value="1">Garnier</option>
                                            <option value="2">Cerave</option>
                                            <option value="4">The Body Shop</option>
                                            <option value="5">OGX</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="control-label" for="warehouse">Warehouse</label>
                                        <select name="warehouse" class="form-control select input-xs" id="warehouse"
                                            title="Warehouse">
                                            <option value="" selected="selected">Select Warehouse</option>
                                            <option value="6">Azan Wholesale</option>
                                            <option value="7">Eurasia Supplies</option>
                                            <option value="8">Shop Eurasia Supplies</option>
                                            <option value="9">Eurasia SKS Shop</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="start_date">Start Date</label> <input type="text" name="start_date"
                                            value="" class="form-control datetime input-xs" id="start_date">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="end_date">End Date</label> <input type="text" name="end_date"
                                            value="" class="form-control datetime input-xs" id="end_date">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="controls"> <input type="submit" name="submit_report" value="Submit"
                                        class="btn btn-primary input-xs">
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="clearfix"></div>

                    <div class="table-responsive">

                        <table class="table table-striped table-bordered table-condensed table-hover reports-table">
                            <thead>
                                <tr>
                                    <th>Brand</th>
                                    <th>Purchased</th>
                                    <th>Sold</th>
                                    <th>Purchased Amount</th>
                                    <th>Sold Amount</th>
                                    <th>Profit and/or Loss</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>3DAMO</td>
                                    <td class=""></td>
                                    <td class=""></td>
                                    <td class=""></td>
                                    <td class=""></td>
                                    <td class=""></td>
                                </tr>
                                <tr>
                                    <td class="">3W Clinic</td>
                                    <td class=""></td>
                                    <td class=""></td>
                                    <td class=""></td>
                                    <td class=""></td>
                                    <td class=""></td>
                                </tr>

                            </tbody>
                            <tfoot>
                                <tr>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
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
@endpush
