@extends('admin.layouts.master')
@section('title')
    Supplier List
@endsection
@section('content')
    <div class="box">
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
                                        <input class="checkbox checkth" type="checkbox" name="check" />
                                    </th>
                                </th>
                                <th>Image</th>
                                <th>Code</th>
                                <th>Name Address</th>
                                <th>Brand</th>
                                <th>Ccatagory</th>
                                <th>Cost</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Unit</th>
                                <th>Aleart Quantity</th>
                                <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                    <tr>
                                       
                                        <td class="">
                                            <div class="text-center">
                                                <div class="icheckbox_square-blue" style="position: relative;"
                                                    aria-checked="false" aria-disabled="false">
                                                    <input class="checkbox multi-select input-xs" type="checkbox"
                                                        name="val[]" value="110"
                                                        style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;">
                                                    <ins class="iCheck-helper"
                                                        style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;">
                                                    </ins>
                                                </div>
                                            </div>
                                        </td>
                                        <td class=""><img src="" alt=""></td> 
                                        <td class=""></td>
                                        <td class=""></td>
                                        <td class=""></td>
                                        <td class="">Retailer</td>
                                        <td class="">Gold</td>
                                        <td class="">12345</td>
                                        <td class="">54321</td>
                                        <td class=""></td>
                                        <td class=""></td>
                                        <td class=""></td>
                                    </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    


@endsection
@push('scripts')


    <script>
		$(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });

            new $.fn.dataTable.FixedHeader(table);
        });
	
    </script>
@endpush


