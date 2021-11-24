@extends('admin.layouts.master')
@section('title')
Expense Quotation List
@endsection
@section('content')
<div class="row">
<div class="col-sm-12 col-md-12">
<ul class="breadcrumb">
    <li><a href="#">Home</a></li>
    <li class="active">Quotation</li>
    <li class="right_log hidden-xs">
        Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
    </li>
</ul>
</div>
</div>

<div class="box">
<div class="box-header">
<h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Quotations (All Warehouses)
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
                        <i class="fa fa-plus"></i> Add Quotation </a>
                </li>
                <li>
                    <a href="#" id="excel" data-action="export_excel">
                        <i class="fa fa-file-excel-o"></i> Export to Excel file </a>
                </li>
                <li>
                  <a href="#" id="excel" data-action="export_pdf">
                      <i class="fa fa-file-pdf-o"></i> Combine to Pdf </a>
              </li>
                <li class="divider"></li>
                <li>
                    <a href="#" id="delete" data-action="delete">
                        <i class="fa fa-trash-o"></i> Delete Quotation </a>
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
        @include('admin.alert_message')
        <div class="table-responsive">
            <table id="example" class="table table-bordered table-hover table-striped reports-table">
                <thead>
                    <tr>
                        <th style="min-width:30px; width: 30px; text-align: center;">
                            <input class="checkbox checkth" type="checkbox" name="check" />
                        </th>
                        <th>Date</th>
                        <th>Reference No</th>
                        <th>Biller</th>
                        <th>Customer</th>
                        <th>Supllier</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th style="width:100px;">Actions</th>
                    </tr>
                </thead>
                <tbody role="alert" aria-live="polite" aria-relevant="all">
                    @forelse ($quotes as $quote)
                        <tr>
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
                                <td class="">{{$quote->date}}</td>
                                <td class="">{{$quote->reference_no}}</td>
                                <td class="">{{$quote->customer_id}}</td>
                                <td class="">{{$quote->warehouse_id}}</td>
                                <td class="">{{$quote->biller_id}}</td>
                                <td class="">{{$quote->supplier_id}}</td>
                                <td class="">{{$quote->status}}</td>
                                <td class="">
                                    <div class="text-center">
                                        <a href="http://localhost/azanholesale/admin/products/print_barcodes/?category=110"
                                            title="" class="tip"
                                            data-original-title="Print Barcodes"><i
                                                class="fa fa-print"></i></a>
                                        <a href="" onclick="editUnitModal"
                                            data-toggle="modal" data-target="#modalEditForm"
                                            class="tip"
                                            data-original-title="Edit Expense Category"><i
                                                class="fa fa-edit"></i></a>

                                        {{-- <a class="" href="#" onclick="
                                        var result = confirm('Are you sure you want to delete this record?');

                                        if(result){
                                        event.preventDefault();
                                        document.getElementById('delete-form-{{ $unit->id }}').submit();
                                        }">
                                            <i class="fa fa-trash-o"></i>
                                        </a>

                                        <form method="POST" id="delete-form-{{ $unit->id }}"
                                            action="{{ route('admin.units.destroy', [$unit->id]) }}">
                                            {{ csrf_field() }}
                                            <input type="hidden" name="_method" value="DELETE">
                                        </form> --}}
                                    </div>
                                </td>
                            </div>
                        </tr>
                        @empty
                        <span>Data Not Found</span>
                      
                        
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
</div>




@endsection
