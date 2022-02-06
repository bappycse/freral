<table>
    <thead>
        <tr>
            <th>SL</th>
            <th>Order Item Id</th>
            <th>Date</th>
            <th>Product Name</th>
            <th>Brand</th>
            <th>Warehouse</th>
            <th>Color</th>
            <th>Size</th>
            <th>Quantity</th>
            <th>Unit Price</th>
            <th>Discount</th>
            <th>Tax</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $item)

            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->id }}</td>
                <td>{{ $item->created_at }}</td>
                <td>{{ $item->product_name }}</td>
                <td>{{ $item->product->brand ? $item->product->brand->brand_name : '' }}</td>
                <td>{{ $item->order->warehouse ? $item->order->warehouse->name : '' }}</td>
                <td>{{ $item->product->productColor ? $item->product->productColor->name : '' }}</td>
                <td>{{ $item->product->productSize ? $item->product->productSize->name : '' }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->unit_price }}</td>
                <td>{{ $item->total_discount }}</td>
                <td>{{ $item->taxes_value }}</td>
                <td>{{ $item->total_amount }}</td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            
        </tr>
    </tfoot>
</table>