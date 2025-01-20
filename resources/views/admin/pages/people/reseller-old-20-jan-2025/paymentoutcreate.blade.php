@extends('admin.layouts.master')
@section('title')
    Reseller Payment List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Resellers</a></li>
                <li class="active">Payment Out List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
				</li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Create Payment out
            </h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="#" class="toggle_up tip" title="" data-original-title="Hide Form">
                            <i class="icon fa fa-toggle-up"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="toggle_down tip" title="" data-original-title="Show Form">
                            <i class="icon fa fa-toggle-down"></i>
                        </a>
                    </li>
                </ul>
            </div>
            
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
					<form action="{{ route('admin.reseller.paymentout_store',$reseller_id) }}" method="POST" enctype="multipart/form-data">
						@csrf

						<div class="row">
							<div class="col-md-6">
								<h2>Payment Out Details</h2>
								<div class="md-form mb-6">
									<label for="name">Transaction Id/Track Id</label>
									<input type="text" name="payment_number" id="payment_number" class="form-control validate"
										placeholder="Transaction Id/Track Id" required>
									@error('payment_number')
										<div class="alert alert-danger">{{ $message }}</div>
									@enderror
								</div>

								<div class="md-form mb-6">
									<label for="email">date</label>
									<input type="date" name="date" id="date" class="form-control validate"
										placeholder="Date">
									<span id="date_error"></span>
									@error('date')
										<div class="alert alert-danger">{{ $message }}</div>
									@enderror
								</div>
								<div class="md-form mb-6">
									<label for="phone">Amount</label>
									<input type="text" name="amount" id="amount" class="form-control validate"
										value="" placeholder="Amount" required>
									<span id="amount_error"></span>
									@error('amount')
										<div class="alert alert-danger">{{ $message }}</div>
									@enderror
								</div>
							</div>
							<div class="col-md-6">
								<h2>Payment Details</h2>
								<div class="md-form mb-4">
									<label for="address">Payment By</label>
									<input type="text" name="store_name" id="store_name" Class="form-control validate"
										placeholder="Store Name" required>
									@error('store_name')
										<div class="alert alert-danger">{{ $message }}</div>
									@enderror
								</div>
								<div class="md-form mb-4">
									<label for="district_id">Payment info</label>
									<textarea name="payment_info" id="payment_info" Class="form-control validate" required>
										
									</textarea>
									@error('store_phone')
										<div class="alert alert-danger">{{ $message }}</div>
									@enderror
								</div>
								
							</div>
						</div>
						<div class="box-content">
							<div class="row">
								<div class="col-lg-12">
									<p class="introtext">Please customize the report below</p>

									<div id="form" style="display: none;">

										<form action="{{ route('admin.customer.sales_report') }}" method="post"
											enctype="multipart/form-data">
											@csrf
											<input type="hidden" name="customer_id" value="{{ $reseller_id }}">
											<div class="row">
												
												<div class="col-sm-3">
													<div class="form-group">
														<label for="start_date">Start Date</label>
														<input type="date" name="start_date" id="start_date"
															class="form-control validate" value="" required>
													</div>
												</div>
												<div class="col-sm-3">
													<div class="form-group">
														<label for="end_date">End Date</label>
														<input type="date" name="end_date" id="end_date"
															class="form-control validate" value="{{ date('Y-m-d') }}">
													</div>
												</div>
												<div class="col-sm-3">
													<label for=""> &nbsp;</label>
													<div class="controls">
														<input type="submit" name="submit_sale_report" value="Submit"
															class="btn btn-primary btn-block input-xs">
													</div>
												</div>
											</div>
										</form>
									</div>
									<div class="clearfix"></div>

									<div class="table-responsive">

										<table
											class="table table-bordered table-hover table-striped table-condensed reports-table reports-table ">
											<thead>
												<tr role="row">
													<th>SL</th>
													<th>Date</th>
													<th>Order ID</th>
													<th>Biller</th>
													<th>Customer</th>
													<th>Warehouse</th>
													<th>Quantity</th>
													<th>Grand Total</th>
													<th>Paid</th>
													<th>Due</th>
													<th>Payment Status</th>
													<th>Actions</th>
												</tr>
											</thead>
											@php
												$grand_qty = 0;
												$total = 0;
												$total_paid = 0;
												$total_due = 0;
											@endphp

											<tbody>
												@forelse ($reseller_sales as $item)
													@if($item->order_status!=0)
													<tr>
														<td class="text-center">{{ $loop->iteration }}</td>
														<td class="text-center"
															onClick="saleDetails({{ $item->id }})"
															data-toggle="modal" data-target="#modalDetails">
															{{ $item->order_date }}</td>
														<td class="text-center" class="text-center"
															onClick="saleDetails({{ $item->id }})"
															data-toggle="modal" data-target="#modalDetails">
															@php
																$extrastr = $item->id;
																if (strlen($item->id) < 6) {
																	$extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
															} @endphp
															ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
														</td>
														<td class="text-center" class="text-center"
															onClick="saleDetails({{ $item->id }})"
															data-toggle="modal" data-target="#modalDetails">
															{{ $item->user ? ucfirst($item->user->name) : '' }}</td>
														<td class="text-center" class="text-center"
															onClick="saleDetails({{ $item->id }})"
															data-toggle="modal" data-target="#modalDetails">
															{{ $item->customer ? ucfirst($item->customer->name) : $item->name }}
														</td>
														<td class="text-center" class="text-center"
															onClick="saleDetails({{ $item->id }})"
															data-toggle="modal" data-target="#modalDetails">
															{{ ucfirst($item->warehouse->name) }}</td>
														<td class="text-right" class="text-center"
															onClick="saleDetails({{ $item->id }})"
															data-toggle="modal" data-target="#modalDetails">
															@php
																$grand_qty += $item->total_qty;
															@endphp
															<strong>{{ $item->total_qty }}</strong>
														</td>
														<td class="text-right" class="text-center"
															onClick="saleDetails({{ $item->id }})"
															data-toggle="modal" data-target="#modalDetails">
															@php
																$total += $item->grand_total;
															@endphp
															<strong>{{ $item->grand_total }}</strong>
														</td>
														<td class="text-right" class="text-center"
															onClick="saleDetails({{ $item->id }})"
															data-toggle="modal" data-target="#modalDetails">
															@php
																$total_paid += $item->paid;
															@endphp
															<strong>{{ $item->paid }}</strong>
														</td>
														<td class="text-right" class="text-center"
															onClick="saleDetails({{ $item->id }})"
															data-toggle="modal" data-target="#modalDetails">
															@php
																$total_due += $item->due;
															@endphp
															<strong>{{ $item->due }}</strong>
														</td>
														<td class="text-center" class="text-center"
															onClick="saleDetails({{ $item->id }})"
															data-toggle="modal" data-target="#modalDetails">
															<div class="text-center">

																@if ($item->payment_status == 2)
																	<span class="label label-warning">
																		{{ 'Partial' }}</span>
																@elseif($item->payment_status == 0)
																	<span class="label label-danger">
																		{{ 'Due' }}</span>
																@elseif($item->payment_status == 1)
																	<span class="label label-success">
																		{{ 'Paid' }}</span>
																@endif

															</div>
														</td>
														<td>
															<div class="text-center">
																<div class="btn-group text-left">
																	<button type="button"
																		class="btn btn-default btn-xs btn-primary dropdown-toggle"
																		data-toggle="dropdown">Actions <span
																			class="caret"></span></button>
																	<ul class="dropdown-menu pull-right" role="menu">
																		<li>
																			<a href="{{ route('admin.sales.view', $item->id) }}"><i
																					class="fa fa-file-text-o"></i> Sale Details</a>
																		</li>
																		@if ($item->order_status == 0 || $item->order_status == 4 || $item->order_status == 5 || $item->order_status == 6)
																		@else
																			<li><a href="{{ route('admin.sales.edit', $item->id) }}"
																					class="sledit"> <i class="fa fa-edit"></i>Edit
																					Sale</a>
																			</li>
																			<li><a href="#" onClick="addressEdit({{ $item->id }})" data-toggle="modal" data-target="#modaladdressform"
																					class="sledit"> <i class="fa fa-edit"></i>Edit
																					Order Address</a>
																			</li>
																		@endif
																		{{-- <li>
																			<a href=""><i class="fa fa-plus-circle"></i> Duplicate
																				Sale</a>
																		</li> --}}
																		<li><a href=""
																				onClick="paymentDetails({{ $item->id }})"
																				data-toggle="modal" data-target="#payment"><i
																					class="fa fa-money"></i> View Payments</a></li>
																		@if ($item->payment_status == 1 || $item->order_status == 0)
																		@else
																			<li><a href="" data-toggle="modal"
																					data-target="#addPaymentForm"
																					onClick="addPayment({{ $item->id }})"><i
																						class="fa fa-money"></i> Add Payment</a>
																			</li>
																		@endif
																		<li><a href="{{ route('admin.sales.printInvoice', $item->id) }}"
																				target="_blank"><i class="fa fa-print"></i> Print
																				invoice</a>
																		</li>
																		<li><a href="" data-toggle="modal"
																				data-target="#myModal"><i class="fa fa-envelope"></i>
																				Email Sale </a>
																		</li>
																		@if ($item->order_status == 4 || $item->order_status == 5 || $item->order_status == 0 || $item->total_qty <= 0)
																		@else
																			<li><a href="{{ route('admin.sales.return', $item->id) }}">
																					<i class="fa fa-angle-double-left"></i> Return Sale</a>
																			</li>
																		@endif
																		
																	</ul>
																</div>
															</div>
														</td>
													</tr>
													@endif
												@empty
													<tr>
														<td colspan="11" class="text-center">No Data Found</td>
													</tr>
												@endforelse
											</tbody>
											<tfoot class="">
												<tr class="active">
													<th colspan="6" class="text-right">Total :</th>
													<th class="text-right">{{ number_format($grand_qty, 2) }}
													</th>
													<th class="text-right">{{ number_format($total, 2) }}
													</th>
													<th class="text-right">{{ number_format($total_paid, 2) }}
													</th>
													<th class="text-right">{{ number_format($total_due, 2) }}</th>
													<th></th>
													<th></th>
												</tr>
											</tfoot>
										</table>
									</div>

								</div>
							</div>
						</div>

						<div class="modal-footer">
							<button class="btn btn-primary">Add Payment Out</button>
						</div>
					</form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        function editResellerModal(resellerId) {
            // console.log(customerId);
            $.ajax({
                    url: '{{ URL::route('admin.resellers.edit', 'resellerId') }}',
                    type: 'GET',
                    data: {
                        id: resellerId
                    },

                })

                .done(function(data) {

                    $("#UpdateResellerFormModal").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })

        }

        function showResellerModal(resellerId) {
            $.ajax({
                    url: '{{ URL::route('admin.resellers.show', 'resellerId') }}',
                    type: 'GET',
                    data: {
                        id: resellerId,

                    },

                })

                .done(function(data) {

                    $("#reseller_details_content").html(data.html);
                    // console.log(data);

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

    
        function getArea() {
            var district_id = $('#district_id').val();
            // console.log(district_id);
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response.area);
                    var ht = `<select class="form-control" name="area_id" required>`;
                    $.each(response.area, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        //console.log(value);
                    });
                    ht += '</select>';
                    //$('#ar').hide();
                    //$('#area').html(ht);
                    $('#ar').html(ht);

                }
            });
        }

        function getAreaEdit() {
            var district_id = $('#edit_district_id').val();
            // console.log(district_id_modal);
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function(response) {
                    // console.log(response.area);
                    var ht = '<select class="form-control" name="area_id" id="edit_area_id" required>'
                    +'<option value="">Selecet Area</option>';
                    $.each(response.area, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        // console.log(value);
                    });
                    ht += '</select>';
                    $('#ar_modal').hide();
                    $('#area_modal').html(ht);

                }
            });
        }
		
        $("#email").keyup(function() {
            var email = $(this).val();

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.reseller_email') }}",
                data: {
                    table_name: 'resellers',
                    colum_name: 'email',
                    colum_value: email
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function(res) {
                    // console.log(res);
                    if (res == 0) {
                        $("#email_error").html(' ');
                    } else {
                        $("#email_error").html('<b style="color:red;">' + 'It has already been used!' +
                            '</b><br/>');
                    }

                }
            });

        });
		
        $("#phone").keyup(function() {
            var phone = $(this).val();

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.reseller_email') }}",
                data: {
                    table_name: 'resellers',
                    colum_name: 'phone',
                    colum_value: phone
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function(res) {
                    // console.log(res);
                    if (res == 0) {
                        $("#phone_error").html(' ');
                    } else {
                        $("#phone_error").html('<b style="color:red;">' + 'It has already been used!' +
                            '</b><br/>');
                    }

                }
            });

        });

        function getResellerID(resellerID) {
            // console.log(resellerID);
            $('#deactive_reseller_id').val(resellerID);
            $('#active_reseller_id').val(resellerID);
        }
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            // $('#form').hide();
            $('.toggle_down').click(function() {
                $("#form").slideDown();
                return false;
            });
            $('.toggle_up').click(function() {
                $("#form").slideUp();
                return false;
            });
        });

        $("#add_reseller").autocomplete({

            minLength: 2,
            source: function(request, response) {
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.reseller.search_product_for_people') }}',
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
                var product_id = ui.item.data;
                // console.log(product_id);
                $("#reseller_id").val(product_id);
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
