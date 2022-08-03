<link href="{{ public_path('admin/styles/pdf/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ public_path('admin/styles/style.css') }}" rel="stylesheet">
<h2 class="text-center">All Supplier Report</h2>
<table id=""
class="table table-bordered table-condensed table-hover table-striped reports-table dataTable"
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
    @foreach ($data['supplier_report'] as $item)
        @if ($item->purchas)
            <tr>
                <td class="">
                    {{ $item->name ? ucfirst($item->name) : '' }}</td>
                <td class="text-right">{{ $item->phone ? $item->phone : '' }}
                </td>
                <td class="text-right">{{ $item->email ? $item->email : '' }}
                </td>
                <td class="text-right">
                    {{ number_format($item->purchas->total_sales, 2) }}
                    @php
                        $total_purchase += $item->purchas->total_sales;
                    @endphp
                </td>
                <td class="text-right">
                    {{ number_format($item->purchas->grand_total_amount, 2) }}
                    @php
                        $grand_total_amount += $item->purchas->grand_total_amount;
                    @endphp
                </td>
                <td class="text-right">
                    {{ number_format($item->purchas->paid_total_amount, 2) }}
                    @php
                        $paid_total_amount += $item->purchas->paid_total_amount;
                    @endphp
                </td>
                <td class="text-right">
                    {{ number_format($item->purchas->grand_total_amount - $item->purchas->paid_total_amount, 2) }}
                    @php
                        $balance += $item->purchas->grand_total_amount - $item->purchas->paid_total_amount;
                    @endphp
                </td>
            </tr>
        @endif
    @endforeach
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
