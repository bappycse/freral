<link href="{{ public_path('admin/styles/pdf/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ public_path('admin/styles/pdf/pdf.css') }}" rel="stylesheet">
<div>
    <div class="row">
        <div class="col-lg-12">

            <div class="text-center" style="margin-bottom:20px;">
                @if ($quotation_details->warehouse)
                <img src="{{ @App::make('url')->to('/') . $quotation_details->warehouse->photo }}"
                alt="{{ $quotation_details->warehouse->name }}">
                @endif
                
            </div>
            <div class="clearfix"></div>
            <div class="padding10">

                <div class="col-xs-5">
                    To:<br />
                    @if ($quotation_details->customer_id)
                        <h2 class="">{{ ucfirst($quotation_details->name) }}</h2>
                        {{ $quotation_details->address }}<br />
                        {{ $quotation_details->phone }} <br />
                        {{ $quotation_details->email }} <br />
                    @else
                        <h2 class=""> {{ ucfirst($quotation_details->supplier->name) }}</h2>
                        {{ $quotation_details->supplier ? $quotation_details->supplier->address : '' }},
                        {{ $quotation_details->supplier->state }},
                        {{ $quotation_details->supplier->city }},
                        {{ $quotation_details->supplier->country }}<br />
                        {{ $quotation_details->supplier->phone }} <br />
                        {{ $quotation_details->supplier->email }} <br />
                    @endif
                </div>

                <div class="col-xs-5">
                    From:<br />
                    <h2 class=""> {{ ucfirst($quotation_details->biller->name) }} </h2>
                    {{-- {{ $quotation_details->biller->address }}<br />
                    {{ $quotation_details->biller->phone }} --}}
                    <br />
                    {{ $quotation_details->biller->email }};
                    <div class="clearfix"></div>
                </div>

            </div>
            <div class="clearfix"></div>
            <div class="padding10">
                <div class="col-xs-5">
                    @if ($quotation_details->warehouse)
                    <h2 class=""> {{ ucfirst($quotation_details->warehouse->name) }}</h2>
                    {{ $quotation_details->warehouse->address }} <br>
                    {{ $quotation_details->warehouse->phone }} <br> {{ $quotation_details->warehouse->email }} 
                    @endif
                    <div class="clearfix"></div>
                </div>
                <div class="col-xs-6">
                    <div class="bold">
                        @if ($quotation_details->warehouse)
                        {{ $quotation_details->warehouse->quotation_date }} <br>
                        {{ $quotation_details->warehouse->reference_no }}
                        @endif
                        <div class="order_barcodes">
                            @php
                            $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                        @endphp
            
                        {!! $generator->getBarcode(
                            'ORD-' . date('Ymd', strtotime($quotation_details->created_at)) . '-' . $quotation_details->id,
                            $generator::TYPE_CODE_128,
                            1,
                            50,
                        ) !!}
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </div>
            </div>
            <div class="clearfix"></div>

            <div class="col-lg-12">
				<div class="table-responsive">
                <table class="table table-bordered table-hover table-striped print-table order-table" style="margin-top: 15px;">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Description</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th style="padding-right:20px;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($quotation_details->quotation_items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                {{ $item->product_sku }} - {{ $item->product->name }}
                            </td>
                            <td class="text-right">
                                {{ $item->quantity }}
                            </td>
                            <td class="text-right">
                                {{ $item->unit_price }}
                            </td>
                            <td class="text-right">
                                {{ number_format($item->total_amount, 2) }}
                            </td>
                        </tr>
                    @empty
                    @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" style="text-align:right; padding-right:10px;">Total
                                (BDT)
                            </td>
                            <td style="text-align:right; padding-right:10px;">
                                {{ $quotation_details->total_amount }}</td>
                        </tr>
                        <tr>
                            <td colspan="4" style="text-align:right; padding-right:10px; font-weight:bold;">
                                Total Amount (BDT)
                            </td>
                            <td style="text-align:right; padding-right:10px; font-weight:bold;">
                                {{ $quotation_details->total_amount }}</td>
                        </tr>
                    </tfoot>
                </table>
				</div>
				</div>
            <div class="clearfix"></div>


            <div class="col-xs-12">
                
                <div class="well well-sm">
                    <p class="bold">Note:</p>

                    <div>{!! $quotation_details->note !!}</div>
                </div>
            </div>
            <div class="clearfix"></div>
            <div class="col-xs-4  pull-left">
                <p>Seller: {{ ucfirst($quotation_details->biller->name) }} </p>

                <p>&nbsp;</p>

                <p>&nbsp;</p>
                <hr>
                <p>Stamp & Sign</p>
            </div>
            <div class="col-xs-4  pull-right">
                @if ($quotation_details->customer_id)
                <p>Customer: {{ ucfirst($quotation_details->name) }} </p>
                @else
                <p>Supplier: {{ ucfirst($quotation_details->supplier->name) }} </p>
                @endif

                <p>&nbsp;</p>

                <p>&nbsp;</p>
                <hr>
                <p>Stamp & Sign</p>
            </div>

        </div>
    </div>
</div>
