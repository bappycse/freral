@forelse ($singleProducts as $product)

    <tr>
        <td>
            <input type="checkbox" name="product_id[]" id="product" value="{{ $product->id }}">
        </td>
        <td>{{ $product->name }}</td>
        <td>{{ $product->sku }}</td>
        <td>{{ $product->brand->brand_name }}</td>
    </tr>

@empty
    <span>Data not Fund!</span>
@endforelse
