<link href="{{ public_path('admin/styles/pdf/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ public_path('admin/styles/style.css') }}" rel="stylesheet">
<h2 class="text-center">Sales Report by Item</h2>
<table class="table table-bordered table-hover table-striped reports-table">
    <thead>
        <tr>
            <th>SL</th>
            <th>Order Item</th>
            <th>Date</th>
            <th>Product Name</th>
            <th>Brand</th>
            <th>Warehouse</th>
            <th>Color</th>
            <th>Size</th>
            <th>Quantity</th>
            <th>Unit Price</th>
            <th>Discount</th>
            <th>Tax</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @php
            $quantity = null;
            $unit_price = null;
            $total_discount = null;
            $tax = null;
            $total_amount = null;
        @endphp
        @forelse ($data as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @php
                        $extrastr = $item->order->id;
                        if (strlen($item->order->id) < 6) {
                            $extrastr = substr('000000', 0, floor(6 - strlen($item->order->id)));
                    } @endphp
                    ORD-{{ date('Ymd', strtotime($item->order->order_date)) . '-' . $extrastr . $item->order->id }}
                </td>
                <td>{{ $item->created_at }}</td>
                <td>{{ $item->product_name }}</td>
                <td>
                    @if ($item->product)
                        {{ $item->product->brand ? $item->product->brand->brand_name : '' }}
                    @endif
                </td>
                <td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                <td>
                    @if ($item->product)
                        {{ $item->product->productColor ? $item->product->productColor->name : '' }}
                    @endif
                </td>
                <td>
                    @if ($item->product)
                        {{ $item->product->productSize ? $item->product->productSize->name : '' }}
                    @endif
                </td>
                <td class="text-right">
                    {{ $item->quantity }}
                    @php
                        $quantity += $item->quantity;
                    @endphp
                </td>
                <td class="text-right">
                    {{ $item->unit_price }}
                    @php
                        $unit_price += $item->unit_price;
                    @endphp
                </td>
                <td class="text-right">
                    {{ $item->unit_price }}
                    @php
                        $total_discount += $item->unit_price;
                    @endphp
                </td>
                <td class="text-right">
                    {{ $item->taxes_value }}
                    @php
                        $tax += $item->taxes_value;
                    @endphp
                </td>
                <td class="text-right">
                    {{ number_format($item->total_amount, 2) }}
                    @php
                        $total_amount += $item->total_amount;
                    @endphp
                </td>
            </tr>
        @empty
            <tr>
                <th class="text-center" colspan="13">Data Not Found</th>
            </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <th colspan="8">TOTAL</th>
            <th class="text-right">{{ $quantity }}</th>
            <th class="text-right">{{ number_format($unit_price, 2) }}</th>
            <th class="text-right">{{ number_format($total_discount, 2) }}</th>
            <th class="text-right">{{ number_format($tax, 2) }}</th>
            <th class="text-right">{{ number_format($total_amount, 2) }}</th>
        </tr>
    </tfoot>
</table>
