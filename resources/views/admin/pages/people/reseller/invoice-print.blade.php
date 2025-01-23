<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Invoice Print </title>
</head>
<style>
    .invoice {
        border: 1px solid #ccc;
        padding: 20px;
        margin-top: 50px;
    }

    .head {
        background-color: #428BCA;
        color: white;
        border-color: #357EBD;
        border-top: 1px solid #357EBD;
        text-align: center;
    }

    .table {
        width: 100%;
        margin-bottom: 20px;
        border: 1px solid #141414;
        padding: 5px;
        margin: 5px;
    }

    .content {
        text-align: center;
    }

    .second-head {
        /* background-color: #a6afb8;
        color: white;
        border-color: #7c7c7c; */
        border-top: 1px solid #696969;
        text-align: center;
    }

    .second-head th {
        text-align: center;
        border: 1px solid #141414;

    }

    .second-table {
        width: 100%;
        margin-bottom: 20px;
        border: 1px solid #141414;
        padding: 5px;
        margin: 5px;
    }

    .second-table td {
        text-align: center;
        padding: 5px;
        border: 1px solid #141414;
    }
</style>

<body>

    {{-- <div class="modal-body" id="printableArea">
        <div class="row">
            <div class="col-md-12">
                <div class="invoice">
                    <div class="invoice-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h3>{{ $invoice->reseller->name }}</h3>
                                <p>{{ $invoice->reseller->address }}</p>
                                <p>{{ $invoice->reseller->phone }}</p>
                            </div>
                            <div class="col-md-6 text-right">
                                <h3>Invoice</h3>
                                <p>Invoice No: {{ $invoice->invoice_no }}</p>
                                <p>Date: {{ $invoice->created_at->format('d-m-Y') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="invoice-body">
                        <table class="table table-bordered ">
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
                                @php
                                    $sale_ids = $invoice->sale_ids = explode(',', $invoice->sale_ids);
                                    $i = 0;
                                @endphp
                                @foreach ($sale_ids as $orders_ids)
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
                                            <table
                                                class="table table-bordered table-hover table-striped print-table order-table">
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
                                                            <td>{{ $orderDetail->product->name }}</td>
                                                            <td>{{ $orderDetail->product->sku }}</td>
                                                            <td>{{ $orderDetail->price }}</td>
                                                            <td>{{ $orderDetail->qty }}</td>
                                                            <td>{{ $orderDetail->total }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                    @php
                                        $i++;
                                    @endphp
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="invoice-footer">
                        <div class="row">
                            <div class="col-md-6">
                                <p>Subtotal: {{ $invoice->total_amount }}</p>
                                <p>Discount: {{ $invoice->discount }}</p>
                                <p>Shipping: {{ $invoice->shipping }}</p>
                                <p>Total: {{ $invoice->total_amount }}</p>
                            </div>
                            <div class="col-md-6 text-right">
                                <p>Payment: {{ $invoice->payment }}</p>
                                <p>Due: {{ $invoice->due }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    <div id="printableArea">
        <div class="col-md-4" style="text-align: left;">
            <h6>Date:{{ $invoice->date }} </h6>
        </div>
        <div class="col-md-4">

        </div>

        <div class="col-md-4" style="text-align: right;">
            Reseller Name: {{ strtoupper($invoice->reseller->name) }}<br>

            {{-- Reseller Phone: {{$invoice->reseller->phone}}<br> --}}
            Store Name: {{ strtoupper($invoice->resellerStore->store_name) }}<br>
            Phone: {{ $invoice->resellerStore->store_phone }}<br>
            Address: {{ $invoice->resellerStore->store_address }}<br><br>

        </div>
        @php
            $sale_ids = $invoice->sale_ids = explode(',', $invoice->sale_ids);
            $i = 0;
        @endphp
        @foreach ($sale_ids as $orders_ids)
            <table class="table table-bordered ">
                <thead class="head">
                    <tr>
                        <th>Sl</th>
                        <th>Slaes</th>
                        <th>Warehouse</th>
                        <th>Quantity</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody class="content">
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
                            <table class="table table-bordered second-table" style="padding-right: 10px;">
                                <thead class="second-head">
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

</body>

</html>
