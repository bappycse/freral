@extends('admin.layouts.master')
@section('title')
    Supplier Payment List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Supplier Payment</a></li>
                <li class="active">Supplier Payment List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Supplier Payment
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
                                    <i class="fa fa-plus"></i> Add Supplier Payment </a>
                            </li>
                            <li>
                                <a href="#" data-toggle="modal" data-target="#">
                                    <i class="fa fa-plus"></i> Add/Update Supplier Payment by CSV </a>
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
                                    Supplier Payment</a>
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
                    <div id="DOData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                        <table id="example" class="table table-bordered table-hover table-striped table-condensed dataTable"
                            aria-describedby="DOData_info">
                            <thead>
                                <tr>
                                    <th>
                                        SL
                                    </th>
                                    <th>Payment Date</th>
                                    <th>Supplier Name</th>
                                    <th>Amount</th>
                                    <th>Payment Type</th>
                                    <th>Comment</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($data['supplier_paayment'] as $item)
                                    <tr>
                                        <td class="">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="">{{ $item->date }}</td>
                                        <td class="">{{ $item->supplier->name }}</td> </a>
                                        <td class="text-right">{{ $item->amount }}</td>
                                        <td class="">
                                            @if ($item->paid_by == 'CC')
                                            {{ 'Credit Card' }} <br>
                                            <small>Card No: {{ $item->pcc_no }}</small><br>
                                            <small>Holder Name: {{ $item->pcc_holder }}</small><br>
                                            <small>Phone: {{ $item->phone }}</small><br>

                                            @elseif( $item->paid_by == 'Bkash' || $item->paid_by == 'Nagad' || $item->paid_by == 'Rocket' )
                                            {{ $item->paid_by }} <br>
                                            <small>({{ $item->mobile_banking }})</small><br>

                                            @elseif(  $item->paid_by == 'Cheque'  )
                                            {{ $item->paid_by }} <br>
                                            <small>({{ $item->cheque_no }})</small><br>

                                            @else
                                                {{ $item->paid_by }}
                                            
                                            @endif
                                            
                                        </td>
                                        <td class="">{{ $item->note }}</td>
                                        <td class="">
                                            <div class="btn-group text-left">
                                                <button type="button"
                                                    class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                    data-toggle="dropdown">Actions <span
                                                        class="caret"></span></button>
                                                <ul class="dropdown-menu pull-right" role="menu">
                                                    <li>
                                                        <a href="{{ route('admin.supplier.details', $item->id) }}">
                                                            <i class="fa fa-file"></i>Supplier Details
                                                        </a>
                                                    </li>
                                                    @if (!$item->purchase_id)
                                                    <li>
                                                        <a href="" onclick="editSupplier({{ $item->id }})"
                                                            data-toggle="modal" data-target="#modalEditSupplier"
                                                            class="tip" data-original-title="Edit Supplier"> <i
                                                                class="fa fa-edit"> Edit Supplier Payment</i></a>
                                                    </li>
                                                    @endif
                                                    <li>
                                                        <a class="" href="#" onclick="
                                                                var result = confirm('Are you sure you want to delete this record?');
                                                                
                                                                if(result){
                                                                    event.preventDefault();
                                                                    document.getElementById('delete-form-{{ $item->id }}').submit();
                                                                }">
                                                            <i class="fa fa-trash-o"> Supplier Payment Delete</i>
                                                        </a>
                                                        <form method="POST" id="delete-form-{{ $item->id }}"
                                                            action="{{ route('admin.supplier-payment.destroy', [$item->id]) }}">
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
                    <h4 class="modal-title w-100 font-weight-bold">Add Supplier Payment</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>
                <form action="{{ route('admin.supplier-payment.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="supplier">Supplier Name</label>
                                    <select name="supplier" id="supplier" class="form-control">
                                        <option value="">Select Supplier</option>
                                        @foreach ($data['supplier'] as $item)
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
                                    <select name="paid_by" id="paid_by" class="form-control"
                                    onchange="payingBy()">
                                    <option value="cash">Cash</option>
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
                        <input type="submit" name="add_supplier" value="Add Supplier" class="btn btn-primary">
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
                    <h4 class="modal-title w-100 font-weight-bold">Edit Supplier Payment</h4>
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
        function editSupplier(suppId) {
            //console.log(supId);
            $.ajax({
                    url: '{{ URL::route('admin.supplier-payment.edit', 'suppId') }}',
                    type: 'GET',
                    data: {
                        id: suppId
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
            } else if(paid_by == 'Cheque'){
                ht = `<div class="form-group"><label for="cheque_no_1">Cheque No</label>   
                <input name="cheque_no" type="number" id="cheque_no" class="form-control cheque_no" required placeholder="Enter Cheque Number">
                            </div>`;
                            $("#credit_card").html(ht);
            }else if(paid_by == 'Bkash' || paid_by == 'Nagad' || paid_by == 'Rocket'){
                ht = `<div class="form-group"><label for="mobile_banking">Transaction No</label>   
                <input name="mobile_banking" type="number" id="mobile_banking" class="form-control" required placeholder="Enter Transaction Number">
                            </div>`;
                            $("#credit_card").html(ht);
            }else{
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
    </script>
    <script>
         $(document).ready(function() {
            var table = $('#example').DataTable({
                alert('opsss');
                responsive: true
            });

        });
    </script>
    <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>

@endpush
