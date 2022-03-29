@extends('admin.layouts.master')
@section('title')
    Customer List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Customers</a></li>
                <li class="active">List Customers</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Customers
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="#" data-toggle="modal" data-target="#modalCustomerADD">
                                    <i class="fa fa-plus"></i> Add Customers </a>
                            </li>
                            <li>
                                <a href="#" data-toggle="modal" data-target="#">
                                    <i class="fa fa-plus"></i> Add/Update Customers by CSV </a>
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
                                    Customers </a>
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
                                        SL
                                    </th>
                                    <th>Company</th>
                                    <th>Name</th>
                                    <th>Email Address</th>
                                    <th>Phone</th>
                                    <th>Price Group</th>
                                    <th>Customer Group</th>
                                    <th>Vat Number</th>
                                    <th>GST Number</th>
                                    <th>Deposit</th>
                                    <th>Award Points</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($customers as $customer)
                                    <tr>
                                        <td class="">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="">Ambrela</td></a>
                                        <td class="">{{ $customer->name }}</td>
                                        <td class="">{{ $customer->email }}</td>
                                        <td class="">{{ $customer->phone }}</td>
                                        <td class="">Retailer</td>
                                        <td class="">Gold</td>
                                        <td class="">12345</td>
                                        <td class="">54321</td>
                                        <td class="">1 Cr</td>
                                        <td class="">500 points</td>
                                        <td class="">
                                            <div class="btn-group text-left">
                                                <button type="button"
                                                    class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                    data-toggle="dropdown">Actions <span
                                                        class="caret"></span></button>
                                                <ul class="dropdown-menu pull-right" role="menu">
                                                    <li>
                                                        <a href="{{ route('admin.customer.details',$customer->id) }}">
                                                            <i class="fa fa-file"></i> Customer Details
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <a href="" onClick="editCustomerModal({{ $customer->id }})"
                                                            data-toggle="modal" data-target="#modalCustomerEditForm">
                                                            <i class="fa fa-edit"></i>Edit Customer
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <a class="" href="#" onclick="
                                                            var result = confirm('Are you sure you want to delete this record?');
                                                            if(result){
                                                            event.preventDefault();
                                                            document.getElementById('delete-form-{{ $customer->id }}').submit();
                                                            }">
                                                            <i class="fa fa-trash-o"></i> Delete Customer
                                                        </a>
                                                        <form method="POST" id="delete-form-{{ $customer->id }}"
                                                            action="{{ route('admin.customers.destroy', [$customer->id]) }}">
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
    <div class="modal fade" id="modalCustomerADD" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Customer</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>
                <form action="{{ route('admin.customers.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label for="">Customer Group</label>
                                    <select name="" id="type" class="form-control">
                                        <option value="retailer">Gold</option>
                                        <option value="wholesaler">Sliver</option>
                                        <option value="shop">Platinum</option>
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label for="">Company</label>
                                    <input type="text" id="" name="" class="form-control validate" placeholder="Company">
                                </div>
                                <div class="md-form mb-4">
                                    <label for="name">Name</label> <span style="color:red">*</span>
                                    <input type="text" name="name" id="name" class="form-control validate"
                                        placeholder="Name" required>
                                </div>
                                {{-- <div class="md-form mb-4">
                                    <label for="">Vat Number</label>
                                    <input type="text" name="" class="form-control validate">
                                </div>
                                <div class="md-form mb-4">
                                    <label for="">GST Number</label>
                                    <input type="text" name="" class="form-control validate">
                                </div> --}}
                                <div class="md-form mb-4">
                                    <label for="email">Email Address</label> <span style="color:red">*</span>
                                    <input type="email" name="email" id="email" class="form-control validate"
                                        placeholder="Email" required>
                                </div>
                                <div class="md-form mb-4">
                                    <label for="phone">Phone</label> <span style="color:red">*</span>
                                    <input type="text" name="phone" id="phone" class="form-control validate"
                                        placeholder="Phone" required>
                                </div>
                                <div class="md-form mb-4">
                                    <label for="password">Password</label>
                                    <input type="password" name="password" id="password" class="form-control validate"
                                        value="" placeholder="Password">
                                </div>

                            </div>
                            <div class="col-md-6">
                                {{-- <div class="md-form mb-4">
                                    <label for="type">Price Group</label>
                                    <select name="type" id="type" class="form-control">
                                        <option value="retailer">Retailer</option>
                                        <option value="wholesaler">Wholesaler</option>
                                        <option value="shop">Shop</option>
                                    </select>
                                </div> --}}
                                <div class="md-form mb-4">
                                    <label for="country">Country</label>
                                    <input type="text" name="country" class="form-control validate" value="Bangladesh"
                                        readonly>
                                </div>

                                <div class="md-form mb-4">
                                    <label for="address">Address</label> <span style="color:red">*</span>
                                    <input type="text" name="address" id="address" Class="form-control validate"
                                        placeholder="Address" required>
                                </div>
                                <div class="md-form mb-4">
                                    <label for="divison">Divison</label> <span style="color:red">*</span>
                                    <select class="form-control" name="divisons" id="divison_id" onChange="getDistrict()">
                                        <option value="">Select Divison</option>
                                        @foreach ($divisons as $item)
                                            <option value="{{ $item->id }}">{{ $item->division_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label for="district_id">District</label> <span style="color:red">*</span>
                                    <span id="dist">
                                        <select class="form-control">
                                            <option value="">Select District </option>
                                        </select>
                                    </span>
                                    <span id="district"></span>
                                </div>
                                <div class="md-form mb-4">
                                    <label for="state">Area</label> <span style="color:red">*</span>
                                    <span id="ar">
                                        <select class="form-control">
                                            <option value="">Select Area</option>
                                        </select>
                                    </span>
                                    <span id="area"></span>
                                </div>

                                <div class="md-form mb-4">
                                    <label for="zip">Postal Code</label>
                                    <input type="text" name="zip" class="form-control validate" placeholder="Zip Code">
                                </div>

                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-primary">Add Customer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}


    {{-- Start Edit Modal --}}
    <div class="modal fade" id="modalCustomerEditForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Customer</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                {{-- Start Update Modal --}}
                <div id="UpdateCustomerFormModal">
                </div>

                {{-- End Update Modal --}}
            </div>
        </div>
    </div>
    {{-- End Edit Modal --}}
@endsection
@push('scripts')
    <script>
        function editCustomerModal(customerId) {
            console.log(customerId);
            $.ajax({
                    url: '{{ URL::route('admin.customers.edit', 'customerId') }}',
                    type: 'GET',
                    data: {
                        id: customerId
                    },

                })

                .done(function(data) {

                    $("#UpdateCustomerFormModal").html(data.html);
                    // console.log(data);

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

        function getDistrict() {
            var division_id = $('#divison_id').val();
            // console.log(division_id); 
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getDistrict') }}",
                data: {
                    division_id
                },
                dataType: "json",
                success: function(response) {
                    console.log(response.districts);
                    var ht = `<select class="form-control" id="district_id" name="district_id" onChange="getArea()">
                        <option value="">Selecet District</option>`;
                    $.each(response.districts, function(key, value) {
                        ht += `<option value="${value.id}">${value.district_name}</option>`;
                        // console.log(value);
                    });
                    ht += `</select>`;
                    $('#dist').hide();
                    $('#district').html(ht);

                }
            });
        }

        function getArea() {
            var district_id = $('#district_id').val();
            console.log(district_id);
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function(response) {
                    console.log(response.area);
                    var ht = `<select class="form-control" name="area_id" >`;
                    $.each(response.area, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        console.log(value);
                    });
                    ht += `</select>`;
                    $('#ar').hide();
                    $('#area').html(ht);

                }
            });
        }

        function getDistrictModal() {
            var division_id = $('#divison_id_modal').val();
            // console.log(division_id_modal); 
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getDistrict') }}",
                data: {
                    division_id
                },
                dataType: "json",
                success: function(response) {
                    console.log(response.districts);
                    var ht = `<select class="form-control" id="district_id_modal" name="district_id" onChange="getAreaModal()">
                        <option value="">Selecet District</option>`;
                    $.each(response.districts, function(key, value) {
                        ht += `<option value="${value.id}">${value.district_name}</option>`;
                        // console.log(value);
                    });
                    ht += `</select>`;
                    $('#dist_modal').hide();
                    $('#district_modal').html(ht);

                }
            });
        }


        function getAreaModal() {
            var district_id = $('#district_id_modal').val();
            console.log(district_id_modal);
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function(response) {
                    console.log(response.area);
                    var ht = `<select class="form-control" name="area_id" >
                    <option value="">Selecet District</option>`;
                    $.each(response.area, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        console.log(value);
                    });
                    ht += `</select>`;
                    $('#ar_modal').hide();
                    $('#area_modal').html(ht);

                }
            });
        }
    </script>
    <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
@endpush
