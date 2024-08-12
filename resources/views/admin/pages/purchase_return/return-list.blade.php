@forelse ($purchase_details as $item)
    @if ($item['quantity'] == 0)
    @else
        <tr id="rowId_{{ $item['product_id'] }}">
            <th onClick="productDetails({{ $item['product_id'] }})"
                data-toggle="modal" data-target="#modalDetails">
                {{ $item['product_sku'] }} - {{ $item['product_name'] }}
                <input type="hidden" name="product_id[]" id="productId_" value="{{ $item['product_id'] }}">
            </th>
            <th class="text-center">
                {{ $item['purchase_date'] }}
                <input type="hidden" name="purchase_date[]" id="purchase_date_{{ $item['product_id'] }}"
                    value="{{ $item['purchase_date'] }}">
            </th>
            <th class="text-center">
                {{ $item['expire_date'] }}
                <input type="hidden" name="expire_date[]" value="{{ $item['expire_date'] }}">
            </th>
            <th class="text-center">
                {{ $item['previous_average_cost'] }}
                <input type="hidden" name="previous_average_cost[]"
                    id="previous_average_cost_{{ $item['product_id'] }}"
                    value="{{ $item['previous_average_cost'] }}">
            </th>
            <th class="text-center">
                {{ $item['purchase_cost'] }}
                <input type="hidden" name="purchase_cost[]" value="{{ $item['purchase_cost'] }}">
            </th>
            <th class="text-center">
                <input type="number"  name="quantity[]" id="quantity_{{ $item['product_id'] }}" class="form-control"
                    min="0" max="{{ $item['max_qty'] }}" onKeyup="count_return_total({{ $item['product_id'] }})"
                    onChange="count_return_total({{ $item['product_id'] }})" value="{{ $item['quantity'] }}">
                    <small class="{{ $item['max_qty'] >= 1 ? '' : "text-danger"   }}">Now stock {{ $item['max_qty'] }}</small>
            </th>
            <th class="text-right" id="subTotal_{{ $item['product_id'] }}">
                {{ $item['total_cost'] }}
                <input type="hidden" class="subTotal" name="total_cost[]"
                    id="total_cost_{{ $item['product_id'] }}" value="{{ $item['total_cost'] }}">
            </th>
            <th style="width: 30px !important; text-align: center;">
                {{-- <i onClick="deleteRow({{ $item['product_id'] }})" class="fa fa-trash-o"
                    style="opacity:0.5; filter:alpha(opacity=50);"></i> --}}
                <input type="checkbox" {{ $item['max_qty'] >= 1 ? '' : 'disabled' }} name="delete_check[{{ $item['product_id'] }}]" id="delete_check_{{ $item['product_id'] }}" value="1" />

            </th>
        </tr>
    @endif
@empty
@endforelse

<script>
    function count_return_total(id) {
            setTimeout(() => {
                var quantity = $("#quantity_" + id + "").val();
                // console.log(quantity);
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.purchase.total_return_update') }}',
                    data: {
                        product_id: id,
                        return_quantity: quantity,
                    },
                    success: function(response) {
                    console.log('gg',response);

                        $('#tbody').html(response.html);
                        // console.log(response.html);
                        get_return_total_amount_quantity();
                    },
                    dataType: 'json',
                    maxResults: 10,
                    delay: 1000
                });
            }, 1000);
        }
        function get_return_total_amount_quantity() {
            $.ajax({
                type: "get",
                url: '{{ URL::route('admin.purchase.total_return') }}',
                data: {

                },
                success: function(result) {

                    console.log('gg',result);
                    
                    // alert(result.amount);
                    $("#totalReturnQuantity").html(result.quantity);
                    $("#grandTotalAmount").html(result.amount);

                    $("#total_return_quantity").val(result.quantity);
                    $("#grand_total_amount").val(result.amount);



                },
                dataType: 'json',
                maxResults: 10,
                delay: 100
            });
        }
</script>