@extends('admin.layouts.master')
@section('title')
    Product List
@endsection
@section('content')
    <td class="content-con">
        <div id="content">
            <div class="row">
                <div class="col-sm-12 col-md-12">
                    <ul class="breadcrumb">
                        <li><a href="">Home</a></li>
                        <li><a href="">Products</a></li>
                        <li class="active">{{ $data['product']->name }}</li>
                        <li class="right_log hidden-xs">Your IP Address ::1 <span class="hidden-sm">( Last login at:
                                17/03/2022 18:09 )</span></li>
                    </ul>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="alerts-con"></div>
                    <ul id="myTab" class="nav nav-tabs">
                        <li class=""><a href="#details" class="tab-grey">Product Details</a></li>
                        <li class=""><a href="#chart" class="tab-grey">Chart</a></li>
                        <li class="active"><a href="#sales" class="tab-grey">Sales</a></li>
                        <li class=""><a href="#quotes" class="tab-grey">Quotations</a></li>
                        <li class=""><a href="#purchases" class="tab-grey">Purchases</a></li>
                        <li class=""><a href="#transfers" class="tab-grey">Transfers</a></li>
                        <li class=""><a href="#return" class="tab-grey">Return</a></li>
                        <li class=""><a href="#damages" class="tab-grey">Quantity Adjustments</a></li>
                    </ul>

                    <div class="tab-content">
                        <div id="details" class="tab-pane" style="">
                            <div class="box">
                                <div class="box-header">
                                    <h2 class="blue"><i class="fa-fw fa fa-file-text-o nb"></i>
                                        {{ $data['product']->name }}</h2>

                                    <div class="box-icon">
                                        <ul class="btn-tasks">
                                            <li class="dropdown">
                                                <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                                                    <i class="icon fa fa-tasks tip" data-placement="left" title=""
                                                        data-original-title="Actions"></i>
                                                </a>
                                                <ul class="dropdown-menu pull-right tasks-menus" role="menu"
                                                    aria-labelledby="dLabel">
                                                    <li>
                                                        <a href=""> <i class="fa fa-edit"></i> Edit </a>
                                                    </li>
                                                    <li>
                                                        <a href=""> <i class="fa fa-print"></i> Print Barcode/Label </a>
                                                    </li>
                                                    <li>
                                                        <a href=""> <i class="fa fa-download"></i> PDF </a>
                                                    </li>
                                                    <li class="divider"></li>
                                                    <li>
                                                        <a href="#" class="bpo" title="<b>Delete Product</b>"
                                                            data-content="<div style='width:150px;'><p>Are you sure?</p><a class='btn btn-danger' href='http://localhost/azanholesale/admin/products/delete/370'>Yes I'm sure</a> <button class='btn bpo-close'>No</button></div>"
                                                            data-html="true" data-placement="left">
                                                            <i class="fa fa-trash-o"></i> Delete
                                                        </a>
                                                    </li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <p class="introtext">Product Details</p>
                                            <div class="row">
                                                <div class="col-xs-5">
                                                    <img id="pr-image"
                                                        src="{{ @App::make('url')->to('/') . '/storage' . $data['product']->productImages[0]->image }}"
                                                        alt="Product-Image" class="img-responsive img-thumbnail">

                                                    <div id="multiimages" class="padding10">
                                                        @forelse ($data['product']->productImages as $item)
                                                            <a href="{{ @App::make('url')->to('/') . '/storage' . $item->image }}"
                                                                data-toggle="lightbox">
                                                                <img src="{{ @App::make('url')->to('/') . '/storage' . $item->image }}"
                                                                    alt="" style="width:50px; height:50px;">
                                                            </a>
                                                        @empty
                                                        @endforelse

                                                        <div class="clearfix"></div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-7">
                                                    <div class="table-responsive">
                                                        <table
                                                            class="table table-borderless table-striped dfTable table-right-left">
                                                            <tbody>
                                                                <tr>
                                                                    <td colspan="2" style="background-color:#FFF;"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td style="width:30%;">Barcode &amp; QRcode</td>
                                                                    <td style="width:70%;">
                                                                        <img src="" alt=" 5028197880484"
                                                                            class="bcimg">
                                                                        <img src="" class="qrimg">
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Type</td>
                                                                    <td>Standard</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Name</td>
                                                                    <td>{{ $data['product']->name }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>SKU</td>
                                                                    <td>{{ $data['product']->sku }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Brand</td>
                                                                    <td>{{ $data['product']->brand ? $data['product']->brand->brand_name : '' }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Categories</td>
                                                                    <td>
                                                                        @forelse ($data['product']->categories as $item)
                                                                            @if ($item->parent)
                                                                                {{ $item->parent->name }},
                                                                            @endif
                                                                        @empty
                                                                            Category Not Found!
                                                                        @endforelse
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td> Sub Categories</td>
                                                                    <td>
                                                                        @forelse ($data['product']->categories as $item)
                                                                            {{ $item->name }},
                                                                        @empty
                                                                            Category Not Found!
                                                                        @endforelse

                                                                    </td>
                                                                </tr>

                                                                <tr>
                                                                    <td>Unit</td>
                                                                    <td>{{ $data['product']->unit->name }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Cost</td>
                                                                    <td>{{ $data['product']->cost_price }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Tax Rate</td>
                                                                    <td>{{ $data['product']->tax_rate }}</td>
                                                                </tr>
                                                                                    {{-- <tr>
                                                                    <td>Tax Method</td>
                                                                    <td>Exclusive</td>
                                                                </tr> --}}

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="clearfix"></div>
                                                <div class="col-xs-12">
                                                    <div class="row">
                                                        <div class="col-xs-5">

                                                            <h3 class="bold">Warehouse Quantity</h3>
                                                            <div class="table-responsive">
                                                                <table
                                                                    class="table table-bordered table-striped table-condensed dfTable three-columns">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Warehouse Name</th>
                                                                            <th>Quantity (Racks)</th>
                                                                            <th>Sale Price</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @forelse ($data['product']->productPrices as $item)
                                                                            <tr>
                                                                                <td>{{ $item->warehouse->name }}</td>
                                                                                <td class="text-center">
                                                                                    <strong>{{ $item->quantity }}</strong>
                                                                                </td>
                                                                                <td class="text-center">
                                                                                    <strong>{{ $item->price }}</strong>
                                                                                </td>
                                                                            </tr>
                                                                        @empty
                                                                            Product Price Not Found!
                                                                        @endforelse

                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                        <div class="col-xs-7">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-xs-12"></div>
                                            </div>

                                            <div class="buttons">
                                                <div class="btn-group btn-group-justified">
                                                    <div class="btn-group">
                                                        <a href="#" class="tip btn btn-primary" title=""
                                                            data-original-title="Print Barcode/Label">
                                                            <i class="fa fa-print"></i>
                                                            <span class="hidden-sm hidden-xs">Print Barcode/Label</span>
                                                        </a>
                                                    </div>
                                                    <div class="btn-group">
                                                        <a href="#" class="tip btn btn-primary" title=""
                                                            data-original-title="PDF">
                                                            <i class="fa fa-download"></i>
                                                            <span class="hidden-sm hidden-xs">PDF</span>
                                                        </a>
                                                    </div>
                                                    <div class="btn-group">
                                                        <a href="{{ $data['product']->product_type == '1'? route('admin.products.edit', $data['product']->id): route('admin.group-products.edit', $data['product']->id) }}"
                                                            class="tip btn btn-warning tip" title=""
                                                            data-original-title="Edit Product">
                                                            <i class="fa fa-edit"></i>
                                                            <span class="hidden-sm hidden-xs">Edit</span>
                                                        </a>
                                                    </div>
                                                    <div class="btn-group">
                                                        <a href="#" class="tip btn btn-danger"
                                                            data-original-title="Delete Product" onclick="
                                    var cnfrm = confirm('Are you sure you want to delete this record?');
                                    if(cnfrm){
                                    event.preventDefault();
                                    document.getElementById('delete-form-{{ $data['product']->id }}').submit();
                                    }">
                                                            <i class="fa fa-trash-o"></i>
                                                            <span class="hidden-sm hidden-xs">Delete</span>
                                                        </a>
                                                        <form method="POST" id="delete-form-{{ $data['product']->id }}"
                                                            action="{{ route('admin.products.destroy', [$data['product']->id]) }}">
                                                            {{ csrf_field() }}
                                                            <input type="hidden" name="_method" value="DELETE">
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <script type="text/javascript">
                                $(document).ready(function() {
                                    $(".tip").tooltip();
                                });
                            </script>
                        </div>
                        <div id="chart" class="tab-pane">
                            <script src="http://localhost/azanholesale/themes/default/admin/assets/js/hc/highcharts.js"></script>
                            <script type="text/javascript">
                                $(function() {
                                    Highcharts.getOptions().colors = Highcharts.map(Highcharts.getOptions().colors, function(color) {
                                        return {
                                            radialGradient: {
                                                cx: 0.5,
                                                cy: 0.3,
                                                r: 0.7
                                            },
                                            stops: [
                                                [0, color],
                                                [1, Highcharts.Color(color).brighten(-0.3).get("rgb")],
                                            ],
                                        };
                                    });
                                    var sold_chart = new Highcharts.Chart({
                                        chart: {
                                            renderTo: "soldchart",
                                            type: "line",
                                            width: ($("#details").width() - 160) / 2,
                                        },
                                        credits: {
                                            enabled: false
                                        },
                                        title: {
                                            text: ""
                                        },
                                        xAxis: {
                                            categories: ["September 2021", "July 2021", "June 2021"],
                                        },
                                        yAxis: {
                                            min: 0,
                                            title: ""
                                        },
                                        legend: {
                                            enabled: false
                                        },
                                        tooltip: {
                                            shared: true,
                                            followPointer: true,
                                            formatter: function() {
                                                var s =
                                                    '<div class="well well-sm hc-tip" style="margin-bottom:0;min-width:150px;"><h2 style="margin-top:0;">' +
                                                    this.x +
                                                    '</h2><table class="table table-striped"  style="margin-bottom:0;">';
                                                $.each(this.points, function() {
                                                    if (this.series.name == "Amount") {
                                                        s +=
                                                            '<tr><td style="color:{series.color};padding:0">' +
                                                            this.series.name +
                                                            ': </td><td style="color:{series.color};padding:0;text-align:right;"> <b>' +
                                                            currencyFormat(this.y) +
                                                            "</b></td></tr>";
                                                    } else {
                                                        s +=
                                                            '<tr><td style="color:{series.color};padding:0">' +
                                                            this.series.name +
                                                            ': </td><td style="color:{series.color};padding:0;text-align:right;"> <b>' +
                                                            formatQuantity(this.y) +
                                                            "</b></td></tr>";
                                                    }
                                                });
                                                s += "</table></div>";
                                                return s;
                                            },
                                            useHTML: true,
                                            borderWidth: 0,
                                            shadow: false,
                                            valueDecimals: site.settings.decimals,
                                            style: {
                                                fontSize: "14px",
                                                padding: "0",
                                                color: "#000000"
                                            },
                                        },
                                        series: [{
                                                type: "spline",
                                                name: "Sold",
                                                data: [
                                                    ["September 2021", 6.0],
                                                    ["July 2021", 26.0],
                                                    ["June 2021", 25.0],
                                                ],
                                            },
                                            {
                                                type: "spline",
                                                name: "Amount",
                                                data: [
                                                    ["September 2021", 5280.0],
                                                    ["July 2021", 23610.0],
                                                    ["June 2021", 22190.0],
                                                ],
                                            },
                                        ],
                                    });
                                    $(window).resize(function() {
                                        sold_chart.setSize($("#soldchart").width(), 450);
                                    });
                                    var purchased_chart = new Highcharts.Chart({
                                        chart: {
                                            renderTo: "purchasedchart",
                                            type: "line",
                                            width: ($("#details").width() - 160) / 2
                                        },
                                        credits: {
                                            enabled: false
                                        },
                                        title: {
                                            text: ""
                                        },
                                        xAxis: {
                                            categories: ["July 2021", "June 2021", "May 2021"],
                                        },
                                        yAxis: {
                                            min: 0,
                                            title: ""
                                        },
                                        legend: {
                                            enabled: false
                                        },
                                        tooltip: {
                                            shared: true,
                                            followPointer: true,
                                            formatter: function() {
                                                var s =
                                                    '<div class="well well-sm hc-tip" style="margin-bottom:0;min-width:150px;"><h2 style="margin-top:0;">' +
                                                    this.x +
                                                    '</h2><table class="table table-striped"  style="margin-bottom:0;">';
                                                $.each(this.points, function() {
                                                    if (this.series.name == "Amount") {
                                                        s +=
                                                            '<tr><td style="color:{series.color};padding:0">' +
                                                            this.series.name +
                                                            ': </td><td style="color:{series.color};padding:0;text-align:right;"> <b>' +
                                                            currencyFormat(this.y) +
                                                            "</b></td></tr>";
                                                    } else {
                                                        s +=
                                                            '<tr><td style="color:{series.color};padding:0">' +
                                                            this.series.name +
                                                            ': </td><td style="color:{series.color};padding:0;text-align:right;"> <b>' +
                                                            formatQuantity(this.y) +
                                                            "</b></td></tr>";
                                                    }
                                                });
                                                s += "</table></div>";
                                                return s;
                                            },
                                            useHTML: true,
                                            borderWidth: 0,
                                            shadow: false,
                                            valueDecimals: site.settings.decimals,
                                            style: {
                                                fontSize: "14px",
                                                padding: "0",
                                                color: "#000000"
                                            },
                                        },
                                        series: [{
                                                type: "spline",
                                                name: "Purchased",
                                                data: [
                                                    ["July 2021", 23.0],
                                                    ["June 2021", 28.0],
                                                    ["May 2021", 48.0],
                                                ],
                                            },
                                            {
                                                type: "spline",
                                                name: "Amount",
                                                data: [
                                                    ["July 2021", 20470.0],
                                                    ["June 2021", 23800.0],
                                                    ["May 2021", 40800.0],
                                                ],
                                            },
                                        ],
                                    });
                                    $(window).resize(function() {
                                        purchased_chart.setSize($("#purchasedchart").width(), 450);
                                    });
                                });
                            </script>
                            <div class="box">
                                <div class="box-header">
                                    <h2 class="blue"><i class="fa-fw fa fa-bar-chart-o nb"></i>Chart</h2>
                                </div>
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="row" style="margin-bottom: 15px;">
                                                <div class="col-sm-6">
                                                    <div class="box" style="border-top: 1px solid #dbdee0;">
                                                        <div class="box-header">
                                                            <h2 class="blue"><i
                                                                    class="fa-fw fa fa-bar-chart-o"></i>Sold</h2>
                                                        </div>
                                                        <div class="box-content">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div id="soldchart" style="width: 100%; height: 450px;"
                                                                        data-highcharts-chart="0">
                                                                        <div class="highcharts-container" id="highcharts-0"
                                                                            style="
                                                                                    position: relative;
                                                                                    overflow: hidden;
                                                                                    width: 100px;
                                                                                    height: 450px;
                                                                                    text-align: left;
                                                                                    line-height: normal;
                                                                                    z-index: 0;
                                                                                    -webkit-tap-highlight-color: rgba(0, 0, 0, 0);
                                                                                    touch-action: none;
                                                                                ">
                                                                            <svg version="1.1"
                                                                                style="font-family: 'Lucida Grande', 'Lucida Sans Unicode', Arial, Helvetica, sans-serif; font-size: 12px;"
                                                                                xmlns="http://www.w3.org/2000/svg"
                                                                                width="100" height="450">
                                                                                <desc>Created with Highcharts 4.1.4</desc>
                                                                                <defs>
                                                                                    <clipPath id="highcharts-1">
                                                                                        <rect x="0" y="0" width="523"
                                                                                            height="400"></rect>
                                                                                    </clipPath>
                                                                                    <radialGradient cx="0.5" cy="0.3"
                                                                                        r="0.7" id="highcharts-4">
                                                                                        <stop offset="0"
                                                                                            stop-color="#7cb5ec"
                                                                                            stop-opacity="1"></stop>
                                                                                        <stop offset="1"
                                                                                            stop-color="rgb(48,105,160)"
                                                                                            stop-opacity="1"></stop>
                                                                                    </radialGradient>
                                                                                    <radialGradient cx="0.5" cy="0.3"
                                                                                        r="0.7" id="highcharts-5">
                                                                                        <stop offset="0"
                                                                                            stop-color="#434348"
                                                                                            stop-opacity="1"></stop>
                                                                                        <stop offset="1"
                                                                                            stop-color="rgb(0,0,0)"
                                                                                            stop-opacity="1"></stop>
                                                                                    </radialGradient>
                                                                                </defs>
                                                                                <rect x="0" y="0" width="579" height="450"
                                                                                    strokeWidth="0" fill="#FFFFFF"
                                                                                    class="highcharts-background"></rect>
                                                                                <g class="highcharts-grid" zIndex="1"></g>
                                                                                <g class="highcharts-grid" zIndex="1">
                                                                                    <path fill="none"
                                                                                        d="M 46 410.5 L 569 410.5"
                                                                                        stroke="#D8D8D8" stroke-width="1"
                                                                                        zIndex="1" opacity="1"></path>
                                                                                    <path fill="none"
                                                                                        d="M 46 330.5 L 569 330.5"
                                                                                        stroke="#D8D8D8" stroke-width="1"
                                                                                        zIndex="1" opacity="1"></path>
                                                                                    <path fill="none"
                                                                                        d="M 46 250.5 L 569 250.5"
                                                                                        stroke="#D8D8D8" stroke-width="1"
                                                                                        zIndex="1" opacity="1"></path>
                                                                                    <path fill="none"
                                                                                        d="M 46 170.5 L 569 170.5"
                                                                                        stroke="#D8D8D8" stroke-width="1"
                                                                                        zIndex="1" opacity="1"></path>
                                                                                    <path fill="none"
                                                                                        d="M 46 90.5 L 569 90.5"
                                                                                        stroke="#D8D8D8" stroke-width="1"
                                                                                        zIndex="1" opacity="1"></path>
                                                                                    <path fill="none" d="M 46 9.5 L 569 9.5"
                                                                                        stroke="#D8D8D8" stroke-width="1"
                                                                                        zIndex="1" opacity="1"></path>
                                                                                </g>
                                                                                <g class="highcharts-axis" zIndex="2">
                                                                                    <path fill="none"
                                                                                        d="M 219.5 410 L 219.5 420"
                                                                                        stroke="#C0D0E0" stroke-width="1"
                                                                                        opacity="1"></path>
                                                                                    <path fill="none"
                                                                                        d="M 394.5 410 L 394.5 420"
                                                                                        stroke="#C0D0E0" stroke-width="1"
                                                                                        opacity="1"></path>
                                                                                    <path fill="none"
                                                                                        d="M 569.5 410 L 569.5 420"
                                                                                        stroke="#C0D0E0" stroke-width="1"
                                                                                        opacity="1"></path>
                                                                                    <path fill="none"
                                                                                        d="M 45.5 410 L 45.5 420"
                                                                                        stroke="#C0D0E0" stroke-width="1"
                                                                                        opacity="1"></path>
                                                                                    <path fill="none"
                                                                                        d="M 46 410.5 L 569 410.5"
                                                                                        stroke="#C0D0E0" stroke-width="1"
                                                                                        zIndex="7" visibility="visible">
                                                                                    </path>
                                                                                </g>
                                                                                <g class="highcharts-axis" zIndex="2"></g>
                                                                                <g class="highcharts-series-group"
                                                                                    zIndex="3">
                                                                                    <g class="highcharts-series"
                                                                                        visibility="visible" zIndex="0.1"
                                                                                        transform="translate(46,10) scale(1 1)"
                                                                                        clip-path="url(http://localhost/azanholesale/admin/products/view/370#highcharts-1)">
                                                                                        <path fill="none"
                                                                                            d="M 87.16666666666667 399.904 C 87.16666666666667 399.904 191.76666666666668 399.584 261.5 399.584 C 331.23333333333335 399.584 435.83333333333337 399.6 435.83333333333337 399.6"
                                                                                            stroke="url(http://localhost/azanholesale/admin/products/view/370#highcharts-4)"
                                                                                            stroke-width="2" zIndex="1"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-linecap="round"></path>
                                                                                        <path fill="none"
                                                                                            d="M 77.16666666666667 399.904 L 87.16666666666667 399.904 C 87.16666666666667 399.904 191.76666666666668 399.584 261.5 399.584 C 331.23333333333335 399.584 435.83333333333337 399.6 435.83333333333337 399.6 L 445.83333333333337 399.6"
                                                                                            stroke-linejoin="round"
                                                                                            visibility="visible"
                                                                                            stroke="rgba(192,192,192,0.0001)"
                                                                                            stroke-width="22" zIndex="2"
                                                                                            class="highcharts-tracker"
                                                                                            style=""></path>
                                                                                    </g>
                                                                                    <g class="highcharts-markers highcharts-tracker"
                                                                                        visibility="visible" zIndex="0.1"
                                                                                        transform="translate(46,10) scale(1 1)"
                                                                                        clip-path="url(http://localhost/azanholesale/admin/products/view/370#highcharts-2)"
                                                                                        style="">
                                                                                        <path
                                                                                            fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-4)"
                                                                                            d="M 435 395.6 C 440.328 395.6 440.328 403.6 435 403.6 C 429.672 403.6 429.672 395.6 435 395.6 Z">
                                                                                        </path>
                                                                                        <path
                                                                                            fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-4)"
                                                                                            d="M 261 395.584 C 266.328 395.584 266.328 403.584 261 403.584 C 255.672 403.584 255.672 395.584 261 395.584 Z">
                                                                                        </path>
                                                                                        <path
                                                                                            fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-4)"
                                                                                            d="M 87 395.904 C 92.328 395.904 92.328 403.904 87 403.904 C 81.672 403.904 81.672 395.904 87 395.904 Z">
                                                                                        </path>
                                                                                    </g>
                                                                                    <g class="highcharts-series"
                                                                                        visibility="visible" zIndex="0.1"
                                                                                        transform="translate(46,10) scale(1 1)"
                                                                                        clip-path="url(http://localhost/azanholesale/admin/products/view/370#highcharts-1)">
                                                                                        <path fill="none"
                                                                                            d="M 87.16666666666667 315.52 C 87.16666666666667 315.52 191.76666666666668 22.24000000000001 261.5 22.24000000000001 C 331.23333333333335 22.24000000000001 435.83333333333337 44.95999999999998 435.83333333333337 44.95999999999998"
                                                                                            stroke="url(http://localhost/azanholesale/admin/products/view/370#highcharts-5)"
                                                                                            stroke-width="2" zIndex="1"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-linecap="round"></path>
                                                                                        <path fill="none"
                                                                                            d="M 77.16666666666667 315.52 L 87.16666666666667 315.52 C 87.16666666666667 315.52 191.76666666666668 22.24000000000001 261.5 22.24000000000001 C 331.23333333333335 22.24000000000001 435.83333333333337 44.95999999999998 435.83333333333337 44.95999999999998 L 445.83333333333337 44.95999999999998"
                                                                                            stroke-linejoin="round"
                                                                                            visibility="visible"
                                                                                            stroke="rgba(192,192,192,0.0001)"
                                                                                            stroke-width="22" zIndex="2"
                                                                                            class="highcharts-tracker"
                                                                                            style=""></path>
                                                                                    </g>
                                                                                    <g class="highcharts-markers highcharts-tracker"
                                                                                        visibility="visible" zIndex="0.1"
                                                                                        transform="translate(46,10) scale(1 1)"
                                                                                        clip-path="url(http://localhost/azanholesale/admin/products/view/370#highcharts-2)"
                                                                                        style="">
                                                                                        <path
                                                                                            fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-5)"
                                                                                            d="M 435 40.95999999999998 L 439 44.95999999999998 435 48.95999999999998 431 44.95999999999998 Z">
                                                                                        </path>
                                                                                        <path
                                                                                            fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-5)"
                                                                                            d="M 261 18.24000000000001 L 265 22.24000000000001 261 26.24000000000001 257 22.24000000000001 Z">
                                                                                        </path>
                                                                                        <path
                                                                                            fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-5)"
                                                                                            d="M 87 311.52 L 91 315.52 87 319.52 83 315.52 Z">
                                                                                        </path>
                                                                                    </g>
                                                                                </g>
                                                                                <g class="highcharts-axis-labels highcharts-xaxis-labels"
                                                                                    zIndex="7">
                                                                                    <text x="133.16666666666669"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 164px; text-overflow: clip;"
                                                                                        text-anchor="middle"
                                                                                        transform="translate(0,0)" y="429"
                                                                                        opacity="1">
                                                                                        <tspan>September 2021</tspan>
                                                                                    </text>
                                                                                    <text x="307.5"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 164px; text-overflow: clip;"
                                                                                        text-anchor="middle"
                                                                                        transform="translate(0,0)" y="429"
                                                                                        opacity="1">
                                                                                        <tspan>July 2021</tspan>
                                                                                    </text>
                                                                                    <text x="481.8333333333333"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 164px; text-overflow: clip;"
                                                                                        text-anchor="middle"
                                                                                        transform="translate(0,0)" y="429"
                                                                                        opacity="1">
                                                                                        <tspan>June 2021</tspan>
                                                                                    </text>
                                                                                </g>
                                                                                <g class="highcharts-axis-labels highcharts-yaxis-labels"
                                                                                    zIndex="7">
                                                                                    <text x="31"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                        text-anchor="end"
                                                                                        transform="translate(0,0)" y="413"
                                                                                        opacity="1">
                                                                                        0k
                                                                                    </text>
                                                                                    <text x="31"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                        text-anchor="end"
                                                                                        transform="translate(0,0)" y="333"
                                                                                        opacity="1">
                                                                                        5k
                                                                                    </text>
                                                                                    <text x="31"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                        text-anchor="end"
                                                                                        transform="translate(0,0)" y="253"
                                                                                        opacity="1">
                                                                                        10k
                                                                                    </text>
                                                                                    <text x="31"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                        text-anchor="end"
                                                                                        transform="translate(0,0)" y="173"
                                                                                        opacity="1">
                                                                                        15k
                                                                                    </text>
                                                                                    <text x="31"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                        text-anchor="end"
                                                                                        transform="translate(0,0)" y="93"
                                                                                        opacity="1">
                                                                                        20k
                                                                                    </text>
                                                                                    <text x="31"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                        text-anchor="end"
                                                                                        transform="translate(0,0)" y="13"
                                                                                        opacity="1">
                                                                                        25k
                                                                                    </text>
                                                                                </g>
                                                                                <g class="highcharts-tooltip" zIndex="8"
                                                                                    style="cursor: default; padding: 0; white-space: nowrap;"
                                                                                    transform="translate(0,-9999)">
                                                                                    <path fill="rgba(249, 249, 249, .85)"
                                                                                        d="M 0 0 L 0 0 C 0 0 0 0 0 0 L 0 0 C 0 0 0 0 0 0 L 0 0 C 0 0 0 0 0 0 L 0 0 C 0 0 0 0 0 0">
                                                                                    </path>
                                                                                </g>
                                                                            </svg>
                                                                            <div class="highcharts-tooltip"
                                                                                style="position: absolute; left: 0px; top: -9999px;">
                                                                                <span style="
                                                                                            position: absolute;
                                                                                            font-family: 'Lucida Grande', 'Lucida Sans Unicode', Arial, Helvetica, sans-serif;
                                                                                            font-size: 14px;
                                                                                            white-space: nowrap;
                                                                                            color: rgb(0, 0, 0);
                                                                                            margin-left: 0px;
                                                                                            margin-top: 0px;
                                                                                            left: 0px;
                                                                                            top: 0px;
                                                                                        " zindex="1"></span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="box" style="border-top: 1px solid #dbdee0;">
                                                        <div class="box-header">
                                                            <h2 class="blue"><i
                                                                    class="fa-fw fa fa-bar-chart-o"></i>Purchased</h2>
                                                        </div>
                                                        <div class="box-content">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div id="purchasedchart"
                                                                        style="width: 100%; height: 450px;"
                                                                        data-highcharts-chart="1">
                                                                        <div class="highcharts-container" id="highcharts-6"
                                                                            style="
                                                                                    position: relative;
                                                                                    overflow: hidden;
                                                                                    width: 100px;
                                                                                    height: 450px;
                                                                                    text-align: left;
                                                                                    line-height: normal;
                                                                                    z-index: 0;
                                                                                    -webkit-tap-highlight-color: rgba(0, 0, 0, 0);
                                                                                    touch-action: none;
                                                                                ">
                                                                            <svg version="1.1"
                                                                                style="font-family: 'Lucida Grande', 'Lucida Sans Unicode', Arial, Helvetica, sans-serif; font-size: 12px;"
                                                                                xmlns="http://www.w3.org/2000/svg"
                                                                                width="100" height="450">
                                                                                <desc>Created with Highcharts 4.1.4</desc>
                                                                                <defs>
                                                                                    <clipPath id="highcharts-7">
                                                                                        <rect x="0" y="0" width="523"
                                                                                            height="400"></rect>
                                                                                    </clipPath>
                                                                                    <radialGradient cx="0.5" cy="0.3"
                                                                                        r="0.7" id="highcharts-10">
                                                                                        <stop offset="0"
                                                                                            stop-color="#7cb5ec"
                                                                                            stop-opacity="1"></stop>
                                                                                        <stop offset="1"
                                                                                            stop-color="rgb(48,105,160)"
                                                                                            stop-opacity="1"></stop>
                                                                                    </radialGradient>
                                                                                    <radialGradient cx="0.5" cy="0.3"
                                                                                        r="0.7" id="highcharts-11">
                                                                                        <stop offset="0"
                                                                                            stop-color="#434348"
                                                                                            stop-opacity="1"></stop>
                                                                                        <stop offset="1"
                                                                                            stop-color="rgb(0,0,0)"
                                                                                            stop-opacity="1"></stop>
                                                                                    </radialGradient>
                                                                                </defs>
                                                                                <rect x="0" y="0" width="579" height="450"
                                                                                    strokeWidth="0" fill="#FFFFFF"
                                                                                    class="highcharts-background"></rect>
                                                                                <g class="highcharts-grid" zIndex="1"></g>
                                                                                <g class="highcharts-grid" zIndex="1">
                                                                                    <path fill="none"
                                                                                        d="M 46 410.5 L 569 410.5"
                                                                                        stroke="#D8D8D8" stroke-width="1"
                                                                                        zIndex="1" opacity="1"></path>
                                                                                    <path fill="none"
                                                                                        d="M 46 366.5 L 569 366.5"
                                                                                        stroke="#D8D8D8" stroke-width="1"
                                                                                        zIndex="1" opacity="1"></path>
                                                                                    <path fill="none"
                                                                                        d="M 46 321.5 L 569 321.5"
                                                                                        stroke="#D8D8D8" stroke-width="1"
                                                                                        zIndex="1" opacity="1"></path>
                                                                                    <path fill="none"
                                                                                        d="M 46 277.5 L 569 277.5"
                                                                                        stroke="#D8D8D8" stroke-width="1"
                                                                                        zIndex="1" opacity="1"></path>
                                                                                    <path fill="none"
                                                                                        d="M 46 232.5 L 569 232.5"
                                                                                        stroke="#D8D8D8" stroke-width="1"
                                                                                        zIndex="1" opacity="1"></path>
                                                                                    <path fill="none"
                                                                                        d="M 46 188.5 L 569 188.5"
                                                                                        stroke="#D8D8D8" stroke-width="1"
                                                                                        zIndex="1" opacity="1"></path>
                                                                                    <path fill="none"
                                                                                        d="M 46 143.5 L 569 143.5"
                                                                                        stroke="#D8D8D8" stroke-width="1"
                                                                                        zIndex="1" opacity="1"></path>
                                                                                    <path fill="none"
                                                                                        d="M 46 99.5 L 569 99.5"
                                                                                        stroke="#D8D8D8" stroke-width="1"
                                                                                        zIndex="1" opacity="1"></path>
                                                                                    <path fill="none"
                                                                                        d="M 46 54.5 L 569 54.5"
                                                                                        stroke="#D8D8D8" stroke-width="1"
                                                                                        zIndex="1" opacity="1"></path>
                                                                                    <path fill="none" d="M 46 9.5 L 569 9.5"
                                                                                        stroke="#D8D8D8" stroke-width="1"
                                                                                        zIndex="1" opacity="1"></path>
                                                                                </g>
                                                                                <g class="highcharts-axis" zIndex="2">
                                                                                    <path fill="none"
                                                                                        d="M 219.5 410 L 219.5 420"
                                                                                        stroke="#C0D0E0" stroke-width="1"
                                                                                        opacity="1"></path>
                                                                                    <path fill="none"
                                                                                        d="M 394.5 410 L 394.5 420"
                                                                                        stroke="#C0D0E0" stroke-width="1"
                                                                                        opacity="1"></path>
                                                                                    <path fill="none"
                                                                                        d="M 569.5 410 L 569.5 420"
                                                                                        stroke="#C0D0E0" stroke-width="1"
                                                                                        opacity="1"></path>
                                                                                    <path fill="none"
                                                                                        d="M 45.5 410 L 45.5 420"
                                                                                        stroke="#C0D0E0" stroke-width="1"
                                                                                        opacity="1"></path>
                                                                                    <path fill="none"
                                                                                        d="M 46 410.5 L 569 410.5"
                                                                                        stroke="#C0D0E0" stroke-width="1"
                                                                                        zIndex="7" visibility="visible">
                                                                                    </path>
                                                                                </g>
                                                                                <g class="highcharts-axis" zIndex="2"></g>
                                                                                <g class="highcharts-series-group"
                                                                                    zIndex="3">
                                                                                    <g class="highcharts-series"
                                                                                        visibility="visible" zIndex="0.1"
                                                                                        transform="translate(46,10) scale(1 1)"
                                                                                        clip-path="url(http://localhost/azanholesale/admin/products/view/370#highcharts-7)">
                                                                                        <path fill="none"
                                                                                            d="M 87.16666666666667 399.79555555555555 C 87.16666666666667 399.79555555555555 191.76666666666668 399.79555555555555 261.5 399.75111111111113 C 331.23333333333335 399.70666666666665 435.83333333333337 399.5733333333333 435.83333333333337 399.5733333333333"
                                                                                            stroke="url(http://localhost/azanholesale/admin/products/view/370#highcharts-10)"
                                                                                            stroke-width="2" zIndex="1"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-linecap="round"></path>
                                                                                        <path fill="none"
                                                                                            d="M 77.16666666666667 399.79555555555555 L 87.16666666666667 399.79555555555555 C 87.16666666666667 399.79555555555555 191.76666666666668 399.79555555555555 261.5 399.75111111111113 C 331.23333333333335 399.70666666666665 435.83333333333337 399.5733333333333 435.83333333333337 399.5733333333333 L 445.83333333333337 399.5733333333333"
                                                                                            stroke-linejoin="round"
                                                                                            visibility="visible"
                                                                                            stroke="rgba(192,192,192,0.0001)"
                                                                                            stroke-width="22" zIndex="2"
                                                                                            class="highcharts-tracker"
                                                                                            style=""></path>
                                                                                    </g>
                                                                                    <g class="highcharts-markers highcharts-tracker"
                                                                                        visibility="visible" zIndex="0.1"
                                                                                        transform="translate(46,10) scale(1 1)"
                                                                                        clip-path="url(http://localhost/azanholesale/admin/products/view/370#highcharts-8)"
                                                                                        style="">
                                                                                        <path
                                                                                            fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-10)"
                                                                                            d="M 435 395.5733333333333 C 440.328 395.5733333333333 440.328 403.5733333333333 435 403.5733333333333 C 429.672 403.5733333333333 429.672 395.5733333333333 435 395.5733333333333 Z">
                                                                                        </path>
                                                                                        <path
                                                                                            fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-10)"
                                                                                            d="M 261 395.75111111111113 C 266.328 395.75111111111113 266.328 403.75111111111113 261 403.75111111111113 C 255.672 403.75111111111113 255.672 395.75111111111113 261 395.75111111111113 Z">
                                                                                        </path>
                                                                                        <path
                                                                                            fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-10)"
                                                                                            d="M 87 395.79555555555555 C 92.328 395.79555555555555 92.328 403.79555555555555 87 403.79555555555555 C 81.672 403.79555555555555 81.672 395.79555555555555 87 395.79555555555555 Z">
                                                                                        </path>
                                                                                    </g>
                                                                                    <g class="highcharts-series"
                                                                                        visibility="visible" zIndex="0.1"
                                                                                        transform="translate(46,10) scale(1 1)"
                                                                                        clip-path="url(http://localhost/azanholesale/admin/products/view/370#highcharts-7)">
                                                                                        <path fill="none"
                                                                                            d="M 87.16666666666667 218.04444444444445 C 87.16666666666667 218.04444444444445 191.76666666666668 218.04444444444445 261.5 188.44444444444446 C 331.23333333333335 158.84444444444446 435.83333333333337 37.333333333333314 435.83333333333337 37.333333333333314"
                                                                                            stroke="url(http://localhost/azanholesale/admin/products/view/370#highcharts-11)"
                                                                                            stroke-width="2" zIndex="1"
                                                                                            stroke-linejoin="round"
                                                                                            stroke-linecap="round"></path>
                                                                                        <path fill="none"
                                                                                            d="M 77.16666666666667 218.04444444444445 L 87.16666666666667 218.04444444444445 C 87.16666666666667 218.04444444444445 191.76666666666668 218.04444444444445 261.5 188.44444444444446 C 331.23333333333335 158.84444444444446 435.83333333333337 37.333333333333314 435.83333333333337 37.333333333333314 L 445.83333333333337 37.333333333333314"
                                                                                            stroke-linejoin="round"
                                                                                            visibility="visible"
                                                                                            stroke="rgba(192,192,192,0.0001)"
                                                                                            stroke-width="22" zIndex="2"
                                                                                            class="highcharts-tracker"
                                                                                            style=""></path>
                                                                                    </g>
                                                                                    <g class="highcharts-markers highcharts-tracker"
                                                                                        visibility="visible" zIndex="0.1"
                                                                                        transform="translate(46,10) scale(1 1)"
                                                                                        clip-path="url(http://localhost/azanholesale/admin/products/view/370#highcharts-8)"
                                                                                        style="">
                                                                                        <path
                                                                                            fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-11)"
                                                                                            d="M 435 33.333333333333314 L 439 37.333333333333314 435 41.333333333333314 431 37.333333333333314 Z">
                                                                                        </path>
                                                                                        <path
                                                                                            fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-11)"
                                                                                            d="M 261 184.44444444444446 L 265 188.44444444444446 261 192.44444444444446 257 188.44444444444446 Z">
                                                                                        </path>
                                                                                        <path
                                                                                            fill="url(http://localhost/azanholesale/admin/products/view/370#highcharts-11)"
                                                                                            d="M 87 214.04444444444445 L 91 218.04444444444445 87 222.04444444444445 83 218.04444444444445 Z">
                                                                                        </path>
                                                                                    </g>
                                                                                </g>
                                                                                <g class="highcharts-axis-labels highcharts-xaxis-labels"
                                                                                    zIndex="7">
                                                                                    <text x="133.16666666666669"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 164px; text-overflow: clip;"
                                                                                        text-anchor="middle"
                                                                                        transform="translate(0,0)" y="429"
                                                                                        opacity="1">
                                                                                        <tspan>July 2021</tspan>
                                                                                    </text>
                                                                                    <text x="307.5"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 164px; text-overflow: clip;"
                                                                                        text-anchor="middle"
                                                                                        transform="translate(0,0)" y="429"
                                                                                        opacity="1">
                                                                                        <tspan>June 2021</tspan>
                                                                                    </text>
                                                                                    <text x="481.8333333333333"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 164px; text-overflow: clip;"
                                                                                        text-anchor="middle"
                                                                                        transform="translate(0,0)" y="429"
                                                                                        opacity="1">
                                                                                        <tspan>May 2021</tspan>
                                                                                    </text>
                                                                                </g>
                                                                                <g class="highcharts-axis-labels highcharts-yaxis-labels"
                                                                                    zIndex="7">
                                                                                    <text x="31"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                        text-anchor="end"
                                                                                        transform="translate(0,0)" y="413"
                                                                                        opacity="1">
                                                                                        0k
                                                                                    </text>
                                                                                    <text x="31"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                        text-anchor="end"
                                                                                        transform="translate(0,0)" y="368"
                                                                                        opacity="1">
                                                                                        5k
                                                                                    </text>
                                                                                    <text x="31"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                        text-anchor="end"
                                                                                        transform="translate(0,0)" y="324"
                                                                                        opacity="1">
                                                                                        10k
                                                                                    </text>
                                                                                    <text x="31"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                        text-anchor="end"
                                                                                        transform="translate(0,0)" y="279"
                                                                                        opacity="1">
                                                                                        15k
                                                                                    </text>
                                                                                    <text x="31"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                        text-anchor="end"
                                                                                        transform="translate(0,0)" y="235"
                                                                                        opacity="1">
                                                                                        20k
                                                                                    </text>
                                                                                    <text x="31"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                        text-anchor="end"
                                                                                        transform="translate(0,0)" y="190"
                                                                                        opacity="1">
                                                                                        25k
                                                                                    </text>
                                                                                    <text x="31"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                        text-anchor="end"
                                                                                        transform="translate(0,0)" y="146"
                                                                                        opacity="1">
                                                                                        30k
                                                                                    </text>
                                                                                    <text x="31"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                        text-anchor="end"
                                                                                        transform="translate(0,0)" y="101"
                                                                                        opacity="1">
                                                                                        35k
                                                                                    </text>
                                                                                    <text x="31"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                        text-anchor="end"
                                                                                        transform="translate(0,0)" y="57"
                                                                                        opacity="1">
                                                                                        40k
                                                                                    </text>
                                                                                    <text x="31"
                                                                                        style="color: #606060; cursor: default; font-size: 11px; fill: #606060; width: 181px; text-overflow: clip;"
                                                                                        text-anchor="end"
                                                                                        transform="translate(0,0)" y="13"
                                                                                        opacity="1">
                                                                                        45k
                                                                                    </text>
                                                                                </g>
                                                                                <g class="highcharts-tooltip" zIndex="8"
                                                                                    style="cursor: default; padding: 0; white-space: nowrap;"
                                                                                    transform="translate(0,-9999)">
                                                                                    <path fill="rgba(249, 249, 249, .85)"
                                                                                        d="M 0 0 L 0 0 C 0 0 0 0 0 0 L 0 0 C 0 0 0 0 0 0 L 0 0 C 0 0 0 0 0 0 L 0 0 C 0 0 0 0 0 0">
                                                                                    </path>
                                                                                </g>
                                                                            </svg>
                                                                            <div class="highcharts-tooltip"
                                                                                style="position: absolute; left: 0px; top: -9999px;">
                                                                                <span style="
                                                                                            position: absolute;
                                                                                            font-family: 'Lucida Grande', 'Lucida Sans Unicode', Arial, Helvetica, sans-serif;
                                                                                            font-size: 14px;
                                                                                            white-space: nowrap;
                                                                                            color: rgb(0, 0, 0);
                                                                                            margin-left: 0px;
                                                                                            margin-top: 0px;
                                                                                            left: 0px;
                                                                                            top: 0px;
                                                                                        " zindex="1"></span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="sales" class="tab-pane active">
                            <div class="box">
                                <div class="box-header">
                                    <h2 class="blue"><i class="fa-fw fa fa-heart nb"></i>The Body Shop Tea Tree
                                        Skin Clearing Clay Mask 100ml Sales</h2>

                                    <div class="box-icon">
                                        <ul class="btn-tasks">
                                            <li class="dropdown">
                                                <a href="#" id="xls" class="tip" title=""
                                                    data-original-title="Download as XLS">
                                                    <i class="icon fa fa-file-excel-o"></i>
                                                </a>
                                            </li>
                                            <li class="dropdown">
                                                <a href="#" id="image" class="tip image" title=""
                                                    data-original-title="Save Image">
                                                    <i class="icon fa fa-file-picture-o"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <p class="introtext">Please use the table below to navigate or filter the
                                                results. You can download the table as excel and pdf.</p>

                                            <div class="table-responsive">
                                                <div id="SlRData_wrapper" class="dataTables_wrapper form-inline"
                                                    role="grid">
                                                    <table id=""
                                                        class="table table-bordered table-hover table-striped table-condensed dataTable"
                                                        aria-describedby="SlRData_info">
                                                        <thead>
                                                            <tr role="row">
                                                                <th class="sorting_desc" role="columnheader" tabindex="0"
                                                                aria-controls="SlRData" rowspan="1" colspan="1"
                                                                aria-label="Date: activate to sort column ascending"
                                                                style="width: 13px;">SL</th>
                                                                <th class="sorting_desc" role="columnheader" tabindex="0"
                                                                    aria-controls="SlRData" rowspan="1" colspan="1"
                                                                    aria-label="Date: activate to sort column ascending"
                                                                    style="width: 13px;">
                                                                    Date
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="SlRData" rowspan="1" colspan="1"
                                                                    aria-label="Reference No: activate to sort column ascending"
                                                                    style="width: 13px;">
                                                                    Reference No
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="SlRData" rowspan="1" colspan="1"
                                                                    aria-label="Biller: activate to sort column ascending"
                                                                    style="width: 13px;">
                                                                    Biller
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="SlRData" rowspan="1" colspan="1"
                                                                    aria-label="Customer: activate to sort column ascending"
                                                                    style="width: 13px;">
                                                                    Customer
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="SlRData" rowspan="1" colspan="1"
                                                                    aria-label="Product (Qty): activate to sort column ascending"
                                                                    style="width: 13px;">
                                                                    Product (Qty)
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="SlRData" rowspan="1" colspan="1"
                                                                    aria-label="Grand Total: activate to sort column ascending"
                                                                    style="width: 9px;">
                                                                    Grand Total
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="SlRData" rowspan="1" colspan="1"
                                                                    aria-label="Paid: activate to sort column ascending"
                                                                    style="width: 9px;">
                                                                    Paid
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="SlRData" rowspan="1" colspan="1"
                                                                    aria-label="Balance: activate to sort column ascending"
                                                                    style="width: 9px;">
                                                                    Balance
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="SlRData" rowspan="1" colspan="1"
                                                                    aria-label="Payment Status: activate to sort column ascending"
                                                                    style="width: 9px;">
                                                                    Payment Status
                                                                </th>
                                                            </tr>
                                                        </thead>

                                                        {{-- <tfoot class="dtFilter">
                                                            <tr class="active">
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--SlRData-0"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--SlRData-0"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Date (yyyy-mm-dd)]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-SlRData', '0');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--SlRData-0-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-SlRData', '0', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--SlRData-1"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--SlRData-1"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Reference No]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-SlRData', '1');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--SlRData-1-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-SlRData', '1', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--SlRData-2"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--SlRData-2"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Biller]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-SlRData', '2');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--SlRData-2-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-SlRData', '2', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--SlRData-3"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--SlRData-3"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Customer]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-SlRData', '3');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--SlRData-3-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-SlRData', '3', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">Product (Qty)</th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div class="text-right">4,986,069.00</div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div class="text-right">1,129,417.00</div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div class="text-right">3,856,652.00</div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--SlRData-8"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--SlRData-8"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Payment Status]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-SlRData', '8');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--SlRData-8-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-SlRData', '8', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                            </tr>
                                                        </tfoot> --}}
                                                        <tbody role="alert" aria-live="polite" aria-relevant="all">
                                                            @forelse ( $data['sales'] as $item)
                                                           
                                                            <tr class="" id="">
                                                                <td>{{ $loop->iteration }}</td>
                                                                <td class="sorting_1">{{ $item->order->order_date }}</td>
                                                                <td class="">{{ $item->order->reference_no }}</td>
                                                                <td class="">{{ $item->order->warehouse->name }}</td>
                                                                <td class="">{{ $item->order->name }}</td>
                                                                <td class="">{{ $item->product_name }} ( {{(float)$item->quantity, 5, '.', ''   }})<br /></td>
                                                                <td class="">
                                                                    <div class="text-right">{{ $item->order->grand_total}}</div>
                                                                </td>
                                                                <td class="">
                                                                    <div class="text-right">{{ $item->order->paid}}</div>
                                                                </td>
                                                                <td class="">
                                                                    <div class="text-right">????</div>
                                                                </td>
                                                                <td class="">
                                                                    <div class="text-center"><span
                                                                            class="row_status label label-danger">{{ $item->order->payment_status}}</span>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                                 
                                                            @empty
                                                                <tr>
                                                                    <td>No Date found</td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="quotes" class="tab-pane">
                            <div class="box">
                                <div class="box-header">
                                    <h2 class="blue"><i class="fa-fw fa fa-heart-o nb"></i>The Body Shop Tea
                                        Tree Skin Clearing Clay Mask 100ml Quotations</h2>

                                    <div class="box-icon">
                                        <ul class="btn-tasks">
                                            <li class="dropdown">
                                                <a href="#" id="pdf1" class="tip" title=""
                                                    data-original-title="Download as PDF">
                                                    <i class="icon fa fa-file-pdf-o"></i>
                                                </a>
                                            </li>
                                            <li class="dropdown">
                                                <a href="#" id="xls1" class="tip" title=""
                                                    data-original-title="Download as XLS">
                                                    <i class="icon fa fa-file-excel-o"></i>
                                                </a>
                                            </li>
                                            <li class="dropdown">
                                                <a href="#" id="image1" class="tip image" title=""
                                                    data-original-title="Save Image">
                                                    <i class="icon fa fa-file-picture-o"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <p class="introtext">Please use the table below to navigate or filter the
                                                results. You can download the table as excel and pdf.</p>

                                            <div class="table-responsive">
                                                <div id="" class="dataTables_wrapper form-inline"
                                                    role="grid">
                                                    <table id=""
                                                        class="table table-bordered table-hover table-striped table-condensed dataTable"
                                                        aria-describedby="QuRData_info">
                                                        <thead>
                                                            <tr role="row">
                                                                <th class="sorting_desc" role="columnheader" tabindex="0"
                                                                    aria-controls="QuRData" rowspan="1" colspan="1"
                                                                    aria-label="Date: activate to sort column ascending"
                                                                    style="width: 0px;">
                                                                    Date
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="QuRData" rowspan="1" colspan="1"
                                                                    aria-label="Reference No: activate to sort column ascending"
                                                                    style="width: 0px;">
                                                                    Reference No
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="QuRData" rowspan="1" colspan="1"
                                                                    aria-label="Biller: activate to sort column ascending"
                                                                    style="width: 0px;">
                                                                    Biller
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="QuRData" rowspan="1" colspan="1"
                                                                    aria-label="Customer: activate to sort column ascending"
                                                                    style="width: 0px;">
                                                                    Customer
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="QuRData" rowspan="1" colspan="1"
                                                                    aria-label="Product (Qty): activate to sort column ascending"
                                                                    style="width: 0px;">
                                                                    Product (Qty)
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="QuRData" rowspan="1" colspan="1"
                                                                    aria-label="Grand Total: activate to sort column ascending"
                                                                    style="width: 0px;">
                                                                    Grand Total
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="QuRData" rowspan="1" colspan="1"
                                                                    aria-label="Status: activate to sort column ascending"
                                                                    style="width: 0px;">
                                                                    Status
                                                                </th>
                                                            </tr>
                                                        </thead>

                                                        <tfoot class="dtFilter">
                                                            <tr class="active">
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--QuRData-0"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--QuRData-0"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Date (yyyy-mm-dd)]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-QuRData', '0');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--QuRData-0-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-QuRData', '0', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--QuRData-1"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--QuRData-1"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Reference No]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-QuRData', '1');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--QuRData-1-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-QuRData', '1', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--QuRData-2"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--QuRData-2"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Biller]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-QuRData', '2');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--QuRData-2-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-QuRData', '2', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--QuRData-3"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--QuRData-3"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Customer]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-QuRData', '3');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--QuRData-3-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-QuRData', '3', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">Product (Qty)</th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--QuRData-5"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--QuRData-5"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Grand Total]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-QuRData', '5');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--QuRData-5-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-QuRData', '5', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--QuRData-6"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--QuRData-6"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Status]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-QuRData', '6');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--QuRData-6-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-QuRData', '6', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                            </tr>
                                                        </tfoot>
                                                        <tbody role="alert" aria-live="polite" aria-relevant="all">
                                                            <tr class="odd">
                                                                <td valign="top" colspan="7" class="dataTables_empty">No
                                                                    data available in table</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="purchases" class="tab-pane">
                            <div class="box">
                                <div class="box-header">
                                    <h2 class="blue"><i class="fa-fw fa fa-star nb"></i>The Body Shop Tea Tree
                                        Skin Clearing Clay Mask 100ml Purchases</h2>

                                    <div class="box-icon">
                                        <ul class="btn-tasks">
                                            <li class="dropdown">
                                                <a href="#" id="pdf2" class="tip" title=""
                                                    data-original-title="Download as PDF">
                                                    <i class="icon fa fa-file-pdf-o"></i>
                                                </a>
                                            </li>
                                            <li class="dropdown">
                                                <a href="#" id="xls2" class="tip" title=""
                                                    data-original-title="Download as XLS">
                                                    <i class="icon fa fa-file-excel-o"></i>
                                                </a>
                                            </li>
                                            <li class="dropdown">
                                                <a href="#" id="image2" class="tip image" title=""
                                                    data-original-title="Save Image">
                                                    <i class="icon fa fa-file-picture-o"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <p class="introtext">Please use the table below to navigate or filter the
                                                results. You can download the table as excel and pdf.</p>

                                            <div class="table-responsive">
                                                <div id="PoRData_wrapper" class="dataTables_wrapper form-inline"
                                                    role="grid">
                                                    <table id=""
                                                        class="table table-bordered table-hover table-striped table-condensed dataTable"
                                                        aria-describedby="PoRData_info">
                                                        <thead>
                                                            <tr role="row">
                                                                <th class="sorting_desc" role="columnheader" tabindex="0"
                                                                    aria-controls="PoRData" rowspan="1" colspan="1"
                                                                    aria-label="Date: activate to sort column ascending"
                                                                    style="width: 13px;">
                                                                    Date
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="PoRData" rowspan="1" colspan="1"
                                                                    aria-label="Reference No: activate to sort column ascending"
                                                                    style="width: 13px;">
                                                                    Reference No
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="PoRData" rowspan="1" colspan="1"
                                                                    aria-label="Warehouse: activate to sort column ascending"
                                                                    style="width: 13px;">
                                                                    Warehouse
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="PoRData" rowspan="1" colspan="1"
                                                                    aria-label="Supplier: activate to sort column ascending"
                                                                    style="width: 13px;">
                                                                    Supplier
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="PoRData" rowspan="1" colspan="1"
                                                                    aria-label="Product (Qty): activate to sort column ascending"
                                                                    style="width: 13px;">
                                                                    Product (Qty)
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="PoRData" rowspan="1" colspan="1"
                                                                    aria-label="Grand Total: activate to sort column ascending"
                                                                    style="width: 9px;">
                                                                    Grand Total
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="PoRData" rowspan="1" colspan="1"
                                                                    aria-label="Paid: activate to sort column ascending"
                                                                    style="width: 9px;">
                                                                    Paid
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="PoRData" rowspan="1" colspan="1"
                                                                    aria-label="Balance: activate to sort column ascending"
                                                                    style="width: 9px;">
                                                                    Balance
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="PoRData" rowspan="1" colspan="1"
                                                                    aria-label="Status: activate to sort column ascending"
                                                                    style="width: 9px;">
                                                                    Status
                                                                </th>
                                                            </tr>
                                                        </thead>

                                                        {{-- <tfoot class="dtFilter">
                                                            <tr class="active">
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--PoRData-0"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--PoRData-0"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Date (yyyy-mm-dd)]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-PoRData', '0');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--PoRData-0-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-PoRData', '0', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--PoRData-1"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--PoRData-1"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Reference No]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-PoRData', '1');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--PoRData-1-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-PoRData', '1', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--PoRData-2"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--PoRData-2"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Warehouse]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-PoRData', '2');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--PoRData-2-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-PoRData', '2', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--PoRData-3"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--PoRData-3"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Supplier]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-PoRData', '3');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--PoRData-3-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-PoRData', '3', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">Product (Qty)</th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div class="text-right">11,586,095.00</div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div class="text-right">4,566,865.00</div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div class="text-right">7,019,230.00</div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--PoRData-8"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--PoRData-8"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Status]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-PoRData', '8');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--PoRData-8-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-PoRData', '8', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                            </tr>
                                                        </tfoot> --}}
                                                        <tbody role="alert" aria-live="polite" aria-relevant="all">
                                                            @forelse ($data['purchase'] as $item)
                                                            <tr class="purchase_link2" id="2442">
                                                                <td class="sorting_1">17/07/2021 23:00:00</td>
                                                                <td class="">PO2339</td>
                                                                <td class="">Eurasia Supplies</td>
                                                                <td class="">Bellal (London)</td>
                                                                <td class="">The Body Shop Tea Tree Skin
                                                                    Clearing Clay Mask 100ml (3)<br /></td>
                                                                <td class="">
                                                                    <div class="text-right">827,900.00</div>
                                                                </td>
                                                                <td class="">
                                                                    <div class="text-right">0.00</div>
                                                                </td>
                                                                <td class="">
                                                                    <div class="text-right">827,900.00</div>
                                                                </td>
                                                                <td class="">
                                                                    <div class="text-center"><span
                                                                            class="row_status label label-success">Received</span>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            @empty
                                                                <tr>
                                                                    <td>No Date Found</td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="return" class="tab-pane">
                            <div class="box">
                                <div class="box-header">
                                    <h2 class="blue"><i class="fa-fw fa fa-star nb"></i>The Body Shop Tea Tree
                                        Skin Clearing Clay Mask 100ml Purchases</h2>

                                    <div class="box-icon">
                                        <ul class="btn-tasks">
                                            <li class="dropdown">
                                                <a href="#" id="pdf2" class="tip" title=""
                                                    data-original-title="Download as PDF">
                                                    <i class="icon fa fa-file-pdf-o"></i>
                                                </a>
                                            </li>
                                            <li class="dropdown">
                                                <a href="#" id="xls2" class="tip" title=""
                                                    data-original-title="Download as XLS">
                                                    <i class="icon fa fa-file-excel-o"></i>
                                                </a>
                                            </li>
                                            <li class="dropdown">
                                                <a href="#" id="image2" class="tip image" title=""
                                                    data-original-title="Save Image">
                                                    <i class="icon fa fa-file-picture-o"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <p class="introtext">Please use the table below to navigate or filter the
                                                results. You can download the table as excel and pdf.</p>

                                            <div class="table-responsive">
                                                <div id="PoRData_wrapper" class="dataTables_wrapper form-inline"
                                                    role="grid">
                                                    <table id=""
                                                        class="table table-bordered table-hover table-striped table-condensed dataTable"
                                                        aria-describedby="PoRData_info">
                                                        <thead>
                                                            <tr role="row">
                                                                <th class="sorting_desc" role="columnheader" tabindex="0"
                                                                    aria-controls="PoRData" rowspan="1" colspan="1"
                                                                    aria-label="Date: activate to sort column ascending"
                                                                    style="width: 13px;">
                                                                    Date
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="PoRData" rowspan="1" colspan="1"
                                                                    aria-label="Reference No: activate to sort column ascending"
                                                                    style="width: 13px;">
                                                                    Reference No
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="PoRData" rowspan="1" colspan="1"
                                                                    aria-label="Warehouse: activate to sort column ascending"
                                                                    style="width: 13px;">
                                                                    Warehouse
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="PoRData" rowspan="1" colspan="1"
                                                                    aria-label="Supplier: activate to sort column ascending"
                                                                    style="width: 13px;">
                                                                    Supplier
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="PoRData" rowspan="1" colspan="1"
                                                                    aria-label="Product (Qty): activate to sort column ascending"
                                                                    style="width: 13px;">
                                                                    Product (Qty)
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="PoRData" rowspan="1" colspan="1"
                                                                    aria-label="Grand Total: activate to sort column ascending"
                                                                    style="width: 9px;">
                                                                    Grand Total
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="PoRData" rowspan="1" colspan="1"
                                                                    aria-label="Paid: activate to sort column ascending"
                                                                    style="width: 9px;">
                                                                    Paid
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="PoRData" rowspan="1" colspan="1"
                                                                    aria-label="Balance: activate to sort column ascending"
                                                                    style="width: 9px;">
                                                                    Balance
                                                                </th>
                                                                <th class="sorting" role="columnheader" tabindex="0"
                                                                    aria-controls="PoRData" rowspan="1" colspan="1"
                                                                    aria-label="Status: activate to sort column ascending"
                                                                    style="width: 9px;">
                                                                    Status
                                                                </th>
                                                            </tr>
                                                        </thead>

                                                        {{-- <tfoot class="dtFilter">
                                                            <tr class="active">
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--PoRData-0"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--PoRData-0"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Date (yyyy-mm-dd)]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-PoRData', '0');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--PoRData-0-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-PoRData', '0', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--PoRData-1"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--PoRData-1"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Reference No]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-PoRData', '1');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--PoRData-1-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-PoRData', '1', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--PoRData-2"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--PoRData-2"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Warehouse]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-PoRData', '2');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--PoRData-2-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-PoRData', '2', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--PoRData-3"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--PoRData-3"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Supplier]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-PoRData', '3');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--PoRData-3-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-PoRData', '3', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">Product (Qty)</th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div class="text-right">11,586,095.00</div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div class="text-right">4,566,865.00</div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div class="text-right">7,019,230.00</div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--PoRData-8"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--PoRData-8"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Status]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-PoRData', '8');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--PoRData-8-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-PoRData', '8', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                            </tr>
                                                        </tfoot> --}}
                                                        <tbody role="alert" aria-live="polite" aria-relevant="all">
                                                            @forelse ( $data['return'] as $item)
                                                            <tr class="purchase_link2" id="2442">
                                                                <td class="sorting_1">feferrer17/07/2021 23:00:00</td>
                                                                <td class="">ererePO2339</td>
                                                                <td class="">ererEurasia Supplies</td>
                                                                <td class="">ererBellal (London)</td>
                                                                <td class="">eerrThe Body Shop Tea Tree Skin
                                                                    Clearing Clay Mask 100ml (3)<br /></td>
                                                                <td class="">
                                                                    <div class="text-right">sfsfs827,900.00</div>
                                                                </td>
                                                                <td class="">
                                                                    <div class="text-right">sfsfsd0.00</div>
                                                                </td>
                                                                <td class="">
                                                                    <div class="text-right">rwerwerwer827,900.00</div>
                                                                </td>
                                                                <td class="">
                                                                    <div class="text-center"><span
                                                                            class="row_status label label-success">Received</span>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            @empty
                                                                <tr>
                                                                    <td>No Date Found</td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="transfers" class="tab-pane">
                            <div class="box">
                                <div class="box-header">
                                    <h2 class="blue"><i class="fa-fw fa fa-star-o nb"></i>The Body Shop Tea Tree
                                        Skin Clearing Clay Mask 100ml Transfers</h2>

                                    <div class="box-icon">
                                        <ul class="btn-tasks">
                                            <li class="dropdown">
                                                <a href="#" id="pdf3" class="tip" title=""
                                                    data-original-title="Download as PDF"><i
                                                        class="icon fa fa-file-pdf-o"></i></a>
                                            </li>
                                            <li class="dropdown">
                                                <a href="#" id="xls3" class="tip" title=""
                                                    data-original-title="Download as XLS"><i
                                                        class="icon fa fa-file-excel-o"></i></a>
                                            </li>
                                            <li class="dropdown">
                                                <a href="#" id="image3" class="tip image" title=""
                                                    data-original-title="Save Image"><i
                                                        class="icon fa fa-file-picture-o"></i></a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <p class="introtext">Please use the table below to navigate or filter the
                                                results. You can download the table as excel and pdf.</p>

                                            <div class="table-responsive">
                                                    <table id=""
                                                        class="table table-bordered table-hover table-striped table-condensed dataTable"
                                                        aria-describedby="TrRData_info">
                                                        <thead>
                                                            <tr role="row">
                                                                <th class="sorting_desc" role="columnheader"
                                                                    tabindex="0" aria-controls="TrRData" rowspan="1"
                                                                    colspan="1"
                                                                    aria-label="Date: activate to sort column ascending"
                                                                    style="width: 0px;">
                                                                    Date
                                                                </th>
                                                                <th class="sorting" role="columnheader"
                                                                    tabindex="0" aria-controls="TrRData" rowspan="1"
                                                                    colspan="1"
                                                                    aria-label="Reference No: activate to sort column ascending"
                                                                    style="width: 0px;">
                                                                    Reference No
                                                                </th>
                                                                <th class="sorting" role="columnheader"
                                                                    tabindex="0" aria-controls="TrRData" rowspan="1"
                                                                    colspan="1"
                                                                    aria-label="Product (Qty): activate to sort column ascending"
                                                                    style="width: 0px;">
                                                                    Product (Qty)
                                                                </th>
                                                                <th class="sorting" role="columnheader"
                                                                    tabindex="0" aria-controls="TrRData" rowspan="1"
                                                                    colspan="1"
                                                                    aria-label="Warehouse (From): activate to sort column ascending"
                                                                    style="width: 0px;">
                                                                    Warehouse (From)
                                                                </th>
                                                                <th class="sorting" role="columnheader"
                                                                    tabindex="0" aria-controls="TrRData" rowspan="1"
                                                                    colspan="1"
                                                                    aria-label="Warehouse (To): activate to sort column ascending"
                                                                    style="width: 0px;">
                                                                    Warehouse (To)
                                                                </th>
                                                                <th class="sorting" role="columnheader"
                                                                    tabindex="0" aria-controls="TrRData" rowspan="1"
                                                                    colspan="1"
                                                                    aria-label="Grand Total: activate to sort column ascending"
                                                                    style="width: 0px;">
                                                                    Grand Total
                                                                </th>
                                                                <th class="sorting" role="columnheader"
                                                                    tabindex="0" aria-controls="TrRData" rowspan="1"
                                                                    colspan="1"
                                                                    aria-label="Status: activate to sort column ascending"
                                                                    style="width: 0px;">
                                                                    Status
                                                                </th>
                                                            </tr>
                                                        </thead>

                                                        {{-- <tfoot class="dtFilter">
                                                            <tr class="active">
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--TrRData-0"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--TrRData-0"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Date (yyyy-mm-dd)]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-TrRData', '0');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--TrRData-0-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-TrRData', '0', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--TrRData-1"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--TrRData-1"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Reference No]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-TrRData', '1');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--TrRData-1-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-TrRData', '1', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">Product (Qty)</th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--TrRData-3"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--TrRData-3"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Warehouse (From)]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-TrRData', '3');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--TrRData-3-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-TrRData', '3', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--TrRData-4"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--TrRData-4"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Warehouse (To)]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-TrRData', '4');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--TrRData-4-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-TrRData', '4', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div class="text-right">5,631,491.00</div>
                                                                    <div id="dtFilter-filter-wrapper--TrRData-5"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--TrRData-5"
                                                                            class="dtFilter-filter"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Grand Total]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-TrRData', '5');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--TrRData-5-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-TrRData', '5', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--TrRData-6"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--TrRData-6"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Status]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-TrRData', '6');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--TrRData-6-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-TrRData', '6', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                            </tr>
                                                        </tfoot> --}}
                                                        <tbody role="alert" aria-live="polite" aria-relevant="all">
                                                            @forelse ($data['transfer'] as $item)
                                                            <tr class="transfer_link2" id="1738">
                                                                <td class="sorting_1">25/09/2021 15:12:00</td>
                                                                <td class="">TR1735</td>
                                                                <td class="">The Body Shop Tea Tree Skin
                                                                    Clearing Clay Mask 100ml (18)<br /></td>
                                                                <td class="">Eurasia Supplies (2)</td>
                                                                <td class="">Eurasia SKS Shop (4)</td>
                                                                <td class="">
                                                                    <div class="text-right">1,202,285.00</div>
                                                                </td>
                                                                <td class="">
                                                                    <div class="text-center"><span
                                                                            class="row_status label label-success">Completed</span>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            @empty
                                                                <tr>
                                                                    <td>No Data Found</td>
                                                                </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div id="damages" class="tab-pane">
                            {{-- <div class="box">
                                <div class="box-header">
                                    <h2 class="blue"><i class="fa-fw fa fa-filter"></i>Adjustments Report</h2>
                                    <div class="box-icon">
                                        <ul class="btn-tasks">
                                            <li class="dropdown">
                                                <a href="#" class="toggle_up tip" title=""
                                                    data-original-title="hide form">
                                                    <i class="icon fa fa-toggle-up"></i>
                                                </a>
                                            </li>
                                            <li class="dropdown">
                                                <a href="#" class="toggle_down tip" title=""
                                                    data-original-title="show form">
                                                    <i class="icon fa fa-toggle-down"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="box-content">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <p class="introtext">Please use the table below to navigate or filter the
                                                results. You can download the table as excel and pdf.</p>

                                            <div class="table-responsive">
                                                <div id="" class="dataTables_wrapper form-inline"
                                                    role="grid">
                                                    <div class="row">
                                                    <table id=""
                                                        class="table table-bordered table-condensed table-hover table-striped dataTable"
                                                        aria-describedby="dmpData_info">
                                                        <thead>
                                                            <tr role="row">
                                                                <th class="col-xs-2 sorting_desc" role="columnheader"
                                                                    tabindex="0" aria-controls="dmpData" rowspan="1"
                                                                    colspan="1"
                                                                    aria-label="Date: activate to sort column ascending"
                                                                    style="width: 16.6667px;">
                                                                    Date
                                                                </th>
                                                                <th class="col-xs-2 sorting" role="columnheader"
                                                                    tabindex="0" aria-controls="dmpData" rowspan="1"
                                                                    colspan="1"
                                                                    aria-label="Reference No: activate to sort column ascending"
                                                                    style="width: 16.6667px;">
                                                                    Reference No
                                                                </th>
                                                                <th class="col-xs-2 sorting" role="columnheader"
                                                                    tabindex="0" aria-controls="dmpData" rowspan="1"
                                                                    colspan="1"
                                                                    aria-label="Warehouse: activate to sort column ascending"
                                                                    style="width: 16.6667px;">
                                                                    Warehouse
                                                                </th>
                                                                <th class="col-xs-1 sorting" role="columnheader"
                                                                    tabindex="0" aria-controls="dmpData" rowspan="1"
                                                                    colspan="1"
                                                                    aria-label="Created by: activate to sort column ascending"
                                                                    style="width: 8.33333px;">
                                                                    Created by
                                                                </th>
                                                                <th class="sorting" role="columnheader"
                                                                    tabindex="0" aria-controls="dmpData" rowspan="1"
                                                                    colspan="1"
                                                                    aria-label="Note: activate to sort column ascending"
                                                                    style="width: 0px;">
                                                                    Note
                                                                </th>
                                                                <th class="col-xs-2 sorting_disabled" role="columnheader"
                                                                    rowspan="1" colspan="1" aria-label="Products"
                                                                    style="width: 16.6667px;">Products</th>
                                                            </tr>
                                                        </thead>

                                                        <tfoot class="dtFilter">
                                                            <tr class="active">
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--dmpData-0"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--dmpData-0"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Date (yyyy-mm-dd)]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-dmpData', '0');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--dmpData-0-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-dmpData', '0', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--dmpData-1"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--dmpData-1"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Reference No]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-dmpData', '1');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--dmpData-1-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-dmpData', '1', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--dmpData-2"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--dmpData-2"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Warehouse]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-dmpData', '2');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--dmpData-2-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-dmpData', '2', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--dmpData-3"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--dmpData-3"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[Created by]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-dmpData', '3');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--dmpData-3-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-dmpData', '3', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">
                                                                    <div id="dtFilter-filter-wrapper--dmpData-4"
                                                                        class="dtFilter-filter-wrapper">
                                                                        <input type="text" id="dtFilter-filter--dmpData-4"
                                                                            class="dtFilter-filter input-xs"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);"
                                                                            placeholder="[ note]"
                                                                            filter_match_mode="contains"
                                                                            onkeyup="dtFilter.textKeyUP('-dmpData', '4');" />
                                                                        <button type="button"
                                                                            id="dtFilter-filter--dmpData-4-reset"
                                                                            onmousedown="dtFilter.stopPropagation(event);"
                                                                            onclick="dtFilter.stopPropagation(event);dtFilter.textKeyUP('-dmpData', '4', 'clear'); return false;"
                                                                            class="dtFilter-filter-reset-button">
                                                                            x
                                                                        </button>
                                                                    </div>
                                                                </th>
                                                                <th rowspan="1" colspan="1">Products</th>
                                                            </tr>
                                                        </tfoot>
                                                        <tbody role="alert" aria-live="polite" aria-relevant="all">
                                                            <tr class="adjustment_link2" id="3395">
                                                                <td class="sorting_1">26/09/2021 21:53:00</td>
                                                                <td class="">3390</td>
                                                                <td class="">Eurasia Supplies</td>
                                                                <td class="">Jasim Uddin</td>
                                                                <td class=""></td>
                                                                <td class="">The Body Shop Tea Tree Skin
                                                                    Clearing Clay Mask 100ml (5)<br /></td>
                                                            </tr>
                                                            <tr class="adjustment_link2" id="3376">
                                                                <td class="sorting_1">25/09/2021 21:51:00</td>
                                                                <td class="">3371</td>
                                                                <td class="">Eurasia Supplies</td>
                                                                <td class="">Jasim Uddin</td>
                                                                <td class=""></td>
                                                                <td class="">The Body Shop Tea Tree Skin
                                                                    Clearing Clay Mask 100ml (18)<br /></td>
                                                            </tr>
                                                            <tr class="adjustment_link2" id="3356">
                                                                <td class="sorting_1">25/09/2021 20:20:00</td>
                                                                <td class="">3351</td>
                                                                <td class="">Eurasia Supplies</td>
                                                                <td class="">Jasim Uddin</td>
                                                                <td class=""></td>
                                                                <td class="">The Body Shop Tea Tree Skin
                                                                    Clearing Clay Mask 100ml (6)<br /></td>
                                                            </tr>
                                                            <tr class="adjustment_link2" id="3354">
                                                                <td class="sorting_1">25/09/2021 20:20:00</td>
                                                                <td class="">3349</td>
                                                                <td class="">Shop Eurasia Supplies</td>
                                                                <td class="">Jasim Uddin</td>
                                                                <td class=""></td>
                                                                <td class="">The Body Shop Tea Tree Skin
                                                                    Clearing Clay Mask 100ml (-6)<br /></td>
                                                            </tr>
                                                            <tr class="adjustment_link2" id="3353">
                                                                <td class="sorting_1">25/09/2021 19:52:00</td>
                                                                <td class="">3348</td>
                                                                <td class="">Shop Eurasia Supplies</td>
                                                                <td class="">Jasim Uddin</td>
                                                                <td class=""></td>
                                                                <td class="">The Body Shop Tea Tree Skin
                                                                    Clearing Clay Mask 100ml (6)<br /></td>
                                                            </tr>
                                                            <tr class="adjustment_link2" id="2533">
                                                                <td class="sorting_1">29/08/2021 20:52:00</td>
                                                                <td class="">2528</td>
                                                                <td class="">Eurasia Supplies</td>
                                                                <td class="">Jasim Uddin</td>
                                                                <td class=""></td>
                                                                <td class="">The Body Shop Tea Tree Skin
                                                                    Clearing Clay Mask 100ml (1)<br /></td>
                                                            </tr>
                                                            <tr class="adjustment_link2" id="1777">
                                                                <td class="sorting_1">29/06/2021 23:37:00</td>
                                                                <td class="">2021/06/1775</td>
                                                                <td class="">Azan Wholesale</td>
                                                                <td class="">Jasim Uddin</td>
                                                                <td class=""></td>
                                                                <td class="">The Body Shop Tea Tree Skin
                                                                    Clearing Clay Mask 100ml (-43)<br /></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                        </div>
                    </div>

                    <script type="text/javascript" src="">
                    </script>
                    <script type="text/javascript">
                        $(document).ready(function() {
                            $("#pdf").click(function(event) {
                                event.preventDefault();
                                window.location.href =
                                    "http://localhost/azanholesale/admin/reports/getSalesReport/pdf/?v=1&product=370";
                                return false;
                            });
                            $("#xls").click(function(event) {
                                event.preventDefault();
                                window.location.href =
                                    "http://localhost/azanholesale/admin/reports/getSalesReport/0/xls/?v=1&product=370";
                                return false;
                            });
                            $("#pdf1").click(function(event) {
                                event.preventDefault();
                                window.location.href =
                                    "http://localhost/azanholesale/admin/reports/getQuotesReport/pdf/?v=1&product=370";
                                return false;
                            });
                            $("#xls1").click(function(event) {
                                event.preventDefault();
                                window.location.href =
                                    "http://localhost/azanholesale/admin/reports/getQuotesReport/0/xls/?v=1&product=370";
                                return false;
                            });
                            $("#pdf2").click(function(event) {
                                event.preventDefault();
                                window.location.href =
                                    "http://localhost/azanholesale/admin/reports/getPurchasesReport/pdf/?v=1&product=370";
                                return false;
                            });
                            $("#xls2").click(function(event) {
                                event.preventDefault();
                                window.location.href =
                                    "http://localhost/azanholesale/admin/reports/getPurchasesReport/0/xls/?v=1&product=370";
                                return false;
                            });
                            $("#pdf3").click(function(event) {
                                event.preventDefault();
                                window.location.href =
                                    "http://localhost/azanholesale/admin/reports/getTransfersReport/pdf/?v=1&product=370";
                                return false;
                            });
                            $("#xls3").click(function(event) {
                                event.preventDefault();
                                window.location.href =
                                    "http://localhost/azanholesale/admin/reports/getTransfersReport/0/xls/?v=1&product=370";
                                return false;
                            });
                            $("#pdf4").click(function(event) {
                                event.preventDefault();
                                window.location.href =
                                    "http://localhost/azanholesale/admin/products/getadjustments/pdf/?v=1&product=370";
                                return false;
                            });
                            $("#xls4").click(function(event) {
                                event.preventDefault();
                                window.location.href =
                                    "http://localhost/azanholesale/admin/products/getadjustments/0/xls/?v=1&product=370";
                                return false;
                            });
                            $("#pdf5").click(function(event) {
                                event.preventDefault();
                                window.location.href =
                                    "http://localhost/azanholesale/admin/reports/getAdjustmentReport/pdf/?v=1view";
                                return false;
                            });
                            $("#xls5").click(function(event) {
                                event.preventDefault();
                                window.location.href =
                                    "http://localhost/azanholesale/admin/reports/getAdjustmentReport/0/xls/?v=1view";
                                return false;
                            });
                            $(".image").click(function(event) {
                                var box = $(this).closest(".box");
                                event.preventDefault();
                                html2canvas(box, {
                                    onrendered: function(canvas) {
                                        openImg(canvas.toDataURL());
                                    },
                                });
                                return false;
                            });
                        });
                    </script>
                    <div class="clearfix"></div>
                </div>
            </div>
        </div>
    </td>
@endsection
