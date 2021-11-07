<form action="{{ route('admin.social_events.update', $event->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3 col-md-12">

        <div class="md-form mb-4">
            <label for="name">Name </label>
            <input type="text" name="name" id="name" value="{{ $event->name }}" class="form-control validate"
                required>
        </div>
        <div class="md-form mb-4">
            <label for="image">Image</label>
            <input type="file" id="image" name="image" class="form-control">
            <div class="mt-2">
                <img src="{{ asset('storage/images/social_event') }}/{{ $event->image }}" width="100"
                    class="img-fluid img-thumbnail">

            </div>
        </div>
        <div class="md-form mb-4">
            <label for="url">Link</label>
            <input type="text" name="url" id="url" value="{{ $event->url }}" class="form-control validate" required>
        </div>
        

    </div>

    <div class="modal-footer">

        <div class="modal-footer d-flex justify-content-center">
            <button class="btn btn-primary">Update Slider</button>
        </div>
    </div>
</form>
