<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ 'Pos Sale Invoice' }}</title>
    <meta http-equiv="cache-control" content="max-age=0" />
    <meta http-equiv="cache-control" content="no-cache" />
    <meta http-equiv="expires" content="0" />
    <meta http-equiv="pragma" content="no-cache" />
    <link rel="shortcut icon" href="{{ asset('admin') }}/images/icon.png" />
    <link rel="shortcut icon" href="{{ asset('admin') }}/images/pdf/favicon.ico" />
    <link href="{{ asset('admin') }}/assets/custom/pos.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('admin') }}/styles/theme.css" type="text/css" />
    <style type="text/css" media="all">
        body {
            color: #000;
        }

        #wrapper {
            max-width: 480px;
            margin: 0 auto;
            padding-top: 20px;
        }

        .btn {
            border-radius: 0;
            margin-bottom: 5px;
        }

        .bootbox .modal-footer {
            border-top: 0;
            text-align: center;
        }

        h3 {
            margin: 5px 0;
        }

        .order_barcodes img {
            float: none !important;
            margin-top: 5px;
        }

        @media print {
            .no-print {
                display: none;
            }

            #wrapper {
                max-width: 480px;
                width: 100%;
                min-width: 250px;
                margin: 0 auto;
            }

            .no-border {
                border: none !important;
            }

            .border-bottom {
                border-bottom: 1px solid #ddd !important;
            }

            table tfoot {
                display: table-row-group;
            }
        }
    </style>
</head>

<body onload="window.print();">
    <div id="wrapper">
        <div id="receiptData">
            <div class="no-print">
            </div>
            <div id="receipt-data">
                <div class="text-center">
				@if($result->web_id==1 && $result->warehouse_id==1)
                    <img src="{{ @App::make('url')->to('/') . $result->warehouse->photo }}"
                        alt="{{ $result->warehouse->name }}">
                    <h3 style="text-transform:uppercase;">SaversHall</h3>
                    <p>{{ $result->warehouse->address }} <br>Tel: {{ $result->warehouse->phone }}<br></p>
				@elseif($result->web_id==2 && $result->warehouse_id==1)
					<img src="{{ @App::make('url')->to('/') . '/storage/images//warehouse/euraisa-logo.png' }}" style="width:200px;"
															alt="Eurasia Supplies">
                    <h3 style="text-transform:uppercase;">Eurasia Supplies</h3>
                    <p>{{ $result->warehouse->address }} <br>Tel: {{ $result->warehouse->phone }}<br></p>
				@else
					<img src="{{ @App::make('url')->to('/') . $result->warehouse->photo }}"
                        alt="{{ $result->warehouse->name }}">
                    <h3 style="text-transform:uppercase;">{{ ucfirst($result->warehouse->name) }}</h3>
                    <p>{{ $result->warehouse->address }} <br>Tel: {{ $result->warehouse->phone }}<br></p>
				@endif
                </div>
                <p>Date: {{ $result->order_date }}<br>Sale No/Ref: {{ $result->reference_no }}<br>Sales
                    Associate:
                    {{ ucfirst($result->user->name) }}</p>
                <p>Customer: {{ ucfirst($result->customer->name) }} <br></p>
                <div style="clear:both;"></div>
                <table class="table table-condensed">
                    <tbody>
                        @foreach ($result->order_items as $item)
                            <tr>
                                <td colspan="2" class="no-border">#{{ $loop->iteration }}:
                                    &nbsp;&nbsp;{{ $item->product_name }}<span class="pull-right">*NT</span></td>
                            </tr>
                            <tr>
                                <td class="no-border border-bottom">{{ $item->sale_quantity }} x
                                    {{ number_format($item->unit_price, 2) }}</td>
                                <td class="no-border border-bottom text-right">
                                    {{ number_format($item->total_amount, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Total</th>
                            <th class="text-right">{{ number_format($result->sub_total, 2) }}</th>
                        </tr>
                        <tr>
                            <th>Grand Total</th>
                            <th class="text-right">{{ number_format($result->grand_total, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
                <table class="table table-striped table-condensed">
                    <tbody>
                        <tr>
                            <td>Paid by: {{ ucfirst($result->payment_term) }}</td>
                            <td colspan="2">Amount: {{ number_format($result->paid, 2) }}</td>
                            <td>Change: {{ number_format($result->due, 2) }}</td>
                        </tr>
                    </tbody>
                </table>

            </div>

            @php
                $extrastr = $result->id;
                if (strlen($result->id) < 6) {
                    $extrastr = substr('000000', 0, floor(6 - strlen($result->id)));
                }
                $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
            @endphp
            <div class="row" style="">
                <div class="col-xs-5">
                    {!! $generator->getBarcode(
                        'ORD-' . date('Ymd', strtotime($result->created_at)) . '-' . $extrastr . $result->id,
                        $generator::TYPE_CODE_128,
                        1,
                        50,
                    ) !!}
                </div>
                <div class="col-xs-5 text-right">
                    {!! QrCode::size(100)->generate(route('admin.sales.view', $result->id)) !!}
                </div>
            </div>
            <div style="clear:both;"></div>
        </div>

        <div id="buttons" style="padding-top:10px; text-transform:uppercase;" class="no-print">
            <hr>
            <div class="btn-group btn-group-justified" role="group" aria-label="...">
                <div class="btn-group" role="group">
                    <button onclick="window.print();" class="btn btn-block btn-primary">Print</button>
                </div>
                <div class="btn-group" role="group">
                    <a class="btn btn-block btn-success" href="#" id="email">Email</a>
                </div>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
            <div style="clear:both;"></div>
            <div class="col-xs-12" style="background:#F5F5F5; padding:10px;">
                <p style="font-weight:bold;">
                    Please don't forget to disable the header and footer in browser print settings. You can
                    set
                    Zoom/Scale as you need.
                </p>
                <p style="text-transform: capitalize;">
                    <strong>FF:</strong> File &gt; Print Setup &gt; Margin &amp; Header/Footer Make all
                    --blank--
                </p>
                <p style="text-transform: capitalize;">
                    <strong>chrome:</strong> Menu &gt; Print &gt; Disable Header/Footer in Option &amp; Set
                    Margins to
                    None
                </p>
            </div>
            <div style="clear:both;"></div>
        </div>
    </div>
</body>

</html>
