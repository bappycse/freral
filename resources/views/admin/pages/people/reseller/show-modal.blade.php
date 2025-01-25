<div id="printableArea">
    <div class="col-md-4">
        <h5>Date:{{ $invoice->created_at }} </h5>
    </div>
    <div class="col-md-4">

    </div>

    <div class="col-md-4">
        Reseller Name: {{ $invoice->reseller->name }}<br>
        {{-- Reseller Phone: {{$invoice->reseller->phone}}<br> --}}
        Store Name: {{ $invoice->resellerStore->store_name }}<br>
        Phone: {{ $invoice->resellerStore->store_phone }}<br>
        Address: {{ $invoice->resellerStore->store_address }}<br><br>

    </div>
    @php
        $sale_ids = $invoice->sale_ids = explode(',', $invoice->sale_ids);
        $i = 0;
    @endphp
    @foreach ($sale_ids as $orders_ids)
        <table class="table table-bordered table-hover table-striped print-table order-table">
            <thead>
                <tr>
                    <th>Sl</th>
                    <th>Slaes</th>
                    <th>Warehouse</th>
                    <th>Quantity</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    @php
                        $orders = App\Models\ProductOrder::find($orders_ids);
                    @endphp
                    <td>{{ $i }}</td>
                    <td>{{ $orders->id }}</td>
                    <td>{{ $orders->warehouse->name }}</td>
                    <td>{{ $orders->total_qty }}</td>
                    <td>{{ $orders->total_amount }}</td>
                </tr>
                <tr>
                    <td colspan="5">
                        <table class="table table-bordered table-hover table-striped print-table order-table">
                            <thead>
                                <tr>
                                    <th>Sl</th>
                                    <th>Product Name</th>
                                    <th>Sku</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $orderDetails = App\Models\ProductOrderItem::where(
                                        'product_order_id',
                                        $orders->id,
                                    )->get();
                                @endphp
                                @foreach ($orderDetails as $orderDetail)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $orderDetail->product_name }}</td>
                                        <td>{{ $orderDetail->product_sku }}</td>
                                        <td>{{ $orderDetail->price }}</td>
                                        <td>{{ $orderDetail->quantity }}</td>
                                        <td>{{ $orderDetail->total_amount }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </td>

                </tr>

            </tbody>

        </table>
        @php
            $i++;
        @endphp
    @endforeach
</div>
