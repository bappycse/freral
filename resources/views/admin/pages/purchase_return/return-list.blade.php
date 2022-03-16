@forelse ($purchase_details as $item)
    <tr id="rowId_{{ $item['product_id'] }}">
        <th class="col-md-4">
            <strong>Name: </strong>{{ $item['product_name'] }}
            <br>SKU: {{ $item['product_sku'] }}
            <input type="hidden" name="product_id[]" id="productId_" value="{{ $item['product_id'] }}">
        </th>
        <th class="col-md-1 text-center">
            {{ $item['purchase_date'] }}
            <input type="hidden" name="purchase_date[]" id="purchase_date_{{ $item['product_id'] }}" value="{{ $item['purchase_date'] }}">
        </th>
        <th class="col-md-1 text-center">
            {{ $item['expire_date'] }}
            <input type="hidden" name="expire_date[]" value="{{ $item['expire_date'] }}">
        </th>
        <th class="col-md-1 text-center">
            {{ $item['previous_average_cost'] }}
            <input type="hidden" name="previous_average_cost[]" id="previous_average_cost_{{ $item['product_id'] }}" value="{{ $item['previous_average_cost'] }}">
        </th>
        <th class="col-md-1 text-center">
            {{ $item['purchase_cost'] }}
            <input type="hidden" name="purchase_cost[]" value="{{ $item['purchase_cost'] }}">
        </th>
        <th class="col-md-1 text-center">
            <input type="number" name="quantity[]" id="quantity_{{ $item['product_id'] }}" onKeyup="count_return_total({{ $item['product_id'] }})" onClick="count_return_total({{ $item['product_id'] }})"  value="{{ $item['quantity'] }}" min="1" max="{{ $item['old_qty'] }}" 
                class="form-control">
        </th>
        <th class="text-right"  id="subTotal_{{ $item['product_id'] }}">
            {{ $item['total_cost'] }}
            <input type="hidden" class="subTotal" name="total_cost[]" id="total_cost_{{ $item['product_id'] }}" value="{{ $item['total_cost'] }}">
        </th>
        <th style="width: 30px !important; text-align: center;">
           <i onClick="deleteRow({{ $item['product_id'] }})" class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);"></i>
        </th>
    </tr>

@empty
@endforelse
