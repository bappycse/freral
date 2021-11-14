@extends('admin.layouts.master')
@section('title')
    Supplier List
@endsection
@section('content')
<div class="row">
    <div class="col-sm-12 col-md-12">
        <ul class="breadcrumb">
            <li><a href="#">Home</a></li><li><a href="#">Products</a></li><li class="active">Print Barcodes</li><li class="right_log hidden-xs">
                Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11  )</span>                            </li>
        </ul>
    </div>
</div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Supplier
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="#" data-toggle="modal" data-target="#modalSubscriptionForm">
                                    <i class="fa fa-plus"></i> Add Supplier </a>
                            </li>
                            <li>
                                <a href="#" data-toggle="modal" data-target="#">
                                    <i class="fa fa-plus"></i> Add/Update Supplier by CSV </a>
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
                                    Supplier </a>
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
                                    <th style="min-width:30px; width: 30px; text-align: center;">
                                        <input class="checkbox checkth" type="checkbox" name="check" />
                                    </th>
                                    <th>Company</th>
                                    <th>Name</th>
                                    <th>Email Address</th>
                                    <th>Phone</th>
                                    <th>City</th>
                                    <th>Country</th>
                                    <th>Vat Number</th>
                                    <th>GST Number</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($suppliers as $supplier)
                                    <tr>
                                        <td class="">
                                            <div class="text-center">
                                                <div class="icheckbox_square-blue" style="position: relative;"
                                                    aria-checked="false" aria-disabled="false">
                                                    <input class="checkbox multi-select input-xs" type="checkbox"
                                                        name="val[]" value="110"
                                                        style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;">
                                                    <ins class="iCheck-helper"
                                                        style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;">
                                                    </ins>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="">{{ $supplier->company }}</td> </a>
                                        <td class="">{{ $supplier->name }}</td>
                                        <td class="">{{ $supplier->email }}</td>
                                        <td class="">{{ $supplier->phone }}</td>
                                        <td class="">{{ $supplier->city }}</td>
                                        <td class="">{{ $supplier->country }}</td>
                                        <td class="">{{ $supplier->vat }}</td>
                                        <td class="">{{ $supplier->gst }}</td>
                                        <td class="">
                                            <div class="text-center">


                                                <a class="tip" title=""
                                                    href="{{ route('admin.product_list') }}"
                                                    data-original-title="List Products">

                                                    <i class="fa fa-list"> </i>
                                                </a>

                                                <a href="" onclick="listUsers()" data-toggle="modal"
                                                    data-target="#modalEditForm" class="tip"
                                                    data-original-title="List Users"><i class="fa fa-users"></i></a>

                                                <a href="" onclick="addUsers()" data-toggle="modal"
                                                    data-target="#modalAddUser" class="tip"
                                                    data-original-title="Add User"> <i class="fa fa-plus-circle"> </i></a>

                                                <a href="" onclick="editSupplier({{ $supplier->id }})" data-toggle="modal"
                                                    data-target="#modalEditSupplier" class="tip"
                                                    data-original-title="Edit Supplier"> <i class="fa fa-edit"></i></a>

                                                <a class="" href="#" onclick="
                                                        var result = confirm('Are you sure you want to delete this record?');
                                                        
                                                        if(result){
                                                            event.preventDefault();
                                                            document.getElementById('delete-form-{{ $supplier->id }}').submit();
                                                        }">
                                                    <i class="fa fa-trash-o"></i>
                                                </a>
                                                <form method="POST" id="delete-form-{{ $supplier->id }}"
                                                    action="{{ route('admin.suppliers.destroy', [$supplier->id]) }}">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" name="_method" value="DELETE">
                                                </form>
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
    <div class="modal fade" id="modalSubscriptionForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add SUpplier</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>
                <form action="{{ route('admin.suppliers.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body mx-3 col-md-6">
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="company">Company</label>
                            <input type="text" id="company" name="company" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="name">Name</label>
                            <input type="text" name="name" id="name" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="vat">VAT Number</label>
                            <input type="text" name="vat" id="vat" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="gst">GST Number</label>
                            <input type="text" name="gst" id="gst" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="email">Email</label>
                            <input type="email" name="email" id="email" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="phone">Phone</label>
                            <input type="text" name="phone" id="phone" class="form-control validate">
                        </div>

                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="address">Addres</label>
                            <input type="text" name="address" id="address" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="city">City</label>
                            <input type="text" name="city" id="city" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="state">State</label>
                            <input type="text" name="state" id="state" class="form-control validate">
                        </div>
                    </div>

                    <div class="modal-body mx-3 col-md-6">
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="postal">Postal Code</label>
                            <input type="text" name="postal" id="postal" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="country">Country</label>
                            <input type="text" name="country" id="country" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="field_1">Supplier Custom Field 1</label>
                            <input type="text" name="field_1" id="field_1" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="field_2">Supplier Custom Field 2</label>
                            <input type="text" name="field_2" id="field_2" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="field_3">Supplier Custom Field 3</label>
                            <input type="text" name="field_3" id="field_3" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="field_4">Supplier Custom Field 4</label>
                            <input type="text" name="field_4" id="field_4" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="field_5">Supplier Custom Field 5</label>
                            <input type="text" name="field_5" id="field_5" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="field_6">Supplier Custom Field 6</label>
                            <input type="text" name="field_6" id="field_6" class="form-control validate">
                        </div>
                    </div>

                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary">Add Supplier</button>
                    </div>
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

                <div id="UpdateFormModal">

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

                <div id="UpdateFormModal">

                </div>

            </div>
        </div>
    </div> --}}

    {{-- End Add Users Modal --}}

    {{-- Start Edit Supplier Modal --}}
    <div class="modal fade" id="modalEditSupplier" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Edit Supplier</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div id="UpdateFormModal">

                </div>

            </div>
        </div>
    </div>

    {{-- End Edit Supplier Modal --}}


@endsection
@push('scripts')


    <script>
        //Edit Supplier
        function editSupplier(supId) {
            //console.log(supId);
            $.ajax({
                    url: '{{ URL::route('admin.suppliers.edit', 'supId') }}',
                    type: 'GET',
                    data: {
                        id: supId
                    },

                })

                .done(function(data) {

                    // $("#slug").val(data.slug);
                    // $("#show_image").html(
                    //     `<img src="admin/images/brand/${data.image}" width="100" class="img-fluid img-thumbnail">`);

                    $("#UpdateFormModal").html(data.html);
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

            new $.fn.dataTable.FixedHeader(table);
        });
    </script>
@endpush
