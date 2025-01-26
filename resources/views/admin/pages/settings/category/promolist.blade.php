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
                <li class="active">Promo Categories </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Promo Category List</h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="#" data-toggle="modal" data-target="#modalAddCategoryForm">
                                    <i class="fa fa-plus"></i> Add Promo Category </a>
                            </li>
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
                                    <i class="fa fa-plus"></i>Add Slider Category by CSV </a>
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
                                    <th>Cover Image </th>
                                    <th>Category Name</th>
                                    <th>Url</th>
                                    <th>Position</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($promoCategories as $slidercategory)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="">

                                            <img src="{{ asset($slidercategory->image) }}" alt="Slider Image"
                                                class="img-fluid" style="width:50px; height:50px;">
                                        </td>

                                        <td class=" sorting_1">{{ $slidercategory->category?->name }}</td>
                                        <td class=" sorting_1">{{ $slidercategory->url }}</td>
                                        <td class="text-center">{{ $slidercategory->position_in_row }}</td>
                                        <td class="text-center">
                                            @if ($slidercategory->status == 1)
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
                                                            @if ($slidercategory->status == 0)
                                                                <a
                                                                    href="{{ route('admin.category.promo_publish', $slidercategory->id) }}">
                                                                    <i class="fa fa-toggle-off"></i> Publish
                                                                </a>
                                                            @else
                                                                <a
                                                                    href="{{ route('admin.category.promo_unpublish', $slidercategory->id) }}">
                                                                    <i class="fa fa-toggle-on"></i> UnPublish
                                                                </a>
                                                            @endif
                                                        </li>
                                                        <li>
                                                            <a href=""
                                                                onclick="editCatModal({{ $slidercategory->id }})"
                                                                data-toggle="modal" data-target="#modalEditForm"
                                                                class="tip" data-original-title="Edit Category"><i
                                                                    class="fa fa-edit"></i>Edit Category</a>

                                                        </li>
                                                        <li>
                                                            <a href="{{ route('admin.category.promo_delete', $slidercategory->id) }}"
                                                                onclick="return confirm('Are you sure to delete this category?')"
                                                                class="tip" data-original-title="Delete Category"><i
                                                                    class="fa fa-trash-o"></i>Delete Category</a>
                                                        </li>

                                                        {{-- <li>
                                                            <a class="" href="#"
                                                                onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $category->id }}').submit();}">
                                                                <i class="fa fa-trash-o"></i>Delete Category</a>

                                                            <form method="POST" id="delete-form-{{ $category->id }}"
                                                                action="{{ route('admin.categories.destroy', [$category->id]) }}">
                                                                {{ csrf_field() }}
                                                                <input type="hidden" name="_method" value="DELETE">
                                                            </form>
                                                        </li> --}}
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
                    <h4 class="modal-title w-100 font-weight-bold">Add Promo Categories</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please fill in the information below. The field labels marked with * are required input fields.
                    </p>
                </div>

                <form action="{{ route('admin.category.promo_store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body mx-3">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="name">
                                        Category Name
                                    </label>
                                    <select name="category_id" id="category_id" class="form-control ">
                                        <option value="" selected disabled>Select Category</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="image">Image </label>
                                    <input type="file" value="" id="image" name="image"
                                        class="form-control validate">
                                    @error('image')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="url"> Url</label>
                                    <input type="text" id="url" name="url" class="form-control">
                                </div>


                            </div>
                        </div>

                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary">Add Promo Category</button>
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
                <div class="modal-body">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                    <div id="UpdateCateModal" class="form-group"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- End Edit Modal --}}
@endsection

@push('scripts')
    {{-- <script>
        $(document).ready(function() {
            // Initialize Select2
            $('#category_id').select2({
                placeholder: "Select or search a category",
                allowClear: true,
            });

            // Handle the selected value
            $('#category_id').on('change', function() {
                const selectedCategory = $(this).val();
                console.log("Selected Category ID:", selectedCategory);
            });
        });
    </script> --}}

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize Select2 for the Add Modal
            $('#category_id').select2({
                placeholder: "Select Category",
                allowClear: true
            });

            // Reinitialize Select2 when the Edit Modal is shown
            $('#modalEditForm').on('shown.bs.modal', function() {
                $('#edit_category_id').select2({
                    placeholder: "Select Category",
                    allowClear: true,
                    dropdownParent: $('#modalEditForm') // Attach the dropdown to the modal
                });
            });

            // Optional: Destroy Select2 when the modal is hidden to avoid duplication
            $('#modalEditForm').on('hidden.bs.modal', function() {
                $('#edit_category_id').select2('destroy');
            });
        });
    </script>


    <script>
        function editCatModal(catId) {
            // console.log(brandId);
            $.ajax({
                    url: '{{ URL::route('admin.category.promo_edit', '') }}/' + catId,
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
