<table id="example" class="table table-striped table-bordered table-condensed table-hover reports-table">
    <thead>
        <tr>
            <th>SL</th>
            <th>Product SKU</th>
            <th>Product Name</th>
            <th>Brand</th>
            <th>Color</th>
            <th>Size</th>
            <th>Warehouse</th>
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
        @foreach ($data as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $item->product->sku }}</td>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->product->brand ? $item->product->brand->brand_name : '' }}</td>
                <td class="text-center">
                    {{ $item->product->productColor ? $item->product->productColor->name : '' }}
                </td>
                <td class="text-center">
                    {{ $item->product->productSize ? $item->product->productSize->name : '' }}</td>
                <td>{{ ucfirst($item->warehouse ? $item->warehouse->name : '') }}</td>
                <td class="text-right">{{ $item->price }}</td>
                <td class="text-right">{{ $item->product->cost_price }}</td>
                <td class="text-right">{{ $item->quantity }}</td>
                <td class="text-right">
                    {{ number_format($item->product->cost_price * $item->quantity, 2) }}</td>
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
            <th></th>
            <th></th>
            <th class="text-right">{{ $total_quantity }}</th>
            <th class="text-right">{{ number_format($total_price, 2) }}</th>
        </tr>
    </tfoot>
</table>
