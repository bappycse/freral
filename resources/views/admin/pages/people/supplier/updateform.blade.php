<form action="{{ route('admin.suppliers.update', $supplier->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3 col-md-6">
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="company">Company</label>
            <input type="text" id="company" name="company" value="{{$supplier->company}}" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="name">Name</label>
            <input type="text" name="name" id="name" value="{{$supplier->name}}" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="vat">VAT Number</label>
            <input type="text" name="vat" id="vat" value="{{$supplier->vat}}" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="gst">GST Number</label>
            <input type="text" name="gst" id="gst" value="{{$supplier->gst}}" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="email">Email</label>
            <input type="email" name="email" id="email" value="{{$supplier->email}}" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="phone">Phone</label>
            <input type="text" name="phone" id="phone" value="{{$supplier->phone}}" class="form-control validate">
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="address">Address</label>
            <input type="text" name="address" id="address" value="{{$supplier->address}}" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="city">City</label>
            <input type="text" name="city" id="city" value="{{$supplier->city}}" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="state">State</label>
            <input type="text" name="state" id="state" value="{{$supplier->state}}" class="form-control validate">
        </div>
    </div>

    <div class="modal-body mx-3 col-md-6">
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="postal">Postal Code</label>
            <input type="text" name="postal" id="postal" value="{{$supplier->postal}}" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="country">Country</label>
            <input type="text" name="country" id="country" value="{{$supplier->country}}" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="field_1">Supplier Custom Field 1</label>
            <input type="text" name="field_1" id="field_1" value="{{$supplier->field_1}}" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="field_2">Supplier Custom Field 2</label>
            <input type="text" name="field_2" id="field_2" value="{{$supplier->field_2}}" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="field_3">Supplier Custom Field 3</label>
            <input type="text" name="field_3" id="field_3" value="{{$supplier->field_3}}" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="field_4">Supplier Custom Field 4</label>
            <input type="text" name="field_4" id="field_4" value="{{$supplier->field_4}}" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="field_5">Supplier Custom Field 5</label>
            <input type="text" name="field_5" id="field_5" value="{{$supplier->field_5}}" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="field_6">Supplier Custom Field 6</label>
            <input type="text" name="field_6" id="field_6" value="{{$supplier->field_6}}" class="form-control validate">
        </div>
    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update</button>
    </div>

</form>
