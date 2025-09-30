@extends('admin.layouts.master')
@section('title')
    Category List
@endsection
@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Setting</a></li>
                <li class="active">Categories </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Category List</h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('categories-create')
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
                            <li>
                                <a href="">
                                    <i class="fa fa-plus"></i>Add Category by CSV </a>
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
                                    <th>SL</th>
                                    <th style="min-width:40px; width: 40px; text-align: center;">
                                        Cover Image </th>
                                    <th style="min-width:40px; width: 40px; text-align: center;">
                                        Banner Image </th>
                                    <th>Category Code</th>
                                    <th>Category Name</th>
                                    <th>Slug</th>
                                    <th>Parent Category</th>
                                    <th>Status</th>
                                    <th>Status<small>(Eurasia)</small></th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $category)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="">
                                            <div class="text-center">
                                                <a href="{{ @App::make('url')->to('/') . $category->cover_photo }}"
                                                    data-toggle="lightbox"><img
                                                        src="{{ @App::make('url')->to('/') . $category->cover_photo }}"
                                                        alt="" style="width:30px; height:30px;"></a>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-center">
                                                <a href="{{ @App::make('url')->to('/') . $category->banner_photo }}"
                                                    data-toggle="lightbox"><img
                                                        src="{{ @App::make('url')->to('/') . $category->banner_photo }}"
                                                        alt="" style="width:30px; height:30px;"></a>
                                            </div>
                                        </td>
                                        <td class="">{{ $category->code }}</td>
                                        <td class=" sorting_1">{{ $category->name }}</td>
                                        <td class="">{{ $category->slug }}</td>
                                        @if ($category->parent_id != '')
                                            @if ($category->parent)
                                                <td>{{ $category->parent->name }}</td>
                                            @else
                                                <td>Parent Category Deleted</td>
                                            @endif
                                        @else
                                            <td> </td>
                                        @endif
                                        <td class="text-center">
                                            @if ($category->status == 1)
                                                <span class="label label-info">Published</span>
                                            @else
                                                <span class="label label-warning">Unpublish</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($category->status_2 == 1)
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
                                                            @if ($category->status == 0)
                                                                    <a
                                                                        href="{{ route('admin.category.publish', $category->id) }}">
                                                                        <i class="fa fa-toggle-off"></i> Publish
                                                                    </a>
                                                            @else
                                                                <a
                                                                    href="{{ route('admin.category.unpublish', $category->id) }}">
                                                                    <i class="fa fa-toggle-on"></i> UnPublish
                                                                </a>
                                                            @endif
                                                        </li>
                                                        <li>
                                                            @if ($category->status_2 == 0)
                                                                <a
                                                                    href="{{ route('admin.category.publish.eurasia', $category->id) }}">
                                                                    <i class="fa fa-toggle-off"></i>
                                                                    Publish<small>(Eurasia)</small>
                                                                </a>
                                                            @else
                                                                <a
                                                                    href="{{ route('admin.category.unpublish.eurasia', $category->id) }}">
                                                                    <i class="fa fa-toggle-on"></i>
                                                                    UnPublish<small>(Eurasia)</small>
                                                                </a>
                                                            @endif
                                                        </li>
                                                        @can('categories-edit')
                                                        <li>
                                                            <a href="" onclick="editCatModal({{ $category->id }})"
                                                                data-toggle="modal" data-target="#modalEditForm"
                                                                class="tip" data-original-title="Edit Category"><i
                                                                    class="fa fa-edit"></i>Edit Category</a>
                                                        </li>
                                                        @endcan
                                                        @can('categories-delete')
                                                        <li>
                                                            <a class="" href="#"
                                                                onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $category->id }}').submit();}">
                                                                <i class="fa fa-trash-o"></i>Delete Category</a>

                                                            <form method="POST" id="delete-form-{{ $category->id }}"
                                                                action="{{ route('admin.categories.destroy', [$category->id]) }}">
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
                        {{-- {{ $categories->links() }} --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalAddCategoryForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Categories</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please fill in the information below. The field labels marked with * are required input fields.
                    </p>
                </div>
                {{-- <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body mx-3">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="name">
                                        Category Name
                                    </label>
                                    <input type="text" id="name" name="name" class="form-control" required>
                                    @error('name')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="slug">Slug </label>
                                    <input type="text" id="slug" name="slug" class="form-control validate"
                                        required>
                                    @error('slug')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                    <div class="error-msg" id="slug_error"></div>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="meta_title">Meta Title </label>
                                    <input type="text" name="meta_title" id="meta_title" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="meta_keyword">Meta Keyword
                                    </label>
                                    <input type="text" name="meta_keyword" id="meta_keyword" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="meta_description">Meta
                                        Description</label>
                                    <input type="text" name="meta_description" id="meta_description"
                                        class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="cover_photo">Cover Photo </label>
                                    <input type="file" value="" id="cover_photo" name="cover_photo"
                                        class="form-control validate">
                                    @error('cover_photo')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="cover_photo_description">Cover
                                        Description</label>
                                    <input type="text" id="cover_photo_description" name="cover_photo_description"
                                        class="form-control">
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label for="parent_id">Parent Category</label>

                                    <select name="parent_id" class="form-control">
                                        <option value="">Select Category</option>

                                        @forelse($parent_categories as $category)
                                            <option value="{{ $category->id }}"> <strong>
                                                    {{ Str::upper($category->name) }}</strong></option>

                                            <optgroup label="Sub For {{ Str::upper($category->name) }}">

                                                @forelse($category->subcategories as $subcategory)
                                                    <option value="{{ $subcategory->id }}">{{ $subcategory->name }}
                                                    </option>
                                                @empty
                                                @endforelse
                                            </optgroup>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="top_menu">Top Menu </label>
                                    <select id="top_menu" name="top_menu" class="form-control">
                                        <option value="0" selected>No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>

                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="home_view_category">Home View
                                        Category</label>
                                    <select id="home_view_category" name="home_view_category" class="form-control">
                                        <option value="0" selected>No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="special_category">Special
                                        Category</label>
                                    <select id="special_category" name="special_category" class="form-control">
                                        <option value="0" selected>No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="special_category_image">Special
                                        Category Image </label>
                                    <input type="file" value="" id="special_category_image"
                                        name="special_category_image" class="form-control">
                                    @error('special_category_image')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="banner_photo">Banner Photo
                                    </label>
                                    <input type="file" value="" id="banner_photo" name="banner_photo"
                                        class="form-control">
                                    @error('banner_photo')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="banner_photo_description">Banner
                                        Description</label>
                                    <input type="text" id="banner_photo_description" name="banner_photo_description"
                                        class="form-control">
                                </div>
                            </div>

                        </div>


                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary">Add Category</button>
                    </div>
                </form> --}}


                <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body mx-3">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="name">
                                        Category Name
                                    </label>
                                    <input type="text" id="name" name="name" class="form-control" required>
                                    @error('name')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="slug">Slug </label>
                                    <input type="text" id="slug" name="slug" class="form-control validate"
                                        required>
                                    @error('slug')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                    <div class="error-msg" id="slug_error"></div>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="meta_title">Meta Title </label>
                                    <input type="text" name="meta_title" id="meta_title" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="meta_keyword">Meta Keyword
                                    </label>
                                    <input type="text" name="meta_keyword" id="meta_keyword" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="meta_description">Meta
                                        Description</label>
                                    <input type="text" name="meta_description" id="meta_description"
                                        class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="cover_photo">Cover Photo </label>
                                    <input type="file" value="" id="cover_photo" name="cover_photo"
                                        class="form-control validate">
                                    @error('cover_photo')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="cover_photo_description">Cover
                                        Description</label>
                                    <input type="text" id="cover_photo_description" name="cover_photo_description"
                                        class="form-control">
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label for="parent_id">Parent Category</label>

                                    <select name="parent_id" class="form-control select">
                                        <option value="">Select Category</option>

                                        @forelse($parent_categories as $category)
                                            <option value="{{ $category->id }}"> <strong>
                                                    {{ Str::upper($category->name) }}</strong></option>

                                            <optgroup label="Sub For {{ Str::upper($category->name) }}">

                                                @forelse($category->subcategories as $subcategory)
                                                    <option value="{{ $subcategory->id }}">{{ $subcategory->name }}
                                                    </option>
                                                @empty
                                                @endforelse
                                            </optgroup>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="top_menu">Top Menu </label>
                                    <select id="top_menu" name="top_menu" class="form-control">
                                        <option value="0" selected>No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
								 <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="top_menu_2">Top Menu (EurasiaSupplies)</label>
                                    <select id="top_menu_2" name="top_menu_2" class="form-control">
                                        <option value="0" selected>No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>

                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="home_view_category">Home View
                                        Category</label>
                                    <select id="home_view_category" name="home_view_category" class="form-control">
                                        <option value="0" selected>No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="home_view_category_2">Home View (EurasiaSupplies)
                                        Category</label>
                                    <select id="home_view_category_2" name="home_view_category_2" class="form-control">
                                        <option value="0" selected>No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="special_category">Special
                                        Category</label>
                                    <select id="special_category" name="special_category" class="form-control">
                                        <option value="0" selected>No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="special_category_image">Special
                                        Category Image </label>
                                    <input type="file" value="" id="special_category_image"
                                        name="special_category_image" class="form-control">
                                    @error('special_category_image')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="banner_photo">Banner Photo
                                    </label>
                                    <input type="file" value="" id="banner_photo" name="banner_photo"
                                        class="form-control">
                                    @error('banner_photo')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="banner_photo_description">Banner
                                        Description</label>
                                    <input type="text" id="banner_photo_description" name="banner_photo_description"
                                        class="form-control">
                                </div>
                            </div>

                        </div>


                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary">Add Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Start Edit Modal --}}
    <div class="modal fade" id="modalEditForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">

            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Update Category</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                <div id="UpdateCateModal">

                </div>

            </div>
        </div>
    </div>

    {{-- End Edit Modal --}}
@endsection
@push('scripts')
    <script>
        function editCatModal(catId) {
            // console.log(brandId);
            $.ajax({
                    url: '{{ URL::route('admin.categories.edit', 'catId') }}',
                    type: 'GET',
                    data: {
                        id: catId
                    },

                })

                .done(function(data) {

                    // $("#slug").val(data.slug);
                    // $("#show_image").html(
                    //     `<img src="admin/images/brand/${data.image}" width="100" class="img-fluid img-thumbnail">`);

                    $("#UpdateCateModal").html(data.html);
                    //console.log(data);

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


        $("#name").keyup(function() {
            var Text = $(this).val();
            Text = Text.toLowerCase();
            Text = Text.replace(/[^a-zA-Z0-9]+/g, '-');

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.data') }}",
                data: {
                    table_name: 'categories',
                    colum_name: 'slug',
                    colum_value: Text
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function(res) {
                    console.log(res);
                    if (res == 0) {
                        $("#slug").val(Text);

                    } else {

                        $("#slug").val(Text + '-' + Math.floor(Math.random() * 3) + 1);
                    }

                }
            });

        });
        $("#slug").keyup(function() {
            var Text = $(this).val();
            Text = Text.toLowerCase();
            Text = Text.replace(/[^a-zA-Z0-9]+/g, '-');

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.data') }}",
                data: {
                    table_name: 'categories',
                    colum_name: 'slug',
                    colum_value: Text
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function(res) {
                    console.log(res);
                    if (res == 0) {
                        $("#slug").val(Text);
                        $("#slug_error").html(' ');
                    } else {

                        $("#slug_error").html('<b style="color:red;">' + Text +
                            '</b> has already been used<br/>');
                    }

                }
            });

        });
    </script>
@endpush
