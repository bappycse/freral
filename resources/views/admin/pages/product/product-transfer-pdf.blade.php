<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center">Product Transfer Report</h2>
    <table class="table">
        <thead>
            <tr role="row">
                <th>SL</th>
                <th>Date</th>
                <th>Transfer Id</th>
                <th>Warehouse (From)</th>
                <th>Warehouse (To)</th>
                <th>Quantity</th>
            </tr>
        </thead>


        <tbody role="alert" aria-live="polite" aria-relevant="all">
            @forelse ($data as $item)
                <tr class="" id="">
                    <td> {{ $loop->iteration }}</td>
                    <td class="text-center">
                        {{ $item->transfer->date }}</td>
                    <td class="text-center">
                        @php
                            $extrastr = $item->transfer->id;
                            if (strlen($item->transfer->id) < 6) {
                                $extrastr = substr('000000', 0, floor(6 - strlen($item->transfer->id)));
                            }
                        @endphp
                        TRF-{{ date('Ymd', strtotime($item->transfer->date)) . '-' . $extrastr . $item->transfer->id }}
                    </td>
                    <td class="text-center">
                        {{ ucfirst($item->transfer->warehouse->name) }}
                    </td>
                    <td class="text-center">
                        {{ ucfirst($item->transfer->toWarehouse->name) }}</td>
                    <td class="text-center">
                        {{ $item->unit_quantity }}</td>
                </tr>
            @empty
                <tr>
                    <td>No Data Found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
