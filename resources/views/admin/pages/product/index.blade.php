@extends('admin.layouts.master')
@section('title')
    Product List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Products</a></li>
                <li class="active">List Products</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Products (All Warehouses)
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">

                            <li>
                                <a href="{{ route('admin.products.create') }}">
                                    <i class="fa fa-plus"></i> Add Products </a>
                            </li>
                            <li>
                                <a href="admin/system_settings/import_categories" data-toggle="modal"
                                    data-target="#myModal">
                                    <i class="fa fa-plus"></i> Import Product
                                </a>
                            </li>
                            <li>
                                <a href="#" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Export to
                                    Excel file </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#" id="delete" data-action="delete">
                                    <i class="fa fa-trash-o"></i> Delete
                                    Products </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the table below to navigate
                        or filter the results. You can download the table as
                        excel and pdf.
                    </p>
                    @include('admin.alert_message')
                    <div class="table-responsive">
                        <form id="filter-form" action="{{ route('admin.products.index') }}" method="GET">

                            <table class="table">
                                <tr>
                                    <th style="width: 255px">
                                        <select class="form-control" name="per_page" onChange="getProductsByFilter()"
                                            id="per_page">
                                            <option value="">Per Page</option>
                                            <option value="10" {{ $per_page == '10' ? 'selected' : '' }}>10</option>
                                            <option value="25" {{ $per_page == '25' ? 'selected' : '' }}>25</option>
                                            <option value="50" {{ $per_page == '50' ? 'selected' : '' }}>50</option>
                                            <option value="100" {{ $per_page == '100' ? 'selected' : '' }}>100</option>
                                        </select>
                                    </th>
                                    <th></th>
                                    <th style="width: 300px">
                                        <input type="text" name="keyword" value="" onclick="set_null();" id="keyword"
                                            class="form-control ui-autocomplete-input" placeholder="Search"
                                            autocomplete="on">
                                    </th>
                                </tr>
                            </table>

                        </form>
                        <table class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th style="width: 30px; text-align: center;">Sl</th>
                                    <th style="min-width:40px; width: 40px; text-align: center;">
                                        Image
                                    </th>
                                    <th>Sku</th>
                                    <th style="width:500px;">Name</th>
                                    <th>Brand</th>
                                    <th>Category</th>
                                    <th>Cost</th>
                                    <th style="min-width:150px;">Quantity</th>
                                    <th>Total Qty</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                @foreach ($products as $product)
                                    <tr>
                                        <td class="">
                                            @php
                                                $i = $products->perPage() * ($products->currentPage() - 1);
                                            @endphp
                                            {{-- {{ $i }} --}}
                                            {{ $loop->iteration + $i }}
                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                <a href="{{ @App::make('url')->to('/') . $product->productImages[0] ? $product->productImages[0]->large_image : '' }}"
                                                    data-toggle="lightbox">
                                                    @if ($product->productImages)
                                                        <img src="{{ @App::make('url')->to('/') . $product->productImages[0]->image }}"
                                                            alt="" style="width:30px; height:30px;">
                                                        {{-- {{ asset('storage/images/brand') }}/{{ $brand->logo }} --}}
                                                    @endif
                                                </a>
                                            </div>
                                        </td>
                                        <td class="" onClick="productDetails({{ $product->id }})"
                                            data-toggle="modal" data-target="#modalDetails" class="tip"
                                            data-original-title="Details Product"> {{ $product->sku }} </td>
                                        <td class="" onClick="productDetails({{ $product->id }})"
                                            data-toggle="modal" data-target="#modalDetails" class="tip"
                                            data-original-title="Details Product">{{ $product->name }}</td>
                                        <td class="" onClick="productDetails({{ $product->id }})"
                                            data-toggle="modal" data-target="#modalDetails" class="tip"
                                            data-original-title="Details Product">
                                            {{ $product->brand ? $product->brand->brand_name : '' }}</td>
                                        <td class="" onClick="productDetails({{ $product->id }})"
                                            data-toggle="modal" data-target="#modalDetails" class="tip"
                                            data-original-title="Details Product">

                                            @if ($product->categories[0])
                                                <span class="label label-info">{{ $product->categories[0]->name }}</span>
                                            @endif
                                            @if ($product->categories[1])
                                                <span class="label label-info">{{ $product->categories[1]->name }}</span>
                                            @endif

                                        </td>
                                        <td class="" onClick="productDetails({{ $product->id }})"
                                            data-toggle="modal" data-target="#modalDetails" class="tip"
                                            data-original-title="Details Product">{{ $product->cost_price }}</td>

                                        <td class="" onClick="productDetails({{ $product->id }})"
                                            data-toggle="modal" data-target="#modalDetails" class="tip"
                                            data-original-title="Details Product">
                                            @php
                                                $total_qty = 0;
                                            @endphp
                                            @forelse ($product->productPrices as $item)
                                                <span>{{ ucfirst($item->warehouse->name) }}
                                                </span>: <b>{{ $item->quantity }}
                                                </b><br>
                                                @php
                                                    $total_qty += $item->quantity;
                                                @endphp
                                            @empty
                                                <span>Data Not Found!</span>
                                            @endforelse
                                        </td>
                                        <td class="text-center" onClick="productDetails({{ $product->id }})"
                                            data-toggle="modal" data-target="#modalDetails" class="tip"
                                            data-original-title="Details Product"><b>{{ $total_qty }}</b></td>

                                        {{-- {{ Str::limit($brand->logo_description, 50) }} --}}
                                        <td>
                                            @if ($product->status == 1)
                                                <span class="label label-info">Published</span>
                                            @else
                                                <span class="label label-warning">Unpublish</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="text-center">
                                                <div class="btn-group text-left">
                                                    <button type="button"
                                                        class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                        data-toggle="dropdown">Actions <span
                                                            class="caret"></span></button>
                                                    <ul class="dropdown-menu pull-right" role="menu">

                                                        <li>
                                                            <a
                                                                href="{{ route('admin.product.all_details', $product->id) }}">
                                                                <i class="fa fa-file-text"></i> Product All Details
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('admin.sales.sales_search', $product->id) }}">
                                                                <i class="fa fa-file"></i> Sale Details
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('admin.products.edit', $product->id) }}">
                                                                <i class="fa fa-edit"></i> Edit Product
                                                            </a>
                                                        </li>
                                                        <li>
                                                            @if ($product->status == 0)
                                                                @if ($product->cost_price == 0)
                                                                    <a onclick="aleartCostPrice()">
                                                                        <i class="fa fa-toggle-on"></i> Publish
                                                                    </a>
                                                                @else
                                                                    <a
                                                                        href="{{ route('admin.product.publish', $product->id) }}">
                                                                        <i class="fa fa-toggle-on"></i> Publish
                                                                    </a>
                                                                @endif
                                                            @else
                                                                <a
                                                                    href="{{ route('admin.product.unpublish', $product->id) }}">
                                                                    <i class="fa fa-toggle-off"></i> UnPublish
                                                                </a>
                                                            @endif
                                                        </li>
                                                        <li>
                                                            <a class="" href="#" onclick="
                                                                                    var result = confirm('Are you sure you want to delete this record?');
                                                                                    if(result){
                                                                                    event.preventDefault();
                                                                                    document.getElementById('delete-form-{{ $product->id }}').submit();
                                                                                    }">
                                                                <i class="fa fa-trash-o"></i> Delete Product
                                                            </a>
                                                            <form method="POST" id="delete-form-{{ $product->id }}"
                                                                action="{{ route('admin.products.destroy', [$product->id]) }}">
                                                                {{ csrf_field() }}
                                                                <input type="hidden" name="_method" value="DELETE">
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{ $products->links() }}
                    </div>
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
@endsection
@push('scripts')
    <script>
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

        $("#keyword").autocomplete({

            minLength: 2,
            source: function(request, response) {

                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.product.search_product') }}',
                    data: {
                        term: request.term
                    },
                    success: response,
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });
            },

            // response: function(event, ui){
            // ui.content.push({value: 'Near Me',data: 'Near Me',lat: '',lng: ''});
            // },
            //minLength: 2,
            autoFocus: true,
            open: function(event) {},
            close: function() {},
            focus: function(event, ui) {

            },
            open: function() {
                //
            },
            select: function(event, ui) {
                var keyword = ui.item.value;
                $('#keyword').val(keyword);
                $('#filter-form').submit();
                // $.ajax({
                //     type: "get",
                //     url: '{{ URL::route('admin.products.index') }}',
                //     data: {
                //         keyword: keyword
                //     },
                //     success: function(response) {
                //         $('#tbody').html(response.html);

                //     },
                //     dataType: 'json',
                //     maxResults: 10,
                //     delay: 100
                // });

            }
        });

        function getProductsByFilter() {
            $('#filter-form').submit();
        }

        function set_null() {
            document.getElementById("add_item").value = "";
        }

        function aleartCostPrice() {
            alert("Please Update Cost Price");
        }
    </script>
@endpush
