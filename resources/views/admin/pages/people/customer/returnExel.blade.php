<h2> Customer Return Report </h2>
<table>
    <thead>
        <tr>
            <th>SL</th>
            <th>Date</th>
            <th>Order ID</th>
            <th>Biller</th>
            <th>Customer</th>
            <th>Warehouse</th>
            <th>Quantity</th>
            <th>Grand Total</th>
            <th>Paid</th>
            <th>Due</th>
            <th>Payment Status</th>
        </tr>
    </thead>
    @php
        $grand_qty = 0;
        $total = 0;
        $total_paid = 0;
        $total_due = 0;
    @endphp

    <tbody>
        @forelse ($data['return'] as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    {{ $item->order_date }}</td>
                <td>
                    @php
                        $extrastr = $item->id;
                        if (strlen($item->id) < 6) {
                            $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                    } @endphp
                    ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                </td>
                <td>
                    {{ Auth::user()->name }}</td>
                <td>
                    {{ $item->customer ? ucfirst($item->customer->name) : $item->name }}
                </td>
                <td>
                    {{ $item->warehouse->name }}</td>
                <td>
                    @php
                        $grand_qty += $item->total_qty;
                    @endphp
                    <strong>{{ $item->total_qty }}</strong>
                </td>
                <td>
                    @php
                        $total += $item->grand_total;
                    @endphp
                    <strong>{{ $item->grand_total }}</strong>
                </td>
                <td>
                    @php
                        $total_paid += $item->paid;
                    @endphp
                    <strong>{{ $item->paid }}</strong>
                </td>
                <td>
                    @php
                        $total_due += $item->due;
                    @endphp
                    <strong>{{ $item->due }}</strong>
                </td>
                <td>
                    <div>

                        @if ($item->payment_status == 2)
                            <span>
                                {{ 'Partial' }}</span>
                        @elseif($item->payment_status == 0)
                            <span>
                                {{ 'Due' }}</span>
                        @elseif($item->payment_status == 1)
                            <span>
                                {{ 'Paid' }}</span>
                        @endif

                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td>No Data Found</td>
            </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <th colspan="6">Total :</th>
            <th>
                <div>{{ number_format($grand_qty,2) }}</div>
            </th>
            <th>
                <div>{{ number_format($total,2) }}</div>
            </th>
            <th>
                <div>{{ number_format($total_paid,2) }}</div>
            </th>
            <th>
                <div>{{ number_format($total_due,2) }}</div>
            </th>
            <th></th>
        </tr>
    </tfoot>
</table>