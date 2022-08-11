<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center">Product Quantity Adjustments Report</h2>
    <table class="table">
        <thead>
            <tr role="row">
                <th>SL</th>
                <th> Date </th>
                <th> Reference No </th>
                <th> Warehouse </th>
                <th> Ceated By </th>
                <th> Note </th>
                <th> Products </th>
            </tr>
        </thead>


        <tbody>
            @forelse ($data as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="tip">{{ $item->quantity_adjustment->date }}
                    </td>
                    <td class="tip">
                        {{ $item->quantity_adjustment->reference_no }}</td>
                    <td class="tip">
                        {{ ucfirst($item->quantity_adjustment->warehouse->name) }}
                    </td>
                    <td class="tip">
                        {{ ucfirst($item->quantity_adjustment->user->name) }}
                    </td>
                    <td class="tip">{{ $item->quantity_adjustment->note }}
                    </td>
                    <td class="tip">
                        {{ $item->product->name }}-({{ $item->quantity }})
                    </td>
                </tr>
            @empty
                <tr>
                    <td>No Data found!!!</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
