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
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('customers-create')
                                <li>
                                    <a href="#" data-toggle="modal" data-target="#modalCustomerADD">
                                        <i class="fa fa-plus"></i>Add Customers </a>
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
                    <div id="form" style="display: {{ request()->search == '1' ? 'block' : 'none' }};">

                        <form action="{{ route('admin.customers.index') }}" method="GET" accept-charset="utf-8">
                            <input type="hidden" name="search" value="1">

                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="add_customer">Name</label>
                                        <input type="text" class="form-control" name="name"
                                            value="{{ request()->name }}"
                                            id="add_customer"placeholder="Enter Customers Name " autocomplete="on">

                                        <input type="hidden" id="customer_id" name="customer_id"
                                            value="{{ request()->customer_id }}">


                                    </div>
                                </div>


                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input type="email" name="email" value="{{ request()->email }}"
                                            class="form-control" id="email">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="phone">Phone</label>
                                        <input type="text" name="phone" value="{{ request()->phone }}"
                                            class="form-control" id="phone">
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label for="sub">&nbsp;</label>
                                        <input type="submit" id="sub" name="submit_report" value="Submit"
                                            class="form-control btn btn-primary input-xs">
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>

                    @include('admin.alert_message')
                    <div class="table-responsive">
                        <table id="examplee" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th style="min-width:30px; width: 30px; text-align: center;">
                                        SL
                                    </th>
                                    <th>Name</th>
                                    <th>Email Address</th>
                                    <th>Phone</th>
                                    {{-- <th>Price Group</th>
                                    <th>Customer Group</th>
                                    <th>Vat Number</th>
                                    <th>GST Number</th>
                                    <th>Deposit</th>
                                    <th>Award Points</th> --}}
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($customers as $customer)
                                    <tr>
                                        <td class="">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td onClick="showCustomerModal({{ $customer->id }})" data-toggle="modal"
                                            data-target="#customerModalView" tabindex="-1">
                                            {{ $customer->name }}</td>
                                        <td onClick="showCustomerModal({{ $customer->id }})" data-toggle="modal"
                                            data-target="#customerModalView" tabindex="-1">{{ $customer->email }}</td>
                                        <td onClick="showCustomerModal({{ $customer->id }})" data-toggle="modal"
                                            data-target="#customerModalView" tabindex="-1">{{ $customer->phone }}</td>
                                        {{-- <td class="">Retailer</td>
                                        <td class="">Gold</td>
                                        <td class="">12345</td>
                                        <td class="">54321</td>
                                        <td class="">1 Cr</td>
                                        <td class="">500 points</td> --}}
                                        <td class="text-center">
                                            @if ($customer->status == 0)
                                                <span onclick="getCustomerID({{ $customer->id }})" data-toggle="modal"
                                                    data-target="#activeModal" class="row_status label label-danger">
                                                    <i class="fa fa-close"></i>&nbsp;{{ 'Deactive' }}
                                                </span>
                                            @elseif ($customer->status == 1)
                                                <span onclick="getCustomerID({{ $customer->id }})" data-toggle="modal"
                                                    data-target="#deactiveModal" class="row_status label label-success">
                                                    <i class="fa fa-check"></i>&nbsp;{{ 'Active' }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="">
                                            <div class="btn-group text-left">
                                                <button type="button"
                                                    class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                    data-toggle="dropdown">Actions <span class="caret"></span></button>
                                                <ul class="dropdown-menu pull-right" role="menu">
                                                    <li>
                                                        <a href="{{ route('admin.customer.details', $customer->id) }}">
                                                            <i class="fa fa-file-text-o"></i> Customer Details
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <a
                                                            href="{{ route('admin.customer.sale_products_report', $customer->id) }}">
                                                            <i class="fa fa-file-text-o"></i> Sales Products List
                                                        </a>
                                                    </li>
                                                    @can('customers-edit')
                                                        <li>
                                                            <a href=""
                                                                onClick="editCustomerModal({{ $customer->id }})"
                                                                data-toggle="modal" data-target="#modalCustomerEditForm">
                                                                <i class="fa fa-edit"></i>Edit Customer
                                                            </a>
                                                        </li>
                                                    @endcan
                                                    @can('customers-delete')
                                                        <li>
                                                            <a class="" href="#"
                                                                onclick="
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
                                                        @endcan
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="row">
                                <div class="col-sm-6 col-md-6"></div>
                                <div class="text-right col-sm-6 col-md-6"> {{ $customers->links() }}</div>
                            </div>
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
                                        <label for="name">Name</label>
                                        <input type="text" name="name" id="name" class="form-control validate"
                                            placeholder="Name" required>
                                        @error('name')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="md-form mb-4">
                                        <label for="email">Email Address</label>
                                        <input type="email" name="email" id="email" class="form-control validate"
                                            placeholder="Email">
                                        <span id="email_error"></span>
                                        @error('email')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="md-form mb-4">
                                        <label for="phone">Phone</label>
                                        <input type="text" name="phone" id="phone" class="form-control validate"
                                            placeholder="Phone" required>
                                        <span id="phone_error"></span>
                                        @error('phone')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="md-form mb-4">
                                        <label for="password">Password</label>
                                        <input type="password" name="password" id="password" class="form-control validate"
                                            value="" placeholder="Password">
                                    </div>

                                </div>
                                <div class="col-md-6">

                                    <div class="md-form mb-4">
                                        <label for="address">Address</label>
                                        <input type="text" name="address" id="address" Class="form-control validate"
                                            placeholder="Address" required>
                                        @error('address')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="md-form mb-4">
                                        <label for="district_id">District</label>
                                        <select class="form-control" name="district_id" id="district_id"
                                            onChange="getArea()" required>
                                            <option value="">Select District</option>
                                            @foreach ($districts as $item)
                                                <option value="{{ $item->id }}">{{ $item->district_name }}</option>
                                            @endforeach
                                        </select>
                                        @error('district_id')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="md-form mb-4">
                                        <label for="state">Area</label>
                                        <span id="ar">
                                            <select class="form-control" id="area_id" name="area_name">
                                                <option value="">Select Area</option>
                                            </select>
                                        </span>
                                        <span id="area"></span>
                                        @error('area_name')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="md-form mb-4">
                                        <label for="zip">Postal Code</label>
                                        <input type="text" name="zip" class="form-control validate"
                                            placeholder="Zip Code">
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
                        <h4 class="modal-title w-100 font-weight-bold">Update Customer Information</h4>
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
        {{-- Start Show Modal --}}
        <div class="modal fade" id="customerModalView" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <span id="customer_details_content"></span>
                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('.tip').tooltip();
                        });
                    </script>
                </div>
            </div>
        </div>

        </div>
        <div class="modal fade" id="deactiveModal" tabindex="-1" role="dialog" aria-labelledby="deactiveModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 font-weight-bold">Deactive</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    {{-- Start  Deactive --}}
                    <form action="{{ route('admin.customer.status') }}" method="post">
                        @csrf
                        <input type="hidden" name="customer_id" id="deactive_customer_id" value="">
                        <div class="modal-body">
                            <p>Are you sure to deactivate the customer?</p>
                            <div class="form-group">
                                <label class="checkbox" for="status">
                                    <input type="checkbox" name="status" value="0" checked> Yes
                                </label>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <input type="submit" value="Deactivate" class="btn btn-primary">
                        </div>
                    </form>
                    {{-- End  Deactive --}}
                </div>
            </div>
        </div>
        <div class="modal fade" id="activeModal" tabindex="-1" role="dialog" aria-labelledby="activeModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 font-weight-bold">Active</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    {{-- Start  Deactive --}}
                    <form action="{{ route('admin.customer.status') }}" method="post">
                        @csrf
                        <input type="hidden" name="customer_id" id="active_customer_id" value="">
                        <div class="modal-body">
                            <p>Are you sure to activate the customer?</p>
                            <div class="form-group">
                                <label class="checkbox" for="status">
                                    <input type="checkbox" name="status" value="1" checked> Yes
                                </label>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <input type="submit" value="Activate" class="btn btn-primary">
                        </div>
                    </form>
                    {{-- End  Deactive --}}
                </div>
            </div>
        </div>
        {{-- End Show Modal --}}
    @endsection
    @push('scripts')
        <script>
            function editCustomerModal(customerId) {
                // console.log(customerId);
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

            function showCustomerModal(customerId) {
                $.ajax({
                        url: '{{ URL::route('admin.customers.show', 'customerId') }}',
                        type: 'GET',
                        data: {
                            id: customerId,

                        },

                    })

                    .done(function(data) {

                        $("#customer_details_content").html(data.html);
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

            // function getDistrict() {
            //     var division_id = $('#divison_id').val();
            //     // console.log(division_id); 
            //     $.ajax({
            //         type: "get",
            //         url: "{{ route('admin.people.getDistrict') }}",
            //         data: {
            //             division_id
            //         },
            //         dataType: "json",
            //         success: function(response) {
            //             console.log(response.districts);
            //             var ht = `<select class="form-control" id="district_id" name="district_id" onChange="getArea()">
    //                 <option value="">Selecet District</option>`;
            //             $.each(response.districts, function(key, value) {
            //                 ht += `<option value="${value.id}">${value.district_name}</option>`;
            //                 // console.log(value);
            //             });
            //             ht += `</select>`;
            //             $('#dist').hide();
            //             $('#district').html(ht);

            //         }
            //     });
            // }

            function getArea() {
                var district_id = $('#district_id').val();
                // console.log(district_id);
                $.ajax({
                    type: "get",
                    url: "{{ route('admin.people.getArea') }}",
                    data: {
                        district_id
                    },
                    dataType: "json",
                    success: function(response) {
                        // console.log(response.area);
                        var ht = `<select class="form-control" name="area_id" required>`;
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

            // function getDistrictEdit() {
            //     var division_id = $('#divison_id_modal').val();
            //     // console.log(division_id_modal); 
            //     $.ajax({
            //         type: "get",
            //         url: "{{ route('admin.people.getDistrict') }}",
            //         data: {
            //             division_id
            //         },
            //         dataType: "json",
            //         success: function(response) {
            //             console.log(response.districts);
            //             var ht = `<select class="form-control" id="edit_district_id" name="district_id" onChange="getAreaEdit()">
    //                 <option value="">Selecet District</option>`;
            //             $.each(response.districts, function(key, value) {
            //                 ht += `<option value="${value.id}">${value.district_name}</option>`;
            //                 // console.log(value);
            //             });
            //             ht += `</select>`;
            //             $('#dist_modal').hide();
            //             $('#district_modal').html(ht);

            //         }
            //     });
            // }


            function getAreaEdit() {
                var district_id = $('#edit_district_id').val();
                // console.log(district_id_modal);
                $.ajax({
                    type: "get",
                    url: "{{ route('admin.people.getArea') }}",
                    data: {
                        district_id
                    },
                    dataType: "json",
                    success: function(response) {
                        // console.log(response.area);
                        var ht = `<select class="form-control" name="area_id" id="edit_area_id" required>
                    <option value="">Selecet Area</option>`;
                        $.each(response.area, function(key, value) {
                            ht += `<option value="${value.id}">${value.name}</option>`;
                            // console.log(value);
                        });
                        ht += `</select>`;
                        $('#ar_modal').hide();
                        $('#area_modal').html(ht);

                    }
                });
            }
            $("#email").keyup(function() {
                var email = $(this).val();

                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.check.customer_email') }}",
                    data: {
                        table_name: 'customers',
                        colum_name: 'email',
                        colum_value: email
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function(res) {
                        // console.log(res);
                        if (res == 0) {
                            $("#email_error").html(' ');
                        } else {
                            $("#email_error").html('<b style="color:red;">' + 'It has already been used!' +
                                '</b><br/>');
                        }

                    }
                });

            });
            $("#phone").keyup(function() {
                var phone = $(this).val();

                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.check.customer_email') }}",
                    data: {
                        table_name: 'customers',
                        colum_name: 'phone',
                        colum_value: phone
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function(res) {
                        // console.log(res);
                        if (res == 0) {
                            $("#phone_error").html(' ');
                        } else {
                            $("#phone_error").html('<b style="color:red;">' + 'It has already been used!' +
                                '</b><br/>');
                        }

                    }
                });

            });
            // $("#edit_email_").keyup(function() {
            //     var email = $(this).val();

            //     $.ajax({
            //         type: "POST",
            //         url: "{{ route('admin.check.customer_email') }}",
            //         data: {
            //             table_name: 'customers',
            //             colum_name: 'email',
            //             colum_value: email
            //         },
            //         headers: {
            //             'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
            //         },
            //         success: function(res) {
            //             // console.log(res);
            //             if (res == 0) {
            //                 $("#email_error_").html(' ');
            //             } else {
            //                 $("#email_error_").html('<b style="color:red;">' + 'It has already been used!' +
            //                     '</b><br/>');
            //             }

            //         }
            //     });

            // });
            function getCustomerID(customerID) {
                // console.log(customerID);
                $('#deactive_customer_id').val(customerID);
                $('#active_customer_id').val(customerID);
            }
        </script>
        <script type="text/javascript">
            $(document).ready(function() {
                // $('#form').hide();
                $('.toggle_down').click(function() {
                    $("#form").slideDown();
                    return false;
                });
                $('.toggle_up').click(function() {
                    $("#form").slideUp();
                    return false;
                });
            });

            $("#add_customer").autocomplete({

                minLength: 2,
                source: function(request, response) {
                    $.ajax({
                        type: "get",
                        url: '{{ URL::route('admin.customer.search_product_for_people') }}',
                        data: {
                            term: request.term
                        },
                        success: response,
                        dataType: 'json',
                        maxResults: 10,
                        delay: 100
                    });

                },

                // response: function(event, ui){
                // ui.content.push({value: 'Near Me',data: 'Near Me',lat: '',lng: ''});
                // },
                //minLength: 2,
                autoFocus: true,
                open: function(event) {},
                close: function() {},
                focus: function(event, ui) {

                },
                open: function() {
                    //$('.ui-autocomplete').prepend('<li class="ui-menu-item"><div id="ui-id-45644" tabindex="-1" style="color:#2eaae1;" class="ui-menu-item-wrapper" onclick="getLocation();"><i class="fas fa-location-arrow" style="margin-top:3px"></i> Near Me</div></li>');
                },
                select: function(event, ui) {
                    var product_id = ui.item.data;
                    // console.log(product_id);
                    $("#customer_id").val(product_id);
                    // $.ajax({
                    //     type: "get",
                    //     url: '{{ URL::route('admin.report.report_by_product') }}',
                    //     data: {
                    //         product_id: product_id,
                    //     },
                    //     success: function(response) {
                    //         console.log(response.term);
                    //         // $("#add_item").val('');
                    //         $("#reportResult").html(response.html);

                    //     },
                    //     dataType: 'json',
                    //     maxResults: 10,
                    //     delay: 100
                    // });

                }
            });
        </script>
    @endpush
