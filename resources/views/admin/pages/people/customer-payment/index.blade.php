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
                            <li>
                                <a href="#" data-toggle="modal" data-target="#addSupllierModalForm">
                                    <i class="fa fa-plus"></i> Add Customer Payment </a>
                            </li>
                            <li>
                                <a href="#" data-toggle="modal" data-target="#">
                                    <i class="fa fa-plus"></i> Add/Update Customer Payment by CSV </a>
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
                                    Customer Payment</a>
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
                    <div class="table-responsive">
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
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($data['customer_payment'] as $item)
                                    <tr>
                                        <td class="">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="">{{ $item->customer->name }}</td> </a>
                                        <td class="">{{ $item->payment_amount }}</td>
                                        <td class="">{{ $item->payment_date }}</td>
                                        <td class="">{{ $item->payment_type }}</td>
                                        <td class="">{{ $item->comments }}</td>
                                        <td class="">
                                            <div class="btn-group text-left">
                                                <button type="button"
                                                    class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                    data-toggle="dropdown">Actions <span
                                                        class="caret"></span></button>
                                                <ul class="dropdown-menu pull-right" role="menu">
                                                    <li>
                                                        <a href="{{ route('admin.customer.details', $item->id) }}">
                                                            <i class="fa fa-file"></i>Customer Details
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <a href="" onclick="editSupplier({{ $item->id }})"
                                                            data-toggle="modal" data-target="#modalEditSupplier"
                                                            class="tip" data-original-title="Edit Supplier"> <i
                                                                class="fa fa-edit"> Edit Customer Payment</i></a>
                                                    </li>

                                                    <li>
                                                        <a class="" href="#" onclick="
                                                                var result = confirm('Are you sure you want to delete this record?');
                                                                
                                                                if(result){
                                                                    event.preventDefault();
                                                                    document.getElementById('delete-form-{{ $item->id }}').submit();
                                                                }">
                                                            <i class="fa fa-trash-o"> Customer Payment Delete</i>
                                                        </a>
                                                        <form method="POST" id="delete-form-{{ $item->id }}"
                                                            action="{{ route('admin.customers-payment.destroy', [$item->id]) }}">
                                                            {{ csrf_field() }}
                                                            <input type="hidden" name="_method" value="DELETE">
                                                        </form>
                                                    </li>

                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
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
                                    <input type="text" name="amount" id="amount" class="form-control validate" required>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="date">Payment Date</label>
                                    <input type="date" name="date" id="date" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="payment_type">Payment Type</label>
                                    <select name="payment_type" id="payment_type" class="form-control">
                                        <option value="Cash">Cash</option>
                                        <option value="Check">Check</option>
                                        <option value="Bkash">Bkash</option>
                                        <option value="Rocket">Rocket</option>
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="comment">Comment</label>
                                    <input type="text" name="comment" id="comment" class="form-control validate">
                                </div>

                                
                    <div class="modal-footer">
                        <input type="submit" name="add_supplier" value="Add Customer Payment" class="btn btn-primary">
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
        function editSupplier(cuspId) {
            //console.log(supId);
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
                    console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }
        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });
        });
    </script>

    <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
@endpush
