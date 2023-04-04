<style type="text/css">
    .discount_div {

        background: url("{{ asset('admin') }}/images/pdf/discount-background.png");

        width: 421px;

        height: 95px;

        text-align: center;

    }

    .note_div {

        box-shadow: rgba(0, 0, 0, 0.16) 0px 1px 4px;

    }
</style>
<?php

?>

<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>{{ 'Print Sales Invoice' }}</title>
    <link rel="shortcut icon" href="{{ asset('admin') }}/images/pdf/favicon.ico" />
    <style type="text/css">
        .addressHead {
            text-align: right !important;
        }
    </style>
</head>

<body onload="window.print();">
    <link href="{{ asset('admin') }}/styles/stylee.css" rel="stylesheet" type="text/css" />
    <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
    <a href="{{ route('admin.sales.printInvoice', $data->id) }}" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
        >
        <i class="fa fa-print"></i> Print </a>
    <h4 class="modal-title" id="myModalLabel">
        @if ($result)
            @php
                $extrastr = $data->id;
                if (strlen($data->id) < 6) {
                    $extrastr = substr('000000', 0, floor(6 - strlen($data->id)));
                }
            @endphp
            ORD-{{ date('Ymd', strtotime($data->order_date)) . '-' . $extrastr . $data->id }}
        @endif
    </h4>
