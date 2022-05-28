<form action="{{ route('admin.warehouses.update', $warehouse->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

        <div class="modal-body mx-3">

            <div class="md-form mb-4">
                <label data-error="wrong" data-success="right" for="code">Code</label>
                <input type="text" id="code" name="code" id="code" class="form-control validate" value="{{$warehouse->code}}" required>
            </div>
            <div class="md-form mb-4">
                <label data-error="wrong" data-success="right" for="name">Name</label>
                <input type="text" name="name" id="name" class="form-control validate" value="{{$warehouse->name}}" required>
            </div>
            <div class="md-form mb-4">
                <label data-error="wrong" data-success="right" for="type">Price Group</label>
                <input readonly name="type" value="{{$warehouse->type}}" class="form-control validate">
            </div>
            <div class="md-form mb-4">
                <label data-error="wrong" data-success="right" for="type">Phone</label>
                <input type="text" name="type" value="" class="form-control validate">
            </div>
            <div class="md-form mb-4">
                <label data-error="wrong" data-success="right" for="type">Email</label>
                <input type="text" name="type" value="" class="form-control validate">
            </div>
            <div class="md-form mb-4">
                <label data-error="wrong" data-success="right" for="address">Address</label>
                <textarea name="address" id="address" style="min-width: 100%" class="form-control"></textarea>
            </div>
            <div class="md-form mb-4">
                <label for="map">Warehouse Logo</label>
                <input type="file" id="map" name="map" class="form-control">
            </div>

        </div>
        <div class="modal-footer d-flex justify-content-center">
            <button class="btn btn-primary">Update Warehouse</button>
        </div>
</form>