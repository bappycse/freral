<link href="{{ public_path('admin/styles/pdf/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ public_path('admin/styles/style.css') }}" rel="stylesheet">
<h2 class="text-center">All Supplier Report</h2>
<table class="table table-bordered table-condensed table-hover table-striped reports-table dataTable"
    aria-describedby="CusData_info">
    <thead>
        <tr class="primary" role="row">
            <th> Name</th>
            <th>Phone</th>
            <th>Email Address</th>
            <th>Total Purchase</th>
            <th>Total Amount</th>
            <th> Paid</th>
            <th> Balance</th>
        </tr>
    </thead>
    @php
        $total_purchase = 0;
        $grand_total_amount = 0;
        $paid_total_amount = 0;
        $balance = 0;
    @endphp
    <tbody>
        @forelse ($data['supplier_report'] as $item)
            <tr>
                <td class="text-center">
                    {{ $item->supplier ? ucfirst($item->supplier->name) : '' }}</td>
                <td class="text-center">{{ $item->supplier ? $item->supplier->phone : '' }}</td>
                <td class="text-center">{{ $item->supplier ? $item->supplier->email : '' }}</td>
                <td class="text-center">
                    {{ number_format($item->total_purchase, 2) }}
                    @php
                        $total_purchase += $item->total_purchase;
                    @endphp
                </td>
                <td class="text-center">
                    {{ number_format($item->grand_total_amount, 2) }}
                    @php
                        $grand_total_amount += $item->grand_total_amount;
                    @endphp
                </td>
                <td class="text-center">
                    {{ number_format($item->paid_total_amount, 2) }}
                    @php
                        $paid_total_amount += $item->paid_total_amount;
                    @endphp
                </td>
                <td class="text-center">
                    {{ number_format($item->grand_total_amount - $item->paid_total_amount, 2) }}
                    @php
                        $balance += $item->grand_total_amount - $item->paid_total_amount;
                    @endphp
                </td>
            </tr>
        @empty
            <tr>
                <td class="text-center" colspan="7">No Data Found!!!</td>
            </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <th class="text-right" colspan="3">Total :</th>
            <th class="text-right"> {{ $total_purchase }}
            </th>
            <th class="text-right">
                {{ $grand_total_amount }}
            </th>
            <th class="text-right">
                {{ $paid_total_amount }}
            </th>
            <th class="text-right">
                {{ $balance }}
            </th>
        </tr>
    </tfoot>
</table>
