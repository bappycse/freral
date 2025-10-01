@extends('admin.layouts.master')
@section('title')
    Home Category List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Settings</a></li>
                <li class="active">Home Categories </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Home Category List
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('home-categories-create')
                            <li>
                                <a href="#" data-toggle="modal" data-target="#modalAddCategoryForm">
                                    <i class="fa fa-plus"></i> Add Category </a>
                            </li>
                            @endcan
                            <li>
                                <a href="#" id="excel">
                                    <i class="fa fa-file-excel-o"></i> Export to
                                    Excel file </a>
                            </li>
                            <li>
                                <a href="#" id="pdf">
                                    <i class="fa fa-file-pdf-o"></i> Download to
                                    Pdf file </a>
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
                        excel and pdf.</p>
                    @include('admin.alert_message')
                    <div class="table-responsive">

                        <h2>Category list for <span class="text-primary">Savershall </span></h2>
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    {{-- <th>Image </th> --}}
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Order</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($home as $key =>$item)
                                    <tr>
                                        <div class="odd">
                                            <td class="text-center">
                                                {{ $loop->iteration }}
                                            </td>
                                            {{-- <td class="">
                                                <div class="text-center">
                                                    <a href="{{ @App::make('url')->to('/') . $item->special_category_image }}"
                                                        data-toggle="lightbox"><img
                                                            src="{{ @App::make('url')->to('/') . $item->special_category_image }}"
                                                            alt="" style="width:30px; height:30px;"></a>
                                                </div>
                                            </td> --}}
                                            <td class="">
                                                {{ $item->name }}
                                            </td>
                                            <td>
                                                @if ($item->status == 0)
                                                    <span onclick="getHomeID({{ $item->id }})" data-toggle="modal"
                                                        data-target="#activeModal" class="row_status label label-danger">
                                                        <i class="fa fa-close"></i>&nbsp;{{ 'Deactive' }}
                                                    </span>
                                                @elseif ($item->status == 1)
                                                    <span onclick="getHomeID({{ $item->id }})" data-toggle="modal"
                                                        data-target="#deactiveModal" class="row_status label label-success">
                                                        <i class="fa fa-check"></i>&nbsp;{{ 'Active' }}
                                                    </span>
                                                @endif
                                            </td>


                                            <td class="text-center">

                                                <span class="me-2"
                                                    style="cursor: pointer; {{ $key == count($home2) - 1 ? 'display:none' : '' }}"
                                                    onclick="moveCategoryDown({{ $item->id }},'home')" title="Down">
                                                    <i class="fa fa-long-arrow-down"></i>
                                                </span>
                                                <span>&nbsp;</span>
                                                <span style="cursor: pointer; {{ $key == 0 ? 'display:none' : '' }}"
                                                    onclick="moveCategoryUp({{ $item->id }}, 'home')" title="Up">
                                                    <i class="fa fa-long-arrow-up"></i>
                                                </span>
                                            </td>
                                            @can('home-categories-edit')
                                            <td class="">
                                                <div class="text-center">
                                                    <a href="" onclick="editSpCatModal({{ $item->id }})"
                                                        data-toggle="modal" data-target="#modalEditForm" class="tip"
                                                        data-original-title="Edit Special Category"><i
                                                            class="fa fa-edit"></i></a>
                                                </div>
                                            </td>
                                            @endcan
                                        </div>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <br>
                    <br>
                    <br>











                    <div class="table-responsive">
                        <h2>Category list for <span class="text-primary">Eurasia Supplies</span> </h2>

                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    {{-- <th>Image </th> --}}
                                    <th>Name</th>
                                    <th>Status</th>
                                    <th>Order</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($home2 as $key => $item)
                                    <tr>
                                        <div class="odd">
                                            <td class="text-center">
                                                {{ $loop->iteration }}
                                            </td>
                                            {{-- <td class="">
                                                <div class="text-center">
                                                    <a href="{{ @App::make('url')->to('/') . $item->special_category_image }}"
                                                        data-toggle="lightbox"><img
                                                            src="{{ @App::make('url')->to('/') . $item->special_category_image }}"
                                                            alt="" style="width:30px; height:30px;"></a>
                                                </div>
                                            </td> --}}
                                            <td class="">
                                                {{ $item->name }}
                                            </td>
                                            <td>
                                                @if ($item->status_2 == 0)
                                                    <span onclick="getHomeID({{ $item->id }})" data-toggle="modal"
                                                        data-target="#activeModal" class="row_status label label-danger">
                                                        <i class="fa fa-close"></i>&nbsp;{{ 'Deactive' }}
                                                    </span>
                                                @elseif ($item->status_2 == 1)
                                                    <span onclick="getHomeID({{ $item->id }})" data-toggle="modal"
                                                        data-target="#deactiveModal" class="row_status label label-success">
                                                        <i class="fa fa-check"></i>&nbsp;{{ 'Active' }}
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="text-center">

                                                <span class="me-2"
                                                    style="cursor: pointer; {{ $key == count($home2) - 1 ? 'display:none' : '' }}"
                                                    onclick="moveCategoryDown({{ $item->id }},'home2')" title="Down">
                                                    <i class="fa fa-long-arrow-down"></i>
                                                </span>
                                                <span>&nbsp;</span>
                                                <span style="cursor: pointer; {{ $key == 0 ? 'display:none' : '' }}"
                                                    onclick="moveCategoryUp({{ $item->id }}, 'home2')" title="Up">
                                                    <i class="fa fa-long-arrow-up"></i>
                                                </span>
                                            </td>
                                             @can('home-categories-edit')
                                            <td class="">
                                                <div class="text-center">
                                                    <a href="" onclick="editSpCatModal({{ $item->id }})"
                                                        data-toggle="modal" data-target="#modalEditForm" class="tip"
                                                        data-original-title="Edit Special Category"><i
                                                            class="fa fa-edit"></i></a>
                                                </div>
                                            </td>
                                            @endcan
                                        </div>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Start Edit Modal --}}
    <div class="modal fade" id="modalEditForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Edit Home Category</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                <div id="UpdateSpCateFormModal">

                </div>

            </div>
        </div>
    </div>
    {{-- End Edit Modal --}}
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
                <form action="{{ route('admin.category.home.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="home_id" id="deactive_home_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to deactivate the home Category?</p>
                        <div class="form-group">
                            <label class="checkbox" for="status">
                                <input type="checkbox" name="status" value="0" checked> No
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
                <form action="{{ route('admin.category.home.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="home_id" id="active_home_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to activate the home Category?</p>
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
    {{-- Add Category Modal --}}
    @include('admin.pages.settings.category.category-add-modal')
