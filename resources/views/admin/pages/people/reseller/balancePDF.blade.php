<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center"> Customer Balance Report </h2>
    <table class="table">
        <thead>
            <tr>
                <th>SL</th>
                <th>Date</th>
                <th>Order ID</th>
                <th>Sales Amount</th>
                <th>Return Amount</th>
                <th>Net Sale Amount</th>
                <th>Payment Amount</th>
                <th>Amount Blance</th>
            </tr>
        </thead>
        @php
            $total_order_amount = 0;
            $total_return_amount = 0;
            $total_net_order_cost = 0;
            $total_return_without_order_id = 0;
            $total_payment_amount = 0;
            $total_payment_without_order_id = 0;
            $total_blance = 0;
        @endphp
        <tbody>
            @forelse ($data['customer_payment'] as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $item->order_date }}</td>
                    <td class="text-center">
                        @php
                            $ordId = '';
                            if ($item->id) {
                                $extrastr = $item->id;
                                if (strlen(string: $item->id) < 6) {
                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                }else{
                                    $extrastr = substr('0000000', 0, floor(7 - strlen($item->id)));
                                }
                                $ordId = 'ORD-' . date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id;
                            }
                        @endphp
                        {{ $ordId }}
                    </td>
                    <td class="text-right">
                        @php
							$order_return_amount = 0;
							if ($item->product_return) {
								$order_return_amount = $item->product_return->order_return_amount;
								
							}
                            $item_order_amount = $item->grand_total + $order_return_amount;
                            $total_order_amount += $item->grand_total + $order_return_amount;
                        @endphp
                        {{ number_format($item_order_amount, 2) }}
                    </td>
                    <td class="text-right">
                        @php
                            if ($item->product_return) {
                                $order_return_amount = $item->product_return->order_return_amount;
                                $total_return_amount += $order_return_amount;
                            }
                        @endphp
                        {{ number_format($order_return_amount, 2) }}
                    </td>
                    <td class="text-right">
                        @php
                            $net_order_cost = intval($item_order_amount - $order_return_amount);
                            $total_net_order_cost += $net_order_cost;
                        @endphp
                        {{ number_format($net_order_cost, 2) }}
                    </td>
                    <td class="text-right">
                        @php
                            $order_payment_amount = 0;
                            if ($item->customer_payment) {
                                $order_payment_amount = $item->customer_payment->order_payment_amount;
                                $total_payment_amount += $order_payment_amount;
                            }
                        @endphp
                        {{ number_format($order_payment_amount, 2) }}
                    </td>
                    <td class="text-right">
                        @php
                            $balance = intval($order_payment_amount - $net_order_cost);
                            $total_blance += $balance;
                        @endphp
                        {{ number_format($balance, 2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No Data Found</td>
                </tr>
            @endforelse
            <tr>
                <th colspan="3"></th>
                <th class="text-right">{{ number_format($total_order_amount, 2) }}
                </th>
                <th class="text-right">{{ number_format($total_return_amount, 2) }}
                </th>
                <th class="text-right">{{ number_format($total_net_order_cost, 2) }}
                </th>
                <th class="text-right">{{ number_format($total_payment_amount, 2) }}
                </th>
                <th class="text-right">{{ number_format($total_blance, 2) }}
                </th>
            </tr>

            <tr>
                <th colspan="8">Following the return value without order id</th>
            </tr>
            @forelse ($data['return_without_order_id'] as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $item->return_date }}</td>
                    <td></td>
                    <td></td>
                    <td class="text-right">
                        @php
                            $total_return_without_order_id += $item->total_amount;
                        @endphp
                        {{ number_format($item->total_amount, 2) }}
                    </td>
                    <td></td>
                    <td></td>
                    <td class="text-right">{{ number_format($item->total_amount, 2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8"></td>
                </tr>
            @endforelse

            <tr>
                <th colspan="8">Following the customer payment without order id</th>
            </tr>
            @forelse ($data['payment_without_order_id'] as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $item->date }}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td class="text-right">
                        @php
                            $total_payment_without_order_id += $item->amount;
                        @endphp
                        {{ number_format($item->amount, 2) }}
                    </td>
                    <td class="text-right">{{ number_format($item->amount, 2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8"></td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th class="text-right" colspan="3">Total :</th>
                <th class="text-right">
                    {{ number_format($total_order_amount, 2) }}
                </th>
                <th class="text-right">
                    {{ number_format($total_return_amount + $total_return_without_order_id, 2) }}
                </th>
                <th class="text-right">
                    {{ number_format($total_net_order_cost - $total_return_without_order_id, 2) }}
                </th>
                <th class="text-right">
                    {{ number_format($total_payment_amount + $total_payment_without_order_id, 2) }}
                </th>
                <th class="text-right">
                    {{ number_format($total_return_amount + $total_return_without_order_id + $total_payment_amount + $total_payment_without_order_id - $total_order_amount, 2) }}
                </th>
            </tr>
        </tfoot>
    </table>
</div>
