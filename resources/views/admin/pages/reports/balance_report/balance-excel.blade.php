{{-- <table>

    <thead>
        <tr>
            <th>Sl</th>
            <th>Date</th>
            <th>Category</th>
            <th>Party Name</th>
            <th>Account Head</th>
            <th>Transaction Type</th>
            <th>Description</th>
            <th>Amount (BDT)</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->expense_date }}</td>
                <td>{{ $item->expense_source }}</td>
                <td>{{ $item->expense_source_name }}</td>
                <td>{{ $item->sourceName ? $item->sourceName->item_name : '' }}</td>
                <td>{{ $item->transection_type }}</td>
                <td>{{ $item->expense_des }}</td>
                <td>{{ $item->expense_amount }}</td>
            </tr>
        @empty
            <tr>
                <th colspan="8">
                    <span><strong>Data Not Match!</strong></span>
                </th>

            </tr>
        @endforelse

    </tbody>
    <tfoot>

    </tfoot>
</table> --}}

<div class="col-md-12" id="report_table">
    <h2 class="text-center">Balance Report</h2>
    <div class="text-center">
        <strong>Date from : </strong> {{ $data['search_data']['start_date']}} ||
        <strong>Date To : </strong> {{ $data['search_data']['end_date']}}
        @if ( $data['search_data']['warehouse'] != null )
            || <strong> Wrehouse : </strong> {{ $data['search_data']['warehouse']}}
        @endif
    </div><br>
    <table class="table table-bordered table-hover table-striped reports-table">

        <thead>
            <tr>
                <th>Sl</th>
                <th>Date</th>
                <th>Head</th>
                <th>Income</th>
                <th>Expense</th>
                <th>Sale Profit</th>

            </tr>
        </thead>
        <tbody id="report_list">
            @php
                $total_expense = 0;
                $totalIncome = 0;
                $totalProfit = 0;
            @endphp
            @forelse ($data['report_data'] as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item['head'] == 'sale' ? $item['sale_date'] : $item->expense_date ?? $item->income_date }}
                    </td>
                    <td>{{ $item['head'] ? $item['head'] : $item->sourceName->item_name }}</td>
                    <td>{{ $item->income_amount ?? '' }}</td>
                    <td>{{ $item->expense_amount ?? '' }}</td>
                    <td>{{ $item['profit'] ?? '' }}</td>
                </tr>
                @php
                    $total_expense = $total_expense + ($item->expense_amount ?? 0);
                    $totalIncome = $totalIncome + ($item->income_amount ?? 0);
                    $totalProfit = $totalProfit + ($item['profit'] ?? 0);
                @endphp
            @empty
                {{-- <tr>
                    <th colspan="8" class="text-center">
                        <span class="text-danger"><strong>Data Not Match!</strong></span>
                    </th>

                </tr> --}}
            @endforelse
            <tr>
                <td class="text-right"><b>Total :</b></td>
                <td class="text-right">&nbsp;</td>
                <td class="text-right">&nbsp;</td>
                <td class="text-left">
                    <span class="text-danger"><strong><b>{{ $totalIncome }}</b></strong></span>
                </td>
                <td class="text-left">
                    <span class="text-danger"><strong><b>{{ $total_expense }}</b></strong></span>
                </td>
                <td class="text-left">
                    <span class="text-danger"><strong><b>{{ $totalProfit }}</b></strong></span>
                </td>

            </tr>
        </tbody>
        <tfoot>

        </tfoot>
    </table>


    <table class="table table-bordered table-hover table-striped reports-table">
        <thead>
            <tr>
                <th>Total Income</th>
                <th>Total Expense</th>
                <th>Balance</th>
            </tr>
        </thead>
        <tbody>
            <tr class="text-center">
                <td>{{ $totalIncome + $totalProfit }}</td>
                <td>{{ $total_expense }}</td>
                <td>{{ $totalIncome + $totalProfit - $total_expense }}</td>
            </tr>
        </tbody>
    </table>
</div>
