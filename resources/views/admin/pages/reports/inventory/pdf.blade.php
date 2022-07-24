<link href="{{ public_path('admin/styles/pdf/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ public_path('admin/styles/style.css') }}" rel="stylesheet">
<link href="{{ public_path('admin/styles/pdf/pdf.css') }}" rel="stylesheet">

<div class="row">
    <div class="col-lg-12">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th colspan="3">
                            @if ($data['warehouse'] != 'All')
                                Warehouse: {{ ucfirst($data['warehouse']->name) }}
                            @else
                                Warehouse: All
                            @endif
                        </th>
                        <th colspan="5">
                            Low Inventory
                        </th>
                        <th colspan="3">
                            Date: {{ date('Y-m-d H:m A') }}
                        </th>
                    </tr>

                    <tr>
                        <th>SL</th>
                        <th>SKU</th>
                        <th>Name</th>
                        <th>Brand</th>
                        <th>Color</th>
                        <th>Size</th>
                        <th>Warehouse</th>
                        <th>Sale Price</th>
                        <th>Cost Price</th>
                        <th>Quantity</th>
                        <th>Total Cost</th>
                    </tr>
                </thead>
                @php
                    $total_quantity = 0;
                    $total_price = 0;
                @endphp
                <tbody>
                    @foreach ($data['products'] as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->product->sku }}</td>
                            <td>{{ $item->product->name }}</td>
                            <td>{{ $item->product->brand ? $item->product->brand->brand_name : '' }}</td>
                            <td>{{ $item->product->productColor ? $item->product->productColor->name : '' }}</td>
                            <td>{{ $item->product->productSize ? $item->product->productSize->name : '' }}</td>
                            <td>{{ ucfirst($item->warehouse->name) }}</td>
                            <td>{{ $item->product->price }}</td>
                            <td>{{ $item->product->cost_price }}</td>
                            <td>{{ $item->quantity }}</td>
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
                        <th colspan="7"><strong>Total: </strong></th>
                        <th></th>
                        <th></th>
                        <th><strong>{{ $total_quantity }}</strong></th>
                        <th><strong>{{ $total_price }}</strong></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
