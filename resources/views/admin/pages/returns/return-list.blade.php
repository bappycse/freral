
@forelse ($order_details->order_items as $item)

<tr>
    <th class="col-md-4">{{ $item->product_name }}</th>
    <th class="col-md-2 text-center">{{ $item->product_sku }}</th>
    <th class="col-md-1 text-center">{{ $item->cost_price }}</th>
    <th class="col-md-1 text-center">{{ $item->price }}</th>
    <th class="col-md-1 text-center"><input type="number" name="quantity" value="{{ $item->quantity }}" min="0" max=""
            id="quantity_" class="form-control"></th>
    <th class="col-md-1 text-center" id="discount_">{{ $item->total_discount }}</th>
    <th class="text-center" id="subTotal_">{{ $item->total_amount }}</th>
    <th style="width: 30px !important; text-align: center;">
        <i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);"></i>
    </th>
</tr>

@empty
    
@endforelse