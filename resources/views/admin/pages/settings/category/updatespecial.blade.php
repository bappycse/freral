<form action="{{ route('admin.special_update', $special->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="modal-body mx-3">
        <div class="md-form mb-5">
            <label data-error="wrong" data-success="right" for="name">Name</label>
            <input type="text" id="name" value="{{ $special->name }}" name="name" class="form-control validate" value="">
        </div>
        <div class="md-form mb-4">
            <label for="special_category_image">Special Photo</label>
            <input type="file" id="special_category_image" name="special_category_image" class="form-control">
            <div class="mt-2">
                <img src="{{ @App::make('url')->to('/') . $special->special_category_image }}" width="100"
                    class="img-fluid img-thumbnail">
                   
            </div>
            
            <div class="md-form mb-4">
                <label data-error="wrong" data-success="right" for="special_status">Special Status</label>
                <select id="special_status" name="special_status" class="form-control">
                    <option value="0" {{ $special->status == 0 ? 'selected' : '' }}>No</option>
                    <option value="1" {{ $special->status == 1 ? 'selected' : '' }}>Yes</option>
                </select>
            </div>
        </div>

    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update</button>
    </div>

</form>
