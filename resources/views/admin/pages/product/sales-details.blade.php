@extends('admin.layouts.master')
@section('title')
    Sales Details Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Sales Details Report</a></li>
                <li class="active">Add Sales Details Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Sales Details Report
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">

                            <li>
                                <a href="#" data-toggle="modal" data-target="#">
                                    <i class="fa fa-plus"></i> Add/Update Sales Details Report by CSV </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.sales.sales_excel') }}" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Download to Excel file </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.sales.sales_pdf') }}" data-action="export_excel">
                                    <i class="fa fa-file-pdf-o"></i> Download to Pdf file </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#" id="delete" data-action="delete">
                                    <i class="fa fa-trash-o"></i> Delete Sales Details Report </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">

            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the input fields for query your report as you want </p>
                    @include('admin.alert_message')


                    <div class="row">
                        {{-- {{ $data }} --}}
                        <table class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Sale Date</th>
                                    <th>Order Id</th>
                                    <th>Warehouse</th>
                                    <th>Quantity</th>
                                    <th>Cost Price</th>
                                    <th>Unit Price</th>
                                    <th>Discount</th>
                                    <th>Total Cost Price</th>
                                    <th>Total Sale Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $quantity = NULL;
                                    $cost_price = NULL;
                                    $unit_price = NULL;
                                    $discount = NULL;
                                    $grand_total_cost = NULL;
                                    $grand_total_sale = NULL;
                                @endphp
                                @forelse ($data as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->created_at }}</td>
                                    <td>{{ $item->id }}</td>
                                    <td>{{ $item->warehouse->name }}</td>
                                    <td>
                                        {{ $item->order_items[0]->quantity }}
                                        @php
                                            $quantity += $item->order_items[0]->quantity
                                        @endphp
                                    </td>
                                    <td>
                                        {{ $item->order_items[0]->cost_price }}
                                        @php
                                            $cost_price += $item->order_items[0]->cost_price
                                        @endphp
                                    </td>

                                    <td>
                                        {{ $item->order_items[0]->unit_price }}
                                        @php
                                            $unit_price += $item->order_items[0]->unit_price
                                        @endphp
                                    </td>
                                    <td>
                                        {{ $item->order_items[0]->total_discount }}
                                        @php
                                            $discount += $item->order_items[0]->total_discount
                                        @endphp
                                    </td>
                                    <td>
                                        @php
                                        $total_cost_price = $item->order_items[0]->quantity * $item->order_items[0]->cost_price;
                                        $grand_total_cost += $total_cost_price;
                                        @endphp
                                        {{ $total_cost_price }}
                                    </td>
                                    <td>
                                        @php
                                        $total_sale_price = ($item->order_items[0]->unit_price - $item->order_items[0]->total_discount)*$item->order_items[0]->quantity;
                                        $grand_total_sale += $total_sale_price;
                                        @endphp
                                        {{ $total_sale_price }}
                                    </td>
                                    
                                </tr>
                                @empty
                                    <tr>
                                        <th class="text-center" colspan="13">Data Not Found</th>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th class="text-center" colspan="4">TOTAL</th>
                                    <th>{{ $quantity }}</th>
                                    <th>{{ $cost_price }}</th>
                                    <th>{{ $unit_price }}</th>
                                    <th>{{ $discount }}</th>
                                    <th>{{ $grand_total_cost }}</th>
                                    <th>{{ $grand_total_sale }}</th>
                                </tr>
                            </tfoot>
                        </table>
                        
                         {{-- {{  $products->links()}} --}}
                    </div>
                    <br>

                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
        </script>
    @endpush
@endsection
