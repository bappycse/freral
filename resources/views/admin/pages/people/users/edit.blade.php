@extends('admin.layouts.master')
@section('title')
    Users update
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Users</a></li>
                <li class="active">Users List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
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

                                <a href="#" data-toggle="modal" data-target="#modalAddUserForm">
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
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title w-100 font-weight-bold">Update User</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body mx-6">
                            <p>Please update the information below. The field labels marked with * are required input
                                fields.</p>
                        </div>
                        <form action="{{ route('admin.users.update', $user->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')
                            
                            <div class="modal-body mx-3 col-md-12">

                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="name">Name</label>
                                    <input type="text" name="name" value="{{ $user->name }}" id="name"
                                        class="form-control validate" required>
                                </div>

                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="email">Email Address</label>
                                    <input type="email" id="email" value="{{ $user->email }}"
                                        class="form-control validate" readonly required>
                                </div>
                                {{-- <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="password">Password</label>
                                    <input type="password" name="password" id="password" Class="form-control validate" required>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="password_confirmation">Confirm Password</label>
                                    <input type="password" name="confirm-password" id="password_confirmation" class="form-control validate" required>
                                </div> --}}
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="role">User Roles</label>

                                    <span id="selectRole">
                                        <select name="role[]" id="role" class="form-control" multiple="">
                                            @forelse ($roles as $role)
                                                <option value="{{ $role->id }}"
                                                    {{ $user->hasRole($role->id) ? 'selected' : '' }}>
                                                    {{ $role->name }}</option>
                                            @empty
                                                <option value="">Data not fund</option>
                                            @endforelse
                                        </select>
                                    </span>
                                </div>

                            </div>


                            <div class="modal-footer">

                                <div class="modal-footer d-flex justify-content-center">
                                    <button class="btn btn-primary">Update User</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
@push('scripts')
    <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
@endpush
