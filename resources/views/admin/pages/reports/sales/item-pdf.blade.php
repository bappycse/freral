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
        @php
            $quantity = null;
            $unit_price = null;
            $total_discount = null;
            $tax = null;
            $total_amount = null;
        @endphp
        @forelse ($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->id }}</td>
                <td>{{ $item->order_items[0]['created_at'] }}</td>
                <td>{{ $item->order_items[0]['product_name'] }}</td>
                <td>{{ $item->order_items[0]['product']->brand->brand_name }}</td>
                <td>{{ $item->warehouse->name }}</td>
                <td>{{ $item->order_items[0]['product']->productColor->name }}</td>
                <td>{{ $item->order_items[0]['product']->productSize->name }}</td>
                <td>
                    {{ $item->order_items[0]['quantity'] }}
                    @php
                        $quantity += $item->order_items[0]['quantity'];
                    @endphp
                </td>
                <td>
                    {{ $item->order_items[0]['unit_price'] }}
                    @php
                        $unit_price += $item->order_items[0]['unit_price'];
                    @endphp
                </td>
                <td>
                    {{ $item->order_items[0]['total_discount'] }}
                    @php
                        $total_discount += $item->order_items[0]['total_discount'];
                    @endphp
                </td>
                <td>
                    {{ $item->order_items[0]['taxes_value'] }}
                    @php
                        $tax += $item->order_items[0]['taxes_value'];
                    @endphp
                </td>
                <td>
                    {{ $item->order_items[0]['total_amount'] }}
                    @php
                        $total_amount += $item->order_items[0]['total_amount'];
                    @endphp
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
            <th class="text-center" colspan="8">TOTAL</th>
            <th>{{ $quantity }}</th>
            <th>{{ $unit_price }}</th>
            <th>{{ $total_discount }}</th>
            <th>{{ $tax }}</th>
            <th>{{ $total_amount }}</th>
        </tr>
    </tfoot>
</table>
