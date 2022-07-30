<link href="{{ public_path('admin/styles/pdf/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ public_path('admin/styles/style.css') }}" rel="stylesheet">
<h2 class="text-center">Sales Report</h2>
<table class="table table-bordered table-hover table-striped" style="font-size: 10px">
    <thead>
        <tr>
            <th>SL</th>
            <th>Order Id</th>
            <th>Date</th>
            <th>Warehouse</th>
            <th>Sold By</th>
            <th>Sold To</th>
            <th>Payment Type</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            <th>Discount</th>
            <th>Shipping Charge</th>
            <th>Tax</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @php
            $sub_total = null;
            $quantity = null;
            $discounts = null;
            $shipping_charge = null;
            $tax = null;
            $grand_total = null;
        @endphp
        @forelse ($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->id }}</td>
                <td>{{ $item->order_date }}</td>
                <td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                <td>{{ $item->user ? ucfirst($item->user->name) : '' }}</td>
                <td>{{ $item->customer ? ucfirst($item->customer->name) : '' }}</td>
                <td> 
                    @if ($item->payment_status == 2)
                    <span>{{ 'Partial' }}</span>
                @elseif($item->payment_status == 0)
                    <span>{{ 'Due' }}</span>
                @elseif($item->payment_status == 1)
                    <span>{{ 'Paid' }}</span>
                @endif
            </td>
                <td>
                    {{ $item->order_items[0] ? $item->order_items[0]['quantity'] : '' }}
                    @php
                        $quantity += $item->order_items[0]['quantity'];
                    @endphp
                </td>
                <td>
                    {{ $item->sub_total }}
                    @php
                        $sub_total += $item->sub_total;
                    @endphp
                </td>
                <td>
                    {{ $item->discounts }}
                    @php
                        $discounts += $item->discounts;
                    @endphp
                </td>
                <td>
                    {{ $item->shipping_charge }}
                    @php
                        $shipping_charge += $item->shipping_charge;
                    @endphp
                </td>
                <td>
                    {{ $item->taxes_value }}
                    @php
                        $tax += $item->taxes_value;
                    @endphp
                </td>
                <td>
                    {{ $item->grand_total }}
                    @php
                        $grand_total += $item->grand_total;
                    @endphp
                </td>
            </tr>
        @empty
            <tr>
                <th class="text-center" colspan="13">Data Not Found</th>
            </tr>
        @endforelse
    <tfoot>
        <tr>
            <th colspan="7">TOTAL</th>
            <th>{{ $quantity }}</th>
            <th>{{ $sub_total }}</th>
            <th>{{ $discounts }}</th>
            <th>{{ $shipping_charge }}</th>
            <th>{{ $tax }}</th>
            <th>{{ $grand_total }}</th>
        </tr>
    </tfoot>
</table>
