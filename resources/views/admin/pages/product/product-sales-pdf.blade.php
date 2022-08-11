<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center">Product Sales Report</h2>
    <table class="table">
        <thead>
            <tr role="row">
                <th> SL</th>
                <th> Date </th>
                <th> Reference No </th>
                <th> Biller </th>
                <th> Customer </th>
                <th> Order Id </th>
                <th> Quantity </th>
                <th> Price </th>
                <th> Grand Total </th>
                <th> Status</th>
            </tr>
        </thead>

        <tbody role="alert" aria-live="polite" aria-relevant="all">
            @forelse ($data as $item)
                <tr class="" id="">
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">
                        {{ $item->order->order_date }}</td>
                    <td>
                        {{ $item->order->reference_no }}</td>
                    <td>
                        {{ $item->order->user ? ucfirst($item->order->user->name) : '' }}
                    </td>
                    <td>
                        {{ $item->order->customer ? ucfirst($item->order->customer->name) : '' }}
                    </td>
                    <td class="text-center">
                        @php
                            $extrastr = $item->order->id;
                            if (strlen($item->order->id) < 6) {
                                $extrastr = substr('000000', 0, floor(6 - strlen($item->order->id)));
                        } @endphp
                        ORD-{{ date('Ymd', strtotime($item->order->order_date)) . '-' . $extrastr . $item->order->id }}

                    </td>
                    <td class="text-center">
                        {{ (float) $item->quantity, 5, '.', '' }}</td>
                    <td class="text-center">
                        {{ $item->price }}</td>
                    <td class="">
                        <div class="text-right">
                            {{ $item->order->grand_total }}</div>
                    </td>
                    <td>
                        @if ($item->status == 0)
                            <div class="text-center"><span>Returned</span>
                            </div>
                        @elseif($item->status == 2)
                            <div class="text-center"><span>Partial-Returned</span>
                            </div>
                        @else
                            <div class="text-center"><span>In Order</span>
                            </div>
                        @endif
                    </td>
                </tr>

            @empty
                <tr>
                    <td>No Date found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
