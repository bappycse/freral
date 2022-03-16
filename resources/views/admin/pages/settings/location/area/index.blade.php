@extends('admin.layouts.master')
@section('title')
    Area List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Area</a></li>
                <li class="active">List Area</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Area
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="#" data-toggle="modal" data-target="#modalAreaADD">
                                    <i class="fa fa-plus"></i> Add Area </a>
                            </li>
                            <li>
                                <a href="#" data-toggle="modal" data-target="#">
                                    <i class="fa fa-plus"></i> Add/Update Area by CSV </a>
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
                                    Area </a>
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

                        <form action="{{ route('admin.areas.index') }}" method="GET">
                            <table class="table table-bordered">
                                <tr>
                                    <th style="width: 10%">
                                        <select class="form-control" name="per_page" id="per_page">
                                            <option value="">Select Per Page</option>
                                            <option value="10" {{ $per_page == '10' ? 'selected' : '' }}>10</option>
                                            <option value="25" {{ $per_page == '25' ? 'selected' : '' }}>25</option>
                                            <option value="50" {{ $per_page == '50' ? 'selected' : '' }}>50</option>
                                        </select>
                                    </th>
                                    <th style="width: 20%">
                                        <input type="text" class="form-control" id="keyword" name="keyword"
                                            value="{{ @$keyword }}" placeholder="Search by Name">
                                    </th>
                                    <th style="width: 10%">
                                        <select class="form-control" name="district_id" id="district_id">
                                            <option value="">Select District</option>
                                            @forelse ($districts as $item)
                                                <option value="{{ $item->id }}" {{ $item->id == $district_id ? 'selected' : '' }}>{{ $item->district_name }}
                                                </option>
                                            @empty
                                            @endforelse
                                        </select>
                                    </th>
                                    <th style="width: 10%">
                                        <input type="submit" class="btn btn-info btn-block" value="Search">
                                    </th>

                                    <th></th>
                                </tr>
                            </table>
                        </form>

                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>

                                    <th>SL</th>
                                    <th>District Name</th>
                                    <th>Area Name</th>
                                    <th>Bangla Name</th>
                                    <th>Url</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($areas as $area)
                                    <tr>
                                        <td class="">{{ $loop->iteration }}</td>
                                        <td class="">{{ $area->district->district_name }}</td>
                                        <td class="">{{ $area->name }}</td>
                                        <td class="">{{ $area->bn_name }}</td>
                                        <td class="">{{ $area->url }}</td>
                                        <td class="">
                                            <div class="text-center">
                                                <a href="" onClick="editAreaModal({{ $area->id }})" data-toggle="modal"
                                                    data-target="#editAreaModalForm" class="tip"
                                                    data-original-title="Edit Area"><i class="fa fa-edit"></i>
                                                </a>

                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $areas->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Start Insert Modal --}}
    <div class="modal fade" id="modalAreaADD" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Area</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>
                <form action="" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-body mx-3">

                        <div class="md-form mb-4">
                            <label for="district_id">District Name <span style="color: red">*</span> </label>
                            <select name="district_id" id="district_id" class="form-control" required>
                                @foreach ($districts as $item)
                                    <option value="{{ $item->id }}">{{ $item->district_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md-form mb-4">
                            <label for="name">Area Name <span style="color: red">*</span> </label>
                            <input type="text" name="name" id="name" class="form-control" required>
                        </div>
                        <div class="md-form mb-4">
                            <label for="bn_name">Bangla Name <span style="color: red">*</span> </label>
                            <input type="text" name="bn_name" id="bn_name" class="form-control" required>
                        </div>
                        <div class="md-form mb-4">
                            <label for="url">Url</label>
                            <input type="text" name="url" id="url" class="form-control">
                        </div>

                    </div>

                    <div class="modal-footer mx-3 d-flex justify-content-center">
                        <button class="btn btn-primary">Add Area</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
    {{-- End Insert Modal

    {{-- Start Edit Modal --}}
    <div class="modal fade" id="editAreaModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Update Division</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                {{-- Start Update Modal --}}
                <div id="UpdateAreaModalForm">
                </div>

                {{-- End Update Modal --}}
            </div>
        </div>
    </div>
    {{-- End Edit Modal --}}
@endsection

@push('scripts')
    <script>
        function editAreaModal(areaId) {
            //    console.log(areaId);
            $.ajax({
                    url: '{{ URL::route('admin.areas.edit', 'areaId') }}',
                    type: 'GET',
                    data: {
                        id: areaId
                    },

                })

                .done(function(data) {

                    $("#UpdateAreaModalForm").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        // $(document).ready(function() {
        //     var table = $('#example').DataTable({
        //         responsive: true
        //     });

        // });
    </script>
@endpush

@push('select2_scripts')
    <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
@endpush
