@extends('admin.layouts.master')
@section('title')
    Users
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
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Users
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
                                    <i class="fa fa-plus"></i> Add Users </a>
                            </li>
                            <li>
                                <a href="#" data-toggle="modal" data-target="#">
                                    <i class="fa fa-plus"></i> Add/Update Users by CSV </a>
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
                                    Users </a>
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
                        <table id="datatable" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th style="min-width:30px; width: 30px; text-align: center;">
                                        <input class="checkbox checkth" type="checkbox" name="check" />
                                    </th>
                                    <th>Name</th>
                                    <th>Email Address</th>
                                    <th>Role</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($users as $user)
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
                                        <td class="">{{ $user->name }}</td>
                                        <td class="">{{ $user->email }}</td>
                                        <td class="">
                                            @if (!empty($user->getRoleNames()))
                                                @foreach ($user->getRoleNames() as $v)
                                                    <label class="badge badge-info">{{ $v }}</label>
                                                @endforeach
                                            @endif
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                <a href="" onclick="editUser({{ $user->id }})" data-toggle="modal"
                                                    data-target="#modalEditForm" class="tip"
                                                    data-original-title="Edit Warehouse"><i class="fa fa-edit"></i>
                                                </a>

                                                <a class="" href="#" onclick="
                                                     var result = confirm('Are you sure you want to delete this record?');
                                                     if(result){
                                                     event.preventDefault();
                                                     document.getElementById('delete-form-{{ $user->id }}').submit();
                                                     }">
                                                    <i class="fa fa-trash-o"></i>
                                                </a>
                                                <form method="POST" id="delete-form-{{ $user->id }}"
                                                    action="{{ route('admin.users.destroy', [$user->id]) }}">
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
                    <h4 class="modal-title w-100 font-weight-bold">Add User</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>
                <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    {{--  --}}
                    <div class="modal-body mx-3 col-md-12">

                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="name">Name</label>
                            <input type="text" name="name" id="name" class="form-control validate" required>
                        </div>

                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="email">Email Address</label>
                            <input type="email" name="email" id="email" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="password">Password</label>
                            <input type="password" name="password" id="password" Class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="password_confirmation">Confirm
                                Password</label>
                            <input type="password" name="confirm-password" id="password_confirmation"
                                class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="">User Roles</label>

                            <span id="selectRole">
                                <select name="role" id="" class="form-control">
                                    <option value="" aria-readonly="">Select One</option>
                                    @forelse ($roles as $role)

                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                    @empty
                                        <option value="">Data not fund</option>
                                    @endforelse
                                </select>
                            </span>
                        </div>

                    </div>


                    <div class="modal-footer">

                        <div class="modal-footer d-flex justify-content-center">
                            <button class="btn btn-primary">Add Users</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    {{-- start edit Modal --}}
    <div class="modal fade" id="modalEditForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Update User</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>
                <div id="UpdateFormModal">

                </div>
            </div>
        </div>
    </div>
    {{-- end edit Modal --}}
@endsection
@push('scripts')
    <script>
        function editUser(userId) {
            // console.log(brandId);
            $.ajax({
                    url: '{{ URL::route('admin.users.edit', 'userId') }}',
                    type: 'GET',
                    data: {
                        id: userId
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
