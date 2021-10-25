@extends('admin.layouts.master')
@section('title')
    Category List
@endsection
@section('content')
<form action="" id="action-form"
method="post" accept-charset="utf-8" enctype="multipart/form-data">
<input type="hidden" name="token"
    value="703495a7e93dc89aca952a1eb5d7910e" />
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Categories
        </h2>

        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle"
                        href="#">
                        <i class="icon fa fa-tasks tip"
                            data-placement="left" title="Actions"></i>
                    </a>
                    <ul class="dropdown-menu pull-right tasks-menus"
                        role="menu" aria-labelledby="dLabel">
                        <li>
                            <a href="#" data-toggle="modal"
                                data-target="#myModal">
                                <i class="fa fa-plus"></i> Add Category </a>
                        </li>
                        <li>
                            <a href="admin/system_settings/import_categories"
                                data-toggle="modal" data-target="#myModal">
                                <i class="fa fa-plus"></i> Import Categories
                            </a>
                        </li>
                        <li>
                            <a href="#" id="excel"
                                data-action="export_excel">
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
                    <table id="CategoryTable"
                        class="table table-bordered table-hover table-striped reports-table">
                        <thead>
                            <tr>
                                <th
                                    style="min-width:30px; width: 30px; text-align: center;">
                                    <input class="checkbox checkth"
                                        type="checkbox" name="check" />
                                </th>
                                <th
                                    style="min-width:40px; width: 40px; text-align: center;">
                                    Image </th>
                                <th>Category Code</th>
                                <th>Category Name</th>
                                <th>Slug</th>
                                <th>Parent Category</th>
                                <th style="width:100px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody role="alert" aria-live="polite"
                            aria-relevant="all">
                            <tr class="odd">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="110"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">78</td>
                                <td class=" sorting_1">After Shave &amp;
                                    Balm</td>
                                <td class="">after-shave-balm</td>
                                <td class="">Men's</td>
                                <td class="">
                                    <div class="text-center">
                                        <a href="http://localhost/azanholesale/admin/products/print_barcodes/?category=110"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/110"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/110'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="even">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="117"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">85</td>
                                <td class=" sorting_1">Baby Bath and Body
                                    Wash</td>
                                <td class="">baby-bath-and-body-wash</td>
                                <td class="">Baby Care</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=117"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/117"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/117'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="odd">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="167"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">10203040</td>
                                <td class=" sorting_1">Baby Care</td>
                                <td class="">baby-care</td>
                                <td class=""></td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=167"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/167"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/167'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="even">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="113"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">81</td>
                                <td class=" sorting_1">Baby Cream</td>
                                <td class="">Baby-Cream</td>
                                <td class="">Baby Care</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=113"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/113"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/113'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="odd">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="122"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">90</td>
                                <td class=" sorting_1">Baby Detergent</td>
                                <td class="">Baby-Detergent</td>
                                <td class="">Baby Care</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=122"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/122"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/122'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="even">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="121"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">89</td>
                                <td class=" sorting_1">Baby Gift Set</td>
                                <td class="">Baby-Gift-Set</td>
                                <td class="">Baby Care</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=121"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/121"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/121'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="odd">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="114"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">82</td>
                                <td class=" sorting_1">Baby Lotion</td>
                                <td class="">baby-lotion</td>
                                <td class="">Baby Care</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=114"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/114"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/114'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="even">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="125"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">93</td>
                                <td class=" sorting_1">Baby Milk</td>
                                <td class="">Baby-Milk</td>
                                <td class="">Baby Care</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=125"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/125"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/125'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="odd">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="119"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">87</td>
                                <td class=" sorting_1">Baby Nappy</td>
                                <td class="">Baby-Nappy</td>
                                <td class="">Baby Care</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=119"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/119"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/119'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="even">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="116"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">84</td>
                                <td class=" sorting_1">Baby Oil</td>
                                <td class="">Baby-Oil</td>
                                <td class="">Baby Care</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=116"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/116"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/116'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="odd">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="159"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">129</td>
                                <td class=" sorting_1">Baby Petroleum Jelly
                                </td>
                                <td class="">baby-petroleum-jelly</td>
                                <td class="">Baby Care</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=159"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/159"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/159'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="even">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="115"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">83</td>
                                <td class=" sorting_1">Baby Powder</td>
                                <td class="">Baby-Powder</td>
                                <td class="">Baby Care</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=115"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/115"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/115'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="odd">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="112"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">80</td>
                                <td class=" sorting_1">Baby Shampoo &amp;
                                    Conditioner</td>
                                <td class="">Baby-Shampoo-and-Conditioner
                                </td>
                                <td class="">Baby Care</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=112"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/112"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/112'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="even">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="138"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">120</td>
                                <td class=" sorting_1">Baby Soap</td>
                                <td class="">baby-soap</td>
                                <td class="">Baby Care</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=138"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/138"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/138'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="odd">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="193"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">159</td>
                                <td class=" sorting_1">Baby Sun Protect</td>
                                <td class="">baby-sun-protect</td>
                                <td class="">Baby Care</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=193"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/193"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/193'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="even">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="123"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">91</td>
                                <td class=" sorting_1">Baby Toothbrush</td>
                                <td class="">baby-toothbrush</td>
                                <td class="">Baby Care</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=123"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/123"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/123'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="odd">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="124"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">92</td>
                                <td class=" sorting_1">Baby Toothpaste</td>
                                <td class="">baby-toothpaste</td>
                                <td class="">Baby Care</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=124"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/124"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/124'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="even">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="118"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">86</td>
                                <td class=" sorting_1">Baby Wipes</td>
                                <td class="">Baby-Wipes</td>
                                <td class="">Baby Care</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=118"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/118"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/118'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="odd">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="135"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">110</td>
                                <td class=" sorting_1">Bath Lily</td>
                                <td class="">bath-lily</td>
                                <td class="">Body Care</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=135"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/135"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/135'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="even">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="47"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">15</td>
                                <td class=" sorting_1">BB and CC Cream</td>
                                <td class="">bb-and-cc-cream</td>
                                <td class="">Beauty Care</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=47"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/47"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/47'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="odd">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="181"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">147</td>
                                <td class=" sorting_1">Beard Cream</td>
                                <td class="">beard-cream</td>
                                <td class="">Men's</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=181"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/181"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/181'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="even">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="93"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">61</td>
                                <td class=" sorting_1">Beard Oil</td>
                                <td class="">Beard-Oil</td>
                                <td class="">Men's</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=93"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/93"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/93'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="odd">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="173"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">100080</td>
                                <td class=" sorting_1">Beauty Care</td>
                                <td class="">beauty-care</td>
                                <td class=""></td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=173"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/173"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/173'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="even">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="48"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">16</td>
                                <td class=" sorting_1">Blush</td>
                                <td class="">Blush</td>
                                <td class="">Beauty Care</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=48"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/48"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/48'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr class="odd">
                                <td class="">
                                    <div class="text-center">
                                        <div class="icheckbox_square-blue"
                                            style="position: relative;"
                                            aria-checked="false"
                                            aria-disabled="false"><input
                                                class="checkbox multi-select input-xs"
                                                type="checkbox" name="val[]"
                                                value="40"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"><ins
                                                class="iCheck-helper"
                                                style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                        </div>
                                    </div>
                                </td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="{{ asset('admin') }}/table_asset/uploads/thumbs/no_image.png"
                                            data-toggle="lightbox"><img
                                                src="http://localhost/azanholesale/assets/uploads/thumbs/no_image.png"
                                                alt=""
                                                style="width:30px; height:30px;"></a>
                                    </div>
                                </td>
                                <td class="">8</td>
                                <td class=" sorting_1">Body and Face Lotion
                                </td>
                                <td class="">body-and-face-lotion</td>
                                <td class="">Body Care</td>
                                <td class="">
                                    <div class="text-center"><a
                                            href="http://localhost/azanholesale/admin/products/print_barcodes/?category=40"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="http://localhost/azanholesale/admin/system_settings/edit_category/40"
                                            data-toggle="modal"
                                            data-target="#myModal"
                                            class="tip" title=""
                                            data-original-title="Edit Category"><i
                                                class="fa fa-edit"></i></a>
                                        <a href="#" class="tip po" title=""
                                            data-content="<p>Are you sure?</p><a class='btn btn-danger po-delete' href='http://localhost/azanholesale/admin/system_settings/delete_category/40'>Yes I'm sure</a> <button class='btn po-close'>No</button>"
                                            rel="popover"
                                            data-original-title="<b>Delete Category</b>"><i
                                                class="fa fa-trash-o"></i></a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>


                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div style="display: none;">
    <input type="hidden" name="form_action" value="" id="form_action" />
    <input type="submit" name="submit" value="submit"
        id="action-form-submit" />
</div>
</form>


@endsection
