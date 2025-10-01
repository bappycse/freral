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
                            @can('income-create')
                            <li>
                                <a href="#" data-toggle="modal" data-target="#modalAccountADD">
                                    <i class="fa fa-plus"></i> Add Revenue </a>
                            </li>
                            @endcan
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
                            @can('income-delete')
                            <li>
                                <a href="#" id="delete" data-action="delete">
                                    <i class="fa fa-trash-o"></i> Delete
                                    Revenue </a>
                            </li>
                            @endcan
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <form action="{{ route('admin.income.store') }}" id="income" method="POST" enctype="multipart/form-data">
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
                                <label data-error="wrong" data-success="right" for="income_date">Transaction
                                    Date</label>
                                <input type="date" name="income_date" id="income_date" class="form-control validate" value="{{ date('Y-m-d') }}"
                                    required>

                            </div>
                            <div class="col-md-3">
                                <label data-error="wrong" data-success="right" for="income_date">Warehouse
                                    Date</label>
                                <select name="warehouse_id" id="warehouse_id" class="form-control" required>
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
                                                <select name="income_source[]" id="income_source_1"
                                                    onchange="getCategoryList('income_source_1', 'income_source_id_1',1)"
                                                    class="form-control">
                                                    <option value="">Select One</option>
                                                    <option value="customers">Customer</option>
                                                    <option value="users">Employee</option>
                                                    <option value="suppliers">Supplier</option>
                                                    <option value="others">Others</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="income_source_id[]" id="income_source_id_1"
                                                    onChange="getSourceName('income_source_1',1)" class="form-control">
                                                    <option value="">Select One</option>
                                                </select>
                                                <input style="display: none" class="form-control" type="text"
                                                    name="income_source_name[]" id="income_source_name_1">

                                                <input type="hidden" name="income_source_nameByid[]" id="income_source_nameByid_1" value="">
                                            </td>
                                            <td>
                                                <select name="income_name_id[]" id="income_name_id_1"
                                                    onChange="getIncomeName('income_name_id_1',1)" class="form-control">
                                                    <option value="">Select One</option>
                                                    @forelse ($incomeItems as $item)
                                                        <option value="{{ $item->id }}">{{ $item->item_name }}
                                                        </option>
                                                    @empty
                                                        Data Not Found!
                                                    @endforelse
                                                </select>
                                                <input type="hidden" id="income_nameByid_1" name="income_name" value="">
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
                                                <input type="text" name="income_des[]" id="income_des_1"
                                                    class="form-control">
                                            </td>
                                            <td style="width:200px;">
                                                <input type="number" min="1" name="income_amount[]" id="income_amount_1"
                                                    class="form-control" required>
                                                <input type="hidden" id="countRow" value="1">

                                            </td>
                                            <td><a href=""></a></td>

                                        </tr>
                                    </tbody>
                                    <tfoot>

                                        <tr>
                                            <td><a onclick="addRow()" class="btn btn-info btn-block">Add
                                                    Transaction</a></td>
                                            <td><a href="" onClick="getPreviewData()" data-toggle="modal"
                                                    data-target="#modalIncomePreview"
                                                    class="btn btn-success btn-block">Preview</a></td>
                                            <td><a href="{{ route('admin.income.index') }}"
                                                    class="btn btn-danger btn-block">Reset</a></td>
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
                        <select name="income_source[]" id="income_source_${i}"  onchange="getCategoryList('income_source_${i}', 'income_source_id_${i}',${i})"
                            class="form-control">
                            
                            <option value="">Select One</option>
                            <option value="customers">Customer</option>
                            <option value="users">Employee</option>
                            <option value="suppliers">Supplier</option>
                            <option value="others">Others</option>
                        </select>
                    </td>
                    <td>
                        <select name="income_source_id[]" id="income_source_id_${i}" onChange="getSourceName('income_source_${i}',${i})"
                            class="form-control">
                            <option value="">Select One</option>
                        </select>
                        <input style="display: none" class="form-control" type="text" name="income_source_name[]" id="income_source_name_${i}">

                        <input type="hidden" name="income_source_nameByid[]" id="income_source_nameByid_${i}" value="0">
                    </td>
                    <td>
                        <select name="income_name_id[]" id="income_name_id_${i}" onChange="getIncomeName('income_name_id_${i}',${i})" class="form-control">
                            <option value="">Select One</option>
                            @forelse ($incomeItems as $item)
                                <option value="{{ $item->id }}">{{ $item->item_name }}
                                </option>
                            @empty
                                Data Not Found!
                            @endforelse
                        </select>
                        <input type="hidden" id="income_nameByid_${i}" name="income_name" value="">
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
                        <input style="display: none; margin-top:5px" type="text" class="form-control" name="check_number[]" id="check_number_${i}" 
                        placeholder="Enter Check Number">
                    </td>
                    <td style="width:400px;">
                        <input type="text" name="income_des[]" id="income_des_${i}" class="form-control">
                    </td>
                    <td style="width:200px;">
                        <input type="number" min="1" name="income_amount[]" id="income_amount_${i}"  class="form-control" required>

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
            var income_source = $('#' + categoryId + '').val();
            // alert(income_source);
            // console.log(income_source);
            if (income_source == 'others') {
                $('#income_source_name_' + inc + '').show();
                $('#income_source_id_' + inc + '').hide();
            } else {
                $('#income_source_name_' + inc + '').hide();
                $('#income_source_id_' + inc + '').show();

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

        }


        function getPreviewData() {
            $('#preview').html('');
            // var data = $("form").serializeArray()
            // console.log($("form").serializeArray());
            var totalRow = $('#countRow').val();
            var total_amount = 0;
            for (var index = 1; index <= totalRow; index++) {

                var income_source = $('#income_source_' + index + '').val();
                if (income_source == 'others') {
                    var income_source_name = $('#income_source_name_' + index + '').val();
                } else {
                    var income_source_name = $('#income_source_nameByid_' + index + '').val();
                }

                var income_name = $('#income_nameByid_' + index + '').val();
                var transection_type = $('#transection_type_' + index + '').val();
                var income_des = $('#income_des_' + index + '').val();
                var income_amount = $('#income_amount_' + index + '').val();

                total_amount += parseInt(income_amount);

                $('#preview').append(`
                <tr>
                    <td>${income_source}</td>
                    <td>${income_source_name}</td>
                    <td>${income_name}</td>
                    <td>${transection_type}</td>
                    <td style="width:400px;">${income_des}</td>
                    <td class="text-center">${income_amount}</td>

                </tr>
                `);

            }
            $('#total_amount').html(total_amount);

        }

        function getSourceName(source, inc) {
            var income_source = $('#' + source + '').val();
            var income_source_id = $('#income_source_id_' + inc + '').val();

            // alert(income_source + '--' +income_source_id);

            $.ajax({
                type: "get",
                url: "{{ route('admin.income.getDataById') }}",
                data: {
                    income_source,
                    income_source_id
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response.name);

                    $('#income_source_nameByid_' + inc + '').attr('value', response.name);

                }
            });

        }

        function getIncomeName(incomeId, inc) {
            var income_name_id = $('#' + incomeId + '').val();

            // alert(income_source + '--' +income_source_id);

            $.ajax({
                type: "get",
                url: "{{ route('admin.income.getIncomeNameById') }}",
                data: {
                    income_name_id
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response.name);

                    $('#income_nameByid_' + inc + '').attr('value', response.item_name);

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
