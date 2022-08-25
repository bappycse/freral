@foreach ($data as $item)
<button id="product-1672645" type="button" value=""
    title="" class="btn-prni btn-default product pos-tip"
    data-container="body" data-original-title=""tabindex="-1">
    <img src="{{ $item->productImage->image }}"
        alt="product-image" class="img-rounded">
    <span>{{ $item->name }}</span>
</button>
@endforeach