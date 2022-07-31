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
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>
                    @php
                        $extrastr = $item->id;
                        if (strlen($item->id) < 6) {
                            $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                    } @endphp
                    ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                </td>
                <td class="text-center">{{ $item->order_date }}</td>
                <td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                <td>{{ $item->user ? ucfirst($item->user->name) : '' }}</td>
                <td>{{ $item->customer ? ucfirst($item->customer->name) : '' }}</td>
                <td class="text-center">
                    @if ($item->payment_status == 2)
                        <span class="payment_status label label-warning">{{ 'Partial' }}</span>
                    @elseif($item->payment_status == 0)
                        <span class="payment_status label label-danger">{{ 'Due' }}</span>
                    @elseif($item->payment_status == 1)
                        <span class="payment_status label label-success">{{ 'Paid' }}</span>
                    @endif
                </td>
                <td class="text-right">
                    {{ $item->total_qty }}
                    @php
                        $quantity += $item->total_qty;
                    @endphp
                </td>
                <td class="text-right">
                    {{ number_format($item->sub_total, 2) }}
                    @php
                        $sub_total += $item->sub_total;
                    @endphp
                </td>
                <td class="text-right">
                    {{ $item->order_discount }}
                    @php
                        $discounts += $item->order_discount;
                    @endphp
                </td>
                <td class="text-right">
                    {{ $item->shipping_charge }}
                    @php
                        $shipping_charge += $item->shipping_charge;
                    @endphp
                </td>
                <td class="text-right">
                    {{ $item->taxes_value }}
                    @php
                        $tax += $item->taxes_value;
                    @endphp
                </td>
                <td class="text-right">
                    {{ number_format($item->grand_total, 2) }}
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
            <th class="text-right">{{ $quantity }}</th>
            <th class="text-right">{{ $sub_total }}</th>
            <th class="text-right">{{ $discounts }}</th>
            <th class="text-right">{{ $shipping_charge }}</th>
            <th class="text-right">{{ $tax }}</th>
            <th class="text-right">{{ $grand_total }}</th>
        </tr>
    </tfoot>
</table>
