<link href="{{ public_path('admin/styles/pdf/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ public_path('admin/styles/pdf/pdf.css') }}" rel="stylesheet">
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="text-center" style="margin-bottom:20px;">
                @if ($order_detail->warehouse->id==1)
					@if($order_detail->web_id==2)
						<img src="{{ @App::make('url')->to('/') . '/storage/images//warehouse/0178349b40.png' }}"
                        alt="Eurasia Supplies">
					@else
						<img src="{{ @App::make('url')->to('/') . $order_detail->warehouse->photo }}"
							alt="{{ $order_detail->warehouse->name }}">
					@endif
				@else
                    <img src="{{ @App::make('url')->to('/') . $order_detail->warehouse->photo }}"
                        alt="{{ $order_detail->warehouse->name }}">
                @endif
            </div>
            <div class="clearfix"></div>
            <div class="padding10">
                <div class="col-xs-5">
                    To:
                    <h2 class="">{{ ucfirst($order_detail->name) }}</h2>
                    @if ($order_detail->area)
                        {{ $order_detail->area->name }}
                    @endif
                    <br>
                    @if ($order_detail->district)
                        {{ $order_detail->district->district_name }}
                    @endif
                    <br>
                    @if ($order_detail->country)
                        {{ $order_detail->country->name }}
                    @endif
                    <p></p>Tel: {{ $order_detail->phone }}<br>Email:
                    {{ $order_detail->email }}
                </div>

                <div class="col-xs-5">
                    From:
                    <h2 class="">{{ $order_detail->user ? ucfirst($order_detail->user->name) : '' }}</h2>
                    {{-- {{ $order_detail->user ? $order_detail->user->address : '' }} <br>
                    <p></p>Tel: {{ $order_detail->user ? $order_detail->user->phone : '' }} <br> --}}
                    Email: {{ $order_detail->user ? $order_detail->user->email : '' }}
                    <div class="clearfix"></div>
                </div>

            </div>
            <div class="clearfix"></div>
            <div class="padding10">
                <div class="col-xs-5">
                    @if ($order_detail->warehouse->id==1)
						@if($order_detail->web_id==2)
							<div class="col-xs-10">
								<h2 class="">Eurasia Supplies</h2>
								{ $order_detail->warehouse->address }
								<br>
							</div>
						@else
							<div class="col-xs-10">
								<h2 class="">{{ ucfirst($order_detail->warehouse->name) }}</h2>
								{ $order_detail->warehouse->address }
								<br>
							</div>
						@endif
					@else
						<div class="col-xs-10">
                            <h2 class="">{{ ucfirst($order_detail->warehouse->name) }}</h2>
                            { $order_detail->warehouse->address }
                            <br>
                        </div>
						
                    @endif
                    <div class="clearfix"></div>
                </div>
                <div class="col-xs-5">
                    <div class="bold">
                        <h2 class="">Reference:{{ $order_detail->reference_no }}</h2>

                        <p style="font-weight:bold;">Date: {{ $order_detail->order_date }}</p>

                        <p style="font-weight:bold;">Sale Status:
                            @if ($order_detail->order_status == 0)
                                <span>{{ 'Canceled' }}</span>
                            @elseif ($order_detail->order_status == 1)
                                <span>{{ 'Pending' }}</span>
                            @elseif ($order_detail->order_status == 2)
                                <span>{{ 'Confirm' }}</span>
                            @elseif ($order_detail->order_status == 3)
                                <span>{{ 'Hold' }}</span>
                            @elseif ($order_detail->order_status == 4)
                                <span>{{ 'Shipped' }}</span>
                            @elseif ($order_detail->order_status == 5)
                                <span>{{ 'Delivered' }}</span>
                            @elseif ($order_detail->order_status == 6)
                                <span>{{ 'Partial-Delivered' }}</span>
                            @endif
                        </p>

                        <p style="font-weight:bold;">Payment Status :
                            @if ($order_detail->payment_status == 2)
                                <span>{{ 'Partial' }}</span>
                            @elseif($order_detail->payment_status == 0)
                                <span>{{ 'Due' }}</span>
                            @elseif($order_detail->payment_status == 1)
                                <span>{{ 'Paid' }}</span>
                            @endif
                        </p>
                        <div class="order_barcodes barcode">
                            @php
                                $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                            @endphp
                            <table>
                                <tr>
                                    <td>{!! $generator->getBarcode(
                                        'ORD-' . date('Ymd', strtotime($order_detail->created_at)) . '-' . $order_detail->id,
                                        $generator::TYPE_CODE_128,
                                        1,
                                        50,
                                    ) !!}</td>

                                    <td>
                                        <div style="text-align: right; margin-left: 10px;">
                                            <img src="data:image/png;base64, {!! base64_encode(QrCode::size(100)->generate(route('admin.sales.view', $order_detail->id))) !!} ">
                                    </td>
                        </div>
                        </tr>
                        </table>


                    </div>
                </div>
                <div class="clearfix"></div>
            </div>
        </div>

        <div class="clearfix"></div>
        <div class="col-xs-12" style="margin-top: 15px;">
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped print-table order-table">

                    <thead>

                        <tr>
                            <th>No.</th>
                            <th>Name</th>
                            <th>Quantity</th>
                            {{-- <th style="text-align:center; vertical-align:middle;">Serial No</th> --}}
                            <th>Unit Price</th>
                            <th>Subtotal</th>
                        </tr>

                    </thead>

                    <tbody>
                        @php
                            $grand_total = null;
                        @endphp
                        @foreach ($order_detail->order_items as $details)
                            <tr>
                                <td style="text-align:center; vertical-align:middle;">
                                    {{ $loop->iteration }}</td>
                                <td style="vertical-align:middle;">
                                    {{ $details->product->name }}
                                    <br>
                                    <small> SKU: {{ $details->product->sku }} </small>
                                </td>
                                <td class="text-right">
                                    {{ $details->quantity }}</td>
                                {{-- <td>{{ $details->serial_no }}</td> --}}
                                <td class="text-right">
                                    {{ $details->unit_price }} </td>
                                <td class="text-right">
                                    @php
                                        $sub_total = $details->total_amount;
                                        $grand_total += $sub_total;
                                    @endphp
                                    {{ $sub_total }}
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" style="text-align:right;">Total (BDT)
                            </td>
                            <td class="text-right">{{ $grand_total }}</td>
                        </tr>


                        <tr>
                            <td colspan="4" style="text-align:right;">Order Discount (BDT)</td>
                            <td style="text-align:right;">

                                @php
                                    $discount = $order_detail->order_discount;
                                @endphp
                                {{ $discount }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" style="text-align:right;">Order Tax (BDT)</td>
                            <td style="text-align:right;">
                                <small>({{ $order_detail->tax_rate ? $order_detail->tax_rate->rate : 0 }})
                                </small>
                                @php
                                    $tax = $order_detail->taxes_value;
                                @endphp
                                {{ $tax }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" style="text-align:right;">Shipping (BDT)</td>
                            <td style="text-align:right;">
                                @php
                                    $shipping = $order_detail->shipping_charge;
                                @endphp
                                {{ $shipping }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" style="font-weight:bold; text-align:right;">Total Amount (BDT)
                            </td>
                            <td style="font-weight:bold;">
                                @php
                                    $total = $grand_total + $shipping + $tax - $discount;
                                @endphp
                                {{ $total }}

                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" style="font-weight:bold; text-align:right;">Paid (BDT)
                            </td>
                            <td style="font-weight:bold;">
                                @php
                                    $paid = $order_detail->paid;
                                @endphp
                                {{ $paid }}
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" style="font-weight:bold; text-align:right;">Balance (BDT)
                            </td>
                            <td style="font-weight:bold;">{{ $total - $paid }}</td>
                        </tr>

                    </tfoot>
                </table>
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="row">
            <div class="col-xs-6">
                @if ($order_detail->sale_note)
                    <div class="well well-sm">
                        <p class="bold">Sale Note:</p>
                        <div>{!! $order_detail->sale_note !!}</div>
                    </div>
                @endif
            </div>
            <div class="col-xs-5">
                @if ($order_detail->staff_note)
                    <div class="well well-sm">
                        <p class="bold">Staff Note:</p>
                        <div>{!! $order_detail->staff_note !!}</div>
                    </div>
                @endif
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="col-xs-12">
            <table style="width: 100%;">
                <tr>
                    <td>
                        <p style="height: 40px;">Seller:
                            {{ $order_detail->user ? ucfirst($order_detail->user->name) : '' }} </p>
                        <hr>
                        <p>Stamp $ Sign</p>
                    </td>
                    <td class="pull-right">
                        <p style="height: 40px;">Customer:
                            {{ ucfirst($order_detail->name) }} </p>
                        <hr>
                        <p>Stamp & Sign</p>
                    </td>
                </tr>
            </table>
            {{-- <div class="clearfix"></div> --}}
        </div>
    </div>
</div>
</div>
