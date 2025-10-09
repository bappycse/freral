{{-- <div class="text-center" style="margin-bottom:20px;">
    <img src="{{ @App::make('url')->to('/') . $return_details->warehouse->photo }}"
        alt="{{ $return_details->warehouse->name }}">

</div>
<div class="well well-sm">
    <div class="row bold">
        <div class="col-xs-4">
            Date: {{ $return_details->return_date }}
            <br>Reference: {{ $return_details->reference_no }}

            @php
                $extrastr = $return_details->order_id;
                if (strlen($return_details->order_id) < 6) {
                    $extrastr = substr('000000', 0, floor(6 - strlen($return_details->order_id)));
                }
            @endphp
            @if ($return_details->order_id)
                <br>Order ID:
                ORD-{{ date('Ymd', strtotime($return_details ? $return_details->return_date : '')) . '-' . $extrastr . $return_details->order_id }}
            @endif


        </div>
        <div class="row" style="display: flex; align-items: center;">


            <div class="col-xs-4">
                @php
                    $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                @endphp
                {!! $generator->getBarcode(
                    'ORD-' . date('Ymd', strtotime($return_details->created_at)) . '-' . $extrastr . $return_details->id,
                    $generator::TYPE_CODE_128,
                    1,
                    50,
                ) !!}
            </div>
            <div class="col-xs-4">
                {!! QrCode::size(100)->generate(route('admin.returns.show', $return_details->id)) !!}
            </div>
        </div>
    </div>
    <div class="clearfix"></div>
</div>
<div class="clearfix"></div>

<div class="row">
    <div class="col-xs-6">
        <h3 style="margin-top:10px;">{{ ucfirst($return_details->warehouse->name) }}</h3>
        <p>Email: {{ $return_details->warehouse->email }}</p>
        <p>Tel: {{ $return_details->warehouse->phone }}</p>
        <p>Address: {{ $return_details->warehouse->address }}&nbsp;</p>
    </div>
	<div class="col-xs-6">
        <b>Name:</b><h3 style="margin-top:10px;">{{ ucfirst($return_details->customer->name) }}</h3>
        <p>Email: {{ $return_details->customer->email }}</p>
        <p>Tel: {{ $return_details->customer->phone }}</p>
        <p>Address: {{ $return_details->warehouse->address }}&nbsp;</p>
    </div>
</div>
<div class="table-responsive">
    <table class="table table-bordered table-hover table-striped order-table">
        <thead>
            <tr>
                <th class="text-center">No.</th>
                <th class="text-center">Description</th>
                <th class="text-center">Unit Price</th>
                <th class="text-center">Sale Price</th>
                <th class="text-center">Quantity</th>
                <th class="text-center">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalItemQuantity = 0;
            @endphp
            @forelse ($return_details->product_return_item as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>
                        {{ $item->product_sku }} - {{ $item->product->name }}
                    </td>
                    <td class="text-center">{{ $item->unit_price }}</td>
                    <td>{{ $item->price }}</td>
                    <td class="text-right">{{ $item->quantity }}</td>
                    <td class="text-right">{{ number_format($item->total_amount, 2) }}</td>
                </tr>
                @php
                    $totalItemQuantity += $item->quantity;
                @endphp
            @empty
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" style="text-align:right; font-weight:bold;">Total: </td>
                <td style="text-align:right; font-weight:bold;">{{ number_format($totalItemQuantity, 2) }}</td>
                <td style="text-align:right; font-weight:bold;">
                    {{ number_format($return_details->total_amount, 2) }}
                </td>
            </tr>
        </tfoot>
    </table>
</div>
<div class="row">
    <div class="col-xs-12">
    </div>
    <div class="col-xs-4 pull-left">
        <p>Created by: {{ Auth::user()->name }} </p>
        <p>Updated by: {{ Auth::user()->name }} </p>
        <p>&nbsp;</p>
        <hr>
        <p>Stamp &amp; Signature</p>
    </div>
    <div class="col-xs-4 col-xs-offset-1 pull-right">
        <p>Received by: </p>
        <p>&nbsp;</p>
        <p>&nbsp;</p>
        <hr>
        <p>Stamp &amp; Signature</p>
    </div>
</div>
<div class="buttons">
    <div class="btn-group btn-group-justified">
        <div class="btn-group">
            <a href="" data-toggle="modal" data-target="#myModal2" class="tip btn btn-primary" title=""
                data-original-title="Email">
                <i class="fa fa-envelope-o"></i>
                <span class="hidden-sm hidden-xs">Email</span>
            </a>
        </div>
        <div class="btn-group">
            <a href="" class="tip btn btn-primary" title="" data-original-title="Download as PDF">
                <i class="fa fa-download"></i>
                <span class="hidden-sm hidden-xs">PDF</span>
            </a>
        </div>
        <div class="btn-group">
            <a href="" class="tip btn btn-warning sledit" title="" data-original-title="Edit">
                <i class="fa fa-edit"></i>
                <span class="hidden-sm hidden-xs">Edit</span>
            </a>
        </div>
        <div class="btn-group">
            <a href="#" class="tip btn btn-danger" title="" data-original-title="<b>Delete</b>"
                onclick="var result = confirm('Are you sure you want to delete this record?');if(result){event.preventDefault();document.getElementById('delete-form-{{ $return_details->id }}').submit();}">
                <i class="fa fa-trash-o"></i>
                <span class="hidden-sm hidden-xs">Delete</span>
            </a>

            <form method="POST" id="delete-form-{{ $return_details->id }}"
                action="{{ route('admin.returns.destroy', [$return_details->id]) }}">
                {{ csrf_field() }}
                <input type="hidden" name="_method" value="DELETE">
            </form>
        </div>
    </div>
</div> --}}

<div class="box">
    <div class="box-content">

        <div class="text-center" style="margin-bottom:20px;">
            <img src="{{ @App::make('url')->to('/') . $return_details->warehouse->photo }}"
                alt="{{ $return_details->warehouse->name }}">
        </div>
        <div class="well well-sm">
            <div class="row bold">
                <div class="col-xs-4">
                    Date: {{ $return_details->return_date }}
                    <br>Reference: {{ $return_details->reference_no }}
                    @php
                        if ($return_details->order_id) {
                            $extrastr = $return_details->order_id;
                            if (strlen($return_details->order_id) < 6) {
                                $extrastr = substr('000000', 0, floor(6 - strlen($return_details->order_id)));
                            }
                            $order_id =
                                'ORD-' .
                                date('Ymd', strtotime($return_details ? $return_details->return_date : '')) .
                                '-' .
                                $extrastr .
                                $return_details->order_id;
                        } else {
                            $extrastr = $return_details->id;
                            if (strlen($return_details->order_id) < 6) {
                                $extrastr = substr('000000', 0, floor(6 - strlen($return_details->id)));
                            }
                            $order_id =
                                'ORDWOID-' .
                                date('Ymd', strtotime($return_details ? $return_details->return_date : '')) .
                                '-' .
                                $extrastr .
                                $return_details->id;
                        }
                    @endphp
                    <br>Order ID: {{ $order_id }}


                </div>
                <div class="col-xs-8 pull-right text-right order_barcodes">
                    @php
                        $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                    @endphp

                    {!! $generator->getBarcode(
                        'ORD-' . date('Ymd', strtotime($return_details->created_at)) . '-' . $return_details->id,
                        $generator::TYPE_CODE_128,
                    ) !!}
                    {!! QrCode::size(100)->generate(route('admin.returns.show', $return_details->id)) !!}
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="clearfix"></div>
        </div>
        <h3 class="text-center" style="font-weight: bold">Return Products Details</h3>

        <div class="row">
            <div class="col-xs-6">
                <h3 style="margin-top:10px;">{{ ucfirst($return_details->warehouse->name) }} </h3>
                <p>Email: {{ $return_details->warehouse->email }}</p>
                <p>Tel: {{ $return_details->warehouse->phone }}</p>
                <p>Address: {{ $return_details->warehouse->address }}</p>
            </div>

            <div class="col-xs-6">
                <b>Name:</b>
                <h3 style="margin-top:10px;">{{ ucfirst($return_details->customer->name) }} </h3>
                <p>Email: {{ $return_details->customer->email }}</p>
                <p>Tel: {{ $return_details->customer->phone }}</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped order-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Description</th>
                        {{-- <th>Unit Price</th> --}}
                        <th>Sale Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalItemQuantity = 0;
                    @endphp
                    @forelse ($return_details->product_return_item as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td style="text-align:left;" onClick="productDetails({{ $item->product_id }})"
                                data-toggle="modal" data-target="#modalDetails">
                                {{ $item->product_sku }} - {{ $item->product->name }}
                            </td>
                            {{-- <td class="text-center">{{ $item->unit_price }}</td> --}}
                            <td class="text-center">{{ $item->price }}</td>
                            <td class="text-right">{{ $item->quantity }}</td>
                            <td class="text-right">{{ number_format($item->total_amount, 2) }}</td>
                        </tr>
                        @php
                            $totalItemQuantity += $item->quantity;
                        @endphp
                    @empty
                    @endforelse

                </tbody>
                <tfoot>
                    <tr>
                        <td> </td>
                        <td colspan="2" style="text-align:right; font-weight:bold;">Total:</td>
                        <td style="text-align:right; font-weight:bold;">{{ number_format($totalItemQuantity, 2) }}
                        </td>
                        <td style="text-align:right; font-weight:bold;">
                            {{ number_format($return_details->total_amount, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="row">
            <div class="col-xs-12">
            </div>
            <div class="col-xs-4 pull-left">
                <p>Created by: {{ $return_details->user?->name }} </p>
                <p>Updated by: {{ $return_details->user?->name }} </p>
                <p>&nbsp;</p>
                <hr>
                <p>Stamp &amp; Signature</p>
            </div>
            <div class="col-xs-4 col-xs-offset-1 pull-right">
                <p>Received by: </p>
                <p>&nbsp;</p>
                <p>&nbsp;</p>
                <hr>
                <p>Stamp &amp; Signature</p>
            </div>
        </div>
        <div class="buttons">
            <div class="btn-group btn-group-justified">
                <div class="btn-group">
                    <a href="" data-toggle="modal" data-target="#myModal2" class="tip btn btn-primary"
                        title="" data-original-title="Email">
                        <i class="fa fa-envelope-o"></i>
                        <span class="hidden-sm hidden-xs">Email</span>
                    </a>
                </div>
                <div class="btn-group">
                    <a href="" class="tip btn btn-primary" title="" data-original-title="Download as PDF">
                        <i class="fa fa-download"></i>
                        <span class="hidden-sm hidden-xs">PDF</span>
                    </a>
                </div>
                @can('returns-edit')
                    <div class="btn-group">
                        <a href="" class="tip btn btn-warning sledit" title="" data-original-title="Edit">
                            <i class="fa fa-edit"></i>
                            <span class="hidden-sm hidden-xs">Edit</span>
                        </a>
                    </div>
                @endcan
                @can('returns-delete')
                    <div class="btn-group">
                        <a href="#" class="tip btn btn-danger" title="" data-original-title="<b>Delete</b>"
                            onclick="var result = confirm('Are you sure you want to delete this record?');if(result){event.preventDefault();document.getElementById('delete-form-{{ $return_details->id }}').submit();}">
                            <i class="fa fa-trash-o"></i>
                            <span class="hidden-sm hidden-xs">Delete</span>
                        </a>

                        <form method="POST" id="delete-form-{{ $return_details->id }}"
                            action="{{ route('admin.returns.destroy', [$return_details->id]) }}">
                            {{ csrf_field() }}
                            <input type="hidden" name="_method" value="DELETE">
                        </form>
                    </div>
                @endcan
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .modal-header h4 {
            display: none;
        }

        .table-footer {
            font-weight: bold;
            background-color: #f8f9fa !important;
            display: table-row !important;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table td,
        table th {
            border: 1px solid #000;
            padding: 5px;
        }
    }
</style>
