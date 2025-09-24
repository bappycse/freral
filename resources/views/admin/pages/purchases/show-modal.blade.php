<div class="modal-header" style="min-height:50px;">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
        onclick="printDiv('printableArea')">
        <i class="fa fa-print"></i> Print </button>
</div>

<div class="modal-body" id="printableArea">

	<h4 class="modal-title" id="myModalLabel">
        @php
            $extrastr = $result->id;
            if (strlen($result->id) < 6) {
                $extrastr = substr('000000', 0, floor(6 - strlen($result->id)));
            }
        @endphp
        PRS-{{ date('Ymd', strtotime($result->purchase_date)) . '-' . $extrastr . $result->id }}
    </h4>
    <div class="text-center" style="margin-bottom:20px;">
        <img src="{{ @App::make('url')->to('/') . $result->warehouse->photo }}"
            alt="{{ $result->warehouse->name }}">
    </div>
    <div class="well well-sm">
        <div class="row bold">
            <div class="col-xs-5">
                <p class="bold">
                    Date: {{ $result->purchase_date }}<br>
                    Reference: {{ $result->reference_no }}<br>
                    Status:
                    @if ($result->status == 0)
                        <span class="row_status label label-danger">{{ 'Returned' }}</span>
                    @elseif($result->status == 1)
                        <span class="row_status label label-info">{{ 'Pending' }}</span>
                    @elseif($result->status == 2)
                        <span class="row_status label label-warning">
                            {{ 'Partial Returned' }}</span>
                    @elseif($result->status == 3)
                        <span class="row_status label label-success">{{ 'Received' }}</span>
                    @else
                    @endif
                    <br>
                    Payment Status: @if ($result->payment_status == 1)
                        <span class="payment_status label label-success">{{ 'Paid' }}</span>
                    @elseif($result->payment_status == 2)
                        <span class="payment_status label label-warning">{{ 'Partial' }}</span>
                    @else
                        <span class="payment_status label label-danger">{{ 'Due' }}</span>
                    @endif
                    <br>
                </p>
            </div>
            <div class="col-xs-7 pull-right text-right">
                @php
                    $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                @endphp
                <div class="row" style="display: flex; align-items: center;">
                    <div class="col-xs-5">
                        {!! $generator->getBarcode('ORD-' . date('Ymd', strtotime($result->created_at)) . '-' . $extrastr . $result->id, $generator::TYPE_CODE_128, 1, 50) !!}
                    </div>
                    <div class="col-xs-5">
                        {!! QrCode::size(100)->generate(route('admin.purchase.show', $result->id)) !!}
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="clearfix"></div>
    </div>
    <div class="row" style="margin-bottom:15px;">
        <div class="col-xs-6">
            To:
            <h2 class="">{{ ucfirst($result->supplier->company) }}</h2>
            Attn: {{ ucfirst($result->supplier->name) }}
            <p></p>Tel: {{ $result->supplier->phone }}
            <br>Email: {{ $result->supplier->email }}
            <br>Address: {{ $result->supplier->address }}
        </div>
        <div class="col-xs-6">
            From:<br>
            <h2 class="">{{ ucfirst($result->warehouse->name) }}</h2>
            Tel: {{ $result->warehouse->phone }} <br>
            Email: {{ $result->warehouse->email }}
            <p>{{ $result->warehouse->address }}
            </p><br>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped print-table order-table">

            <thead>

                <tr>
                    <th>No.</th>
                    <th>Description</th>
                    <th>Quantity</th>
                    <th>Purchase Cost</th>
                    <th>LineTotal</th>
                </tr>

            </thead>

            <tbody>
                @php
                    $grand_total = null;
                @endphp
                @foreach ($result->purchase_items as $item)
                    @if ($item->status != 0)
                        <tr>
                            <td style="text-align:center; width:40px; vertical-align:middle;">
                                {{ $loop->iteration }}</td>
                            <td style="vertical-align:middle;">
                                {{ $item->product->name }}<br>
                                <small> SKU: {{ $item->product->sku }} </small>
                            </td>
                            <td class="text-right">
                                {{ $item->quantity }}
                            </td>
                            <td class="text-right">
                                {{ $item->purchase_cost }} </td>
                            <td class="text-right">
                                @php
                                    $grand_total += $item->total_cost;
                                @endphp
                                {{ number_format($item->quantity * $item->purchase_cost, 2) }}
                            </td>
                        </tr>
                    @endif
                @endforeach

                @if ($purchase_return->isNotEmpty())
                    <tr style="background: #f0ad4e30">
                        <td></td>
                        <td colspan="5"><strong> Returned Items</strong></td>
                    </tr>
                @endif

                @php $return_total = 0; @endphp

                @foreach ($purchase_return as $return_item)
                    @foreach ($return_item->purchase_return_item as $item)
                        {{-- {{ $return_item->purchase_return_item }} --}}

                        <tr>
                            <td style="text-align:center; width:40px; vertical-align:middle;background: #f0ad4e30">
                                {{ $loop->iteration }}</td>
                            <td style="vertical-align:middle;background: #f0ad4e30">
                                {{ $item->product->sku }} - {{ $item->product->name }}

                            </td>
                            <td style="width: 120px; text-align:center; vertical-align:middle;background: #f0ad4e30">
                                {{ $item->quantity }}
                            </td>
                            <td style="text-align:right; width:120px; padding-right:10px;background: #f0ad4e30">
                                {{ $item->purchase_cost }} </td>
                            <td style="text-align:right; width:120px; padding-right:10px;background: #f0ad4e30">

                                -{{ number_format($item->total_cost, 2) }}
                            </td>
                        </tr>

                        @php $return_total += $item->total_cost;  @endphp
                    @endforeach
                @endforeach
            </tbody>
            <tfoot>
                @if ($purchase_return->isNotEmpty())
                    <tr>
                        <td colspan="4" style="text-align:right;">Total Return Amount
                            (BDT)
                        </td>
                        <td style="text-align:right; padding-right:10px;">
                            -{{ number_format($return_total, 2) }}
                        </td>
                    </tr>
                @endif
                <tr>
                    <td colspan="4" style="text-align:right; font-weight:bold;">Total Amount
                        (BDT)
                    </td>
                    <td style="text-align:right; padding-right:10px; font-weight:bold;">
                        {{ number_format($grand_total, 2) }}
                    </td>
                </tr>
                @if ($result->discount_amount > 0)
                <tr>
                    <td colspan="4" style="text-align:right; font-weight:bold;">Discount Amount
                        (BDT)
                    </td>
                    <td style="text-align:right; padding-right:10px; font-weight:bold;">
                        {{ number_format($result->discount_amount, 2) }}
                    </td>
                </tr>
                <tr>
                    <td colspan="4" style="text-align:right; font-weight:bold;">Grand Total Amount
                    </td>
                    <td style="text-align:right; font-weight:bold;">
                        @php
                            $grandTotalAmount = $grand_total-$result->discount_amount;
                        @endphp
                        {{ number_format($grandTotalAmount, 2) }}
                    </td>
                </tr>
                @endif
                <tr>
                    <td colspan="4" style="text-align:right; font-weight:bold;">Paid (BDT)
                    </td>
                    <td style="text-align:right; font-weight:bold;">
                        @php
                            $paid = $result->paid;
                        @endphp
                        {{ number_format($paid, 2) }}
                    </td>
                </tr>
                <tr>
                    <td colspan="4" style="text-align:right; font-weight:bold;">Due (BDT)
                    </td>
                    <td style="text-align:right; font-weight:bold;">
                        @php
                            $balance = $result->discount_amount ?  ($grand_total -$result->discount_amount) - $paid : $grand_total  - $paid;
                        @endphp
                        {{ number_format($balance, 2) }}
                    </td>
                </tr>

            </tfoot>
        </table>
    </div>
    <div class="row">
        <div class="col-xs-12">
        </div>

        <div class="col-xs-5 pull-right">
            <div class="well well-sm">
                <p>
                <p>Created by : {{ $result->user ? $result->user->name : '' }} </p>

                <p>Date: {{ $result->created_at->format('d-m-Y h:i A') }} </p>
            </div>
        </div>
    </div>
    <div class="buttons">
        <div class="btn-group btn-group-justified">
            <div class="btn-group">
                <a href="" data-toggle="modal" data-target="#myModal2" class="tip btn btn-primary" title=""
                    data-original-title="Add Payment">
                    <i class="fa fa-dollar"></i>
                    <span class="hidden-sm hidden-xs">Add Payment</span>
                </a>
            </div>
            <div class="btn-group">
                <a href="" data-toggle="modal" data-target="#myModal2" class="tip btn btn-primary" title=""
                    data-original-title="Email">
                    <i class="fa fa-envelope-o"></i>
                    <span class="hidden-sm hidden-xs">Email</span>
                </a>
            </div>
            <div class="btn-group">
                <a href="{{ route('admin.purchase.generatePDF', $result->id) }}" class="tip btn btn-primary"
                    title="" data-original-title="Download as PDF">
                    <i class="fa fa-download"></i>
                    <span class="hidden-sm hidden-xs">PDF</span>
                </a>
            </div>
            @if ($result->payment_status == 1 || $result->status == 0 || $result->status == 2)
            @else
            @can('purchase-edit')
                <div class="btn-group">
                    <a href="{{ route('admin.purchase.edit', $result->id) }}" class="tip btn btn-warning sledit"
                        title="" data-original-title="Edit">
                        <i class="fa fa-edit"></i>
                        <span class="hidden-sm hidden-xs">Edit</span>
                    </a>
                </div>
                @endcan
            @endif

            @if ($result->payment_status == 1 || $result->payment_status == 2 || $result->status == 0 || $result->status == 2)
            @else
            @can('purchase-delete')
                <div class="btn-group">
                    <a href="#" class="tip btn btn-danger bpo" title="Delete Purchase" rel="popover"
                        onclick="var result = confirm('Are you sure you want to delete this record?');if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $result->id }}').submit(); }">
                        <i class="fa fa-trash-o"></i>
                        <span class="hidden-sm hidden-xs">Delete</span>
                    </a>
                    <form method="POST" id="delete-form-{{ $result->id }}"
                        action="{{ route('admin.purchase.destroy', [$result->id]) }}">
                        {{ csrf_field() }}
                        <input type="hidden" name="_method" value="DELETE">
                    </form>
                </div>
                @endcan
            @endif
        </div>
    </div>


    <script type="text/javascript">
        $(document).ready(function() {
            $('.tip').tooltip();
        });

		function printDiv(divName) {
			 var printContents = document.getElementById(divName).innerHTML;
			 var originalContents = document.body.innerHTML;

			 document.body.innerHTML = printContents;

			 window.print();

			 document.body.innerHTML = originalContents;
		}
    </script>
</div>
