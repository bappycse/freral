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
                <label data-error="wrong" data-success="right" for="phone">Phone</label>
                <input type="text" name="phone" value="{{ $warehouse->phone }}" class="form-control validate">
            </div>
            <div class="md-form mb-4">
                <label data-error="wrong" data-success="right" for="email">Email</label>
                <input type="text" name="email" value="{{ $warehouse->email }}" class="form-control validate">
            </div>
            <div class="md-form mb-4">
                <label data-error="wrong" data-success="right" for="address">Address</label>
                <textarea name="address" id="address" cols="30" rows="10"
                    style="width: 565px; height:148px;">{{ $warehouse->address }}</textarea>
            </div>
            <div class="md-form mb-4">
                <label for="map">Warehouse Image</label>
                <input type="file" id="photo" name="photo" class="form-control">
                <div class="mt-2">
                        <img src="{{ @App::make('url')->to('/') . $warehouse->photo }}" width="100"
                            class="img-fluid img-thumbnail">

                    </div>
            </div>

        </div>
        <div class="modal-footer d-flex justify-content-center">
            <button class="btn btn-primary">Update Warehouse</button>
        </div>
</form>