@extends('admin.layouts.master')
@section('title')
    Sales Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Sales Report</a></li>
                <li class="active">Add Sales Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Sales Report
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
                                    <i class="fa fa-plus"></i> Add/Update Sales Report by CSV </a>
                            </li>
                            <li>
                                {{-- <a href="{{ route('admin.report.inventory.export',$warehouse) }}" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Download to
                                    Excel file </a> --}}
                            </li>
                            <li>
                                {{-- <a href="{{ route('admin.report.inventory.pdf',$warehouse) }}" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-pdf-o
                                    "></i> Download to
                                    Pdf file </a> --}}
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#" id="delete" data-action="delete">
                                    <i class="fa fa-trash-o"></i> Delete
                                    Sales Report </a>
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
                        {{ $data }}
                        {{-- <table class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Product SKU</th>
                                    <th>Product Name</th>
                                    <th>Brand</th>
                                    <th>Color</th>
                                    <th>Size</th>
                                    <th>Quantity</th>
                                    <th>Cost Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            @php
                                $total_quantity = 0;
                                $total_price = 0;
                            @endphp
                            <tbody>
                                @foreach ($products as $item)
                        
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->product->sku }}</td>
                                        <td>{{ $item->product->name }}</td>
                                        <td>{{ $item->product->brand ? $item->product->brand->brand_name : '' }}</td>
                                        <td>{{ $item->product->productColor ? $item->product->productColor->name : '' }}</td>
                                        <td>{{ $item->product->productSize ? $item->product->productSize->name : '' }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ $item->product->cost_price }}</td>
                                        <td>{{ $item->product->cost_price * $item->quantity }}</td>
                                    </tr>
                        
                                    @php
                                        $total_quantity += $item->quantity;
                                        $total_price += $item->quantity * $item->product->cost_price;
                                    @endphp
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="7" class="text-right">Total:</th>
                                    <th class="text-right">{{ $total_quantity }}</th>
                                    <th class="text-right">{{ $total_price }}</th>
                                </tr>
                            </tfoot>
                        </table> --}}
                        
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
