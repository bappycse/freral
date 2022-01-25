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
            <form action="{{ route('admin.income.store') }}" id="income" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-lg-12">
                        <p class="introtext">Please use the table below to navigate
                            or filter the results. You can download the table as
                            excel and pdf.
                        </p>
                        @include('admin.alert_message')

                        @csrf
                        <div class="row">
                            <div class="col-md-3 offset-9">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="income_date">Transaction
                                        Date</label>
                                    <input type="date" name="income_date" id="income_date" class="form-control validate"
                                        required>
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
                                            <th style="width:400px;">Description</th>
                                            <th style="width:200px;">Amount in BDT</th>
                                            <th style="width:10px;"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody">
                                        <tr>
                                            <td>
                                                <select name="income_source[]" id="income_source"
                                                    onchange="getCategoryList('income_source', 'income_source_id')"
                                                    class="form-control income_source">
                                                    <option value="">Select One</option>
                                                    <option value="customers">Customer</option>
                                                    <option value="users">Employee</option>
                                                    <option value="suppliers">Supplier</option>
                                                    <option value="others">Others</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="income_source_id[]" id="income_source_id"
                                                    class="form-control">
                                                    <option value="">Select One</option>
                                                </select>

                                            </td>
                                            <td>
                                                <select name="income_name_id[]" id="income_name_id" class="form-control">
                                                    <option value="">Select One</option>
                                                    @forelse ($incomeItems as $item)
                                                        <option value="{{ $item->id }}">{{ $item->item_name }}
                                                        </option>
                                                    @empty
                                                        Data Not Found!
                                                    @endforelse
                                                </select>
                                            </td>
                                            <td>
                                                <select name="transection_type[]" id="transection_type"
                                                    class="form-control">
                                                    <option value="">Select One</option>
                                                    <option value="Check">Check</option>
                                                    <option value="Cash">Cash</option>
                                                </select>
                                            </td>
                                            <td style="width:400px;">
                                                <input type="text" name="income_des[]" id="income_des"
                                                    class="form-control">
                                            </td>
                                            <td style="width:200px;">
                                                <input type="number" min="1" name="income_amount[]" id="income_amount"
                                                    class="form-control" required>

                                            </td>
                                            <td><a href=""></a></td>

                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td> </td>
                                            <td><a onclick="addRow()" class="btn btn-info btn-block">Add
                                                    Transaction</a></td>
                                            <td><a href="" onClick="getPreviewData()" data-toggle="modal"
                                                    data-target="#modalIncomePreview"
                                                    class="btn btn-info btn-block">Preview</a></td>
                                            <td><a href="{{ route('admin.income.index') }}"
                                                    class="btn btn-info btn-block">Reset</a></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal fade" id="modalIncomePreview" tabindex="-1" role="dialog"
                    aria-labelledby="myModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title w-100 font-weight-bold">Preview Data</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>

                            <form action="" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <p class="introtext">Please Check informations below. </p>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-hover table-striped reports-table">
                                                    <thead>
                                                        <tr>
                                                            <th>Category</th>
                                                            <th>Party Name</th>
                                                            <th>Account Head</th>
                                                            <th>Transaction Type</th>
                                                            <th>Description</th>
                                                            <th>Amount in BDT</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        {{-- @foreach ($customers as $customer) --}}
                                                        <tr>

                                                            <td class="">Ambrela</td></a>
                                                            <td class=""></td>
                                                            <td class=""></td>
                                                            <td class=""></td>
                                                            <td class="">Retailer</td>
                                                            <td class="">Gold</td>

                                                        </tr>
                                                        {{-- @endforeach --}}
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button data-dismiss="modal" aria-label="Close" class="btn btn-danger">Cancel</button>
                                    <input type="submit" class="btn btn-info" value="Save">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>




@endsection
@push('scripts')
    <script>
        var i = 0;

        function addRow() {
            ++i;
            $("#tbody").append(`
           
                <tr id="tr_${i}">
                    <td>
                        <select name="income_source[]" id="income_source_${i}"  onchange="getCategoryList('income_source_${i}', 'income_source_id_${i}')"
                            class="form-control income_source">
                            
                            <option value="">Select One</option>
                            <option value="customers">Customer</option>
                            <option value="users">Employee</option>
                            <option value="suppliers">Supplier</option>
                            <option value="others">Others</option>
                        </select>
                    </td>
                    <td>
                        <select name="income_source_id[]" id="income_source_id_${i}"
                            class="form-control">
                            <option value="">Select One</option>
                        </select>
                    </td>
                    <td>
                        <select name="income_name_id[]" id="income_name_id" class="form-control">
                            <option value="">Select One</option>
                            @forelse ($incomeItems as $item)
                                <option value="{{ $item->id }}">{{ $item->item_name }}
                                </option>
                            @empty
                                Data Not Found!
                            @endforelse
                        </select>
                    </td>
                    <td>
                        <select name="transection_type[]" id="transection_type"
                            class="form-control">
                            <option value="">Select One</option>
                            <option value="Check">Check</option>
                            <option value="Cash">Cash</option>
                        </select>
                    </td>
                    <td style="width:400px;">
                        <input type="text" name="income_des[]" id="income_des" class="form-control">
                    </td>
                    <td style="width:200px;">
                        <input type="number" min="1" name="income_amount[]" id="income_amount"  class="form-control" required>

                    </td>
                    <td><a style="color:red;" onClick="removeRow(${i})" class="btn btn-link">X</a></td>

                </tr>
            `);
        }

        function removeRow(inc) {

            $('#tr_' + inc).remove()

        }

        function getCategoryList(categoryId, listId) {
            var income_source = $('#' + categoryId + '').val();
            // alert(income_source);
            // console.log(income_source);
            $.ajax({
                type: "get",
                url: "{{ route('admin.income.getData') }}",
                data: {
                    income_source
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response);
                    var ht = `<option value="">Selecet One</option>`;
                    $.each(response.result, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        // console.log(value);
                    });

                    $('#' + listId + '').html(ht);

                }
            });

        }



        function getPreviewData() {
            $("form").submit(function(event) {
                console.log($(this).serializeArray());
                event.preventDefault();
            });
            // var result = $('#income_source').val();
            // // $("#UpdateFormModal").html(data.html);
            // alert(result);
            // console.log(result);


        }
    </script>


@endpush
