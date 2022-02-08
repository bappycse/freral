@foreach ($products as $product)
    <tr>
        <td class="">
            <div class="text-center">
                <div class="icheckbox_square-blue" style="position: relative;" aria-checked="false"
                    aria-disabled="false"><input class="checkbox multi-select input-xs" type="checkbox" name="val[]"
                        value="110"
                        style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;">
                    <ins class="iCheck-helper"
                        style="position: absolute; top: -20%; left: -20%; display: block; width: 140%; height: 140%; margin: 0px; padding: 0px; background: rgb(255, 255, 255) none repeat scroll 0% 0%; border: 0px none; opacity: 0;"></ins>
                </div>
            </div>
        </td>
        <td class="">
            <div class="text-center">
                <a href="{{ @App::make('url')->to('/') . '/storage' . $product->productImages[0]->image }}"
                    data-toggle="lightbox">
                    @if ($product->productImages)

                        <img src="{{ @App::make('url')->to('/') . '/storage' . $product->productImages[0]->image }}"
                            alt="" style="width:30px; height:30px;">
                        {{-- {{ asset('storage/images/brand') }}/{{ $brand->logo }} --}}
                    @endif
                </a>
            </div>
        </td>
        <td class="">{{ $product->sku }}</td>
        <td class="">{{ $product->name }}</td>
        <td class="">
            {{ $product->brand ? $product->brand->brand_name : '' }}</td>
        <td class="">{{ $product->categories[0]->name }}</td>
        <td class="">{{ $product->cost_price }}</td>

        <td class="">
            @php
                $total_qty = 0;
            @endphp
            @forelse ($product->productPrices as $item)
                <span>{{ $item->warehouse->name }}
                </span>: <b>{{ $item->quantity }}
                </b><br>
                @php
                    $total_qty += $item->quantity;
                @endphp
            @empty
                <span>Data Not Found!</span>
            @endforelse
        </td>
        <td class="text-center"><b>{{ $total_qty }}</b></td>


        {{-- {{ Str::limit($brand->logo_description, 50) }} --}}
        <td class="">
            <div class="text-center">
                <div class="text-center">
                    <a href="#" onclick="productDetails({{ $product->id }})" data-toggle="modal"
                        data-target="#modalDetails" class="tip" data-original-title="Details Product"><i
                            class="fa fa-file-text"></i>
                    </a>
                    <a href="{{ route('admin.sales.sales_search', $product->id) }}" class="tip"
                        data-original-title="Sale Details"><i class="fa fa-file"></i>
                    </a>
                    <a href="{{ route('admin.products.edit', $product->id) }}" class="tip"
                        data-original-title="Edit Product"><i class="fa fa-edit"></i>
                    </a>

                    <a class="" href="#" onclick="
                                                        var result = confirm('Are you sure you want to delete this record?');
                                                        if(result){
                                                        event.preventDefault();
                                                        document.getElementById('delete-form-{{ $product->id }}').submit();
                                                        }">
                        <i class="fa fa-trash-o"></i>
                    </a>
                    <form method="POST" id="delete-form-{{ $product->id }}"
                        action="{{ route('admin.products.destroy', [$product->id]) }}">
                        {{ csrf_field() }}
                        <input type="hidden" name="_method" value="DELETE">
                    </form>
                </div>
            </div>
        </td>
    </tr>
@endforeach
