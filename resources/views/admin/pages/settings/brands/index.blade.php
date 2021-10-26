@extends('admin.layouts.master')
@section('title')
    Category List
@endsection
@section('content')

    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Categories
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
                                    <i class="fa fa-plus"></i> Add Brands </a>
                            </li>
                            <li>
                                <a href="admin/system_settings/import_categories" data-toggle="modal"
                                    data-target="#myModal">
                                    <i class="fa fa-plus"></i> Import Brands
                                </a>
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
                                    Category </a>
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
                        excel and pdf.</p>
                    <div class="table-responsive">
                        <table id="CategoryTable" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th style="min-width:30px; width: 30px; text-align: center;">
                                        <input class="checkbox checkth" type="checkbox" name="check" />
                                    </th>
                                    <th style="min-width:40px; width: 40px; text-align: center;">
                                        Image </th>
                                    <th>Code</th>
                                    <th>Name</th>
                                    <th>Slug</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($brands as $brand)
                                    <tr>
                                        @if ($loop->iteration % 2 == 0)
                                            <div class="even">
                                                <td class="">
                                                    <div class="text-center">
                                                        <div class="icheckbox_square-blue" style="position: relative;"
                                                            aria-checked="false" aria-disabled="false"><input
                                                                class="checkbox multi-select input-xs" type="checkbox"
                                                                name="val[]" value="110"
                                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                                class="iCheck-helper"
                                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="">
                                                    <div class="text-center"><a href="{{ $brand->logo }}"
                                                            data-toggle="lightbox"><img src="{{ $brand->logo }}" alt=""
                                                                style="width:30px; height:30px;"></a>
                                                    </div>
                                                </td>
                                                <td class="">78</td>
                                                <td class=" sorting_1">{{ $brand->brand_name }}</td>
                                                <td class="">{{ $brand->slug }}</td>
                                                <td class="">
                                                    <div class="text-center">
                                                        <a href="http://localhost/azanholesale/admin/products/print_barcodes/?category=110"
                                                            title="" class="tip"
                                                            data-original-title="Print Barcodes"><i
                                                                class="fa fa-print"></i></a>
                                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/110"
                                                            data-toggle="modal" data-target="#myModal"
                                                            class="tip" title=""
                                                            data-original-title="Edit Category"><i
                                                                class="fa fa-edit"></i></a>
                                                        <a href="#" class="tip po" title=""
                                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/110'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                                            rel="popover" data-original-title="<b>Delete Category</b>"><i
                                                                class="fa fa-trash-o"></i></a>
                                                    </div>
                                                </td>
                                            </div>
                                        @else
                                            <div class="odd">
                                                <td class="">
                                                    <div class="text-center">
                                                        <div class="icheckbox_square-blue" style="position: relative;"
                                                            aria-checked="false" aria-disabled="false"><input
                                                                class="checkbox multi-select input-xs" type="checkbox"
                                                                name="val[]" value="110"
                                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                                class="iCheck-helper"
                                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="">
                                                    <div class="text-center"><a href="{{ $brand->logo }}"
                                                            data-toggle="lightbox"><img src="{{ $brand->logo }}" alt=""
                                                                style="width:30px; height:30px;"></a>
                                                    </div>
                                                </td>
                                                <td class="">78</td>
                                                <td class=" sorting_1">{{ $brand->brand_name }}</td>
                                                <td class="">{{ $brand->slug }}</td>
                                                <td class="">
                                                    <div class="text-center">
                                                        <a href="http://localhost/azanholesale/admin/products/print_barcodes/?category=110"
                                                            title="" class="tip"
                                                            data-original-title="Print Barcodes"><i
                                                                class="fa fa-print"></i></a>
                                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/110"
                                                            data-toggle="modal" data-target="#myModal"
                                                            class="tip" title=""
                                                            data-original-title="Edit Category"><i
                                                                class="fa fa-edit"></i></a>
                                                        <a href="#" class="tip po" title=""
                                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/110'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                                            rel="popover" data-original-title="<b>Delete Category</b>"><i
                                                                class="fa fa-trash-o"></i></a>
                                                    </div>
                                                </td>
                                            </div>
                                        @endif

                                    </tr>

                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="exampleModalLabel"
            data-bs-backdrop="static" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Add New Employee</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="#" method="POST" id="add_employee_form" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body p-4 bg-light">
                            <div class="row">
                                <div class="col-lg">
                                    <label for="fname">First Name</label>
                                    <input type="text" name="fname" class="form-control" placeholder="First Name"
                                        required>
                                </div>
                                <div class="col-lg">
                                    <label for="lname">Last Name</label>
                                    <input type="text" name="lname" class="form-control" placeholder="Last Name" required>
                                </div>
                            </div>
                            <div class="my-2">
                                <label for="email">E-mail</label>
                                <input type="email" name="email" class="form-control" placeholder="E-mail" required>
                            </div>
                            <div class="my-2">
                                <label for="phone">Phone</label>
                                <input type="tel" name="phone" class="form-control" placeholder="Phone" required>
                            </div>
                            <div class="my-2">
                                <label for="post">Post</label>
                                <input type="text" name="post" class="form-control" placeholder="Post" required>
                            </div>
                            <div class="my-2">
                                <label for="avatar">Select Avatar</label>
                                <input type="file" name="avatar" class="form-control" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" id="add_employee_btn" class="btn btn-primary">Add Employee</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div style="display: none;">
        <input type="hidden" name="form_action" value="" id="form_action" />
        <input type="submit" name="submit" value="submit" id="action-form-submit" />
    </div>

    <form action="{{ route('admin.brands.store') }}" id="action-form" method="post" accept-charset="utf-8"
        enctype="multipart/form-data">
        @csrf

        <div class="modal fade" id="modalSubscriptionForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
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
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit</p>
                    </div>
                    <div class="modal-body mx-3">
                        <div class="md-form mb-5">
                            <label data-error="wrong" data-success="right" for="form3">Code</label>
                            <input type="text" id="form3" class="form-control validate">
                        </div>

                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="form2">Name<span
                                    style="color: red">*</span></label>
                            <input type="text" id="form2" class="form-control validate">
                        </div>

                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="form2">Slug<span
                                    style="color: red">*</span></label>
                            <input type="text" id="form2" class="form-control validate">
                        </div>

                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="form2">Description</label>
                            <input type="text" id="form2" class="form-control validate">
                        </div>

                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="form2">Image</label>
                            <input type="file" id="form2" class="form-control validate">
                        </div>

                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary">Add Brand</button>
                    </div>
                </div>
            </div>
        </div>

    </form>

@endsection
