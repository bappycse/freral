<div class="modal-header">
	<h4 class="modal-title w-100 font-weight-bold">Edit Order Address</h4>
	<button type="button" class="close" data-dismiss="modal" aria-label="Close">
		<span aria-hidden="true">&times;</span>
	</button>
</div>
<div class="modal-body mx-6">
	<p>Please update the information below. The field labels marked with * are required input fields.</p>
</div>
<form action="{{ route('admin.sales.orderaddressupdate', $result->id) }}" method="POST" enctype="multipart/form-data">
	@csrf

	<div class="modal-body">
		<div class="row">
			<div class="col-md-6">
				<div class="md-form mb-4">
					<label for="name">Name</label>
					<input type="text" name="name" id="name" class="form-control validate"
						placeholder="Name" value="{{ ucfirst($result->name) }}" required>
					
				</div>

				<div class="md-form mb-4">
					<label for="email">Email Address</label>
					<input type="email" name="email" id="email" class="form-control validate"
						placeholder="Email" value="{{ $result->email }}">
					<span id="email_error"></span>
					
				</div>
				<div class="md-form mb-4">
					<label for="phone">Phone</label>
					<input type="text" name="phone" id="phone" class="form-control validate"
						placeholder="Phone" value="{{ $result->phone }}" required>
					<span id="phone_error"></span>
					
				</div>
				

			</div>
			<div class="col-md-6">

				<div class="md-form mb-4">
					<label for="address">Address</label>
					<textarea name="address" id="address" Class="form-control validate" placeholder="Address" required>{{ $result->address }}</textarea>
					
				</div>
				
				<div class="md-form mb-4">
					<label for="district_id">District</label>
					<select class="form-control" name="district_id" id="orderdistrict_id"
						onChange="getorderArea();" required>
						<option value="">Select District</option>
						@foreach ($districts as $item)
							@if($result->district)
								@if($result->district->id==$item->id)
									<option selected value="{{ $item->id }}">{{ $item->district_name }}</option>
								@else
									<option value="{{ $item->id }}">{{ $item->district_name }}</option>
								@endif
							@else
								<option value="{{ $item->id }}">{{ $item->district_name }}</option>
							@endif
						@endforeach
					</select>
					
				</div>

				<div class="md-form mb-4">
					<label for="state">Area</label>
					<span id="orderar">
						<select class="form-control" id="area_id" name="area_name">
							<option value="">Select Area</option>
							@if($result->area)
								<option selected value="{{ $result->area->id }}">{{ $result->area->name }}</option>
							@else
								<option value="{{ $item->id }}">{{ $item->district_name }}</option>
							@endif
						</select>
					</span>
					<span id="orderarea"></span>
					
				</div>


			</div>
		</div>

	</div>

	<div class="modal-footer">
		<button class="btn btn-primary">Edit Order Address</button>
	</div>
</form>
