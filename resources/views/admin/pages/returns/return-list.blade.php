@forelse ($order_details as $item)
    <tr id="rowId_{{ $item['product_id'] }}">
        <th class="col-md-4">
            <strong>Name: </strong>{{ $item['product_name'] }}
            <br>SKU: {{ $item['product_sku'] }}
            <input type="hidden" name="product_id[]" id="productId_" value="{{ $item['product_id'] }}">
            <input type="hidden" name="product_name[]" value="{{ $item['product_name'] }}">
            <input type="hidden" name="product_sku[]" value="{{ $item['product_sku'] }}">
            <input type="hidden" name="product_type[]" value="{{ $item['product_type'] }}">
            <input type="hidden" name="brand_id[]" value="{{ $item['brand_id'] }}">
            <input type="hidden" name="product_size_id[]" value="{{ $item['product_size_id'] }}">
            <input type="hidden" name="product_color_id[]" value="{{ $item['product_color_id'] }}">
        </th>
        <th class="col-md-1 text-center">
            {{ $item['cost_price'] }}
            <input type="hidden" name="cost_price[]" value="{{ $item['cost_price'] }}">
        </th>
        <th class="col-md-1 text-center">
            {{ $item['unit_price'] }}
            <input type="hidden" name="unit_price[]" value="{{ $item['unit_price'] }}">
        </th>
        <th class="col-md-1 text-center">
            {{ $item['unit_discount'] }}
            <input type="hidden" name="unit_discount[]" id="unit_discount_{{ $item['product_id'] }}" value="{{ $item['unit_discount'] }}">
        </th>
        <th class="col-md-1 text-center">
            {{ $item['price'] }}
            <input type="hidden" name="price[]" id="price_{{ $item['product_id'] }}" value="{{ $item['price'] }}">
        </th>
        <th class="col-md-1 text-center">
            <input type="number" name="quantity[]" id="quantity_{{ $item['product_id'] }}" onKeyup="count_return_total({{ $item['product_id'] }})" onClick="count_return_total({{ $item['product_id'] }})"  value="{{ $item['quantity'] }}" min="1" max="" 
                class="form-control">
        </th>
        <th class="col-md-1 text-center" id="totalDiscount_{{ $item['product_id'] }}">
            {{ $item['total_discount'] }}
            <input type="hidden" name="total_discount[]" id="total_discount_{{ $item['product_id'] }}" value="{{ $item['total_discount'] }}">
        </th>
        <th class="text-center"  id="subTotal_{{ $item['product_id'] }}">
            {{ $item['total_amount'] }}
            <input type="hidden" class="subTotal" name="total_amount[]" id="total_amount_{{ $item['product_id'] }}" value="{{ $item['total_amount'] }}">
        </th>
        <th style="width: 30px !important; text-align: center;">
           <i onClick="deleteRow({{ $item['product_id'] }})" class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);"></i>
        </th>
    </tr>

@empty
@endforelse
