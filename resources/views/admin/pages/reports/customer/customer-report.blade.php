@extends('admin.layouts.master')
@section('title')
    Customer Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Customer Report</a></li>
                <li class="active">Customer Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box customer-table">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-users"></i>Customers</h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="{{ route('admin.report.all_customer_report_pdf') }}" class="tip" title=""
                            data-original-title="Download as PDF">
                            <i class="icon fa fa-file-pdf-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="{{ route('admin.report.all_customer_report_excel') }}" class="tip" title=""
                            data-original-title="Download as XLS">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="#" id="image" class="tip" title="" data-original-title="Save as Image">
                            <i class="icon fa fa-file-picture-o"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">

                    <p class="introtext">Please click view report to check the customer report.</p>

                    <div class="table-responsive">
                        <div id="CusData_wrapper" class="dataTables_wrapper form-inline" role="grid">
							<div id="">
								<form action="{{ route('admin.report.customer_report_search') }}" id="customer-search" method="GET" accept-charset="utf-8">
									<table class="table">
										<tr>
											<th style="width: 50%">
												<input type="hidden" name="search" value="1">
											</th>
											<th class="text-right" style="width: 50%">
												<input type="text" class="form-control" name="name" value="{{ request()->name }}" id="add_customer"placeholder="Enter Customers Name " autocomplete="on">
												<input type="hidden" id="customer_id" name="customer_id" value="{{ request()->customer_id }}">
											</th>
										</tr>
									</table>
									
								</form>
							</div>	
                            <table id="example"
                                class="table table-bordered table-condensed table-hover table-striped"
                                aria-describedby="CusData_info">
                                <thead>
                                    <tr class="primary" role="row">
                                        <th> Name</th>
                                        <th>Phone</th>
                                        <th>Email Address</th>
                                        <th>Total Sales</th>
                                        <th>Total Amount</th>
                                        <th> Paid</th>
                                        <th> Balance</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                @php
                                    $total_sales = 0;
                                    $grand_total_amount = 0;
                                    $paid_total_amount = 0;
                                    $balance = 0;
                                @endphp
                                <tbody>
                                    @foreach ($data['customer_report'] as $item)
                                        @if ($item->product_order)
                                            <tr>
                                                <td class="">
                                                    {{ ucfirst($item->name) }}</td>
                                                <td class="text-center">{{ $item->phone ? $item->phone : '' }}</td>
                                                <td>{{ $item->email ? $item->email : '' }}</td>
                                                <td class="text-right">
                                                    {{ number_format($item->product_order->total_sales, 2) }}
                                                    @php
                                                        $total_sales += $item->product_order->total_sales;
                                                    @endphp
                                                </td>
                                                <td class="text-right">
                                                    {{ number_format($item->product_order->grand_total_amount, 2) }}
                                                    @php
                                                        $grand_total_amount += $item->product_order->grand_total_amount;
                                                    @endphp
                                                </td>
                                                <td class="text-right">
                                                    {{ number_format($item->product_order->paid_total_amount, 2) }}
                                                    @php
                                                        $paid_total_amount += $item->product_order->paid_total_amount;
                                                    @endphp
                                                </td>
                                                <td class="text-right">
                                                    {{ number_format($item->product_order->grand_total_amount - $item->product_order->paid_total_amount, 2) }}
                                                    @php
                                                        $balance += $item->product_order->grand_total_amount - $item->product_order->paid_total_amount;
                                                    @endphp
                                                </td>
                                                <td class="text-center">
                                                    <a class="tip" title=""
                                                        href="{{ route('admin.customer.details', $item->id) }}"
                                                        data-original-title="View Report"><span
                                                            class="label label-primary">View
                                                            Report</span></a>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th class="text-right" colspan="3">Total :</th>
                                        <th class="text-right"> {{ number_format($total_sales, 2) }}
                                        </th>
                                        <th class="text-right">
                                            {{ number_format($grand_total_amount, 2) }}
                                        </th>
                                        <th class="text-right">
                                            {{ number_format($paid_total_amount, 2) }}
                                        </th>
                                        <th class="text-right">
                                            {{ number_format($balance, 2) }}
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-md-6"></div>
                        <div class="text-right col-sm-6 col-md-6"> {{ $data['customer_report']->links() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>
    <script type="text/javascript">
        // $(document).ready(function() {
        //     $('#image').click(function(event) {
        //         event.preventDefault();
        //         html2canvas($('.customer-table'), {
        //             onrendered: function(canvas) {
        //                 openImg(canvas.toDataURL());
        //             }
        //         });
        //         return false;
        //     });
        // });
        $('#image').click(function() {
            html2canvas($('.customer-table'), {
                onrendered: function(canvas) {
                    var a = document.createElement('a');
                    // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                    a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                    a.download = 'customer-report.jpg';
                    a.click();
                }
            });
        });
        // $(document).ready(function() {
            // var table = $('#example').DataTable({
                // responsive: true
            // });


        // });
	$("#add_customer").autocomplete({

		minLength: 3,
		source: function(request, response) {
			$.ajax({
				type: "get",
				url: '{{ URL::route('admin.customer.search_product_for_people') }}',
				data: {
					term: request.term
				},
				success: response,
				dataType: 'json',
				maxResults: 10,
				delay: 100
			});

		},

		// response: function(event, ui){
		// ui.content.push({value: 'Near Me',data: 'Near Me',lat: '',lng: ''});
		// },
		//minLength: 2,
		autoFocus: true,
		open: function(event) {},
		close: function() {},
		focus: function(event, ui) {

		},
		open: function() {
			//$('.ui-autocomplete').prepend('<li class="ui-menu-item"><div id="ui-id-45644" tabindex="-1" style="color:#2eaae1;" class="ui-menu-item-wrapper" onclick="getLocation();"><i class="fas fa-location-arrow" style="margin-top:3px"></i> Near Me</div></li>');
		},
		select: function(event, ui) {
			var customer_id = ui.item.data;
			// console.log(product_id);
			$("#customer_id").val(customer_id);
			
			setTimeout(() => {
                $('#customer-search').submit();
            }, 2000);
			// $.ajax({
			//     type: "get",
			//     url: '{{ URL::route('admin.report.report_by_product') }}',
			//     data: {
			//         product_id: product_id,
			//     },
			//     success: function(response) {
			//         console.log(response.term);
			//         // $("#add_item").val('');
			//         $("#reportResult").html(response.html);

			//     },
			//     dataType: 'json',
			//     maxResults: 10,
			//     delay: 100
			// });

		}
		});
		
    </script>
@endpush
