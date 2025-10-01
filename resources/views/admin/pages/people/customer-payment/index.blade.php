@extends('admin.layouts.master')
@section('title')
    Customer Payment List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Customer Payment</a></li>
                <li class="active">Customer Payment List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Customer Payment
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('customers-payment-create')
                                <li>
                                    <a href="#" data-toggle="modal" data-target="#addSupllierModalForm">
                                        <i class="fa fa-plus"></i>Add Customer Payment </a>
                                </li>
                            @endcan
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-excel-o"></i>Export to Excel file
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-pdf-o"></i>Download to Pdf file
                                </a>
                            </li>
                            <li class="divider"></li>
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
                    <div class="">
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>
                                        SL
                                    </th>
                                    <th>Customer Name</th>
                                    <th>Amount</th>
                                    <th>Payment Date</th>
                                    <th>Payment Type</th>
                                    <th>Comment</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data['customer_payment'] as $item)
                                    @if ($item->customer)
                                        <tr>
                                            <td class="">
                                                {{ $loop->iteration }}
                                            </td>
                                            <td class="">{{ $item->customer->name }}</td> </a>
                                            <td class="">{{ $item->amount }}</td>
                                            <td class="">{{ $item->date }}</td>
                                            <td class="">
                                                @if ($item->paid_by == 'CC')
                                                    {{ 'Credit Card' }} <br>
                                                    <small>Card No: {{ $item->pcc_no }}</small><br>
                                                    <small>Holder Name: {{ $item->pcc_holder }}</small><br>
                                                    <small>Phone: {{ $item->phone }}</small><br>
                                                @elseif($item->paid_by == 'Bkash' || $item->paid_by == 'Nagad' || $item->paid_by == 'Rocket')
                                                    {{ $item->paid_by }} <br>
                                                    <small>({{ $item->mobile_banking }})</small><br>
                                                @elseif($item->paid_by == 'Cheque')
                                                    {{ $item->paid_by }} <br>
                                                    <small>({{ $item->cheque_no }})</small><br>
                                                @else
                                                    {{ $item->paid_by }}
                                                @endif
                                            </td>
                                            <td class="">{!! $item->note !!}</td>
                                            <td class="">
                                                <div class="btn-group text-left">
                                                    <button type="button"
                                                        class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                        data-toggle="dropdown">Actions <span class="caret"></span></button>
                                                    <ul class="dropdown-menu pull-right" role="menu">
                                                        <li>
                                                            <a
                                                                href="{{ route('admin.customer.details', $item->customer_id) }}">
                                                                <i class="fa fa-file-text-o"></i>Customer Details
                                                            </a>
                                                        </li>
                                                        @if (!$item->sales_id)
                                                            <li>
                                                                <a href=""
                                                                    onclick="editCustomer({{ $item->id }})"
                                                                    data-toggle="modal" data-target="#modalEditSupplier"
                                                                    class="tip" data-original-title="Edit Supplier"> <i
                                                                        class="fa fa-edit"> Edit Customer Payment</i></a>
                                                            </li>
                                                        @endif
                                                        @can('customers-payment-delete')
                                                            <li>
                                                                <a class="" href="#"
                                                                    onclick="
                                                                    var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $item->id }}').submit(); }">
                                                                    <i class="fa fa-trash-o"> Customer Payment Delete</i>
                                                                </a>
                                                                <form method="POST" id="delete-form-{{ $item->id }}"
                                                                    action="{{ route('admin.customers-payment.destroy', [$item->id]) }}">
                                                                    {{ csrf_field() }}
                                                                    <input type="hidden" name="_method" value="DELETE">
                                                                </form>
                                                            </li>
                                                        @endcan
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-md-6"></div>
                        <div class="text-right col-sm-6 col-md-6"> {{ $data['customer_payment']->links() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Start Insert Modal --}}
    <div class="modal fade" id="addSupllierModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Customer Payment</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>
                <form action="{{ route('admin.customers-payment.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="customer">Customer Name</label>
                                    <select name="customer" id="customer" class="form-control">
                                        <option value="">Select Customer</option>
                                        @foreach ($data['customer'] as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="amount">Amount</label>
                                    <input type="number" name="amount" id="amount" class="form-control validate"
                                        required>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="date">Payment Date</label>
                                    <input type="date" name="date" id="date" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="payment_type">Payment
                                        Type</label>
                                    <select name="paid_by" id="paid_by" class="form-control" onchange="payingBy()">
                                        <option value="cash">Cash</option>
                                        <option value="Online">Online Payment</option>
                                        <option value="Bkash">Bkash</option>
                                        <option value="Nagad">Nagad</option>
                                        <option value="Rocket">Rocket</option>
                                        <option value="gift_card">Gift Card</option>
                                        <option value="CC">Credit Card</option>
                                        <option value="Cheque">Cheque</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <span id="credit_card"></span>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="comment">Comment</label>
                                    <input type="text" name="comment" id="comment" class="form-control validate">
                                </div>


                                <div class="modal-footer">
                                    <input type="submit" name="add_supplier" value="Add Customer Payment"
                                        class="btn btn-primary">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="modal-footer">
                        <input type="submit" name="add_supplier" value="Add Supplier" class="btn btn-primary">
                    </div> --}}
                </form>
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    {{-- Start Users List Modal --}}
    {{-- <div class="modal fade" id="modalEditForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">List Users</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div id="UpdateSupplierFormModal">

                </div>

            </div>
        </div>
    </div> --}}

    {{-- End Users List Modal --}}

    {{-- Start Add Users Modal --}}
    {{-- <div class="modal fade" id="modalAddUser" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Users</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div id="UpdateSupplierFormModal">

                </div>

            </div>
        </div>
    </div> --}}

    {{-- End Add Users Modal --}}

    {{-- Start Edit Supplier Modal --}}
    <div class="modal fade" id="modalEditSupplier" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">

            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Edit Customer Payment</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div id="UpdateSupplierFormModal">

                </div>

            </div>
        </div>
    </div>

    {{-- End Edit Supplier Modal --}}
