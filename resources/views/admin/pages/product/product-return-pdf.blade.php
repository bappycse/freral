<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center">Product Return Report</h2>
    <table class="table">
        <thead>
            <tr role="row">
                <th>SL</th>
                <th>Date</th>
                <th>Order Id</th>
                <th>Warehouse</th>
                <th>Customer</th>
                <th>Quntity</th>
                <th>Price</th>
                <th>Grand Total</th>
            </tr>
        </thead>


        <tbody role="alert" aria-live="polite" aria-relevant="all">
            @forelse ($data as $item)
                <tr class="">
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">
                        {{ $item->product_return->return_date }}</td>
                    <td class="text-center">

                        @php
                            $extrastr = $item->product_return;
                            if (strlen($item->product_return->order_id) < 6) {
                                $extrastr = substr('000000', 0, floor(6 - strlen($item->product_return->order_id)));
                        } @endphp

                        @if ($item->product_return->order_id)
                                ORD-{{ date('Ymd', strtotime($item->product_return->return_date)) . '-' . $extrastr . $item->product_return->order_id }}
                            
                        @endif
                    </td>
                    <td class="text-center">
                        {{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}
                    </td>
                    <td class="text-center">
                            {{ $item->customer ? ucfirst($item->customer->name) : '' }}
                    </td>
                    <td class="text-center">
                        {{ $item->quantity }}</td>
                    <td  class="text-right">
                            {{ $item->price }}
                    </td>
                    <td class="text-right">{{ $item->total_amount }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td>No Date Found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
