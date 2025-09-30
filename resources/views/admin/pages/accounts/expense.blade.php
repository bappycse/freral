@extends('admin.layouts.master')
@section('title')
    Expense List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Expense</a></li>
                <li class="active">Add Expense </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Expense
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('expense-create')
                            <li>
                                <a href="#" data-toggle="modal" data-target="#modalAccountADD">
                                    <i class="fa fa-plus"></i> Add Expense </a>
                            </li>
                            @endcan
                            <li>
                                <a href="#" data-toggle="modal" data-target="#">
                                    <i class="fa fa-plus"></i> Add/Update Expense by CSV </a>
                            </li>
                            <li>
                                <a href="#" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Export to
                                    Excel file </a>
                            </li>
                            <li class="divider"></li>
                              @can('expense-delete')
                            <li>
                                <a href="#" id="delete" data-action="delete">
                                    <i class="fa fa-trash-o"></i> Delete
                                    Expense </a>
                            </li>
                            @endcan
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <form action="{{ route('admin.expense.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-12">
                        <p class="introtext">Please use the table below to navigate
                            or filter the results. You can download the table as
                            excel and pdf.
                        </p>
                        @include('admin.alert_message')
                        <div class="row">
                            <div class="col-md-3">
                                <label data-error="wrong" data-success="right" for="expense_date">Transaction
                                    Date</label>
                                <input type="date" name="expense_date" id="expense_date" class="form-control validate" value="{{ date('Y-m-d') }}"
                                    required>
                            </div>
                            <div class="col-md-3">
                                <label data-error="wrong" data-success="right" for="income_date">Warehouse
                                    Date</label>
                                <select name="warehouse_id" id="warehouse_id" class="form-control">
                                    <option value="">Select One</option>
                                    @forelse ($warehouses as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}
                                        </option>
                                    @empty
                                        Data Not Found!
                                    @endforelse
                                </select>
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
                                                <select name="expense_source[]"
                                                    onChange="getCategoryList('expense_source_1', 'expense_source_id_1',1)"
                                                    id="expense_source_1" class="form-control">
                                                    <option value="">Select One</option>
                                                    <option value="customers">Customer</option>
                                                    <option value="users">Employee</option>
                                                    <option value="suppliers">Supplier</option>
                                                    <option value="others">Others</option>
                                                </select>

                                            </td>
                                            <td>
                                                <select name="expense_source_id[]" id="expense_source_id_1"
                                                    onChange="getSourceName('expense_source_1',1)" class="form-control">
                                                    <option value="">Select One</option>
                                                </select>
                                                <input style="display: none" class="form-control" type="text"
                                                    name="expense_source_name[]" id="expense_source_name_1">

                                                <input type="hidden" name="expense_source_nameByid[]" id="expense_source_nameByid_1" value="">
                                            </td>
                                            <td>
                                                <select name="expense_name_id[]" id="expense_name_id_1"
                                                    onChange="getExpenseName('expense_name_id_1',1)" class="form-control">
                                                    <option value="">Select One</option>
                                                    @forelse ($expenseItems as $item)
                                                        <option value="{{ $item->id }}">{{ $item->item_name }}
                                                        </option>
                                                    @empty
                                                        Data Not Found!
                                                    @endforelse
                                                </select>
                                                <input type="hidden" id="expense_nameByid_1" name="expense_name" value="">
                                            </td>
                                            <td>
                                                <select name="transection_type[]" id="transection_type_1"
                                                    onChange="getCheckNumber(1)" class="form-control">
                                                    <option value="">Select One</option>
                                                    <option value="Cash">Cash</option>
													<option value="Bkash">Bkash</option>
													<option value="Nagad">Nagad</option>
													<option value="Rocket">Rocket</option>
													<option value="gift_card">Gift Card</option>
													<option value="Bank">Bank</option>
													<option value="Cheque">Cheque</option>
													<option value="CC">Credit Card</option>
													<option value="DC">Debit Card</option>
                                                </select>
                                                <input style="display: none; margin-top:5px" type="text"
                                                    class="form-control" name="check_number[]" id="check_number_1"
                                                    placeholder="Enter Check Number">
                                            </td>
                                            <td style="width:400px;">
                                                <input type="text" name="expense_des[]" id="expense_des_1"
                                                    class="form-control">
                                            </td>
                                            <td style="width:200px;">
                                                <input type="number" min="1" name="expense_amount[]" id="expense_amount_1"
                                                    class="form-control" required>
                                                <input type="hidden" id="countRow" value="1">
                                            </td>
                                            <td></td>

                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td><a onclick="addRow()" class="btn btn-info btn-block">Add
                                                    Transaction</a></td>
                                            <td><a href="" onClick="getPreviewData()" data-toggle="modal"
                                                    data-target="#modalExpensePreview"
                                                    class="btn btn-success btn-block">Preview</a></td>
                                            <td><a href="{{ route('admin.expense.index') }}"
                                                    class="btn btn-danger btn-block">Reset</a></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal fade" id="modalExpensePreview" tabindex="-1" role="dialog"
                    aria-labelledby="myModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title w-100 font-weight-bold">Preview Data</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>

                            {{-- <form action="" method="POST" enctype="multipart/form-data">
                                @csrf --}}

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
                                                        <th>Amount (BDT)</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="preview">

                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th class="text-right" colspan="5">Total:</th>
                                                        <th class="text-center" id="total_amount"></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button data-dismiss="modal" aria-label="Close" class="btn btn-danger">Cancel</button>
                                <input type="submit" class="btn btn-info" value="Save">
                            </div>
                            {{-- </form> --}}
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>




