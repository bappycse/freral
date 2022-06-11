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
                $extrastr = $return_details->order_id;
                if (strlen($return_details->order_id) < 6) {
                    $extrastr = substr('000000', 0, floor(6 - strlen($return_details->order_id)));
                }
            @endphp
            <br>Order ID:
            ORD-{{ date('Ymd', strtotime($return_details ? $return_details->return_date : '')) . '-' . $extrastr . $return_details->order_id }}

        </div>
        <div class="row" style="display: flex; align-items: center;">

       
        <div class="col-xs-4">
            @php
                $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
            @endphp
                {!! $generator->getBarcode('ORD-' . date('Ymd', strtotime($return_details->created_at)) . '-'.$extrastr. $return_details->id, $generator::TYPE_CODE_128,1,50) !!}
        </div>
        <div class="col-xs-4">
            {!! QrCode::size(100)->generate(route('admin.returns.show', $return_details->id)) !!}
        </div>
    </div>
        </div>
        <div class="clearfix"></div>
    </div>
    <div class="clearfix"></div>
</div>
<div class="row">
    <div class="col-xs-6">
        <h3 style="margin-top:10px;">{{ $return_details->warehouse->name }} ( 3 )</h3>
        <p></p>
        <p>{{ $return_details->warehouse->address }}&nbsp;</p>
        <p></p>
        <p><br></p>
    </div>
</div>
<div class="table-responsive">
    <table class="table table-bordered table-hover table-striped order-table">
        <thead>
            <tr>
                <th style="text-align:center; vertical-align:middle;">No.</th>
                <th style="vertical-align:middle;">Description</th>
                <th style="text-align:center; vertical-align:middle;">Cost Price</th>
                <th style="text-align:center; vertical-align:middle;">Unit Price</th>
                <th style="text-align:center; vertical-align:middle;">Sale Price</th>
                <th style="text-align:center; vertical-align:middle;">Quantity</th>
                <th style="text-align:center; vertical-align:middle;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalItemQuantity = 0;
            @endphp
            @forelse ($return_details->product_return_item as $item)
                <tr>
                    <td style="text-align:center; width:25px;">{{ $loop->iteration }}</td>
                    <td style="text-align:left;">
                        {{ $item->product->name }} - ({{ $item->product_sku }})
                    </td>
                    <!-- td style="text-align:center; width:80px; ">12.00 1</td> -->
                    <td style="width: 100px; text-align:right; vertical-align:middle;">{{ $item->cost_price }}
                    </td>
                    <td style="width: 80px; text-align:right; vertical-align:middle;">{{ $item->unit_price }}
                    </td>
                    <td style="width: 80px; text-align:right; vertical-align:middle;">{{ $item->price }}</td>
                    <td style="width:80px; text-align:center; ">{{ $item->quantity }}</td>
                    <td style="width:100px; text-align:right; vertical-align:middle;">
                        {{ $item->total_amount }}</td>
                </tr>
                @php
                    $totalItemQuantity += $item->quantity;
                @endphp
            @empty
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" style="text-align:right; font-weight:bold;">Total: </td>
                <td style="text-align:right; font-weight:bold;">{{ $totalItemQuantity }}</td>
                <td style="text-align:right; font-weight:bold;">{{ $return_details->total_amount }}</td>
            </tr>
        </tfoot>
    </table>
</div>
<div class="row">
    <div class="col-xs-12">
    </div>
    <div class="col-xs-4 pull-left">
        <p>Created by: Jasim Uddin </p>
        <p>Updated by: Jasim Uddin </p>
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
            <a href="http://localhost/azanwholesale/admin/transfers/email/1741" data-toggle="modal"
                data-target="#myModal2" class="tip btn btn-primary" title="" data-original-title="Email">
                <i class="fa fa-envelope-o"></i>
                <span class="hidden-sm hidden-xs">Email</span>
            </a>
        </div>
        <div class="btn-group">
            <a href="http://localhost/azanwholesale/admin/transfers/pdf/1741" class="tip btn btn-primary" title=""
                data-original-title="Download as PDF">
                <i class="fa fa-download"></i>
                <span class="hidden-sm hidden-xs">PDF</span>
            </a>
        </div>
        <div class="btn-group">
            <a href="http://localhost/azanwholesale/admin/transfers/edit/1741" class="tip btn btn-warning sledit"
                title="" data-original-title="Edit">
                <i class="fa fa-edit"></i>
                <span class="hidden-sm hidden-xs">Edit</span>
            </a>
        </div>
        <div class="btn-group">
            <a href="#" class="tip btn btn-danger bpo" title=""
                data-content="<div style='width:150px;'><p>Are you sure?</p><a class='btn btn-danger' href='http://localhost/azanwholesale/admin/transfers/delete/1741'>Yes I'm sure</a> <button class='btn bpo-close'>No</button></div>"
                data-html="true" data-placement="top" data-original-title="<b>Delete</b>">
                <i class="fa fa-trash-o"></i>
                <span class="hidden-sm hidden-xs">Delete</span>
            </a>
        </div>
    </div>
</div>
