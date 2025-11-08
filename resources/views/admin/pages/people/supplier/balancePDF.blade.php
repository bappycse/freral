<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center"> Supplier Balance Report </h2>
    <table class="table">

        <thead>
            <tr>
                <th>SL</th>
				<th>Date</th>
				<th>Purchase ID</th>
				<th>Full Purchase</th>
				<th>Purchase Return Amount</th>
				<th>Net Purchase Amount</th>
				<th>Payment Amount</th>
				<th>Amount Blance</th>
            </tr>
        </thead>
        @php
			$purchase_full_total_amount = 0;
            $purchase_total_amount = 0;
            $purchase_return_total_amount = 0;
            $total_purchase_return_without_purchase_id = 0;
            $payment_total_amount = 0;
            $total_payment_without_purchase_id = 0;
            $balance_amount = 0;
        @endphp
        <tbody>
            @forelse ($data['supplier_payment'] as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $item->purchase_date }}</td>
                    <td class="text-center">
                        @php
                            $prsId = '';
                            if ($item->id) {
                                $extrastr = $item->id;
                                if (strlen($item->id) < 6) {
                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                }else{
                                    $extrastr = substr('0000000', 0, floor(7 - strlen($item->id)));
                                }
                                $prsId = 'PRS-' . date('Ymd', strtotime($item->purchase_date)) . '-' . $extrastr . $item->id;
                            }
                        @endphp
                        {{ $prsId }}
                    </td>
                    <td class="text-right">
                         @php
															
							$purchase_return_total = 0;
							if ($item->purchase_return) {
								$purchase_return_total = $item->purchase_return->purchase_return_amount;
							}
							$purchase_full_total_amount+=$item->total_amount + $purchase_return_total;
						@endphp
						{{ number_format($item->total_amount + $purchase_return_total, 2) }}
                    </td>
					
                    <td class="text-right">
                        @php
							$purchase_return_total = 0;
                            if ($item->purchase_return) {
                                $purchase_return_total = $item->purchase_return->purchase_return_amount;
                                $purchase_return_total_amount += $purchase_return_total;
                            }
                            $net_purchase_amount = intval($item->total_amount);
                        @endphp
                        {{ number_format($purchase_return_total, 2) }}
                    </td>
					
					<td class="text-right">
                        @php
                            
                            $purchase_total_amount += $item->total_amount;
                        @endphp
                        {{ number_format($item->total_amount, 2) }}
                    </td>
                    <td class="text-right">
                        @php
                            $supplier_payment_amount = 0;
                            if ($item->supplier_payment) {
                                $supplier_payment_amount = $item->supplier_payment->supplier_payment_amount;
                                $payment_total_amount += $supplier_payment_amount;
                            }
                        @endphp
                        {{ number_format($supplier_payment_amount, 2) }}
                    </td>
                    <td class="">
                        <div class="text-right">
                            @php
                                $balance = intval($supplier_payment_amount) - intval($net_purchase_amount);
                                $balance_amount += $balance;
                            @endphp
                            {{ number_format($balance, 2) }}
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No Data Found</td>
                </tr>
            @endforelse
            <tr>
                <th colspan="3"></th>
                <th class="text-right">
					{{ number_format($purchase_full_total_amount, 2) }}
				</th>
                <th class="text-right">
                    {{ number_format($purchase_return_total_amount, 2) }}
                </th>
				<th class="text-right">{{ number_format($purchase_total_amount, 2) }}
                </th>
                <th class="text-right">{{ number_format($payment_total_amount, 2) }}
                </th>
                <th class="text-right">{{ number_format($balance_amount, 2) }}</th>
            </tr>
            <tr>
                <th colspan="8">Following the purchase return value
                    without purchase id </th>
            </tr>
            @forelse ($data['purchase_return_without_purchase_id'] as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $item->purchase_return_date }}</td>
                    <td>
						@php
                            $prsId = '';
                            if ($item->id) {
                                $extrastr = $item->id;
                                if (strlen($item->id) < 6) {
                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                }else{
                                    $extrastr = substr('0000000', 0, floor(7 - strlen($item->id)));
                                }
                                $prsId = 'PRSW-' . date('Ymd', strtotime($item->purchase_return_date)) . '-' . $extrastr . $item->id;
                            }
                        @endphp
                        {{ $prsId }}
					</td>
                    <td></td>
                    
                    <td class="text-right">
                        @php
                            $total_purchase_return_without_purchase_id += $item->total_amount;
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
                    <td colspan="7"></td>
                </tr>
            @endforelse

            <tr>
                <th colspan="8">Following the supplier payment without purchase id
                </th>
            </tr>
            @forelse ($data['payment_without_purchase_id'] as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $item->purchase_return_date }}</td>
                    <td></td>
                    <td></td>
                    
                    <td class="text-right">
                        @php
                            $total_payment_without_purchase_id += $item->amount;
                        @endphp
                        {{ number_format($item->amount, 2) }}
                    </td>
					<td></td>
					<td></td>
                    <td class="text-right">{{ number_format($item->amount, 2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="text-center" colspan="8">No Data Found!!!</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th class="text-right" colspan="3">Total :</th>
                <th class="text-right">
                    {{ number_format($purchase_full_total_amount, 2) }}</th>
                <th class="text-right">
                    {{ number_format($purchase_return_total_amount + $total_purchase_return_without_purchase_id, 2) }}
                </th>
				<th class="text-right">
                    {{ number_format($purchase_total_amount, 2) }}</th>
                <th class="text-right">{{ number_format($payment_total_amount, 2) }}
                </th>
                <th class="text-right">
                    {{ number_format($purchase_return_total_amount + $total_purchase_return_without_purchase_id + $payment_total_amount - $purchase_full_total_amount, 2) }}
                </th>
            </tr>
        </tfoot>
    </table>
</div>
