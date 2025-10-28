<h3><b>{{ $result->name }}</b></h3>
<div class="row">
    <div class="col-xs-5">
        @if ($result->productImages->isNotEmpty())
            <img id="pr-image" src="{{ @App::make('url')->to('/') . '/' .$result->productImages[0]->image }}"
                alt="Product-Image" class="img-responsive img-thumbnail">
        @endif
        <div id="multiimages" class="padding10">
            @forelse ($result->productImages as $item)
                <a href="{{ @App::make('url')->to('/') . '/' .$item->image }}" data-toggle="lightbox">
                    <img src="{{ @App::make('url')->to('/') . '/' .$item->image }}" alt=""
                        style="width:50px; height:50px;">
                </a>
            @empty
            @endforelse

            <div class="clearfix"></div>
        </div>
    </div>
    <div class="col-xs-7">
        <div class="table-responsive">
            <table class="table table-borderless table-striped dfTable table-right-left">
                <tbody>
                    <tr>
                        <td style="background-color:#FFF; text-align:right">Barcode</td>
                        <td style="background-color:#FFF; font-weight:100">QRcode</td>
                    </tr>
                    <tr>
                        @php
                            $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                        @endphp
                        <td style="width:30%;">
                            {!! $generator->getBarcode($result->sku, $generator::TYPE_CODE_128, 1, 50) !!}
                        </td>
                        <td style="width:70%;">
                            {!! QrCode::size(100)->generate(route('admin.product.all_details', $result->id)) !!}
                        </td>
                    </tr>
                    <tr>
                        <td>Type</td>
                        <td>Standard</td>
                    </tr>
                    <tr>
                        <td>Name</td>
                        <td>{{ $result->name }}</td>
                    </tr>
                    <tr>
                        <td>SKU</td>
                        <td>{{ $result->sku }}</td>
                    </tr>
                    <tr>
                        <td>Brand</td>
                        <td>{{ $result->brand ? $result->brand->brand_name : '' }}</td>
                    </tr>
                    <tr>
                        <td>Categories</td>
                        <td>
                            @forelse ($result->categories as $item)
                                @if ($item->parent)
                                    {{ $item->parent->name }},
                                @endif
                            @empty
                                Category Not Found!
                            @endforelse
                        </td>
                    </tr>
                    <tr>
                        <td> Sub Categories</td>
                        <td>
                            @forelse ($result->categories as $item)
                                {{ $item->name }},
                            @empty
                                Category Not Found!
                            @endforelse

                        </td>
                    </tr>

                    <tr>
                        <td>Unit</td>
                        <td>{{ $result->unit ? $result->unit->name : 'Unit Not Found!' }}</td>
                    </tr>
                    <tr>
                        <td>Last Purchase Cost</td>
                        <td>
                            <strong>
								@if($result->last_cost_price=='' || $result->last_cost_price==0.00)
									{{ $result->cost_price }}
								@else
								{{ $result->last_cost_price }}
								@endif
							</strong>
                        </td>
                    </tr>
                    <tr>
                        <td>Avg Cost</td>
                        <td>
                            <strong> {{ $result->cost_price }} </strong>
                        </td>
                    </tr>
					<tr>
                        <td>Whole Sale price</td>
                        <td>
                            <strong> {{ $result->wholesale_price }} </strong>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>
    <div class="clearfix"></div>
    <div class="col-xs-12">
        <div class="row">
            <div class="col-xs-5">

                <h3 class="bold">Warehouse Quantity</h3>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-condensed warehous-info-table three-columns">
                        <thead>
                            <tr>
                                <th>Warehouse</th>
                                <th>Quantity</th>
                                <th>SH Price</th>
                                <th>SH Offer</th>
                                <th>EU&nbsp;Price</th>
                                <th>EU Offer</th>
                                <th>Offer Start Date</th>
                                <th>Offer End Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($result->productPrices as $item)
                                @if ($item->warehouse)
                                    <tr>
                                        <td>{{ ucfirst($item->warehouse->name) }}</td>
                                        <td class="text-center"><strong>{{ $item->quantity }}</strong></td>
                                        <td class="text-center"><strong>{{ $item->price }}</strong></td>
                                        <td class="text-center">
                                            <strong>{{ $item->offer_price ? $item->offer_price : '' }}</strong>
                                        </td>
                                        <td class="text-center"><strong>{{ $item->price_2 }}</strong></td>
                                        <td class="text-center">
                                            <strong>{{ $item->offer_price_2 ? $item->offer_price_2 : '' }}</strong>
                                        </td>
                                        <td class="text-center">
                                            <strong> {{ $item->offer_start_date_2 ? \Carbon\Carbon::parse($item->offer_start_date_2)->format('d-m-Y') : '' }}</strong>
                                        </td>
                                        <td class="text-center">
                                            <strong> {{ $item->offer_end_date_2 ? \Carbon\Carbon::parse($item->offer_end_date_2)->format('d-m-Y') : '' }}</strong>
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                Product Price Not Found!
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-xs-7">
            </div>
        </div>
    </div>

    <div class="col-xs-12"></div>
</div>

<div class="buttons">
    <div class="btn-group btn-group-justified">
        <div class="btn-group">
            <a href="#" class="tip btn btn-primary" title="" data-original-title="Print Barcode/Label">
                <i class="fa fa-print"></i>
                <span class="hidden-sm hidden-xs">Print Barcode/Label</span>
            </a>
        </div>
        <div class="btn-group">
            <a href="#" class="tip btn btn-primary" title="" data-original-title="PDF">
                <i class="fa fa-download"></i>
                <span class="hidden-sm hidden-xs">PDF</span>
            </a>
        </div>
        @can('products-edit')
        <div class="btn-group">
            <a href="{{ $result->product_type == '1' ? route('admin.products.edit', $result->id) : route('admin.group-products.edit', $result->id) }}"
                class="tip btn btn-warning tip" title="" data-original-title="Edit Product">
                <i class="fa fa-edit"></i>
                <span class="hidden-sm hidden-xs">Edit</span>
            </a>
        </div>
        @endcan
        @can('products-delete')
        <div class="btn-group">
            <a href="#" class="tip btn btn-danger" data-original-title="Delete Product"
                onclick="
                var cnfrm = confirm('Are you sure you want to delete this record?');
                if(cnfrm){
                event.preventDefault();
                document.getElementById('delete-form-{{ $result->id }}').submit();
                }">
                <i class="fa fa-trash-o"></i>
                <span class="hidden-sm hidden-xs">Delete</span>
            </a>
            <form method="POST" id="delete-form-{{ $result->id }}"
                action="{{ route('admin.products.destroy', [$result->id]) }}">
                {{ csrf_field() }}
                <input type="hidden" name="_method" value="DELETE">
            </form>
        </div>
        @endcan
    </div>
</div>

<style>
    .warehous-info-table th,
    .warehous-info-table td {
        text-align: center;
        width: calc(100% / 6); /* 6 columns → 100/6 = ~16.66% */
        white-space: nowrap;   /* prevents text wrapping */
    }
</style>
