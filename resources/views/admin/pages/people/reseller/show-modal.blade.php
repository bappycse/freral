<div id="printableArea">
    <div class="col-md-4">
        <h5>Date: {{ $invoice->date }}</h5>
    </div>
    <div class="col-md-4"></div>
    <div class="col-md-4">
        Reseller Name: {{ $invoice->reseller->name }}<br>
        Store Name: {{ $invoice->resellerStore->store_name }}<br>
        Phone: {{ $invoice->resellerStore->store_phone }}<br>
        Address: {{ $invoice->resellerStore->store_address }}<br><br>
    </div>

    {{-- Single table to display all orders --}}
    <table class="table table-bordered table-hover table-striped print-table order-table">
        <thead>
            <tr>
                <th>Sl</th>
                <th>Sales ID</th>
                <th>Product Name</th>
                <th>SKU</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total Amount</th>
            </tr>
        </thead>
        <tbody>
            @php $sl = 1; @endphp
            {{-- Loop through all grouped orders --}}
            @foreach ($groupedOrders as $sale_id => $orders)
                @foreach ($orders as $orderDetail)
                    <tr>
                        <td>{{ $sl++ }}</td>
                        <td>{{ $sale_id }}</td>
                        <td>{{ $orderDetail->product_name }}</td>
                        <td>{{ $orderDetail->product_sku }}</td>
                        <td>{{ $orderDetail->price }}</td>
                        <td>{{ $orderDetail->quantity }}</td>
                        <td>{{ $orderDetail->total_amount }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
</div>