@endsection
@push('scripts')
    <script>
        function editSpCatModal(homeId) {
            // console.log(homeId);
            $.ajax({
                    url: '{{ URL::route('admin.category.home_edit', 'homeId') }}',
                    type: 'GET',
                    data: {
                        id: homeId
                    },

                })

                .done(function(data) {

                    // $("#slug").val(data.slug);
                    // $("#show_image").html(
                    //     `<img src="admin/images/brand/${data.image}" width="100" class="img-fluid img-thumbnail">`);

                    $("#UpdateSpCateFormModal").html(data.html);
                    //console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function getHomeID(homeID) {
            // console.log(homeID);
            $('#deactive_home_id').val(homeID);
            $('#active_home_id').val(homeID);
        }
        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });

        });
    </script>

    <script type="text/javascript">
        function moveCategoryUp(id,from) {
            console.log(from);
            
            $.post('{{ route('admin.category.topMenuOrderUpdate') }}', {
                _token: '{{ csrf_token() }}',
                id: id,
                from: from,
                type: 'up'
            }, function(data) {
                console.log(data);

                if (data.success) {
                    location.reload();
                    console.log(data);

                } else {
                    alert("Something went wrong");

                }
            });
        }

        function moveCategoryDown(id,from) {
            // console.log(id);
            $.post('{{ route('admin.category.topMenuOrderUpdate') }}', {
                _token: '{{ csrf_token() }}',
                id: id,
                from: from,
                type: 'down'
            }, function(data) {
                console.log(data);
                if (data.success) {
                    location.reload();
                } else {
                    alert("Something went wrong");

                }
            });
        }
    </script>
@endpush