@endsection
@push('scripts')
    <script>
        //Edit Supplier
        function editCustomer(cuspId) {
            // console.log(cuspId);
            $.ajax({
                    url: '{{ URL::route('admin.customers-payment.edit', 'cuspId') }}',
                    type: 'GET',
                    data: {
                        id: cuspId
                    },

                })

                .done(function(data) {

                    // $("#slug").val(data.slug);
                    // $("#show_image").html(
                    //     `<img src="admin/images/brand/${data.image}" width="100" class="img-fluid img-thumbnail">`);

                    $("#UpdateSupplierFormModal").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function payingBy() {
            var paid_by = document.getElementById('paid_by').value;
            // alert(paid_by);
            var ht = '';
            if (paid_by == 'CC') {
                ht = `<div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input name="pcc_no" type="number" id="pcc_no_1" class="form-control" placeholder="Credit Card No" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">

                            <input name="pcc_holder" type="text" id="pcc_holder_1" class="form-control" placeholder="Holder Name" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">

                            <input name="phone" type="number" id="phone" class="form-control" placeholder="Phone Number" required>
                        </div>
                    </div>
                </div>`;
                $("#payment_method").hide();
                $("#credit_card").html(ht);
            } else if (paid_by == 'Cheque') {
                ht = `<div class="form-group"><label for="cheque_no_1">Cheque No</label>
                <input name="cheque_no" type="number" id="cheque_no" class="form-control cheque_no" required placeholder="Enter Cheque Number">
                            </div>`;
                $("#credit_card").html(ht);
            } else if (paid_by == 'Bkash' || paid_by == 'Nagad' || paid_by == 'Rocket') {
                ht = `<div class="form-group"><label for="mobile_banking">Transaction No</label>
                <input name="mobile_banking" type="number" id="mobile_banking" class="form-control" required placeholder="Enter Transaction Number">
                            </div>`;
                $("#credit_card").html(ht);
            } else {
                ht = '';
                $("#credit_card").html(ht);
            }
        }

        function editPayingBy() {
            var paid_by = document.getElementById('edit_paid_by').value;
            // alert(paid_by);
            var ht = '';
            if (paid_by == 'CC') {
                ht = ` <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="pcc_no" type="number" id="pcc_no_1" class="form-control" placeholder="Credit Card No" value="" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">

                                <input name="pcc_holder" type="text" id="pcc_holder_1" class="form-control" placeholder="Holder Name" value="" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">

                                <input name="phone" type="number" id="phone" class="form-control" placeholder="Phone Number" value="" required>
                            </div>
                        </div>
                        </div>`;

                $("#edit_payment_method").hide();
                $("#edit_credit_card").html(ht);
            } else if (paid_by == 'Cheque') {
                ht = `<div class="form-group"><label for="cheque_no_1">Cheque No</label>
                <input name="cheque_no" type="number" id="cheque_no" class="form-control cheque_no" value="" required placeholder="Enter Cheque Number">
                            </div>`;
                $("#edit_payment_method").hide();
                $("#edit_credit_card").html(ht);
            } else if (paid_by == 'Bkash' || paid_by == 'Nagad' || paid_by == 'Rocket') {
                ht = `<div class="form-group"><label for="mobile_banking">Transaction No</label>
                <input name="mobile_banking" type="number" id="mobile_banking" class="form-control" value="" required placeholder="Enter Transaction Number">
                            </div>`;
                $("#edit_payment_method").hide();
                $("#edit_credit_card").html(ht);
            } else {
                ht = '';
                $("#edit_payment_method").hide();
                $("#edit_credit_card").html(ht);
            }
        }

        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });
        });
    </script>
@endpush
