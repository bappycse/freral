@extends('admin.layouts.master')
@section('title')
    Coupon List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Setting</a></li>
                <li class="active">Coupon</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Coupon List
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('coupon-create')
                            <li>
                                <a href="#" data-toggle="modal" data-target="#addCouponModalForm">
                                    <i class="fa fa-plus"></i>Add Coupon </a>
                            </li>
                            @endcan
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-excel-o"></i>Export to Excel file
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-pdf-o"></i>Download to Pdf file
                                </a>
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
                        excel and pdf.
                    </p>
                    @include('admin.alert_message')
                    <div class="table-responsive">
                        <table id="example" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Customer Name </th>
                                    <th>Coupon Code</th>
                                    <th>Start Date</th>
                                    <th>Expired Date</th>
                                    <th>Coupon Type</th>
                                    <th>Value</th>
                                    <th>Maximum Amount for Use</th>
                                    <th>Max Use</th>
                                    <th>Number of time used</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($coupons as $coupon)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        @if ($coupon->customer)
                                            <td>{{ $coupon->customer->name }}</td>
                                        @else
                                            <td></td>
                                        @endif
                                        <td class="text-center">{{ $coupon->coupon_code }}</td>
                                        <td class="text-center">{{ $coupon->start_date }}</td>
                                        <td class="text-center">{{ $coupon->expired_date }}</td>
                                        <td class="text-center">{{ ucfirst($coupon->coupon_type) }}</td>
                                        <td class="text-center">{{ $coupon->value }}</td>
                                        <td class="text-center">{{ $coupon->max_amount_use }}</td>
                                        <td class="text-center">{{ $coupon->max_use }}</td>
                                        <td class="text-center">{{ $coupon->number_of_time_used }}</td>
                                        <td class="text-center">

                                            @if ($coupon->status == 1)
                                                <strong class="text-success">Active</strong>
                                            @else
                                                <strong class="text-warning">InActive</strong>
                                            @endif

                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                @if ($coupon->status == 1)
                                                    <a href="{{ route('admin.coupon.status', $coupon->id) }}">
                                                        <i class="fa fa-unlock"></i>
                                                    </a>
                                                @else
                                                    <a href="{{ route('admin.coupon.status', $coupon->id) }}">
                                                        <i class="fa fa-lock"></i>
                                                    </a>
                                                @endif
                                                {{-- <span> &nbsp; &nbsp; &nbsp; </span> --}}
                                                <a href="" title="" class="tip"
                                                    data-original-title="Print Barcodes"><i class="fa fa-print"></i>
                                                </a>
                                                @can('coupon-edit')
                                                <a href="" onclick="editBrandModal({{ $coupon->id }})"
                                                    data-toggle="modal" data-target="#editCouponModalForm" class="tip"
                                                    data-original-title="Edit Category"><i class="fa fa-edit"></i>
                                                </a>
                                                @endcan
                                                @can('coupon-delete')
                                                <a class="" href="#"
                                                    onclick="
                                                var result = confirm('Are you sure you want to delete this record?');
                                                if(result){
                                                event.preventDefault();
                                                document.getElementById('delete-form-{{ $coupon->id }}').submit();
                                                }">
                                                    <i class="fa fa-trash-o"></i>
                                                </a>
                                                <form method="POST" id="delete-form-{{ $coupon->id }}"
                                                    action="{{ route('admin.coupon.destroy', [$coupon->id]) }}">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" name="_method" value="DELETE">
                                                </form>
                                                @endcan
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

    {{-- Start Insert Modal --}}
    <div class="modal fade" id="addCouponModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Cuopon</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                <form action="{{ route('admin.coupon.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body mx-3">
                        <div class="md-form mb-5">
                            <label data-error="wrong" data-success="right" for="customer">Customer </label>
                            <select name="customer" id="" class="form-control requried">
                                <option value="">Select Customer</option>
                                @forelse ($customers as $customer)
                                    <option value={{ $customer->id }}>{{ $customer->name }}</option>
                                @empty
                                @endforelse

                            </select>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="cupon_number">Coupon Number</label>
                            <input type="text" name="cupon_number" id="cupon_number"
                                value="{{ strtoupper(Str::random(10)) }}" class="form-control validate"
                                required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="start_date">Start Date</label>
                            <input type="date" name="start_date" id="start_date" class="form-control validate"
                                required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="expired_date">Expired Date</label>
                            <input type="date" name="expired_date" id="expired_date" class="form-control validate"
                                required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="coupon_type">Coupon Type</label>
                            <select name="coupon_type" id="" class="form-control validate">
                                <option value="flate">Flate</option>
                                <option value="percentage">Percentage</option>
                                <option value="freeshipping">Free Shipping</option>
                            </select>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="value">Value</label>
                            <input type="number" min="0" name="value" id="value"
                                class="form-control validate" required>
                        </div>
						<div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="value">Maximum Amount for Use</label>
                            <input type="number" min="0" name="max_amount_use" id="max_amount_use" class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="max_use">Max Use</label>
                            <input type="text" name="max_use" id="max_use" class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="number_of_time_used">Max of Time of
                                Used</label>
                            <input type="text" name="number_of_time_used" id="number_of_time_used"
                                class="form-control validate" required>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary">Add Coupon</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    {{-- Start Edit Modal --}}
    <div class="modal fade" id="editCouponModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Update Coupon</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                {{-- Start Update Modal --}}
                <div id="UpdateCouponModalForm">
                </div>

                {{-- End Update Modal --}}
            </div>
        </div>
    </div>
    {{-- End Edit Modal --}}
@endsection
@push('scripts')
    <script>
        function editBrandModal(couponId) {
            // console.log(couponId);
            $.ajax({
                    url: '{{ URL::route('admin.coupon.edit', 'couponId') }}',
                    type: 'GET',
                    data: {
                        id: couponId
                    },

                })

                .done(function(data) {

                    $("#UpdateCouponModalForm").html(data.html);
                    console.log(data);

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
    </script>
@endpush
