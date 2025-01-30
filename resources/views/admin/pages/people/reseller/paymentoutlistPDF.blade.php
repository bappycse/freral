<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center"> Reseller Paymentout Report </h2>
    {{-- <table class="table table-bordered table-hover table-striped">
        <thead style="font-size: 10px">
            <tr>
                <th>SL</th>
                <th>Date</th>
                <th>Invoice No</th>
                <th>Payment By</th>
                <th>Payment Info</th>
                <th>Amount</th>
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
            @foreach ($paymentoutlist as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">
                        {{ $item->date }}</td>
                    
                    <td class="text-center">
                        {{ $item->user ? ucfirst($item->payment_number) : '' }}</td>


                    <td class="text-right">
                        <strong>{{ $item->amount }}</strong>
                    </td>

                    <td class="text-right">
                        <strong>{{ $item->payment_by }}</strong>
                    </td>
                    <td>
                        @php
                            $formattedPaymentInfo = str_replace('<br>', ",\n", $item->payment_info);
                        @endphp
                        <div style="line-height: 0.9; margin: -2 px;">{!! nl2br(e($formattedPaymentInfo)) !!}</div>

                    </td>
                    <td class="text-center">

                        @if ($item->payment_status == 2)
                            <span class="">
                                {{ 'Partial' }}</span>
                        @elseif($item->payment_status == 0)
                            <span class="">
                                {{ 'Due' }}</span>
                        @elseif($item->payment_status == 1)
                            <span class="">
                                {{ 'Paid' }}</span>
                        @endif


                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot class="">
            <tr class="active">
                <th colspan="3" class="text-right">Total :</th>

                <th></th>
                <th></th>
                <th>
                    <div class="text-right">{{ number_format($total, 2) }}</div>
                </th>
                <th></th>


            </tr>
        </tfoot>
    </table> --}}

    {{-- @if ($paymentoutlist->isEmpty())
        <p>No data available</p>
    @else
        <table class="table table-bordered table-hover table-striped">
            <thead style="font-size: 10px">
                <tr>
                    <th>SL</th>
                    <th>Date</th>
                    <th>Invoice No</th>
                    <th>Payment By</th>
                    <th>Payment Info</th>
                    <th>Amount</th>
                    <th>Payment Status</th>
                </tr>
            </thead>
            @php
                $total = 0;
            @endphp

            <tbody>
                @foreach ($paymentoutlist as $item)
                    @php $total += $item->amount; @endphp
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-center">{{ $item->date }}</td>
                        <td class="text-center">{{ ucfirst($item->payment_number) }}</td>
                        <td class="text-center"><strong>{{ $item->payment_by }}</strong></td>
                        <td>
                            @php
                                $formattedPaymentInfo = str_replace('<br>', ",\n", $item->payment_info);
                            @endphp
                            <div style="line-height: 0.9; margin: -2px;">{!! nl2br(e($formattedPaymentInfo)) !!}</div>
                        </td>
                        <td class="text-center"><strong>{{ $item->amount }}</strong></td>
                        <td class="text-center">
                            @if ($item->payment_status == 2)
                                <span>Partial</span>
                            @elseif($item->payment_status == 0)
                                <span>Due</span>
                            @elseif($item->payment_status == 1)
                                <span>Paid</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="active">
                    <th colspan="5" class="text-right">Total :</th>
                    <th class="text-right">{{ number_format($total, 2) }}</th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    @endif --}}


    <table class="table table-bordered table-hover table-striped print-table order-table">
        <thead>
            <tr>
                <th>Sl</th>
                <th>Sales</th>
                <th>Payment Info</th>
                <th>Quantity</th>
                <th>Amount</th>
                <th>Profit</th>
            </tr>
        </thead>
        <tbody>
            @php
                $i = 0;
                $total_amount = 0;
                $total_qty = 0;
            @endphp
            @foreach ($orders as $order)
                @php
                    $total_amount += $order->total_amount;
                    $total_qty += $order->total_qty;
                @endphp
                <tr>
                    <td>{{ ++$i }}</td>
                    <td>{{ $order->id }}</td>
                    <td>
                        @php
                            $formattedPaymentInfo = str_replace('<br>', ",\n", $order->payment_info);
                        @endphp
                        <div style="line-height: 0.9; margin: -2 px;">{!! nl2br(e($formattedPaymentInfo)) !!}</div>

                    </td>
                    <td>{{ $order->total_qty }}</td>
                    <td>{{ number_format($order->total_amount, 2) }}</td>
                    <td>{{ number_format($order->amount, 2) }}</td>
                </tr>
                <tr>
                    <td colspan="5">
                        <table class="table table-bordered table-hover table-striped print-table order-table">
                            <thead>
                                <tr>
                                    <th>Sl</th>
                                    <th>Product Name</th>
                                    <th>Sku</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->order_items as $orderDetail)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $orderDetail->product_name }}</td>
                                        <td>{{ $orderDetail->product_sku }}</td>
                                        <td>{{ number_format($orderDetail->price, 2) }}</td>
                                        <td>{{ $orderDetail->quantity }}</td>
                                        <td>{{ number_format($orderDetail->total_amount, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3"><strong>Total</strong></td>
                <td><strong>{{ $total_qty }}</strong></td>
                <td><strong>{{ number_format($total_amount, 2) }}</strong></td>
            </tr>
        </tfoot>
    </table>

</div>
