@extends('admin.layouts.master')
@section('title')
    Return
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Return</a></li>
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
                <img src="http://localhost/azanwholesale/assets/uploads/logos/logo2.png" alt="Azan Wholesale">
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
                       <br>Order ID: ORD-{{ date('Ymd', strtotime($return_details->order->order_date)) . '-' . $extrastr . $return_details->order_id }}

                    </div>
                    <div class="col-xs-6 pull-right text-right order_barcodes">
                        <img src="http://localhost/azanwholesale/admin/misc/barcode/VFIxNzM4/code128/74/0/1" alt="TR1738"
                            class="bcimg">
                        <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAF4AAABeCAYAAACq0qNuAAAACXBIWXMAAA7EAAAOxAGVKw4bAAAEJklEQVR4nO1c267cMAjMVv3/X06fcrSyfOEyMKSHkSp1dx3sTAjGA+3nvu/7aqTjD3sBvxVNPAlNPAlNPAlNPAlNPAlNPAlNPAlNPAlNPAlNPAlNPAlNPAl/rRd+Ph/zpN+C6LcdiVA6m3dn7zR+Z1cCq7jbHk+C2eO9WHmY1ENn14zjdl6sfdPQgBBvDRGIuUa7z++SkCOdYwbv/cA8frcQqUdpPHQ2VvoWSUhD3M8OtFAz88zVGIktiwcyq57lYnymrdXekAEa8TPsPHckZxXLpUA+eAtKEa+NxZosZncdA/QY/8CahUj2Csn82SgR4z0kWELGKgXNBIx49OItnjy+KSspQTN/FCDER2xUllx79VlLYsbG+wqtZpXRSD+f7DHwCuK12Y70TWDiU7VpdSWWeWL47vpspOjxKJEKFcNXNmcP5vTZilIHqBUkD056mKrygr+CeBRO+Xvm3uCO8ZKYu5vCU/rz6ua70mBZWXinh3tqmpoKlPcEqqmCzX73PICwdPK+758/TGjWkJn/h8V4hIZisWep2UrnmMV868OAEi/xGI0KubJnuVlNLRbZ/rFCalaDWvx3jPXUT0/fR4bJFMlgpqXMbmp3o9pYvRu/Wo+W6PIHKGk+7NVkxu+9sT3S8yEeL/UWVHbhsYsgEWHHfICKVPis7RrZoOTxkqduibHPb9aYO7vuv8rjI7IJ7RjpdZ4zwGk8NY+X6uLeEOL1OOk5IuO0XSKPl2ou3riv9fySebwm9/WeQFGxfvwdMY8VKd3CDEh0nxNx2hOyBmmhZtUnc/p+9RlVglvNU1aPf+DJGCwxX2IHVYOVjHuFOvk9zlL5sQJ1WkUCSvzM89CKpHespT0kIstxEy+JiePY8e+S8avvo9+QqKQhdHPd9cF4NkdUdQtdJdMApsdr9G+0/XFMluZCyeM1HmvtT4nybGsXATLshIYabY31GXNd+j0DsT7pekrk8TtoPM1yY1F9NePvu+J3iTz+unTVfK0d61qkdnbrLJvHI3pivNd47Uhqr6h1lYnxyJqtZj0PLAcrD14V46UboRSeCpkXKeokovIkvV6aw1vXg4r1Jfrjs+I5qoKFIJ/2b6C8erc3azrNV1aPjyxaa/NzxBtjOYlT+moioLkRSf+Mt8/mZMeDEjH+ATrrQe8dM+2mTF/NCqfwkdHfsrOn7XjwPlTa/0nmWbi3y8yqOiKzmtfEeI3en/mmWFEqxo+o0qsTsXeUIH5Wi9X2YEr6YzQ13+h6QAnirwtT0TrVciVaT9ZbVob4EajswWMn8lBflniEhu/NQiR9QvQKVIbks9PPrZIxawMv+3+SIeeRemnmQygbar5h8eiMWq2rOZYlC/92lDq5/iY08SQ08SQ08SQ08SQ08SQ08SQ08SQ08SQ08SQ08SQ08SQ08ST8AwQsh/mqWFEzAAAAAElFTkSuQmCC"
                            alt="http://localhost/azanwholesale/admin/transfers/view/1741" class="qrimg">
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="row">
                <div class="col-xs-6">
                    <h3 style="margin-top:10px;">{{ $return_details->warehouse->name }} ( 3 )</h3>
                    <p></p>
                    <p>Gulshan Shopping Center Gulshan Dhaka&nbsp;</p>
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
                            <th style="text-align:center; vertical-align:middle;">Unit Discount</th>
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
                                <td style="width: 80px; text-align:right; vertical-align:middle;">
                                    {{ $item->unit_discount }}</td>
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
                            <td colspan="6" style="text-align:right; font-weight:bold;">Total: </td>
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

            // new $.fn.dataTable.FixedHeader(table);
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
