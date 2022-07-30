<link href="{{ public_path('admin/styles/pdf/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ public_path('admin/styles/pdf/pdf.css') }}" rel="stylesheet">

<div class="row">
    <div class="col-lg-12">
        <div class="table-responsive">
            <h2 class="text-center"> Customer Return Report </h2>
            <table class="table table-bordered table-hover table-striped">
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
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-center">
                            {{ $item->order_date }}</td>
                        <td class="text-center" class="text-center">
                            @php
                                $extrastr = $item->id;
                                if (strlen($item->id) < 6) {
                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                            } @endphp
                            ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                        </td>
                        <td class="text-center" class="text-center">
                            {{ Auth::user()->name }}</td>
                        <td class="text-center" class="text-center">
                            {{ $item->customer ? ucfirst($item->customer->name) : $item->name }}
                        </td>
                        <td class="text-center" class="text-center">
                            {{ $item->warehouse->name }}</td>
                        <td class="text-right" class="text-center">
                            @php
                                $grand_qty += $item->total_qty;
                            @endphp
                            <strong>{{ $item->total_qty }}</strong>
                        </td>
                        <td class="text-right" class="text-center">
                            @php
                                $total += $item->grand_total;
                            @endphp
                            <strong>{{ $item->grand_total }}</strong>
                        </td>
                        <td class="text-right" class="text-center">
                            @php
                                $total_paid += $item->paid;
                            @endphp
                            <strong>{{ $item->paid }}</strong>
                        </td>
                        <td class="text-right" class="text-center">
                            @php
                                $total_due += $item->due;
                            @endphp
                            <strong>{{ $item->due }}</strong>
                        </td>
                        <td class="text-center" class="text-center">
                            <div class="text-center">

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

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td>No Data Found</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot class="">
                <tr class="active">
                    <th colspan="6" class="text-right">Total :</th>
                    <th>
                        <div class="text-right">{{ number_format($grand_qty,2) }}</div>
                    </th>
                    <th>
                        <div class="text-right">{{ number_format($total,2) }}</div>
                    </th>
                    <th>
                        <div class="text-right">{{ number_format($total_paid,2) }}</div>
                    </th>
                    <th>
                        <div class="text-right">{{ number_format($total_due,2) }}</div>
                    </th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
        </div>
    </div>
</div>
