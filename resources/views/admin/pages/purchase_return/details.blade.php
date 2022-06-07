@extends('admin.layouts.master')
@section('title')
  Purchase  Return
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Purchase Return</a></li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-content">
            <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                onclick="window.print();">
                <i class="fa fa-print"></i> Print </button>
            <div class="text-center" style="margin-bottom:20px;">
                <img src="{{ @App::make('url')->to('/') . $purchase_return_details->warehouse->photo }}"
                alt="{{ $purchase_return_details->warehouse->name }}">
            </div>
            <div class="well well-sm">
                <div class="row bold">
                    <div class="col-xs-6">Date: {{ $purchase_return_details->return_date }} <br>Reference:</div>
                    <div class="col-xs-6">
                        @php
                        $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                    @endphp
                    <div class="row">
                        <div class="col-xs-5">{!! $generator->getBarcode('ORD-' . date('Ymd', strtotime($purchase_return_details->created_at)) . '-' . $purchase_return_details->id, $generator::TYPE_CODE_128) !!}</div>
                        <div class="col-xs-2"><span>&nbsp;&nbsp;&nbsp;</span></div>
                        <div class="col-xs-5">{!! QrCode::size(100)->generate(route('admin.purchase-return.show', $purchase_return_details->id)) !!}</div>
                    </div>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="row">
                <div class="col-xs-6">
                    <h3 style="margin-top:10px;">{{ $purchase_return_details->warehouse->name }}</h3>
                    <p></p>
                    <p>{{ $purchase_return_details->warehouse->address }}&nbsp;</p>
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
                            {{-- <th style="text-align:center; vertical-align:middle;">Unit Discount</th>
                            <th style="text-align:center; vertical-align:middle;">Sale Price</th> --}}
                            <th style="text-align:center; vertical-align:middle;">Quantity</th>
                            <th style="text-align:center; vertical-align:middle;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $totalItemQuantity = 0;
                        @endphp
                        @forelse ($purchase_return_details->purchase_return_item as $item)
                            <tr>
                                <td style="text-align:center; width:25px;">{{ $loop->iteration }}</td>
                                <td style="text-align:left;">
                                    {{ $item->product->name }} - ({{ $item->product_sku }})
                                </td>
                                <!-- td style="text-align:center; width:80px; ">12.00 1</td> -->
                                <td style="width: 100px; text-align:right; vertical-align:middle;">{{ $item->product->cost_price }}
                                </td>
                                <td style="width: 80px; text-align:right; vertical-align:middle;">{{ $item->purchase_cost }}
                                </td>
                                {{-- <td style="width: 80px; text-align:right; vertical-align:middle;">{{ $item->unit_discount }}</td> --}}
                                {{-- <td style="width: 80px; text-align:right; vertical-align:middle;">{{ $item->price }}</td> --}}
                                <td style="width:80px; text-align:center; ">{{ $item->quantity }}</td>
                                <td style="width:100px; text-align:right; vertical-align:middle;">
                                    {{ $item->purchase_cost  * $item->quantity }}</td>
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
                            <td style="text-align:right; font-weight:bold;">{{ $totalItemQuantity }}</td>
                            <td style="text-align:right; font-weight:bold;">{{ $purchase_return_details->total_amount }}</td>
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
                        <a href="http://localhost/azanwholesale/admin/transfers/email/1741" data-toggle="modal"
                            data-target="#myModal2" class="tip btn btn-primary" title="" data-original-title="Email">
                            <i class="fa fa-envelope-o"></i>
                            <span class="hidden-sm hidden-xs">Email</span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a href="http://localhost/azanwholesale/admin/transfers/pdf/1741" class="tip btn btn-primary"
                            title="" data-original-title="Download as PDF">
                            <i class="fa fa-download"></i>
                            <span class="hidden-sm hidden-xs">PDF</span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a href="http://localhost/azanwholesale/admin/transfers/edit/1741"
                            class="tip btn btn-warning sledit" title="" data-original-title="Edit">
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
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });

           
        });
    </script>
    <script>
        (jQuery);
        $.extend(true, $.fn.dataTable.defaults, {
            "oLanguage": {
                "sEmptyTable": "No data available in table",
                "sInfo": "Showing _START_ to _END_ of _TOTAL_ entries",
                "sInfoEmpty": "Showing 0 to 0 of 0 entries",
                "sInfoFiltered": "(filtered from _MAX_ total entries)",
                "sInfoPostFix": "",
                "sInfoThousands": ",",
                "sLengthMenu": "Show _MENU_ ",
                "sLoadingRecords": "Loading...",
                "sProcessing": "Processing...",
                "sSearch": "Search",
                "sZeroRecords": "No matching records found",
                "oAria": {
                    "sSortAscending": ": activate to sort column ascending",
                    "sSortDescending": ": activate to sort column descending"
                },
                "oPaginate": {
                    "sFirst": "<< First",
                    "sLast": "Last >>",
                    "sNext": "Next >",
                    "sPrevious": "< Previous"
                }
            }
        });
        // $.fn.modal.prototype.constructor.Constructor.DEFAULTS.backdrop = 'static';
    </script>
@endpush
