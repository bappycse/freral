<style>
table {
    border-collapse: collapse;
    border: 1px solid black;
}
thead {
    border: 1px solid black;
}
</style>
<table>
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
            <th colspan="7">Total:</th>
            <th>{{ $total_quantity }}</th>
            <th>{{ $total_price }}</th>
        </tr>
    </tfoot>
</table>
