@extends('admin.layouts.master')
@section('title')
    Product List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Products</a></li>
                <li class="active">List Products</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Products (All Warehouses)
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">

                            <li>
                                <a href="{{ route('admin.products.create') }}">
                                    <i class="fa fa-plus"></i> Add Products </a>
                            </li>
                            <li>
                                <a href="admin/system_settings/import_categories" data-toggle="modal"
                                    data-target="#myModal">
                                    <i class="fa fa-plus"></i> Import Product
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
                                    Products </a>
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

                        <table id="datatable" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th style="min-width:30px; width: 30px; text-align: center;">
                                        <input class="checkbox checkth" type="checkbox" name="check" />
                                    </th>
                                    <th style="min-width:40px; width: 40px; text-align: center;">
                                        Image
                                    </th>
                                    <th>Sku</th>
                                    <th>Name</th>
                                    <th>Brand</th>
                                    <th>Category</th>
                                    <th>Cost</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total Quantity</th>
                                    <th>Unit</th>
                                    <th>Alert Quantity</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($products as $product)
                                    <tr>
                                        <td class="">
                                            <div class="text-center">
                                                <div class="icheckbox_square-blue" style="position: relative;"
                                                    aria-checked="false" aria-disabled="false"><input
                                                        class="checkbox multi-select input-xs" type="checkbox" name="val[]"
                                                        value="110"
                                                        style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;">
                                                    <ins class="iCheck-helper"
                                                        style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                <a href="" data-toggle="lightbox"><img src="" alt=""
                                                        style="width:30px; height:30px;">
                                                    {{-- {{ asset('storage/images/brand') }}/{{ $brand->logo }} --}}
                                                </a>
                                            </div>
                                        </td>
                                        <td class="">{{ $product->sku }}</td>
                                        <td class="">{{ $product->name }}</td>
                                        <td class="">{{ $product->brand->brand_name }}</td>
                                        <td class="">{{ $product->categories[0]->name }}</td>
                                        <td class="">Cost</td>
                                        <td class="">{{ $product->productPrices[0]->warehouse->name }}-{{ $product->productPrices[0]->price }}</td>
                                        <td class="">{{ $product->productPrices[0]->warehouse->name }}-{{ $product->productPrices[0]->quantity }}</td>
                                        <td class="">Total Quantity</td>
                                        <td class="">
                                            @if ($product->unit)
                                                {{ $product->unit->name }}
                                            @endif
                                        </td>
                                        <td class="">Alert Quantity</td>
                                        {{-- {{ Str::limit($brand->logo_description, 50) }} --}}
                                        <td class="">
                                            <div class="text-center">
                                                <div class="text-center">
                                                    <a href="" onclick="3" data-toggle="modal" data-target="#modalEditForm"
                                                        class="tip" data-original-title="Edit Warehouse"><i
                                                            class="fa fa-edit"></i>
                                                    </a>

                                                    <a class="" href="#" onclick="#">
                                                        <i class="fa fa-trash-o"></i>
                                                    </a>
                                                    {{-- <form method="POST" id="delete-form-{{ $warehouse->id }}"
                                 action="{{ route('admin.warehouses.destroy', [$warehouse->id]) }}">
                                 {{ csrf_field() }}
                                 <input type="hidden" name="_method" value="DELETE">
                              </form> --}}
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
