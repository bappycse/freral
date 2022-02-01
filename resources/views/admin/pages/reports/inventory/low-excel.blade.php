<style>
    table {
        border-collapse: collapse;
        border: 1px solid black;
    }
    thead {
        border: 1px solid black;
    }
    </style>
    <table class="table table-bordered table-hover table-striped reports-table">
        <thead>
            <tr>
                <th>SL</th>
                <th>SKU</th>
                <th>Name</th>
                <th>Color</th>
                <th>Size</th>
                <th>Brand</th>
                <th>Cost Price</th>
                <th>Quantity</th>
                <th>Total Cost</th>
            </tr>
        </thead>
        <tbody>
            @php
            $total_quantity = 0;
            $total_price = 0;
        @endphp
            @foreach ($products as $item)
    
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->product->sku }}</td>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->product->brand ? $item->product->brand->brand_name : '' }}</td>
                    <td>{{ $item->product->productColor ? $item->product->productColor->name : '' }}</td>
                    <td>{{ $item->product->productSize ? $item->product->productSize->name : '' }}</td>
                    <td>{{ $item->product->cost_price }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ $item->product->cost_price * $item->quantity }}</td>
                </tr>
    
                @php
                    $total_quantity += $item->quantity;
                    $total_price += $item->quantity * $item->product->cost_price;
                @endphp
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="7" class="text-right">Total:</th>
                <th class="text-right">{{ $total_quantity }}</th>
                <th class="text-right">{{ $total_price }}</th>
            </tr>
        </tfoot>
    </table>