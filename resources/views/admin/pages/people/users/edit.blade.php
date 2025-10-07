@extends('admin.layouts.master')
@section('title')
    Users update
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Update Users</a></li>
                <li class="active">Users List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Update Users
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
                    <form action="{{ route('admin.users.update', $user->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <div class="mx-3 col-md-12">

                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="name">Name</label>
                                <input type="text" name="name" value="{{ $user->name }}" id="name"
                                    class="form-control validate" required>
                            </div>
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="email">Email Address</label>
                                <input type="email" name="email" id="email" value="{{ $user->email }}"
                                    class="form-control validate" readonly required>
                            </div>
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="phone">Phone</label>
                                <input type="text" name="phone" id="phone" value="{{ $user->phone }}"
                                    class="form-control validate" required>
                            </div>
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="address">Address</label>
                                <input type="text" name="address" id="address" value="{{ $user->address }}"
                                    class="form-control validate">
                            </div>
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="password">Password</label>
                                <input type="password" name="password" id="password" Class="form-control validate">
                            </div>
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="password_confirmation">Confirm
                                    Password</label>
                                <input type="password" name="confirm-password" id="password_confirmation"
                                    class="form-control validate">
                            </div>
                            <div class="md-form mb-4" style="height: auto;">
                                {{-- <div class="md-form mb-4"> --}}
                                <label data-error="wrong" data-success="right" for="role">User Roles</label>

                                <span id="selectRole">
                                    <select name="role[]" id="role" class="form-control select" multiple=""
                                        style="height: auto;">
                                        @forelse ($roles as $role)
                                            <option value="{{ $role->id }}"
                                                {{ $user->hasRole($role->id) ? 'selected' : '' }}>
                                                {{ $role->name }}</option>
                                        @empty
                                            <option value="">Data not fund</option>
                                        @endforelse
                                    </select>
                                </span>

                                {{-- show permissions of a role --}}
                                <div id="role-permissions-preview" class="well" style="margin-top:10px; display:none;">
                                    <a href="#" id="toggle-role-permissions"
                                        style="display:flex; align-items:center; gap:6px;">
                                        <strong>Permissions of selected roles</strong>
                                        <i class="fa fa-chevron-down" id="role-permissions-caret" aria-hidden="true"></i>
                                    </a>
                                    <div id="role-permissions-body" style="margin-top:6px; display:none;">
                                        <div id="role-permissions-list"></div>
                                    </div>
                                </div>

                            </div>
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="warehouse_id">Warehouse</label>
                                <select name="warehouse_id" id="warehouse_id" class="form-control select">
                                    <option value="">Select Warehouse</option>
                                    @forelse ($warehouse as $item)
                                        <option value="{{ $item->id }}"
                                            {{ $user->warehouse_id == $item->id ? 'selected' : '' }}>
                                            {{ ucfirst($item->name) }}</option>
                                    @empty
                                        <option value="">Data not fund</option>
                                    @endforelse
                                </select>
                            </div>
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for="status">Status</label>
                                <select name="status" id="status" class="form-control select" required>
                                    <option value="1" {{ $user->status == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ $user->status == 0 ? 'selected' : '' }}>Deactive</option>
                                </select>
                            </div>
                            <div class="md-form mb-4">
                                <hr>
                            </div>
                            <div class="md-form mb-4">
                                <label data-error="wrong" data-success="right" for=""></label>
                                <button class="btn btn-primary">Update User</button>
                            </div>
                        </div>



                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
{{-- @push('scripts')
  
    <script>
        (function() {
            // Expand the panel on next render only after a role change
            let expandOnNextRender = false;

            function expandPanel() {
                const $preview = $('#role-permissions-preview');
                const $body = $('#role-permissions-body');
                const $caret = $('#role-permissions-caret');
                $preview.show();
                $body.stop(true, true).slideDown(150, function() {
                    this.scrollIntoView({
                        behavior: 'smooth',
                        block: 'nearest'
                    });
                });
                $caret.removeClass('fa-chevron-down').addClass('fa-chevron-up');
            }

            function collapsePanel(hideCompletely = false) {
                const $preview = $('#role-permissions-preview');
                const $body = $('#role-permissions-body');
                const $caret = $('#role-permissions-caret');
                $body.stop(true, true).slideUp(120, function() {
                    if (hideCompletely) $preview.hide();
                });
                $caret.removeClass('fa-chevron-up').addClass('fa-chevron-down');
                if (hideCompletely) $preview.hide();
            }

            function renderRoles(res) {
                const $wrap = $('#role-permissions-list').empty();
                const roles = (res && res.roles) || [];

                if (!roles.length) {
                    collapsePanel(true); // hide fully when no roles
                    return;
                }

                // Build grouped permissions per role
                roles.forEach(function(role) {
                    const perms = role.permissions || [];
                    const groups = {};
                    perms.forEach(function(p) {
                        const g = p.group_name || 'General';
                        (groups[g] = groups[g] || []).push(p);
                    });

                    let html = '<div style="margin-bottom:10px;"><strong>' + role.name + '</strong></div>';
                    Object.keys(groups).forEach(function(g) {
                        html += '<div style="margin:4px 0;"><em>' + g + '</em></div>';
                        html += groups[g].map(function(p) {
                            return '<span class="label label-info" style="margin:2px; display:inline-block;">' +
                                p.name + '</span>';
                        }).join(' ');
                    });
                    $wrap.append('<div style="margin-bottom:12px;">' + html + '</div>');
                });

                // Show header, keep body collapsed unless flagged to expand
                $('#role-permissions-preview').show();

                if (expandOnNextRender) {
                    expandPanel();
                    expandOnNextRender = false;
                } else {
                    // Ensure caret reflects collapsed state
                    $('#role-permissions-caret')
                        .removeClass('fa-chevron-up')
                        .addClass('fa-chevron-down');
                    $('#role-permissions-body').hide();
                }
            }

            function fetchPermissions(ids) {
                if (!ids || !ids.length) return renderRoles({
                    roles: []
                });
                $.get("{{ route('admin.roles.permissions') }}", {
                        ids: ids
                    })
                    .done(renderRoles)
                    .fail(function() {
                        /* no-op */ });
            }

            $(function() {
                // Toggle by clicking the header
                $('#toggle-role-permissions').on('click', function(e) {
                    e.preventDefault();
                    const $body = $('#role-permissions-body');
                    if ($body.is(':visible')) {
                        collapsePanel(false);
                    } else {
                        expandPanel();
                    }
                });

                // Auto-expand when roles change
                $('#role').on('change', function() {
                    expandOnNextRender = true;
                    fetchPermissions($(this).val() || []);
                });

                // Initial load: always collapsed (show header if roles exist)
                const initialRoles = $('#role').val() || [];
                expandOnNextRender = false; // force collapsed initially
                fetchPermissions(initialRoles);
            });
        })();
    </script>
@endpush --}}
