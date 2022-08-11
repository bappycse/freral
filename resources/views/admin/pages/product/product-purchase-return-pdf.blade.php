<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center">Product Purchase Return Report</h2>
    <table class="table">
        <thead>
            <tr role="row">
                <th>SL</th>
                <th>Date</th>
                <th>Purchase Id</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Grand Total</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($data as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">
                        {{ $item->purchase_date }}</td>
                    <td class="text-center">
                        @php
                            $extrastr = $item->purchase_return->purchase_id;
                            if (strlen($item->purchase_return->purchase_id) < 6) {
                                $extrastr = substr('000000', 0, floor(6 - strlen($item->purchase_return->purchase_id)));
                            }
                        @endphp
                        PRS-{{ date('Ymd', strtotime($item->purchase_date)) . '-' . $extrastr . $item->purchase_return->purchase_id }}
                    </td>
                    <td class="text-center">
                        {{ $item->quantity }}</td>
                    <td class="text-center">
                        {{ $item->purchase_cost }}</td>
                    <td>
                        <div class="text-right">
                            {{ $item->total_cost }}
                        </div>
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
