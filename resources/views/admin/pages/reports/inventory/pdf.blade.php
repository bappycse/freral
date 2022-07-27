<link href="{{ public_path('admin/styles/pdf/pdf.css') }}" rel="stylesheet">

<div class="row">
    <div class="col-lg-12">
        <div class="table-responsive">
            <table class="inventory_summary_table" style="font-size: 10px">
                <thead>
                    <tr>
                        <th colspan="2">
                            @if ($data['warehouse'] != 'All')
                                Warehouse: {{ ucfirst($data['warehouse']->name) }}
                            @else
                                Warehouse: All
                            @endif
                        </th>
                        <th colspan="5">
                            Low Inventory
                        </th>
                        <th colspan="3">
                            Date: {{ date('Y-m-d H:m A') }}
                        </th>
                    </tr>

                    <tr>
                        <th  style="padding: 0px">SL</th>
                        <th  style="padding: 0px">SKU</th>
                        <th  style="padding: 0px">Name</th>
                        <th  style="padding: 0px">Sale Price</th>
                        <th  style="padding: 0px">Cost Price</th>
                        <th  style="padding: 0px">Quantity</th>
                        <th  style="padding: 0px">Total Cost</th>
                    </tr>
                </thead>
                @php
                    $total_quantity = 0;
                    $total_price = 0;
                @endphp
                <tbody>
                    @foreach ($data['products'] as $item)
                        <tr>
                            <td style="padding: 0px">{{ $loop->iteration }}</td>
                            <td style="padding: 0px">{{ $item->product->sku }}</td>
                            <td style="padding: 0px">
                                {{ $item->product->name }}
                                {{ $item->product->brand ? $item->product->brand->brand_name : '' }} <br>
                                {{ $item->product->productColor ? $item->product->productColor->name : '' }} <br>
                                {{ $item->product->productSize ? $item->product->productSize->name : '' }}
                            </td>
                            <td style="padding: 0px">{{ $item->price }}</td>
                            <td style="padding: 0px">{{ $item->product->cost_price }}</td>
                            <td style="padding: 0px">{{ $item->quantity }}</td>
                            <td style="padding: 0px">{{ $item->product->cost_price * $item->quantity }}</td>
                        </tr>

                        @php
                            $total_quantity += $item->quantity;
                            $total_price += $item->quantity * $item->product->cost_price;
                        @endphp
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5"><strong>Total: </strong></th>
                        <th><strong>{{ $total_quantity }}</strong></th>
                        <th><strong>{{ $total_price }}</strong></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
