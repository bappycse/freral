@extends('admin.layouts.master')
@section('title')
    Supplier Details
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="">Home</a></li>
                <li><a href="">Reports</a></li>
                <li><a href="">Supplier Report</a></li>
                <li class="active">{{ $supplier->name }}</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 20/03/2022 16:03 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="alerts-con"></div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="small-box padding1010 col-sm-4 bblue">
                                <h3>{{ number_format(intval($data['total_amount']), 2) }}
                                </h3>

                                <p>Net Purchase Amount</p>
                            </div>
                            <div class="small-box padding1010 col-sm-4 bdarkGreen">
                                <h3>{{ number_format(intval($data['total_payment_amount']), 2) }}</h3>

                                <p>Total Payment</p>
                            </div>
                            <div class="small-box padding1010 col-sm-4 borange">
                                <h3>{{ number_format(intval($data['total_amount']-$data['discount_amount']) - (intval($data['total_payment_amount']+intval($data['purchase_return_without_purchase_id_sum'])+intval($data['payment_without_purchase_id_sum']))), 2) }}
                                </h3>

                                <p>Due Amount</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="small-box padding1010 bblue">
                                        <div class="inner clearfix">
                                            <a>
                                                <h3>{{ $data['total_purchase'] }}</h3>

                                                <p>Total Purchase</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="small-box padding1010 blightBlue">
                                        <div class="inner clearfix">
                                            <a>
                                                <h3>{{  $data['total_quotations'] }}</h3>

                                                <p>Total Quotations</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="small-box padding1010 borange">
                                        <div class="inner clearfix">
                                            <a>
                                                <h3>{{ $data['total_return'] }}</h3>

                                                <p>Total Returns</p>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <ul id="myTab" class="nav nav-tabs no-print">
                <li class="active"><a href="#purchase-con" class="tab-grey">Purchase</a></li>
                <li class=""><a href="#purchase-return-con" class="tab-grey">Purchase Return</a></li>
                <li class=""><a href="#balance-con" class="tab-grey">Balance</a></li>
            </ul>

            <div class="tab-content">
                <div id="purchase-con" class="tab-pane active">

                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('#form').hide();
                            $('.toggle_down').click(function() {
                                $("#form").slideDown();
                                return false;
                            });
                            $('.toggle_up').click(function() {
                                $("#form").slideUp();
                                return false;
                            });
                        });
                    </script>

                    <div class="box purchase-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-heart nb"></i>Purchase Report </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" class="toggle_up tip" title=""
                                            data-original-title="Hide Form">
                                            <i class="icon fa fa-toggle-up"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" class="toggle_down tip" title=""
                                            data-original-title="Show Form">
                                            <i class="icon fa fa-toggle-down"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="{{ route('admin.supplier_purchase_report_pdf.purchasePDF', $supplier->id) }}"
                                            class="tip" title="" data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="{{ route('admin.supplier_purchase_report_xlxs.purchasesXLXS', $supplier->id) }}"
                                            class="tip" title="" data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="image" class="tip" title=""
                                            data-original-title="Save as Image">
                                            <i class="icon fa fa-file-picture-o"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p class="introtext">Please customize the report below</p>

                                    <div id="form" style="display: none;">
                                        <form action="{{ route('admin.supplier.purchase_report') }}" method="post"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="supplier_id" value="{{ $supplier->id }}">
                                            <div class="row">
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label class="control-label" for="warehouse">Warehouse</label>
                                                        <select name="warehouse" class="form-control select input-xs"
                                                            id="warehouse" data-placeholder="Select Warehouse"
                                                            tabindex="-1" title="Warehouse">
                                                            <option value="" selected="selected">Select Warehouse
                                                            </option>
                                                            @forelse ($data['warehouse'] as $item)
                                                                <option value="{{ $item->id }}">
                                                                    {{ ucfirst($item->name) }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                </div>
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
                                        <div>
                                            <table
                                                class="table table-bordered table-hover table-striped table-condensed reports-table reports-table ">
                                                <thead>
                                                    <tr>
                                                        <th>SL</th>
                                                        <th>Date</th>
                                                        <th>Purchase ID</th>
                                                        <th>Biller</th>
                                                        <th>Quantity</th>
                                                        <th>Grand Total</th>
                                                        <th>Paid</th>
                                                        <th>Due</th>
                                                        <th>Payment Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @php
                                                        $total_purchase_qty = 0;
                                                        $total_purchase_amount = 0;
                                                        $total_purchase_paid = 0;
                                                        $total_purchase_due = 0;
                                                       
                                                    @endphp
                                                    @forelse ($data['purchase'] as $item)
                                                        <tr>
                                                            <td class="text-center"
                                                                onClick="productDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ $loop->iteration }}</td>
                                                            <td class="text-center"
                                                                onClick="productDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ $item->purchase_date }}</td>
                                                            <td class="text-center"
                                                                onClick="productDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $prsId = '';
                                                                    if ($item->id) {
                                                                        $extrastr = $item->id;
                                                                        if (strlen($item->id) < 6) {
                                                                            $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                                                        }else{
                                                                            $extrastr = substr('0000000', 0, floor(7 - strlen($item->id)));
                                                                        }
                                                                        $prsId = 'PRS-' . date('Ymd', strtotime($item->purchase_date)) . '-' . $extrastr . $item->id;
                                                                    }
                                                                @endphp
                                                                {{ $prsId }}
                                                            </td>
                                                            <td onClick="productDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ $item->user ? ucfirst($item->user->name) : '' }}</td>
                                                            <td class="text-right"
                                                                onClick="productDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $total_purchase_qty += $item->total_qty;
                                                                @endphp
                                                                {{ $item->total_qty }}</td>
                                                            <td class="text-right"
                                                                onClick="productDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $total_purchase_amount += $item->total_amount;
                                                                @endphp
                                                                {{ $item->total_amount }}</td>
                                                            <td class="text-right"
                                                                onClick="productDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $total_purchase_paid += $item->paid;
                                                                @endphp
                                                                {{ $item->paid }}</td>
                                                            <td class="text-right"
                                                                onClick="productDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $total_purchase_due += $item->due;
                                                                @endphp
                                                                {{ $item->due }}</td>
                                                            <td onClick="productDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                <div class="text-center">

                                                                    @if ($item->payment_status == 1)
                                                                        <span
                                                                            class="payment_status label label-success">{{ 'Paid' }}</span>
                                                                    @elseif($item->payment_status == 2)
                                                                        <span
                                                                            class="payment_status label label-warning">{{ 'Partial' }}</span>
                                                                    @else
                                                                        <span
                                                                            class="payment_status label label-danger">{{ 'Due' }}</span>
                                                                    @endif

                                                                </div>
                                                            </td>
															<td>
																<div class="text-center">
																	<div class="btn-group text-left">
																		<button type="button"
																			class="btn btn-default btn-xs btn-primary dropdown-toggle"
																			data-toggle="dropdown">Actions
																			<span class="caret">
																			</span>
																		</button>
																		<ul class="dropdown-menu pull-right" role="menu">
																			<li>
																				<a href="{{ route('admin.purchase.show', $item->id) }}">
																					<i class="fa fa-file-text-o">
																					</i> Purchase Details
																				</a>
																			</li>
																			<li>
																				<a href=""
																					onClick="paymentDetails({{ $item->id }})"
																					data-toggle="modal" data-target="#payment">
																					<i class="fa fa-money">
																					</i> View Payments
																				</a>
																			</li>
																			@if ($item->payment_status == 1 || $item->status == 0)
																			@else
																				<li>
																					<a href="" data-toggle="modal"
																						data-target="#addPaymentForm"
																						onClick="addPayment({{ $item->id }})">
																						<i class="fa fa-money">
																						</i> Add Payment
																					</a>

																				</li>
																			@endif
																			
																			<li>
																				<a
																					href="{{ route('admin.purchase.printInvoice', $item->id) }}">
																					<i class="fa fa-print">
																					</i> Print Purchase Invoice
																				</a>
																			</li>

																			@if (
																				$item->payment_status == 1 ||
																					$item->payment_status == 2 ||
																					$item->status == 0 ||
																					$item->status == 2)
																			@else
																				<li>
																					<a class="" href="#" class="po"
																						title="<b>Delete Purchase</b>" rel="popover"
																						onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $item->id }}').submit(); }">
																						<i class="fa fa-trash-o"></i> Delete Purchase
																					</a>
																					<form method="POST" id="delete-form-{{ $item->id }}"
																						action="{{ route('admin.purchase.destroy', [$item->id]) }}">
																						{{ csrf_field() }}
																						<input type="hidden" name="_method" value="DELETE">
																					</form>
																				</li>
																			@endif
																		</ul>
																	</div>
																</div>
															</td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td class="9" class="text-center">No Data Found</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th colspan="4" class="text-right">Total :</th>
                                                        <th class="text-right">{{ number_format($total_purchase_qty, 2) }}
                                                        </th>
                                                        <th class="text-right">
                                                            {{ number_format($total_purchase_amount, 2) }}</th>
                                                        <th class="text-right">
                                                            {{ number_format($total_purchase_paid, 2) }}
                                                        </th>
                                                        <th class="text-right">
                                                            {{ number_format($total_purchase_due, 2) }}
                                                        </th>
                                                        <th class="text-right"></th>
                                                    </tr>
                                                </tfoot>
                                            </table>

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div id="purchase-return-con" class="tab-pane">
                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('#return').hide();
                            $('.toggle_down').click(function() {
                                $("#return").slideDown();
                                return false;
                            });
                            $('.toggle_up').click(function() {
                                $("#return").slideUp();
                                return false;
                            });
                        });
                    </script>
                    <div class="box return-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-heart nb"></i>Purchase Return Report </h2>

                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" class="toggle_up tip" title=""
                                            data-original-title="Hide Form">
                                            <i class="icon fa fa-toggle-up"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" class="toggle_down tip" title=""
                                            data-original-title="Show Form">
                                            <i class="icon fa fa-toggle-down"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="{{ route('admin.supplier_return_report_pdf.returnPDF', $supplier->id) }}"
                                            class="tip" title="" data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="{{ route('admin.supplier_return_report_xlxs.returnXLXS', $supplier->id) }}"
                                            class="tip" title="" data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" id="image1" class="tip" title=""
                                            data-original-title="Save as Image">
                                            <i class="icon fa fa-file-picture-o"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p class="introtext">Please customize the report below</p>

                                    <div id="return" style="display: none;">

                                        <form action="{{ route('admin.supplier.purchase_return_report') }}"
                                            method="post" enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="supplier_id" value="{{ $supplier->id }}">

                                            <div class="row">
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label class="control-label" for="warehouse">Warehouse</label>
                                                        <select name="warehouse" class="form-control select input-xs"
                                                            id="warehouse" data-placeholder="Select Warehouse"
                                                            tabindex="-1" title="Warehouse">
                                                            <option value="" selected="selected">Select Warehouse
                                                            </option>
                                                            @forelse ($data['warehouse'] as $item)
                                                                <option value="{{ $item->id }}">
                                                                    {{ ucfirst($item->name) }}</option>
                                                            @empty
                                                            @endforelse
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label for="start_date2">Start Date</label>
                                                        <input type="date" name="start_date" id="start_date2"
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
                                        <table class="table table-bordered table-condensed table-hover table-striped">
                                            <thead>
                                                <tr>
                                                    <th>SL</th>
                                                    <th>Date</th>
													<th>Purchase ID</th>
                                                    <th>Biller</th>
                                                    <th>Warehouse</th>
                                                    <th>Resone for cancelation</th>
                                                    <th>Note</th>
                                                    <th>Quantity</th>
                                                    <th>Amount</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @php
                                                    $total_prs_qty = 0;
                                                    $total_prs_amnt = 0;
                                                @endphp
                                                @forelse ($data['purchase_return'] as $item)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}</td>
                                                        <td class="text-center">
                                                            {{ $item->purchase_return_date }}</td>
														<td class="text-center"
															onClick="productDetails({{ $item->purchase_id}})"
															data-toggle="modal" data-target="#modalDetails">
															@php
																$prsReturnId = '';
																if ($item->purchase_id) {
																	$extrastr = $item->purchase_id;
																	if (strlen($item->purchase_id) < 6) {
                                                                        $extrastr = substr('000000', 0, floor(6 - strlen($item->purchase_id)));
                                                                    }else{
                                                                        $extrastr = substr('0000000', 0, floor(7 - strlen($item->purchase_id)));
                                                                    }
																	$prsReturnId = 'PRS-' . date('Ymd', strtotime($item->purchase->purchase_date)) . '-' . $extrastr . $item->purchase_id;
																}else{
																	$extrastr = $item->id;
																	if (strlen($item->id) < 6) {
                                                                        $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                                                    }else{
                                                                        $extrastr = substr('0000000', 0, floor(7 - strlen($item->id)));
                                                                    }
																	$prsReturnId = 'PRSWO-' . date('Ymd', strtotime($item->purchase_return_date)) . '-' . $extrastr . $item->id;
																}
															@endphp
															{{ $prsReturnId }}
														</td>
														<td onClick="productDetails({{ $item->id }})"
															data-toggle="modal" data-target="#modalDetails">
															{{ $item->user ? ucfirst($item->user->name) : '' }}</td>
                                                        <td>
                                                            {{ ucfirst($item->warehouse->name) }}</td>
                                                        <td>
                                                            {{ $item->reson_for_cancellation }}</td>
                                                        <td>
                                                            {{ $item->return_note }}</td>
                                                        <td class="text-right">
                                                            @php
                                                                $total_prs_qty += $item->total_qty;
                                                            @endphp
                                                            {{ $item->total_qty }}</td>
                                                        <td class="text-right">
                                                            @php
                                                                $total_prs_amnt += $item->total_amount;
                                                            @endphp
                                                            {{ number_format($item->total_amount, 2) }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td>No data available in table</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="5" class="text-right">Total :</th>
                                                    <th class="text-right">{{ number_format($total_prs_qty, 2) }}</th>
                                                    <th class="text-right">{{ number_format($total_prs_amnt, 2) }}</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="balance-con" class="tab-pane">
                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('#payform').hide();
                            $('.paytoggle_down').click(function() {
                                $("#payform").slideDown();
                                return false;
                            });
                            $('.paytoggle_up').click(function() {
                                $("#payform").slideUp();
                                return false;
                            });
                        });
                    </script>
                    <div class="box balance-table">
                        <div class="box-header">
                            <h2 class="blue"><i class="fa-fw fa fa-money nb"></i>Balance Report
                            </h2>
                            {{-- <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" class="paytoggle_up tip" title=""
                                            data-original-title="Hide Form">
                                            <i class="icon fa fa-toggle-up"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="#" class="paytoggle_down tip" title=""
                                            data-original-title="Show Form">
                                            <i class="icon fa fa-toggle-down"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div> --}}
                            <div class="box-icon">
                                <ul class="btn-tasks">
                                    <li class="dropdown">
                                        <a href="#" id="image2" class="tip" title=""
                                            data-original-title="Save as Image">
                                            <i class="icon fa fa-file-picture-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="{{ route('admin.supplier_balance_report_pdf.returnPDF', $supplier->id) }}"
                                            class="tip" title="" data-original-title="Download as PDF">
                                            <i class="icon fa fa-file-pdf-o"></i>
                                        </a>
                                    </li>
                                    <li class="dropdown">
                                        <a href="{{ route('admin.supplier_balance_report_xlxs.balanceXLXS', $supplier->id) }}"
                                            class="tip" title="" data-original-title="Download as XLS">
                                            <i class="icon fa fa-file-excel-o"></i>
                                        </a>
                                    </li>

                                </ul>
                            </div>
                        </div>
                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p class="introtext">Please customize the report below</p>
                                    <div id="payform" style="display: none;">

                                        <form action="">
                                            <div class="row">
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label for="start_date">Start Date</label> <input type="date"
                                                            name="pay_start_date" value="" class="form-control"
                                                            id="start_date">
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label for="end_date">End Date</label>
                                                        <input type="date" name="pay_end_date"
                                                            value="{{ date('Y-m-d') }}" class="form-control"
                                                            id="end_date">
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="form-group">
                                                        <label for=""> &nbsp;</label>
                                                        <div class="controls">
                                                            <input type="submit" name="submit_payment_report"
                                                                value="Submit" class="btn btn-primary btn-block input-xs">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="clearfix"></div>

                                    <div class="table-responsive">
                                        <table
                                            class="table table-bordered table-hover table-striped table-condensed reports-table reports-table">

                                            <thead>
                                                <tr>
                                                    <th>SL</th>
                                                    <th>Date</th>
                                                    <th>Purchase ID</th>
                                                    <th>Full Purchase</th>
                                                    <th>Purchase Return Amount</th>
													<th>Net Purchase Amount</th>
                                                    <th>Payment Amount</th>
                                                    <th>Amount Blance</th>
                                                </tr>
                                            </thead>
                                            @php
                                                $purchase_full_total_amount = 0;
                                                $purchase_total_amount = 0;
                                                $purchase_return_total_amount = 0;
                                                $total_purchase_return_without_purchase_id = 0;
                                                $payment_total_amount = 0;
                                                $total_payment_without_purchase_id = 0;
                                                $balance_amount = 0;
                                            @endphp
                                            <tbody>
                                                @forelse ($data['supplier_payment'] as $item)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}</td>
                                                        <td class="text-center">{{ $item->purchase_date }}</td>
                                                        <td class="text-center" onClick="productDetails({{ $item->id}})"
															data-toggle="modal" data-target="#modalDetails" style="color:blue">
                                                            @php
                                                                $prsId = '';
                                                                if ($item->id) {
                                                                    $extrastr = $item->id;
                                                                    if (strlen($item->id) < 6) {
                                                                        $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                                                    }else{
                                                                        $extrastr = substr('0000000', 0, floor(7 - strlen($item->id)));
                                                                    }
                                                                    $prsId = 'PRS-' . date('Ymd', strtotime($item->purchase_date)) . '-' . $extrastr . $item->id;
                                                                }
                                                            @endphp
                                                            {{ $prsId }}
                                                        </td>
                                                        <td class="text-right">
                                                            @php
															
																$purchase_return_total = 0;
																if ($item->purchase_return) {
                                                                    $purchase_return_total = $item->purchase_return->purchase_return_amount;
																}
																$purchase_full_total_amount+=$item->total_amount + $purchase_return_total-$item->discount_amount;
                                                            @endphp
                                                            {{ number_format($item->total_amount + $purchase_return_total-$item->discount_amount, 2) }}
                                                        </td>
                                                        <td class="text-right">
                                                            @php
                                                                $purchase_return_total = 0;
                                                                if ($item->purchase_return) {
                                                                    $purchase_return_total = $item->purchase_return->purchase_return_amount;
                                                                    $purchase_return_total_amount += $purchase_return_total;
                                                                }
                                                                $net_purchase_amount = intval($item->total_amount);
                                                            @endphp
                                                            {{ number_format($purchase_return_total, 2) }}
                                                        </td>
														<td class="text-right">
                                                            @php
                                                                
                                                                $purchase_total_amount += $item->total_amount;
                                                            @endphp
                                                            {{ number_format(($item->total_amount - $item->discount_amount) ,2) }}
                                                        </td>
                                                        <td class="text-right">
                                                            @php
                                                                $supplier_payment_amount = 0;
                                                                if ($item->supplier_payment) {
                                                                    $supplier_payment_amount = $item->supplier_payment->supplier_payment_amount;
                                                                    $payment_total_amount += $supplier_payment_amount;
                                                                }
                                                            @endphp
                                                            {{ number_format($supplier_payment_amount, 2) }}
                                                        </td>
                                                        <td class="">
                                                            <div class="text-right">
                                                                @php
                                                                    $balance = intval($supplier_payment_amount) - intval($net_purchase_amount - $item->discount_amount);
                                                                    $balance_amount += $balance;
                                                                @endphp
                                                                {{ number_format($balance, 2) }}
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="8" class="text-center">No Data Found</td>
                                                    </tr>
                                                @endforelse
                                                <tr>
                                                    <th colspan="3"></th>
                                                    <th class="text-right">
														{{ number_format($purchase_full_total_amount, 2) }}
                                                    </th>
													<th class="text-right">
                                                        {{ number_format($purchase_return_total_amount, 2) }}
                                                    </th>
													<th class="text-right">
														{{ number_format($purchase_total_amount, 2) }}
                                                    </th>
                                                    
                                                    <th class="text-right">{{ number_format($payment_total_amount, 2) }}
                                                    </th>
                                                    <th class="text-right">{{ number_format($balance_amount, 2) }}</th>
                                                </tr>
                                                <tr>
                                                    <th colspan="8">Following the purchase return value
                                                        without purchase id </th>
                                                </tr>
                                                @forelse ($data['purchase_return_without_purchase_id'] as $item)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}</td>
                                                        <td class="text-center">{{ $item->purchase_return_date }}</td>
                                                        <td>
															@php
																$prsId = '';
																if ($item->id) {
																	$extrastr = $item->id;
																	if (strlen($item->id) < 6) {
                                                                        $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                                                    }else{
                                                                        $extrastr = substr('0000000', 0, floor(7 - strlen($item->id)));
                                                                    }
																	$prsId = 'PRSW-' . date('Ymd', strtotime($item->purchase_return_date)) . '-' . $extrastr . $item->id;
																}
															@endphp
															{{ $prsId }}
														</td>
                                                        <td></td>
                                                        <td class="text-right">
                                                            @php
                                                                $total_purchase_return_without_purchase_id += $item->total_amount;
																
                                                            @endphp
                                                            {{ number_format($item->total_amount, 2) }}
                                                        </td>
														<td></td>
                                                        <td></td>
                                                        <td class="text-right">{{ number_format($item->total_amount, 2) }}
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="8"></td>
                                                    </tr>
                                                @endforelse

                                                <tr>
                                                    <th colspan="8">Following the supplier payment without purchase id
                                                    </th>
                                                </tr>
                                                @forelse ($data['payment_without_purchase_id'] as $item)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}</td>
                                                        <td class="text-center">{{ $item->purchase_return_date }}</td>
                                                        <td></td>
                                                        <td></td>
                                                        
                                                        <td class="text-right">
                                                            @php
                                                                $total_payment_without_purchase_id += $item->amount;
                                                            @endphp
                                                            {{ number_format($item->amount, 2) }}
                                                        </td>
														<td></td>
                                                        <td></td>
                                                        <td class="text-right">{{ number_format($item->amount, 2) }}
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="8"></td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th class="text-right" colspan="3">Total :</th>
													<th class="text-right">
                                                        {{ number_format($purchase_full_total_amount, 2) }}</th>
														<th class="text-right">
                                                        {{ number_format($purchase_return_total_amount + $total_purchase_return_without_purchase_id, 2) }}
                                                    </th>
                                                    <th class="text-right">
                                                        {{ number_format($purchase_total_amount, 2) }}</th>
                                                    
                                                    <th class="text-right">{{ number_format($payment_total_amount, 2) }}
                                                    </th>
                                                    <th class="text-right">
                                                        {{ number_format($purchase_return_total_amount + $total_purchase_return_without_purchase_id + $payment_total_amount + $total_payment_without_purchase_id - $purchase_full_total_amount, 2) }}
                                                    </th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
			{{-- Start Insert Modal --}}

			<div class="modal fade" id="addPaymentForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
				aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h4 class="modal-title w-100 font-weight-bold">Add Payment</h4>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						{{-- Start Add Payment --}}
						<form action="{{ route('admin.purchase.payment') }}" method="post" enctype="multipart/form-data">
							@csrf
							<div class="modal-body">
								<p>Please fill in the information below. The field labels marked with * are required input fields.
								</p>

								<div class="row">
									<div class="col-sm-6">
										<div class="form-group has-feedback">
											<label for="date">Date *</label>
											<input type="date" name="date" value="{{ date('Y-m-d') }}"
												class="form-control" id="date">
										</div>
									</div>
									<div class="col-sm-6">
										<div class="form-group">
											<label for="reference_no">Reference No</label>
											<input type="text" name="reference_no" value="" class="form-control"
												id="reference_no">
										</div>
									</div>
								</div>
								<div class="clearfix"></div>
								<div id="payments">

									<div class="well well-sm well_1">
										<div class="col-md-12">
											<div class="row">
												<div class="col-sm-6">
													<div class="payment">
														<div class="form-group has-feedback">
															<label for="amount">Amount *</label>
															<input name="amount" type="number" id="amount" value=""
																class="form-control" onClick="amount_null()"
																onkeyup="maxValue()">
															<input type="hidden" id="old_due_amount" name="old_due_amount"
																value="">
															<input type="hidden" id="paid_amount" name="paid_amount"
																value="">
															<input type="hidden" id="total_amount" name="total_amount"
																value="">
															<input type="hidden" id="supplierId" name="supplier_id"
																value="">
															<input type="hidden" id="pId" name="purchase_id"
																value="">
														</div>
													</div>
												</div>
												<div class="col-sm-6">
													<div class="form-group has-feedback">
														<label for="paid_by">Paying by *</label>
														<select name="paid_by" id="paid_by" class="form-control"
															onchange="payingBy()">
															<option value="cash">Cash</option>
															<option value="Bkash">Bkash</option>
															<option value="Nagad">Nagad</option>
															<option value="Rocket">Rocket</option>
															<option value="gift_card">Gift Card</option>
															<option value="CC">Credit Card</option>
															<option value="Cheque">Cheque</option>
															<option value="other">Other</option>
														</select>
													</div>
												</div>
												<span id="credit_card"></span>

											</div>
											<div class="clearfix"></div>
										</div>
										<div class="clearfix"></div>
									</div>

								</div>
								<div class="form-group">
									<label for="attachment">Attachment</label>
									<span class="file-input file-input-new">
										<div class="input-group ">
											<div class="input-group-btn">
												<input id="attachment" type="file" data-browse-label="Browse ..."
													name="userfile" data-show-upload="false" data-show-preview="false"
													class="form-control file">
											</div>
										</div>
									</span>
								</div>

								<div class="form-group">
									<label for="note">Note</label>
									<div class="">
										<textarea name="note" cols="40" rows="10" class="form-control" id="note" dir="ltr"></textarea>
									</div>
								</div>
							</div>
							<div class="modal-footer">
								<input type="submit" value="Add Payment" class="btn btn-primary">
							</div>
						</form>
						{{-- End Add Payment --}}
					</div>
				</div>
			</div>
			{{-- End Insert Modal --}}
			{{-- Start Payment Details --}}
			<div class="modal fade" id="payment" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
				aria-hidden="true">
				<div class="modal-dialog modal-lg" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
							<h4 class="modal-title" id="myModalLabel">Payment Details</h4>
						</div>
						<div class="modal-body">

							<span id="payment_content"></span>


							<script type="text/javascript">
								$(document).ready(function() {
									$('.tip').tooltip();
								});
							</script>
						</div>
					</div>
				</div>
			</div>
			{{-- End Payment Details --}}
            {{-- Start Modal --}}
            <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <button type="button" class="btn btn-xs btn-default no-print pull-right"
                                style="margin-right:15px;" onclick="window.print();">
                                <i class="fa fa-print"></i> Print </button>
                            <h4 class="modal-title" id="myModalLabel">Purchase Details</h4>
                        </div>
                        <div class="modal-body">

                            <span id="details_content"></span>


                            <script type="text/javascript">
                                $(document).ready(function() {
                                    $('.tip').tooltip();
                                });
                            </script>
                        </div>
                    </div>
                </div>
            </div>
            {{-- End Modal --}}

            <script>
					function productDetails(purchaseId) {
						// console.log(productId);
						$.ajax({
								url: '{{ URL::route('admin.purchase.details', 'purchaseId') }}',
								type: 'GET',
								data: {
									id: purchaseId
								},

							})

							.done(function(data) {

								$("#details_content").html(data.html);
								// console.log(data);

							})
							.fail(function(jqXHR, ajaxOptions, thrownError) {
								alert("server not responding....");
							})
					}
					function purchaseDetails(purchasetId) {
						// console.log(saletId);
						$.ajax({
								url: '{{ URL::route('admin.purchase.modal', 'purchasetId') }}',
								type: 'GET',
								data: {
									id: purchasetId
								},

							})

							.done(function(data) {

								$("#details_content").html(data.html);
								// console.log(data);

							})
							.fail(function(jqXHR, ajaxOptions, thrownError) {
								alert("server not responding....");
							})
					}

					function paymentDetails(paymentId) {
						console.log(paymentId);
						$.ajax({
								url: '{{ URL::route('admin.payment.histroy', 'paymentId') }}',
								type: 'GET',
								data: {
									id: paymentId
								},

							})

							.done(function(data) {

								$("#payment_content").html(data.html);
								// console.log(data);

							})
							.fail(function(jqXHR, ajaxOptions, thrownError) {
								alert("server not responding....");
							})
					}
				 function addPayment(paymentId) {
					// console.log(paymentId);
					var paid_by = document.getElementById('paid_by').value;
					$.ajax({
							url: '{{ URL::route('admin.purchase.get', 'paymentId') }}',
							type: 'GET',
							data: {
								id: paymentId
							},

						})

					.done(function(data) {
						$("#amount").val(data.due);
						$("#old_due_amount").val(data.due);
						$("#paid_amount").val(data.paid);
						$("#total_amount").val(data.total_amount);
						$("#supplierId").val(data.supplier_id);
						$("#pId").val(data.id);
						// console.log(data.id);

					})
					.fail(function(jqXHR, ajaxOptions, thrownError) {
						alert("server not responding....");
					})
				}
				  function payingBy() {
					var paid_by = document.getElementById('paid_by').value;
					// alert(paid_by);
					var ht = '';
					if (paid_by == 'CC') {
						ht = `<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<input name="pcc_no" type="number" id="pcc_no_1" class="form-control" placeholder="Credit Card No" required>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">

											<input name="pcc_holder" type="text" id="pcc_holder_1" class="form-control" placeholder="Holder Name" required>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">

											<input name="phone" type="number" id="phone" class="form-control" placeholder="Phone Number" required>
										</div>
									</div>
								</div>`;
						$("#credit_card").html(ht);
					} else if (paid_by == 'Cheque') {
						ht = `<div class="form-group"><label for="cheque_no_1">Cheque No</label>   
						<input name="cheque_no" type="number" id="cheque_no" class="form-control cheque_no" required placeholder="Enter Cheque Number">
									</div>`;
						$("#credit_card").html(ht);
					} else if (paid_by == 'Bkash' || paid_by == 'Nagad' || paid_by == 'Rocket') {
						ht = `<div class="form-group"><label for="mobile_banking">Transaction No</label>   
						<input name="mobile_banking" type="number" id="mobile_banking" class="form-control" required placeholder="Enter Transaction Number">
									</div>`;
						$("#credit_card").html(ht);
					} else {
						ht = '';
						$("#credit_card").html(ht);
					}
				}

				function maxValue() {
					var amount = parseInt($('#amount').val());
					var old_due_amount = parseInt($('#old_due_amount').val());
					if (old_due_amount < amount) {
						alert('Paid amount less than or equal' + ' ' + old_due_amount);
						$('#amount').val(old_due_amount);
					}


				}
				$(document).ready(function() {
					var table = $('#example').DataTable({
						responsive: true
					});


				});
            </script>

            <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>
            <script type="text/javascript">
                $(document).ready(function() {
                    // $('#image').click(function(event) {
                    //     event.preventDefault();
                    //     html2canvas($('.purchase-table'), {
                    //         onrendered: function(canvas) {
                    //             openImg(canvas.toDataURL());
                    //         }
                    //     });
                    //     return false;
                    // });
                    $('#image').click(function() {
                        html2canvas($('.purchase-table'), {
                            onrendered: function(canvas) {
                                var a = document.createElement('a');
                                // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                                a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg",
                                    "image/octet-stream");
                                a.download = 'purchase-report.jpg';
                                a.click();
                            }
                        });
                    });
                    // $('#image1').click(function(event) {
                    //     event.preventDefault();
                    //     html2canvas($('.return-table'), {
                    //         onrendered: function(canvas) {
                    //             openImg(canvas.toDataURL());
                    //         }
                    //     });
                    //     return false;
                    // });
                    $('#image1').click(function() {
                        html2canvas($('.return-table'), {
                            onrendered: function(canvas) {
                                var a = document.createElement('a');
                                // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                                a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg",
                                    "image/octet-stream");
                                a.download = 'return-report.jpg';
                                a.click();
                            }
                        });
                    });
                    // $('#image2').click(function(event) {
                    //     event.preventDefault();
                    //     html2canvas($('.balance-table'), {
                    //         onrendered: function(canvas) {
                    //             openImg(canvas.toDataURL());
                    //         }
                    //     });
                    //     return false;
                    // });
                    $('#image2').click(function() {
                        html2canvas($('.balance-table'), {
                            onrendered: function(canvas) {
                                var a = document.createElement('a');
                                // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                                a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg",
                                    "image/octet-stream");
                                a.download = 'balance-report.jpg';
                                a.click();
                            }
                        });
                    });
                });
            </script>
            <div class="clearfix"></div>
        </div>
    </div>
    </div>
@endsection
