<link href="{{ public_path('admin/styles/style.css') }}" rel="stylesheet">
<style>
    .table {
        border-collapse: collapse;
    }

    .table td,
    .table th {
        padding: 2px;
    }

    .table tr:nth-child(even) {
        background-color: #ddd;
    }

    .text-center {
        text-align: center;
    }

    .text-right {
        text-align: right;
    }

    h2 {
        text-align: center;
    }
</style>
<div style="margin: 1rem">
    <h2>Purchase Report</h2><br>
    <table class="table" style="font-size: 12px">
        <thead>
            <tr>
                <th>SL</th>
                <th>Purchase ID</th>
                <th>Date</th>
                <th>Warehouse</th>
                <th>Purchased By</th>
                <th>Purchased To</th>
                <th>Payment Type</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @php
                $quantity = 0;
                $total_amount = 0;
            @endphp
            @forelse ($data as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">
                        @php
                            $extrastr = $item->id;
                            if (strlen($item->id) < 6) {
                                $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                        } @endphp
                        PRS-{{ date('Ymd', strtotime($item->purchase_date)) . '-' . $extrastr . $item->id }}
                    </td>
                    <td class="text-center">{{ $item->purchase_date }}
                    </td>
                    <td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                    <td>
                        {{ $item->user ? ucfirst($item->user->name) : '' }}
                    </td>
                    <td>
                        {{ $item->supplier ? ucfirst($item->supplier->name) : '' }}
                    </td>
                    <td>
                        @if ($item->payment_status == 2)
                            <span>{{ 'Partial' }}</span>
                        @elseif($item->payment_status == 0)
                            <span>{{ 'Due' }}</span>
                        @elseif($item->payment_status == 1)
                            <span>{{ 'Paid' }}</span>
                        @endif
                    </td>
                    <td class="text-right">
                        {{ $item->total_qty }}
                        @php
                            $quantity += $item->total_qty;
                        @endphp
                    </td>

                    <td class="text-right">
                        {{ number_format($item->total_amount, 2) }}
                        @php
                            $total_amount += $item->total_amount;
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
                <th colspan="7">TOTAL</th>
                <th class="text-right">{{ $quantity }}</th>
                <th class="text-right">{{ number_format($total_amount, 2) }}</th>
            </tr>
        </tfoot>
    </table>
</div>
