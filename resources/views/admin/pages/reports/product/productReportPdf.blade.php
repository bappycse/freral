<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center">Product Quantity Alert Report</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Sl</th>
                <th>Image</th>
                <th>Product Sku</th>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Alert Qty</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($data as $item)
            @if (isset($item['prs_item']['total_purchase']))

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <div class="text-center">
                            @if ( count($item['product_images']) > 0  )
                                <a href="{{ @App::make('url')->to('/') . $item['product_images'][0]['image'] }}"
                                    data-toggle="lightbox">
                                    <img src="{{ @App::make('url')->to('/') . $item['product_images'][0]['image'] }}"
                                        alt="" style="width:30px; height:30px;">
                                    {{-- {{ asset('storage/images/brand') }}/{{ $brand->logo }} --}}
                                </a>
                            @endif
                        </div>
                    </td>
                    <td>{{ $item['sku'] }}</td>
                    <td style="width: 30%">{{ $item['name'] }}</td>
                    <td>
                        @forelse ($item['product_prices'] as $p)
                            @if ($p['warehouse'])
                                @if ($item['stock_aleart'] >= $p['quantity'])
                                    <span style="color:crimson">
                                        <span>{{ ucfirst($p['warehouse']['name']) }}
                                        </span>:
                                        <b>{{ $p['quantity'] }}</b>
                                    </span><br>
                                @else
                                    <span>
                                        <span>{{ ucfirst($p['warehouse']['name']) }}
                                        </span>:
                                        <b>{{ $p['quantity'] }}</b>
                                    </span><br>
                                @endif
                            @endif

                        @empty
                            <span>Data Not Found!</span>
                        @endforelse
                    </td>
                    <td class="text-center">
                        {{ $item['stock_aleart'] }}
                    </td>
                </tr>
                @endif
            @endforeach
        </tbody>
    </table>
</div>
