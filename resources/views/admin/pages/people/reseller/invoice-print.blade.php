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
        border: 1px solid #141414;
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
        border: 1px solid #141414;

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


    {{-- <div id="printableArea">
        <div class="col-md-4" style="text-align: left;">
            <h6>Date:{{ $invoice->date }} </h6>
        </div>
        <div class="col-md-4">

        </div>

        <div class="col-md-4" style="text-align: right;">
            Reseller Name: {{ strtoupper($invoice->reseller->name) }}<br>

           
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
    </div> --}}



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
        <table class="table table-bordered ">
            <thead class="head">
                <tr >
                    <th class="content">Sl</th>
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
</body>

</html>
