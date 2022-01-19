@extends('admin.layouts.master')
@section('title')
    Revenue List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Revenue</a></li>
                <li class="active">Add Revenue </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Revenue
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="#" data-toggle="modal" data-target="#modalAccountADD">
                                    <i class="fa fa-plus"></i> Add Revenue </a>
                            </li>
                            <li>
                                <a href="#" data-toggle="modal" data-target="#">
                                    <i class="fa fa-plus"></i> Add/Update Revenue by CSV </a>
                            </li>
                            <li>
                                <a href="#" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Export to
                                    Excel file </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#" id="delete" data-action="delete">
                                    <i class="fa fa-trash-o"></i> Delete
                                    Revenue </a>
                            </li>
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
                        excel and pdf.
                    </p>
                    @include('admin.alert_message')
                    <div class="row">
                        <div class="col-md-4 offset-8">
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="date">Transaction Date</label>
                                <input type="date" name="date" id="date" class="form-control validate" required>
                            </div>
                            <br>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-bordered table-hover table-striped reports-table">
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th>Party Name</th>
                                        <th>Account Head</th>
                                        <th>Transaction Type</th>
                                        <th colspan="2">Description</th>
                                        <th>Amount in BDT</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <select name="item_for" id="item_for" class="form-control">
                                                <option value="Revenue">Revenue</option>
                                                <option value="Expense">Expense</option>
                                            </select>
                                        </td>
                                        <td>
                                            <select name="item_for" id="item_for" class="form-control">
                                                <option value="Revenue">Revenue</option>
                                                <option value="Expense">Expense</option>
                                            </select>
                                        </td>
                                        <td>
                                            <select name="item_for" id="item_for" class="form-control">
                                                <option value="Revenue">Revenue</option>
                                                <option value="Expense">Expense</option>
                                            </select>
                                        </td>
                                        <td>
                                            <select name="item_for" id="item_for" class="form-control">
                                                <option value="Revenue">Revenue</option>
                                                <option value="Expense">Expense</option>
                                            </select>
                                        </td>
                                        <td colspan="2">
                                            <select name="item_for" id="item_for" class="form-control">
                                                <option value="Revenue">Revenue</option>
                                                <option value="Expense">Expense</option>
                                            </select>
                                        </td>
                                        <td>
                                            <select name="item_for" id="item_for" class="form-control">
                                                <option value="Revenue">Revenue</option>
                                                <option value="Expense">Expense</option>
                                            </select>
                                        </td>

                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td><a href="" class="btn btn-info btn-block">Add Transaction</a></td>
                                        <td><a href="" class="btn btn-info btn-block">Preview</a></td>
                                        <td><a href="" class="btn btn-info btn-block">Reset</a></td>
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
    <script>
        function accountEditForm(accountId) {
            // console.log(brandId);
            $.ajax({
                    url: '{{ URL::route('admin.chart_acounts.edit', 'accountId') }}',
                    type: 'GET',
                    data: {
                        id: accountId
                    },

                })

                .done(function(data) {

                    $("#UpdateFormModal").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }
    </script>


@endpush
