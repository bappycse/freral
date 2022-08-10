<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center">All Customer Report</h2>
    <table id="" class="table">
        <thead>
            <tr>
                <th> SL</th>
                <th> Name</th>
                <th>Phone</th>
                <th>Email Address</th>
                <th>Total Sales</th>
                <th>Total Amount</th>
                <th> Paid</th>
                <th> Balance</th>
            </tr>
        </thead>
        @php
            $total_sales = 0;
            $grand_total_amount = 0;
            $paid_total_amount = 0;
            $balance = 0;
        @endphp
        <tbody>
            @foreach ($data['customer_report'] as $item)
                @if ($item->product_order)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="">
                            {{ ucfirst($item->name) }}</td>
                        <td class="text-center">{{ $item->phone ? $item->phone : '' }}</td>
                        <td>{{ $item->email ? $item->email : '' }}</td>
                        <td class="text-right">
                            {{ number_format($item->product_order->total_sales, 2) }}
                            @php
                                $total_sales += $item->product_order->total_sales;
                            @endphp
                        </td>
                        <td class="text-right">
                            {{ number_format($item->product_order->grand_total_amount, 2) }}
                            @php
                                $grand_total_amount += $item->product_order->grand_total_amount;
                            @endphp
                        </td>
                        <td class="text-right">
                            {{ number_format($item->product_order->paid_total_amount, 2) }}
                            @php
                                $paid_total_amount += $item->product_order->paid_total_amount;
                            @endphp
                        </td>
                        <td class="text-right">
                            {{ number_format($item->product_order->grand_total_amount - $item->product_order->paid_total_amount, 2) }}
                            @php
                                $balance += $item->product_order->grand_total_amount - $item->product_order->paid_total_amount;
                            @endphp
                        </td>
                    </tr>
                @endif
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th class="text-right" colspan="4">Total :</th>
                <th class="text-right"> {{ number_format($total_sales, 2) }}
                </th>
                <th class="text-right">
                    {{ number_format($grand_total_amount, 2) }}
                </th>
                <th class="text-right">
                    {{ number_format($paid_total_amount, 2) }}
                </th>
                <th class="text-right">
                    {{ number_format($balance, 2) }}
                </th>
            </tr>
        </tfoot>
    </table>
</div>
