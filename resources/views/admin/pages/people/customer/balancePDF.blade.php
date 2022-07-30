<link href="{{ public_path('admin/styles/pdf/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ public_path('admin/styles/pdf/pdf.css') }}" rel="stylesheet">

<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <h2 class="text-center"> Customer Balance Report </h2>
            <table class="table table-bordered table-hover table-striped">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Date</th>
                        <th>Order ID</th>
                        <th>Sales Amount</th>
                        <th>Return Amount</th>
                        <th>Payment Amount</th>
                        <th>Amount Blance</th>
                    </tr>
                </thead>
                @php
                    $payment_total_amount = 0;
                    $return_total_amount = 0;
                    $order_total_amount = 0;
                    $total_return_without_order_id = 0;
                    $blance_amount = 0;
                @endphp
                <tbody>
                    @forelse ($data['customer_payment'] as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="text-center">{{ $item->date }}</td>
                            <td class="text-center">
                                @php
                                    $ordId = '';
                                    if ($item->order) {
                                        $extrastr = $item->order->id;
                                        if (strlen($item->order->id) < 6) {
                                            $extrastr = substr('000000', 0, floor(6 - strlen($item->order->id)));
                                        }
                                        $ordId = 'ORD-' . date('Ymd', strtotime($item->order->order_date)) . '-' . $extrastr . $item->order->id;
                                    }
                                @endphp
                                {{ $ordId }}
                            </td>
                            <td class="text-right">
                                @php
                                    if ($item->order) {
                                        $order_amount = $item->order ? $item->order->grand_total : 0;
                                    } else {
                                        $order_amount = 0;
                                    }
                                    $order_total_amount += $order_amount;
                                @endphp
                                {{ number_format($order_amount, 2) }}
                            </td>
                            <td class="text-right">
                                @php
                                    if ($item->order) {
                                        if ($item->order->product_returns) {
                                            $return_total = 0;
                                            foreach ($item->order->product_returns as $return) {
                                                $return_total += $return->total_amount;
                                            }
                                            $return_total_amount += $return_total;
                                        }
                                    } else {
                                        $return_total = 0;
                                        $return_total_amount = 0;
                                    }
                                    $net_order_amount = $order_amount - $return_total;
                                @endphp
                                {{ number_format($return_total, 2) }}
                            </td>
                            <td class="text-right">
                                @php
                                    $payment_total_amount += $item->amount;
                                @endphp
                                {{ number_format($item->amount, 2) }}
                            </td>
                            <td class="">
                                <div class="text-right">
                                    @php
                                        $blance_amount += $item->amount - $net_order_amount;
                                    @endphp
                                    {{ number_format($item->amount - $net_order_amount, 2) }}
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td>No Data Found</td>
                        </tr>
                    @endforelse
                    <tr>
                        <th colspan="3"></th>
                        <th class="text-right">{{ number_format($order_total_amount, 2) }}
                        </th>
                        <th class="text-right">{{ number_format($return_total_amount, 2) }}
                        </th>
                        <th class="text-right">{{ number_format($payment_total_amount, 2) }}
                        </th>
                        <th class="text-right">{{ number_format($blance_amount, 2) }}</th>
                    </tr>
                    <tr>
                        <th colspan="7">Following the return value without order id</th>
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
                            <td class="text-right">{{ number_format($item->total_amount, 2) }}
                            </td>
                        </tr>
                    @empty
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <th class="text-right" colspan="3">Total :</th>
                        <th class="text-right">
                            {{ number_format($order_total_amount, 2) }}</th>
                        <th class="text-right">
                            {{ number_format($return_total_amount + $total_return_without_order_id, 2) }}
                        </th>
                        <th class="text-right">{{ number_format($payment_total_amount, 2) }}
                        </th>
                        <th class="text-right">
                            {{ number_format($blance_amount + $total_return_without_order_id, 2) }}
                        </th>
                    </tr>
                    {{-- <tr>
                        <th class="text-right" colspan="6">Balance</th>
                        <th class="text-right">
                            {{ number_format($blance_amount + $total_return_without_order_id,2) }}
                        </th>
                    </tr> --}}
                </tfoot>
        </table>
        </div>
    </div>
</div>