@endsection
@push('scripts')
    <script>
        var i = 1;

        function addRow() {
            ++i;
            $("#tbody").append(`
           
                <tr id="tr_${i}">
                    <td>
                        <select name="expense_source[]" id="expense_source_${i}" onChange="getCategoryList('expense_source_${i}', 'expense_source_id_${i}',${i})"
                            class="form-control expense_source">
                            
                            <option value="">Select One</option>
                            <option value="customers">Customer</option>
                            <option value="users">Employee</option>
                            <option value="suppliers">Supplier</option>
                            <option value="others">Others</option>
                        </select>
                    </td>
                    <td>
                        <select name="expense_source_id[]" id="expense_source_id_${i}" onChange="getSourceName('expense_source_${i}',${i})"
                            class="form-control">
                            <option value="">Select One</option>
                        </select>
                        <input style="display: none" class="form-control" type="text" name="expense_source_name[]" id="expense_source_name_${i}">
                        
                         <input type="hidden" id="expense_source_nameByid_${i}"  value="">
                    </td>
                    <td>
                        <select name="expense_name_id[]" id="expense_name_id_${i}" onChange="getExpenseName('expense_name_id_${i}',${i})" class="form-control">
                            <option value="">Select One</option>
                            @forelse ($expenseItems as $item)
                                <option value="{{ $item->id }}">{{ $item->item_name }}
                                </option>
                            @empty
                                Data Not Found!
                            @endforelse
                        </select>
                        <input type="hidden" name="expense_source_nameByid[]" id="expense_nameByid_${i}" name="expense_name" value="">
                    </td>
                    <td>
                        <select name="transection_type[]" id="transection_type_${i}" onChange="getCheckNumber(${i})"
                            class="form-control">
                            <option value="">Select One</option>
							<option value="Cash">Cash</option>
							<option value="Bkash">Bkash</option>
							<option value="Nagad">Nagad</option>
							<option value="Rocket">Rocket</option>
							<option value="gift_card">Gift Card</option>
							<option value="Bank">Bank</option>
							<option value="Cheque">Cheque</option>
							<option value="CC">Credit Card</option>
							<option value="DC">Debit Card</option>
                        </select>
                        <input style="display: none; margin-top:5px" type="text" class="form-control" name="check_number[]" id="check_number_${i}" placeholder="Enter Check Number">
                    </td>
                    <td style="width:400px;">
                        <input type="text" name="expense_des[]" id="expense_des_${i}" class="form-control">
                    </td>
                    <td style="width:200px;">
                        <input type="number" min="1" name="expense_amount[]" id="expense_amount_${i}" class="form-control" required>

                    </td>
                    <td><a style="color:red;" onClick="removeRow(${i})" class="btn btn-link">X</a></td>

                </tr>
            `);
            $('#countRow').val(i);
        }

        function removeRow(inc) {

            $('#tr_' + inc).remove()

        }

        function getCategoryList(categoryId, listId, inc) {
            var expense_source = $('#' + categoryId + '').val();
            // alert(expense_source);
            // console.log(expense_source);
            if (expense_source == 'others') {
                $('#expense_source_name_' + inc + '').show();
                $('#expense_source_id_' + inc + '').hide();
            } else {
                $('#expense_source_name_' + inc + '').hide();
                $('#expense_source_id_' + inc + '').show();

                $.ajax({
                    type: "get",
                    url: "{{ route('admin.expense.getData') }}",
                    data: {
                        expense_source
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

        }

        function getPreviewData() {
            $('#preview').html('');
            // var data = $("form").serializeArray()
            // console.log($("form").serializeArray());
            var totalRow = $('#countRow').val();
            var total_amount = 0;
            for (var index = 1; index <= totalRow; index++) {

                var expense_source = $('#expense_source_' + index + '').val();

                if (expense_source == 'others') {
                    var expense_source_name = $('#expense_source_name_' + index + '').val();
                } else {
                    var expense_source_name = $('#expense_source_nameByid_' + index + '').val();
                }

                var expense_name = $('#expense_nameByid_' + index + '').val();
                var transection_type = $('#transection_type_' + index + '').val();
                var expense_des = $('#expense_des_' + index + '').val();
                var expense_amount = $('#expense_amount_' + index + '').val();

                total_amount += parseInt(expense_amount);

                $('#preview').append(`
                <tr>
                    <td>${expense_source}</td>
                    <td>${expense_source_name}</td>
                    <td>${expense_name}</td>
                    <td>${transection_type}</td>
                    <td style="width:400px;">${expense_des}</td>
                    <td class="text-center">${expense_amount}</td>

                </tr>
                `);

            }
            $('#total_amount').html(total_amount);

        }

        function getSourceName(source, inc) {
            var expense_source = $('#' + source + '').val();
            var expense_source_id = $('#expense_source_id_' + inc + '').val();

            // alert(expense_source + '--' +expense_source_id);

            $.ajax({
                type: "get",
                url: "{{ route('admin.expense.getDataById') }}",
                data: {
                    expense_source,
                    expense_source_id
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response.name);

                    $('#expense_source_nameByid_' + inc + '').attr('value', response.name);

                }
            });

        }

        function getExpenseName(expenseId, inc) {
            var expense_name_id = $('#' + expenseId + '').val();

            // alert(expense_source + '--' +expense_source_id);

            $.ajax({
                type: "get",
                url: "{{ route('admin.expense.getExpenseNameById') }}",
                data: {
                    expense_name_id
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response.name);

                    $('#expense_nameByid_' + inc + '').attr('value', response.item_name);

                }
            });

        }

        function getCheckNumber(inc) {
            var transection_type = $('#transection_type_' + inc + '').val();
            if (transection_type == 'Cheque') {
                $('#check_number_' + inc + '').show();
            } else {
                $('#check_number_' + inc + '').hide();
            }
        }
    </script>

@endpush
