<form action="{{ route('admin.coupon.update', $coupon->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3">
        <div class="md-form mb-5">
            <label data-error="wrong" data-success="right" for="customer">Customer </label>
            <select name="customer" id="" class="form-control requried">
                <option value="">Select Customer</option>
                @forelse ($customers as $customer)
                    <option value={{ $customer->id }} {{ $customer->id == $coupon->customer_id ? 'selected' : '' }}>
                        {{ $customer->name }}</option>
                @empty
                @endforelse

            </select>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="cupon_number">Coupon Number</label>
            <input type="text" name="cupon_number" id="cupon_number" value="{{ $coupon->coupon_code }}"
                class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="start_date">Start Date</label>
            <input type="date" name="start_date" id="start_date" value="{{ $coupon->start_date }}"
                class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="expired_date">Expired Date</label>
            <input type="date" name="expired_date" id="expired_date" value="{{ $coupon->expired_date }}"
                class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="coupon_type">Coupon Type</label>
            <select name="coupon_type" id="" class="form-control validate">
				@if($coupon->coupon_type=='flate')
					<option value="flate" selected>Flate</option>
				@else
					<option value="flate">Flate</option>
				@endif
				@if($coupon->coupon_type=='percentage')
					<option value="percentage" selected>Percentage</option>
				@else
					<option value="percentage">Percentage</option>
				@endif
				
				@if($coupon->coupon_type=='freeshipping')
					<option value="freeshipping" selected>Free Shipping</option>
				@else
					<option value="freeshipping">Free Shipping</option>
				@endif
                
            </select>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="value">Value</label>
            <input type="text" name="value" id="value" value="{{ $coupon->value }}"
                class="form-control validate" required>
        </div>
		<div class="md-form mb-4">
			<label data-error="wrong" data-success="right" for="value">Maximum Amount for Use</label>
			<input type="number" min="0" name="max_amount_use" id="max_amount_use" value="{{ $coupon->max_amount_use }}" class="form-control validate">
		</div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="max_use">Max Use</label>
            <input type="text" name="max_use" id="max_use" value="{{ $coupon->max_use }}"
                class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="number_of_time_used">Max of Time of Used</label>
            <input type="text" name="number_of_time_used" value="{{ $coupon->number_of_time_used }}"
                id="number_of_time_used" class="form-control validate" required>
        </div>
    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update</button>
    </div>

</form>
