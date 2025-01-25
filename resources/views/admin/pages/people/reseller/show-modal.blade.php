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
				@foreach ($orderDetails as $orderDetail)
					<tr>
						<td>{{ $loop->iteration }}</td>
						<td>{{ $orderDetail->product_order_id }}</td>
						<td>{{ $orderDetail->product_name }}</td>
						<td>{{ $orderDetail->product_sku }}</td>
						<td>{{ $orderDetail->price }}</td>
						<td>{{ $orderDetail->quantity }}</td>
						<td>{{ $orderDetail->total_amount }}</td>
					</tr>
				@endforeach
			</tbody>
		</table>
                    
</div>
