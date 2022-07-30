<link href="{{ public_path('admin/styles/pdf/bootstrap.min.css') }}" rel="stylesheet">
{{-- Asset For Black & White PDF  --}}
<link href="{{ public_path('admin/styles/pdf/pdf.css') }}" rel="stylesheet">
{{-- Asset For ColorFull PDF  --}}
{{-- <link href="{{ public_path('admin/styles/style.css') }}" rel="stylesheet"> --}}
<table class="table table-bordered table-hover table-striped">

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
</table>
