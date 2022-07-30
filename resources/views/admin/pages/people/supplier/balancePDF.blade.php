<link href="{{ public_path('admin/styles/pdf/bootstrap.min.css') }}" rel="stylesheet">
{{-- <link href="{{ public_path('admin/styles/style.css') }}" rel="stylesheet"> --}}
<link href="{{ public_path('admin/styles/pdf/pdf.css') }}" rel="stylesheet">

            <h2 class="text-center"> Supplier Balance Report </h2>
            <table class="table table-bordered table-hover table-striped">

            <thead>
                <tr>
                    <th>SL</th>
                    <th>Date</th>
                    <th>Purchase ID</th>
                    <th>Purchase Amount</th>
                    <th>Purchase Return Amount</th>
                    <th>Payment Amount</th>
                    <th>Amount Blance</th>
                </tr>
            </thead>
            @php
                $purchase_total_amount = 0;
                $purchase_return_total_amount = 0;
                $total_purchase_return_without_purchase_id = 0;
                $payment_total_amount = 0;
                $blance_amount = 0;
            @endphp
            <tbody>
                @forelse ($data['supplier_payment'] as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-center">{{ $item->date }}</td>
                        <td class="text-center">
                            @php
                                $prsId = '';
                                if ($item->purchase) {
                                    $extrastr = $item->purchase->id;
                                    if (strlen($item->purchase->id) < 6) {
                                        $extrastr = substr('000000', 0, floor(6 - strlen($item->purchase->id)));
                                    }
                                    $prsId = 'PRS-' . date('Ymd', strtotime($item->purchase->purchase_date)) . '-' . $extrastr . $item->purchase->id;
                                }
                            @endphp
                            {{ $prsId }}
                        </td>
                        <td class="text-right">
                            @php
                                if ($item->purchase) {
                                    $purchase_amount = $item->purchase ? $item->purchase->total_amount : 0;
                                } else {
                                    $purchase_amount = 0;
                                }
                                $purchase_total_amount += $purchase_amount;
                            @endphp
                            {{ number_format($purchase_amount, 2) }}
                        </td>
                        <td class="text-right">
                            @php
                                if ($item->purchase) {
                                    if ($item->purchase->purchase_returns) {
                                        $purchase_return_total = 0;
                                        foreach ($item->purchase->purchase_returns as $return) {
                                            $purchase_return_total += $return->total_amount;
                                        }
                                        $purchase_return_total_amount += $purchase_return_total;
                                    }
                                } else {
                                    $purchase_return_total = 0;
                                    $purchase_return_total_amount = 0;
                                }
                                $net_purchase_amount = $purchase_amount - $purchase_return_total;
                            @endphp
                            {{ number_format($purchase_return_total, 2) }}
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
                                    $blance_amount += $item->amount - $net_purchase_amount;
                                @endphp
                                {{ number_format($item->amount - $net_purchase_amount, 2) }}
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="text-center" colspan="7">No Data Found</td>
                    </tr>
                @endforelse
                <tr>
                    <th colspan="3"></th>
                    <th class="text-right">{{ number_format($purchase_total_amount, 2) }}
                    </th>
                    <th class="text-right">
                        {{ number_format($purchase_return_total_amount, 2) }}
                    </th>
                    <th class="text-right">{{ number_format($payment_total_amount, 2) }}
                    </th>
                    <th class="text-right">{{ number_format($blance_amount, 2) }}</th>
                </tr>
                <tr>
                    <th colspan="7">Following the purchase return value
                        without purchase id </th>
                </tr>
                @forelse ($data['purchase_return_without_purchase_id'] as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-center">{{ $item->purchase_return_date }}</td>
                        <td></td>
                        <td></td>
                        <td class="text-right">
                            @php
                                $total_purchase_return_without_purchase_id += $item->total_amount;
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
                        {{ number_format($purchase_total_amount, 2) }}</th>
                    <th class="text-right">
                        {{ number_format($purchase_return_total_amount + $total_purchase_return_without_purchase_id, 2) }}
                    </th>
                    <th class="text-right">{{ number_format($payment_total_amount, 2) }}
                    </th>
                    <th class="text-right">
                        {{ number_format($blance_amount + $total_purchase_return_without_purchase_id, 2) }}
                    </th>
                </tr>
            </tfoot>
        </table>