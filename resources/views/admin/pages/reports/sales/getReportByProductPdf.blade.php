<link href="{{ public_path('admin/styles/style.css') }}" rel="stylesheet">
<style>
    .table {
        border-collapse: collapse;
    }

    .table td,
    .table th {
        padding: 2px;
    }

    .table tr:nth-child(even) {
        background-color: #ddd;
    }

    .text-center {
        text-align: center;
    }

    .text-right {
        text-align: right;
    }

    h2 {
        text-align: center;
    }
</style>
<div style="margin: 1rem">
    <h2 class="text-center">Sales Report by Single Product</h2><br>
    <table class="table table-bordered table-hover table-striped reports-table">
        <thead>
            <tr>
                <th>SL</th>
                <th>Order Id</th>
                <th>Name SKU</th>
                <th>Customer Name</th>
                <th>Brand</th>
                <th>Cost Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
        </thead>
        @php
            $total_quantity = 0;
            $total_amount = 0;
        @endphp
        <tbody>
            @foreach ($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @php
                            $extrastr = $item->id;
                            if (strlen($item->id) < 6) {
                                $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                        } @endphp
                        ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                    </td>
                    <td>{{ $item->product_sku }}--{{ $item->product_name }}</td>
                    <td>{{ $item->order->name }}</td>
                    <td>{{ $item->product->brand ? $item->product->brand->brand_name : '' }}</td>
                    </td>
                    <td class="text-right">{{ $item->product->cost_price }}</td>
                    <td class="text-right">{{ $item->quantity }}</td>
                    <td class="text-right">
                        {{ number_format($item->total_amount, 2) }}
                        @php
                            $total_amount += $item->total_amount;
                            $total_quantity += $item->quantity;
                        @endphp
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6" class="text-right">Total:</th>
                <th class="text-right">{{ number_format($total_quantity, 2) }}</th>
                <th class="text-right">{{ number_format($total_amount, 2) }}</th>
            </tr>
        </tfoot>
    </table>
</div>
