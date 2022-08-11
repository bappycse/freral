<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center">Product Quatation Report</h2>
    <table class="table">
        <thead>
            <tr role="row">
                <th>SL</th>
                <th> Date </th>
                <th> Reference No </th>
                <th> Biller </th>
                <th> Customer </th>
                <th> Product (Qty) </th>
                <th> Grand Total </th>
                <th> Status </th>
            </tr>
        </thead>

        <tbody>
            @forelse ($data as $item)
                <tr class="odd">
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">
                        {{ $item->quotation->quotation_date }}</td>
                    <td class="text-center">
                        {{ ucfirst($item->quotation->reference_no) }}</td>
                    <td class="text-center">
                        {{ ucfirst($item->quotation->biller->name) }}</td>
                    <td class="text-center">
                        {{ ucfirst($item->quotation->customer ? $item->quotation->customer->name : '') }}
                    </td>
                    <td class="text-center">
                        {{ $item->quotation->total_qty }}</td>
                    <td class="text-center">
                        {{ $item->quotation->grand_total }}</td>
                    <td class="text-center">
                        @if ($item->quotation->order_status == 1)
                            <span>{{ 'Pending' }}</span>
                        @elseif($item->quotation->order_status == 2)
                            <span>{{ 'Sent' }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td>No Data Found!!!</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
