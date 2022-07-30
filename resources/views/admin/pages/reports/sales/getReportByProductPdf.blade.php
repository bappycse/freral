<link href="{{ public_path('admin/styles/pdf/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ public_path('admin/styles/style.css') }}" rel="stylesheet">
<h2 class="text-center">Sales Report by Single Product</h2>
<table class="table table-bordered table-hover table-striped reports-table">
    <thead>
        <tr>
            <th>SL</th>
            <th>SKU</th>
            <th>Name</th>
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
        @foreach ($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->product->sku }}</td>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->product->brand ? $item->product->brand->brand_name : '' }}</td>
                <td>{{ $item->product->productColor ? $item->product->productColor->name : '' }}</td>
                <td>{{ $item->product->productSize ? $item->product->productSize->name : '' }}</td>
                <td class="text-right">{{ $item->quantity }}</td>
                <td class="text-right">{{ $item->product->cost_price }}</td>
                <td class="text-right">{{ number_format($item->product->cost_price * $item->quantity, 2) }}</td>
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
            <th class="text-right">{{ number_format($total_quantity, 2) }}</th>
            <th class="text-right">{{ number_format($total_price, 2) }}</th>
        </tr>
    </tfoot>
</table>