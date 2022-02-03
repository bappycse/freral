<table>
    <thead>
        <tr>
            <th>SL</th>
            <th>Order Id</th>
            <th>Date</th>
            <th>Quantity</th>
            <th>Warehouse</th>
            <th>Sold By</th>
            <th>Sold To</th>
            <th>Subtotal</th>
            <th>Discount</th>
            <th>Shipping Charge</th>
            <th>Tax</th>
            <th>Total</th>
            <th>Payment Type</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $item)

            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->id }}</td>
                <td>{{ $item->order_date }}</td>
                <td>{{ $item->order_items[0] ? $item->order_items[0]['quantity'] : '' }}</td>
                <td>{{ $item->wharehouse ? $item->wharehouse->name : '' }}</td>
                <td>{{ Auth::user()->name }}</td>
                <td>{{ $item->customer ? $item->customer->name : '' }}</td>
                <td>{{ $item->sub_total }}</td>
                <td>{{ $item->discounts }}</td>
                <td>{{ $item->shipping_charge }}</td>
                <td>{{ $item->taxes_value }}</td>
                <td>{{ $item->grand_total }}</td>
                <td>{{ $item->payment_status }}</td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            
        </tr>
    </tfoot>
</table>