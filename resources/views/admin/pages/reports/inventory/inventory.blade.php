@extends('admin.layouts.master')
@section('title')
    Inventory Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Inventory Report</a></li>
                <li class="active">Inventory Summmery </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box inventory-table">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-cubes"></i>Inventory Report
            </h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="#" class="toggle_up tip" title="" data-original-title="Hide Form">
                            <i class="icon fa fa-toggle-up"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="toggle_down tip" title="" data-original-title="Show Form">
                            <i class="icon fa fa-toggle-down"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="{{ route('admin.report.inventory.all_inventory_excel') }}" class="tip" title=""
                            data-original-title="Download as XLS">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="{{ route('admin.report.inventory.all_inventory_pdf') }}" class="tip" title=""
                            data-original-title="Download as PDF">
                            <i class="icon fa fa-file-pdf-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="#" id="image" class="tip" title="" data-original-title="Save as Image">
                            <i class="icon fa fa-file-picture-o"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">

                    <p class="introtext">Please customize the report below</p>

                    <div id="form" class="mb-3" style="display: {{ request()->search == 1 ? 'block' : 'none' }};">

                        {{-- <form action="{{ route('admin.report.inventory.details') }}" method="POST" --}}
                        <form action="{{ route('admin.inventory.index') }}" method="get" enctype="multipart/form-data">
                            {{-- @csrf --}}
                            <input type="hidden" name="search" value="1">
                            <div class="col-md-3">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="warehoue_id">Warehouse </label>
                                    <select name="warehoue_id" id="warehoue_id" class="form-control">
                                        <option value="">Select Warehouse</option>
                                        @forelse ($warehouse as $item)
                                            <option value="{{ $item->id }}"
                                                {{ request()->warehoue_id == $item->id ? 'selected' : '' }}>
                                                {{ ucfirst($item->name) }}</option>
                                        @empty
                                        @endforelse
                                        <option value="all">All Warehouse</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="md-form mb-4">
                                    <label class="form-label" for="brand">Brand</label>
                                    {{-- <input type="text" class="form-control" name="brand" id="brand" value="{{ request()->brand }}"> --}}
                                    <select class="form-control select" name="brand_id" id="brand">
                                        <option value=""> -----Select Brand----- </option>
                                        @forelse ($brands as $brand)
                                            <option value="{{ $brand->id }}"
                                                {{ request()->brand_id == $brand->id ? 'selected' : '' }}>
                                                {{ $brand->brand_name }}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="md-form mb-4">
                                    <label for=""> &nbsp; </label>
                                    {{-- <input type="submit" class="btn btn-info btn-block" value="Next"> --}}
                                    <button type="submit" class="btn btn-info btn-block" value="Next">Search</button>
                                </div>
                            </div>

                        </form>
                    </div>

                    <div class="clearfix " style="margin-bottom: 20px"></div>

                    <div class="table-responsive ">

                        <table id="examplee"
                            class="table table-striped table-bordered table-condensed table-hover reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Product SKU</th>
                                    <th>Product Name</th>
                                    <th>Brand</th>
                                    <th>Color</th>
                                    <th>Size</th>
                                    <th>Warehouse</th>
                                    <th>Wholesale Price</th>
                                    <th>Sale Price</th>
                                    <th>Cost Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            @php
                                $total_quantity = 0;
                                $total_price = 0;
                            @endphp
                            <tbody>
                                @foreach ($products as $item)
                                    <tr onClick="productDetails({{ $item->id }})" data-toggle="modal"
                                        data-target="#modalDetails" class="tip" data-original-title="" style="cursor: pointer">
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>{{ $item->sku }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->brand_name }}</td>
                                        <td class="text-center">
                                            {{ ucfirst($item->color_name) }}
                                        </td>
                                        <td class="text-center">
                                            {{ ucfirst($item->size_name) }}</td>
                                        <td>{{ ucfirst($item->warehouse_name) }}</td>
                                        <td class="text-right">{{ $item->wholesale_price }}</td>
                                        <td class="text-right">{{ $item->price }}</td>
                                        <td class="text-right">{{ $item->cost_price }}</td>
                                        <td class="text-right">{{ $item->quantity }}</td>
                                        <td class="text-right">
                                            {{ number_format($item->cost_price * $item->quantity, 2) }}</td>
                                    </tr>

                                    @php
                                        $total_quantity += $item->quantity;
                                        $total_price += $item->quantity * $item->cost_price;
                                    @endphp
                                @endforeach
                            </tbody>
                            <tfoot>

                                <tr>
                                    <th colspan="7" class="text-right">Total:</th>
                                    <th></th>
                                    <th></th>
                                    <th class="text-right">{{ $total_quantity }}</th>
                                    <th class="text-right">{{ number_format($total_price, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                        <table class="mt-3 table table-striped table-bordered table-condensed table-hover reports-table">

                            @php
                                $t_quantity = 0;
                                $t_sale = 0;
                                $t_cost = 0;
                                foreach ($all_products as $product) {
                                    $t_quantity += $product->quantity;
                                    $t_sale += $product->quantity * $product->price;
                                    $t_cost += $product->quantity * $product->cost_price;
                                }
                            @endphp
                            <thead>
                                <tr>
                                    <th>Total Quantity </th>
                                    <th>Total Cost </th>
                                    <th>Total Sale </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center">
                                    <td>{{ number_format($t_quantity) }} </td>
                                    <td>{{ number_format($t_cost, 2) }} </td>
                                    <td>{{ number_format($t_sale, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-md-6"></div>
                        <div class="text-right col-sm-6 col-md-6"> {{ $products->links() }}</div>
                    </div>
                    {{-- <div class="text-end">{{ $products->links() }}</div> --}}
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                        onclick="window.print();">
                        <i class="fa fa-print"></i> Print </button>
                    <h4 class="modal-title" id="myModalLabel">Product Details</h4>
                </div>
                <div class="modal-body">

                    <span id="details_content"></span>


                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('.tip').tooltip();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>
        <script>
            $(document).ready(function() {
                // $('#form').hide();
                $('.toggle_down').click(function() {
                    $("#form").slideDown();
                    return false;
                });
                $('.toggle_up').click(function() {
                    $("#form").slideUp();
                    return false;
                });
            });
            // $(document).ready(function() {
            //     $('#image').click(function(event) {
            //         event.preventDefault();
            //         html2canvas($('.brand-table'), {
            //             onrendered: function(canvas) {
            //                 openImg(canvas.toDataURL());
            //             }
            //         });
            //         return false;
            //     });
            // });
            $('#image').click(function() {
                html2canvas($('.inventory-table'), {
                    onrendered: function(canvas) {
                        var a = document.createElement('a');
                        // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                        a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                        a.download = 'inventory-report.jpg';
                        a.click();
                    }
                });
            });
            $(document).ready(function() {
                var table = $('#example').DataTable({
                    responsive: true
                });


            });

            function productDetails(productId) {
                // console.log(productId);
                $.ajax({
                        url: '{{ URL::route('admin.products.show', 'productId') }}',
                        type: 'GET',
                        data: {
                            id: productId
                        },

                    })

                    .done(function(data) {

                        $("#details_content").html(data.html);
                        // console.log(data);

                    })
                    .fail(function(jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })
            }
        </script>
    @endpush
@endsection
