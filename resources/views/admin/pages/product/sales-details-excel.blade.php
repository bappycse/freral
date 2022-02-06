<table>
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
            $quantity = null;
            $cost_price = null;
            $unit_price = null;
            $discount = null;
            $grand_total_cost = null;
            $grand_total_sale = null;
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
                        $quantity += $item->order_items[0]->quantity;
                    @endphp
                </td>
                <td>
                    {{ $item->order_items[0]->cost_price }}
                    @php
                        $cost_price += $item->order_items[0]->cost_price;
                    @endphp
                </td>

                <td>
                    {{ $item->order_items[0]->unit_price }}
                    @php
                        $unit_price += $item->order_items[0]->unit_price;
                    @endphp
                </td>
                <td>
                    {{ $item->order_items[0]->total_discount }}
                    @php
                        $discount += $item->order_items[0]->total_discount;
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
                        $total_sale_price = ($item->order_items[0]->unit_price - $item->order_items[0]->total_discount) * $item->order_items[0]->quantity;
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
