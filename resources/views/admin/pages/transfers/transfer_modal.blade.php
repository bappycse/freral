<div class="text-center" style="margin-bottom:20px;">
    <img src="{{ asset('admin') }}/uploads/logos/logo2.png" alt="Azan Wholesale">
</div>
<div class="well well-sm">
    <div class="row bold">
        <div class="col-xs-4">Date: {{ $result->date }} <br>Reference: {{ $result->reference_no }} </div>
        <div class="col-xs-6 pull-right text-right order_barcodes">

            @php
                $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
            @endphp
            @php
                $extrastr = $result->id;
                if (strlen($result->id) < 6) {
                    $extrastr = substr('000000', 0, floor(6 - strlen($result->id)));
                }
                $tId = 'TRF-'.date('Ymd', strtotime($result->date)) . '-' . $extrastr . $result->id
            @endphp
            <div class="row">

                <div class="col-xs-5">{!! $generator->getBarcode($tId, $generator::TYPE_CODE_128) !!}</div>
                <div class="col-xs-2"><span>&nbsp;&nbsp;&nbsp;</span></div>
                <div class="col-xs-5">{!! QrCode::size(100)->generate(route('admin.transfer.show', $result->id)) !!}</div>
            </div>
            
            
        </div>
        <div class="clearfix"></div>
    </div>
    <div class="clearfix"></div>
</div>
<div class="row">
    <div class="col-xs-6">
        To:<br>
        <h3 style="margin-top:10px;">{{ ucfirst($result->warehouse->name) }}</h3>
        <p></p>
        <p>{{ $result->warehouse->address }}&nbsp;</p>
        <p></p>
        <p><br></p>
    </div>
    <div class="col-xs-6">
        From:
        <h3 style="margin-top:10px;">{{ ucfirst($result->toWarehouse->name) }}</h3>
        <p></p>
        <p>{{ $result->warehouse->address }}</p>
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
                <th style="text-align:center; vertical-align:middle;">Quantity(PCS)</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($result->transfer_items as $item)
                <tr>
                    <td style="text-align:center;">{{ $loop->iteration }}</td>
                    <td style="text-align:left;">
                        @php
                            $extrastr = $result->id;
                            if (strlen($result->id) < 6) {
                                $extrastr = substr('000000', 0, floor(6 - strlen($result->id)));
                            }
                        @endphp
                        TRF-{{ date('Ymd', strtotime($result->date)) . '-' . $extrastr . $result->id }}
                        - {{ $item->product->name }} </td>
                    <!-- td style="text-align:center; width:80px; ">12.00 1</td -->
                    <td>{{ $item->unit_quantity }}</td>
                </tr>
            @empty
                <tr>
                    <td>No Data!!!</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" class="text-right"> <strong>Total Quantity</strong> 
                </td>
                <td>{{ $result->quantity }}</td>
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
            <a href="http://localhost/azanholesale/admin/transfers/email/1741" data-toggle="modal"
                data-target="#myModal2" class="tip btn btn-primary" title="" data-original-title="Email">
                <i class="fa fa-envelope-o"></i>
                <span class="hidden-sm hidden-xs">Email</span>
            </a>
        </div>
        <div class="btn-group">
            <a href="http://localhost/azanholesale/admin/transfers/pdf/1741" class="tip btn btn-primary" title=""
                data-original-title="Download as PDF">
                <i class="fa fa-download"></i>
                <span class="hidden-sm hidden-xs">PDF</span>
            </a>
        </div>
        <div class="btn-group">
            <a href="http://localhost/azanholesale/admin/transfers/edit/1741" class="tip btn btn-warning sledit"
                title="" data-original-title="Edit">
                <i class="fa fa-edit"></i>
                <span class="hidden-sm hidden-xs">Edit</span>
            </a>
        </div>
        <div class="btn-group">
            <a href="#" class="tip btn btn-danger bpo" title=""
                data-content="<div style='width:120px;'><p>Are you sure?</p><a class='btn btn-danger' href='http://localhost/azanholesale/admin/transfers/delete/1741'>Yes I'm sure</a> <button class='btn bpo-close'>No</button></div>"
                data-html="true" data-placement="top" data-original-title="<b>Delete</b>">
                <i class="fa fa-trash-o"></i>
                <span class="hidden-sm hidden-xs">Delete</span>
            </a>
        </div>
    </div>
</div>
