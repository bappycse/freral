@foreach ($data as $item)
<button id="" type="button" value=""
    title="" class="btn-prni btn-default product pos-tip">
    <img src="{{ $item->productImage->image }}"
        alt="product-image" class="img-rounded">
    <span>{{ $item->name }}</span>
</button>
@endforeach