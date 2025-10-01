@extends('admin.layouts.master')
@section('title')
    Brand List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Setting</a></li>
                <li class="active">Brands </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Brand List
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('brands-create')
                            <li>
                                <a href="#" data-toggle="modal" data-target="#addBrandModalForm">
                                    <i class="fa fa-plus"></i> Add Brands </a>
                            </li>
                            @endcan
                            <li>
                                <a href="#" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Export to
                                    Excel file </a>
                            </li>
                            <li>
                                <a href="#" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-pdf-o"></i> Download to
                                    Pdf file </a>
                            </li>
                            <li class="divider"></li>
                            @can('brands-delete')
                            <li>
                                <a href="#" id="delete" data-action="delete">
                                    <i class="fa fa-trash-o"></i> Delete
                                    Brands </a>
                            </li>
                            @endcan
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
                    <form id="filter-form" action="{{ route('admin.brands.index') }}" method="GET">

                        <table class="table">
                            <tr>
                                <th style="width: 255px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Per Page </label>
                                        <select class="form-control" name="per_page" onChange="getProductsByFilter()"
                                            id="per_page">
                                            <option value="">Per Page</option>
                                            <option value="10" {{ request()->per_page == '10' ? 'selected' : '' }}>10
                                            </option>
                                            <option value="25" {{ request()->per_page == '25' ? 'selected' : '' }}>25
                                            </option>
                                            <option value="50" {{ request()->per_page == '50' ? 'selected' : '' }}>50
                                            </option>
                                            <option value="100" {{ request()->per_page == '100' ? 'selected' : '' }}>100
                                            </option>
                                        </select>
                                    </div>
                                </th>
                              
                                <th style="width: 300px"></th>
                                <th style="width: 300px"></th>
                                <th style="width: 300px">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="start_date">Search </label>
                                        <input type="text" name="keyword" value="{{ request()->keyword }}"
                                            onkeyup="getProductsByFilter()" id="keyword"
                                            class="form-control ui-autocomplete-input" placeholder="Search By name or slug"
                                            autocomplete="on">
                                    </div>
                                </th>
                            </tr>
                        </table>

                    </form>
                    <div class="">
                        <table id="examplee" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th style="min-width:30px; width: 30px; text-align: center;">
                                        SL
                                    </th>
                                    <th style="min-width:40px; width: 40px; text-align: center;">
                                        Logo
                                    </th>
                                    <th style="min-width:40px; width: 40px; text-align: center;">
                                        Banner
                                    </th>
                                    <th>Name</th>
                                    <th>Slug</th>
                                    <th>Code</th>
                                    <th>Status</th>
                                    <th>Status <small>(Eurasia)</small> </th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($brands as $brand)
                                    <tr>
                                        <td class="">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                <a href="{{ @App::make('url')->to('/') . $brand->logo }}"
                                                    data-toggle="lightbox"><img
                                                        src="{{ @App::make('url')->to('/') . $brand->logo }}" alt=""
                                                        style="width:30px; height:30px;"></a>
                                            </div>
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                <a href="{{ @App::make('url')->to('/') . $brand->banner }}"
                                                    data-toggle="lightbox"><img
                                                        src="{{ @App::make('url')->to('/') . $brand->banner }}"
                                                        alt="" style="width:30px; height:30px;"></a>
                                            </div>
                                        </td>
                                        <td class=" sorting_1">{{ $brand->brand_name }}</td>
                                        <td class="">{{ $brand->slug }}</td>
                                        <td class="">{{ $brand->code }}</td>
                                        <td class="text-center">
                                            @if ($brand->status == 1)
                                                <span class="label label-info">Published</span>
                                            @else
                                                <span class="label label-warning">Unpublish</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($brand->status_2 == 1)
                                                <span class="label label-info">Published</span>
                                            @else
                                                <span class="label label-warning">Unpublish</span>
                                            @endif
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                <div class="btn-group text-left">
                                                    <button type="button"
                                                        class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                        data-toggle="dropdown">Actions <span class="caret"></span></button>
                                                    <ul class="dropdown-menu pull-right" role="menu">
                                                        <li>
                                                            @if ($brand->status == 0)
                                                                <a href="{{ route('admin.brand.publish', $brand->id) }}">
                                                                    <i class="fa fa-toggle-off"></i> Publish
                                                                </a>
                                                            @else
                                                                <a href="{{ route('admin.brand.unpublish', $brand->id) }}">
                                                                    <i class="fa fa-toggle-on"></i> UnPublish
                                                                </a>
                                                            @endif
                                                        </li>
                                                        <li>
                                                            @if ($brand->status_2 == 0)
                                                                <a
                                                                    href="{{ route('admin.brand.publish.eurasia', $brand->id) }}">
                                                                    <i class="fa fa-toggle-off"></i>
                                                                    Publish<small>(Eurasia)</small>
                                                                </a>
                                                            @else
                                                                <a
                                                                    href="{{ route('admin.brand.unpublish.eurasia', $brand->id) }}">
                                                                    <i class="fa fa-toggle-on"></i>
                                                                    UnPublish<small>(Eurasia)</small>
                                                                </a>
                                                            @endif
                                                        </li>
                                                        @can('brands-edit')
                                                        <li>
                                                            <a href="" onclick="editBrandModal({{ $brand->id }})"
                                                                data-toggle="modal" data-target="#modalEditBrandForm"
                                                                class="tip" data-original-title="Edit Brand"><i
                                                                    class="fa fa-edit"></i> Edit Brand
                                                            </a>
                                                        </li>
                                                        @endcan
                                                        @can('brands-delete')
                                                        <li>
                                                            <a class="" href="#"
                                                                onclick="var result = confirm('Are you sure you want to delete this record?');if(result){event.preventDefault();document.getElementById('delete-form-{{ $brand->id }}').submit();}">
                                                                <i class="fa fa-trash-o"></i>Delete Brand</a>
                                                            <form method="POST" id="delete-form-{{ $brand->id }}"
                                                                action="{{ route('admin.brands.destroy', [$brand->id]) }}">
                                                                {{ csrf_field() }}
                                                                <input type="hidden" name="_method" value="DELETE">
                                                            </form>
                                                        </li>
                                                        @endcan
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{-- {{ $brands->links() }} --}}
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6 col-md-6"></div>
                <div class="text-right col-sm-6 col-md-6"> {{ $brands->links() }}</div>
            </div>
        </div>
    </div>

    {{-- Start Insert Modal --}}
    <div class="modal fade" id="addBrandModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Brand</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                <form action="{{ route('admin.brands.store') }}" id="brand_form" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body mx-3">
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="code">Code</label>
                            <input type="text" id="code" name="code" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="brand_name">Name</label>
                            <input type="text" name="brand_name" id="brand_name" class="form-control validate"
                                required>
                            <div class="error-msg" id="brand_name_error"></div>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="slug">Slug </label>
                            <input type="text" name="slug" id="slug" class="form-control validate" required>
                            <div class="error-msg" id="slug_error"></div>
                        </div>
                        <div class="md-form mb-4">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="logo">Logo</label>
                                    <input type="file" id="logo" name="logo" class="form-control">
                                </div>
                                <div class="col-md-6">
                                    <label for="logo">Banner Photo</label>
                                    <input type="file" id="banner" name="banner" class="form-control">
                                </div>
                            </div>

                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="logo_description">Description</label>
                            <textarea name="logo_description" id="logo_description" cols="30" rows="10"
                                style="width: 565px; height:148px;"></textarea>
                        </div>

                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="meta_title">Meta Title</label>
                            <input type="text" name="meta_title" id="meta_title" class="form-control validate">
                            @error('meta_title')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="meta_keyword">Meta Keyword</label>
                            <input type="text" name="meta_keyword" id="meta_keyword" class="form-control validate">
                            @error('meta_keyword')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="meta_description">Meta
                                Description</label>
                            <input type="text" name="meta_description" id="meta_description"
                                class="form-control validate">
                            @error('meta_description')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary">Add Brand</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    {{-- Start Edit Modal --}}
    <div class="modal fade" id="modalEditBrandForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Edit Brand</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                {{-- Start Update Modal --}}
                <div id="UpdateBrandFormModal">
                </div>

                {{-- End Update Modal --}}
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
                <form action="{{ route('admin.brand.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="brand_id" id="deactive_brand_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to deactivate the brand?</p>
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
                <form action="{{ route('admin.brand.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="brand_id" id="active_brand_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to activate the brand?</p>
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
@endsection
@push('scripts')
    <script>
        function editBrandModal(brandId) {
            // console.log(brandId);
            $.ajax({
                    url: '{{ URL::route('admin.brands.edit', 'brandId') }}',
                    type: 'GET',
                    data: {
                        id: brandId
                    },

                })

                .done(function(data) {

                    // $("#slug").val(data.slug);
                    // $("#show_image").html(
                    //     `<img src="admin/images/brand/${data.image}" width="100" class="img-fluid img-thumbnail">`);

                    $("#UpdateBrandFormModal").html(data.html);
                    console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        $("#brand_name").keyup(function() {
            var Text = $(this).val();
            Text = Text.toLowerCase();
            Text = Text.replace(/[^a-zA-Z0-9]+/g, '-');
            setTimeout(() => {
                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.check.data') }}",
                    data: {
                        table_name: 'brands',
                        colum_name: 'slug',
                        colum_value: Text
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function(res) {
                        // console.log(res);
                        if (res == 0) {
                            $("#slug").val(Text);

                        } else {

                            $("#slug").val(Text + '-' + Math.floor(Math.random() * 5) + 1);
                        }

                    }
                });
            }, 2000);

        });
        $("#slug").keyup(function() {
            var Text = $(this).val();
            // console.log(Text);
            Text = Text.toLowerCase();
            Text = Text.replace(/[^a-zA-Z0-9]+/g, '-');
            setTimeout(() => {
                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.check.data') }}",
                    data: {
                        table_name: 'brands',
                        colum_name: 'slug',
                        colum_value: Text
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function(res) {
                        // console.log(res);
                        if (res == 0) {
                            $("#slug").val(Text);
                            $("#slug_error").html(' ');
                        } else {

                            $("#slug_error").html('<b style="color:red;">' + Text +
                                '</b> has already been used<br/>');
                        }

                    }
                });
            }, 2000);

        });

        $("#brand_name").keyup(function() {
            setTimeout(() => {
                var Text = $(this).val();
                // console.log(Text);
                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.check.brand_name') }}",
                    data: {
                        table_name: 'brands',
                        colum_name: 'brand_name',
                        colum_value: Text
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function(res) {
                        console.log(res);
                        if (res == 0) {
                            $("#brand_name").val(Text);
                            $("#brand_name_error").html(' ');
                            //$("#brand_form").submit();
                        } else {

                            $("#brand_name_error").html('<b style="color:red;">' + Text +
                                '</b> has already been used<br/>');
                            //$("#brand_form").submit();
                        }

                    }
                });
            }, 2000);
        });

        function checkBrandName() {
            setTimeout(() => {
                var Text = $("#brand_name").val();
                // console.log(Text);
                $.ajax({
                    type: "POST",
                    url: "{{ route('admin.check.brand_name') }}",
                    data: {
                        table_name: 'brands',
                        colum_name: 'brand_name',
                        colum_value: Text
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    },
                    success: function(res) {
                        console.log(res);
                        if (res == 0) {
                            $("#brand_form").submit(true);
                        } else {
                            $("#brand_form").submit(false);
                        }

                    }
                });
            }, 2000);
        }

        function getBrandID(brandID) {
            // console.log(brandID);
            $('#deactive_brand_id').val(brandID);
            $('#active_brand_id').val(brandID);
        }
        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });


        });

        function getProductsByFilter() {
                setTimeout(() => {
                    $('#filter-form').submit();
                }, 2000);
            }

         
    </script>
@endpush
