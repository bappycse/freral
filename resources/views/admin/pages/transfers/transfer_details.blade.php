@extends('admin.layouts.master')
@section('title')
    Add Product
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Transfers</a></li>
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
                <img src="{{ @App::make('url')->to('/') . $transfer_details->warehouse->photo }}" alt="{{ $transfer_details->warehouse->name.' Photo' }}">
            </div>
            <div class="well well-sm">
                <div class="row bold">
                    <div class="col-xs-4">Date: {{ $transfer_details->date }} <br>Reference:
                        {{ $transfer_details->reference_no }} </div>
                    <div class="col-xs-6 pull-right text-right order_barcodes">
                        @php
                            $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                        @endphp
                        @php
                            $extrastr = $transfer_details->id;
                            if (strlen($transfer_details->id) < 6) {
                                $extrastr = substr('000000', 0, floor(6 - strlen($transfer_details->id)));
                            }
                            $tId = 'TRF-' . date('Ymd', strtotime($transfer_details->date)) . '-' . $extrastr . $transfer_details->id;
                        @endphp
                        <div class="row">

                            <div class="col-xs-5">{!! $generator->getBarcode($tId, $generator::TYPE_CODE_128) !!}</div>
                            <div class="col-xs-2"><span>&nbsp;&nbsp;&nbsp;</span></div>
                            <div class="col-xs-5">{!! QrCode::size(100)->generate(route('admin.transfer.show', $transfer_details->id)) !!}</div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="row">
                <div class="col-xs-6">
                    To:<br>
                    <h3 style="margin-top:10px;">{{ ucfirst($transfer_details->warehouse->name) }}</h3>
                    <p></p>
                    <p>{{ $transfer_details->warehouse->address }} &nbsp;</p>
                    <p></p>
                    <p><br></p>
                </div>
                <div class="col-xs-6">
                    From:
                    <h3 style="margin-top:10px;">{{ ucfirst($transfer_details->toWarehouse->name) }}</h3>
                    <p></p>
                    <p>{{ $transfer_details->toWarehouse->address }}</p>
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
                            <th style="text-align:center; vertical-align:middle;">Quantity</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transfer_details->transfer_items as $item)
                            <tr>
                                <td style="text-align:center; width:25px;">{{ $loop->iteration }}</td>
                                <td style="text-align:left;">
                                    @php
                                        $extrastr = $transfer_details->id;
                                        if (strlen($transfer_details->id) < 6) {
                                            $extrastr = substr('000000', 0, floor(6 - strlen($transfer_details->id)));
                                        }
                                    @endphp
                                    TRF-{{ date('Ymd', strtotime($transfer_details->date)) . '-' . $extrastr . $transfer_details->id }}
                                    - {{ $item->product->name }}
                                </td>
                                <td style="text-align:right; width:80px; ">{{ $item->unit_quantity }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td>No Data!!!</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2" style="text-align:right; font-weight:bold;">Total Quantity
                            </td>
                            <td style="text-align:right; font-weight:bold;">{{ $transfer_details->quantity }}</td>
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
                        <a href="#" class="tip btn btn-danger bpo" title="" data-original-title="Delete Transfer" onclick="
                                            var result = confirm('Are you sure you want to delete this record?');
                                            if(result){
                                            event.preventDefault();
                                            document.getElementById('delete-form-{{ $transfer_details->id }}').submit();
                                            }">
                            <i class="fa fa-trash-o"></i>Delete Transfer
                        </a>
                        <form method="POST" id="delete-form-{{ $transfer_details->id }}"
                            action="{{ route('admin.transfer.destroy', [$transfer_details->id]) }}">
                            @csrf
                            <input type="hidden" name="_method" value="DELETE">
                        </form>
                        {{-- <a href="#" class="tip btn btn-danger bpo" title=""
                            data-content="<div style='width:150px;'><p>Are you sure?</p><a class='btn btn-danger' href='http://localhost/azanwholesale/admin/transfers/delete/1741'>Yes I'm sure</a> <button class='btn bpo-close'>No</button></div>"
                            data-html="true" data-placement="top" data-original-title="<b>Delete</b>">
                            <i class="fa fa-trash-o"></i>
                            <span class="hidden-sm hidden-xs">Delete</span>
                        </a> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
