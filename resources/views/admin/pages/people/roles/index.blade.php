@extends('admin.layouts.master')
@section('title')
    Roles
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Roles</a></li>
                <li class="active">Roles List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Roles
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('role-create')
                            <li>
                                <a href="{{ route('admin.roles.create') }}">
                                    <i class="fa fa-plus"></i> Add Roles </a>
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
                    <div class="table-responsive">
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th style="min-width:30px; width: 30px; text-align: center;">
                                        SL
                                    </th>
                                    <th>Name</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($roles as $role)
                                    <tr onclick="window.location='{{ route('admin.roles.index') }}'">
                                        <td class="">
                                            <div class="text-center">
                                                {{ $loop->iteration }}
                                            </div>
                                        </td>
                                        <td class="">{{ $role->name }}</td>
                                        <td class="">
                                            <div class="text-center">
                                                @can('role-edit')
                                                <a href="{{ route('admin.roles.edit', $role->id) }}"
                                                    class="tip" data-original-title="Edit Warehouse"><i
                                                        class="fa fa-edit"></i>
                                                </a>
                                                @endcan
                                                {{-- <a class="" href="#" onclick="
                                                     var result = confirm('Are you sure you want to delete this record?');
                                                     if(result){
                                                     event.preventDefault();
                                                     document.getElementById('delete-form-{{ $role->id }}').submit();
                                                     }">
                                                    <i class="fa fa-trash-o"></i>
                                                </a>
                                                <form method="POST" id="delete-form-{{ $role->id }}"
                                                    action="{{ route('admin.roles.destroy', [$role->id]) }}">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" name="_method" value="DELETE">
                                                </form> --}}

                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
						<div class="row">
							<div class="col-sm-6 col-md-6"></div>
							<div class="text-right col-sm-6 col-md-6"> {{ $roles->links() }}</div>
						</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        // $(document).ready(function() {
            // var table = $('#example').DataTable({
                // responsive: true
            // });

        // });
    </script>

@endpush