</div>
<div class="modal-body">


    <div class="text-center" style="margin-bottom:20px;">
		@if ($data->warehouse)
			@if ($data->warehouse_id==1)
				@if($data->web_id==2)
					<img src="{{ @App::make('url')->to('/') . '/storage/images//warehouse/w-jZ2eMeR0sjweaf0i284h4jYpn5Jcte.png' }}" style="width:200px;height:95px"
						alt="Eurasia Supplies">
				@else
					<img src="{{ @App::make('url')->to('/') . $data->warehouse->photo }}" style="width:200px;height:95px"
						alt="{{ $data->warehouse->name }}">
				@endif
			@else
				<img src="{{ @App::make('url')->to('/') . $data->warehouse->photo }}"
					alt="{{ $data->warehouse->name }}">
			@endif
		@endif
    </div>
    <div class="well well-sm">
        <div class="row bold">
            <div class="col-xs-5">
                <p class="bold">
                    Date: {{ $data->order_date }}<br>
                    Reference: {{ $data->reference_no }}<br>
                    Sale Status:
                    @if ($data->order_status == 0)
                        <span class="row_status label label-danger">{{ 'Canceled' }}</span>
                    @elseif ($data->order_status == 1)
                        <span class="row_status label label-info">{{ 'Pending' }}</span>
                    @elseif ($data->order_status == 2)
                        <span class="row_status label label-info">{{ 'Confirm' }}</span>
                    @elseif ($data->order_status == 3)
                        <span class="row_status label label-info">{{ 'Hold' }}</span>
                    @elseif ($data->order_status == 4)
                        <span class="row_status label label-info">{{ 'Shipped' }}</span>
                    @elseif ($data->order_status == 5)
                        <span class="row_status label label-success">{{ 'Delivered' }}</span>
                    @elseif ($data->order_status == 6)
                        <span class="row_status label label-warning">{{ 'Partial-Delivered' }}</span>
                    @endif
                    <br>
                    Payment Status:
                    @if ($data->payment_status == 2)
                        <span class="payment_status label label-warning">{{ 'Partial' }}</span>
                    @elseif($data->payment_status == 0)
                        <span class="payment_status label label-danger">{{ 'Due' }}</span>
                    @elseif($data->payment_status == 1)
                        <span class="payment_status label label-success">{{ 'Paid' }}</span>
                    @endif
                    <br>
                    Due Date: {{ $data->due_date }}
                </p>
            </div>
            <div class="col-xs-7">
                @php
                    
                    $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                @endphp
                <div class="row" style="display: flex; align-items: center;">
                    <div class="col-xs-5">
                        {!! $generator->getBarcode(
                            'ORD-' . date('Ymd', strtotime($data->created_at)) . '-' . $extrastr . $data->id,
                            $generator::TYPE_CODE_128,
                            1,
                            50,
                        ) !!}
                    </div>
                    <div class="col-xs-5">
                        {!! QrCode::size(100)->generate(route('admin.sales.view', $data->id)) !!}
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="clearfix"></div>
    </div>
    <div class="row" style="margin-bottom:15px;">


        <div class="col-xs-6">
            To:<br>
            <h2 style="margin-top:10px;">{{ ucfirst($data->name) }}
            </h2>

            Tel: {{ $data->phone }}
            <br>
            Email: {{ $data->email }}
            <br>
            Address: @if ($data->address)
                {{ $data->address }},
            @endif
            @if ($data->area)
                {{ $data->area->name }},
            @endif
            @if ($data->district)
                {{ $data->district->district_name }}
            @endif

        </div>

        <div class="col-xs-6">
            From:
			@if ($data->warehouse)
					@if ($data->warehouse_id==1)
						@if($data->web_id==2)
							<h2 style="margin-top:10px;">Eurasia Supplies</h2>
							
						@else
							<h2 style="margin-top:10px;">{{ ucfirst($data->warehouse->name) }}</h2>
							
						@endif
					@else
						<h2 style="margin-top:10px;">{{ ucfirst($data->warehouse->name) }}</h2>
					@endif
					Email: {{ $data->warehouse->email }}
					<br>
					Tel: {{ $data->warehouse->phone }}
					<br>
					Address: {{ $data->warehouse->address }}
				@endif
        </div>

    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped print-table order-table">

            <thead>

                <tr>
                    <th>No.</th>
                    <th>Description</th>
                    <th>Quantity</th>
                    <th>Sale Price</th>
                    <th>Subtotal</th>
                </tr>

            </thead>


            <tbody>
                @php
                    $grand_total = 0;
                    $sale_grand_total = 0;
                @endphp
                @forelse ($data->order_items as $details)
                    @if ($details->quantity > 0)
                        <tr>
                            <td style="text-align:center">
                                {{ $loop->iteration }}</td>
                            <td>
                                {{ $details->product->name }}
                                <br>
                                <small> SKU: {{ $details->product->sku }} </small>

                                @if ($details->serial_no)
                                    <br>
                                    <small> Serial: {{ $details->serial_no }} </small>
                                @endif

                            </td>
                            <td style="text-align:center">
                                {{ $details->quantity }}</td>
                            <td style="text-align:center">{{ $details->price }}</td>
                            <td style="text-align:right">
                                @php
                                    $sub_total = $details->quantity * $details->price;
                                    $grand_total += $sub_total;
                                    
                                    $sub_sale_total = $details->quantity * $details->price;
                                    $sale_grand_total += $sub_sale_total;
                                @endphp
                                {{ number_format($sub_total, 2) }}
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                @endforelse
                @if ($sales_return->isNotEmpty())
                    <tr style="background: #f0ad4e30">
                        <td></td>
                        <td colspan="5"><strong> Returned Items</strong></td>
                    </tr>
                @endif

                @php $return_total = 0; @endphp

                @foreach ($sales_return as $return_item)
                    @foreach ($return_item->product_return_item as $item)
                        {{-- {{ $return_item->purchase_return_item }} --}}

                        <tr>
                            <td style="text-align:center; width:40px; vertical-align:middle;background: #f0ad4e30">
                                {{ $loop->iteration }}</td>
                            <td style="vertical-align:middle;background: #f0ad4e30">
                                {{ $item->product->name }}<br>
                                <small> SKU: {{ $item->product->sku }} </small>

                            </td>
                            <td class="text-right">
                                {{ $item->quantity }}
                            </td>
                            <td class="text-right">
                                {{ $item->price }} </td>
                            <td class="text-right">

                                -{{ number_format($item->total_amount, 2) }}
                            </td>
                        </tr>

                        @php $return_total += $item->total_amount;  @endphp
                    @endforeach
                @endforeach

            </tbody>
            <tfoot>
                @if ($sales_return->isNotEmpty())
                    <tr>
                        <td colspan="4" style="text-align:right; padding-right:10px;">Total Return (BDT)
                        </td>
                        <td style="text-align:right; padding-right:10px;">{{ number_format($return_total, 2) }}</td>
                    </tr>
                @endif
                <tr>
                    <td colspan="4" style="text-align:right; padding-right:10px;">Unit Total (BDT)
                    </td>
                    <td style="text-align:right; padding-right:10px;">{{ number_format($grand_total, 2) }}</td>
                </tr>
                @php
                    $order_discount = $data->order_discount ? $data->order_discount : 0;
                @endphp
                @if ($order_discount > 0)
                    <tr>
                        <td colspan="4" style="text-align:right; padding-right:10px;;">Order Discount (BDT)</td>
                        <td style="text-align:right; padding-right:10px;">
                            @php
                                $total_discount = $grand_total - $sale_grand_total;
                            @endphp
                            {{ number_format($order_discount, 2) }}

                        </td>
                    </tr>
                @endif
                @php
                    $tax = $data->taxes_value ? $data->taxes_value : 0;
                @endphp
                @if ($tax > 0)
                    <tr>
                        <td colspan="4" style="text-align:right; padding-right:10px;">Order Tax (BDT)</td>
                        <td style="text-align:right; padding-right:10px;">
                            {{ $tax }}
                        </td>
                    </tr>
                @endif
                @php
                    $shipping = $data->shipping_charge;
                @endphp
                @if ($shipping > 0)
                    <tr>
                        <td colspan="4" style="text-align:right; padding-right:10px;;">Shipping (BDT)</td>
                        <td style="text-align:right; padding-right:10px;">

                            {{ number_format($shipping, 2) }}
                        </td>
                    </tr>
                @endif
                <tr>
                    <td colspan="4" style="text-align:right; font-weight:bold;">Total Amount (BDT)
                    </td>
                    <td style="text-align:right; padding-right:10px; font-weight:bold;">
                        @php
                            $total = $sale_grand_total + $shipping + $tax - ($data->order_discount ? $data->order_discount : 0);
                        @endphp
                        {{ number_format($total, 2) }}

                    </td>
                </tr>

                @if ($data->paid > 0)
                    <tr>
                        <td colspan="4" style="text-align:right; font-weight:bold;">Paid (BDT)
                        </td>
                        <td style="text-align:right; font-weight:bold;">

                            {{ number_format($data->paid, 2) }}
                        </td>
                    </tr>
                @endif

                @if ($data->due > 0)
                    <tr>
                        <td colspan="4" style="text-align:right; font-weight:bold;"> Due Balance (BDT)
                        </td>
                        <td style="text-align:right; font-weight:bold;">{{ number_format($data->due, 2) }}</td>
                    </tr>
                @endif


            </tfoot>
        </table>
    </div>
    <div class="row">
        <div class="col-xs-12 pull-left">
        </div>

        <div class="col-xs-4 pull-left">
            @if ($data->sale_note)
            <div class="well well-sm">
                <p> <strong>Sale Note:</strong> </p>
                <p>{!! $data->sale_note !!}</p>
            </div>
            @endif
        </div>
        <div class="col-xs-4 pull-left">
            @if ($data->staff_note)
            <div class="well well-sm">
                <p> <strong>Staff Note:</strong> </p>
                <p>{!! $data->staff_note !!}</p>
            </div>
            @endif
        </div>
        <div class="col-xs-4 pull-right">
            <div class="well well-sm">
                <p>Created by: {{ $data->user ? ucfirst($data->user->name) : '' }} </p> <br>
                <p>Date: {{ $data->created_at }}</p>
            </div>
        </div>
    </div>
    <div class="buttons">
        <div class="btn-group btn-group-justified">
            <div class="btn-group">
                <a href="" class="tip btn btn-primary" title="" data-toggle="modal" data-target="#myModal2"
                    data-original-title="Add Payment">
                    <i class="fa fa-dollar"></i>
                    <span class="hidden-sm hidden-xs">Payment</span>
                </a>
            </div>
            <div class="btn-group">
                <a href="" class="tip btn btn-primary" title="" data-toggle="modal"
                    data-target="#myModal2" data-original-title="Add Delivery">
                    <i class="fa fa-truck"></i>
                    <span class="hidden-sm hidden-xs">Delivery</span>
                </a>
            </div>
            <div class="btn-group">
                <a href="" data-toggle="modal" data-target="#myModal2" class="tip btn btn-primary"
                    title="" data-original-title="Email">
                    <i class="fa fa-envelope-o"></i>
                    <span class="hidden-sm hidden-xs">Email</span>
                </a>
            </div>
            <div class="btn-group">
                <a href="{{ route('admin.sales.generatePDF', $data->id) }}" class="tip btn btn-primary"
                    title="" data-original-title="Download as PDF">
                    <i class="fa fa-download"></i>
                    <span class="hidden-sm hidden-xs">PDF</span>
                </a>
            </div>
            @if ($data->order_status == 0 ||
                $data->order_status == 4 ||
                $data->order_status == 5 ||
                $data->order_status == 6)
            @else
                <div class="btn-group">
                    <a href="{{ route('admin.sales.edit', $data->id) }}" class="tip btn btn-warning sledit"
                        title="" data-original-title="Edit">
                        <i class="fa fa-edit"></i>
                        <span class="hidden-sm hidden-xs">Edit</span>
                    </a>
                </div>
            @endif

            @if ($data->payment_status == 1 ||
                $data->payment_status == 2 ||
                $data->order_status == 4 ||
                $data->order_status == 5 ||
                $data->order_status == 6)
            @else
                <div class="btn-group">
                    <a href="#" class="tip btn btn-danger bpo" title=""
                        onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $data->id }}').submit(); }"
                        data-html="true" data-placement="top" data-original-title="<b>Delete Sale</b>">
                        <i class="fa fa-trash-o"></i>
                        <span class="hidden-sm hidden-xs">Delete</span>
                    </a>
                    <form method="POST" id="delete-form-{{ $data->id }}"
                        action="{{ route('admin.sales.destroy', [$data->id]) }}">
                        {{ csrf_field() }}
                        <input type="hidden" name="_method" value="DELETE">
                    </form>
                </div>
            @endif
        </div>
    </div>

    <script type="text/javascript">
        $(document).ready(function() {
            $('.tip').tooltip();
        });
    </script>
</div>

</body>

</html>
