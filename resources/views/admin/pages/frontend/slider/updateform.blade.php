<form action="{{ route('admin.sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3 col-md-12">

        <div class="md-form mb-4">
            <label for="title1">Title 1</label>
            <input type="text" name="title" id="title1" value="{{ $slider->title }}" class="form-control validate"
                required>
        </div>
        <div class="md-form mb-4">
            <label for="photo_1">Image 1</label>
            <input type="file" id="photo_1" name="photo" class="form-control">
            <div class="mt-2">
                <img src="{{ asset('storage/images/slider') }}/{{ $slider->photo }}" width="100"
                    class="img-fluid img-thumbnail">

            </div>
        </div>
        <div class="md-form mb-4">
            <label for="url1">Link 1</label>
            <input type="text" name="url" id="url1" value="{{ $slider->url }}" class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label for="photo_alt1">Caption 1</label>
            <input type="text" name="photo_alt" id="photo_alt2" value="{{ $slider->photo_alt }}"
                class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label for="photo_description1">Description 1</label>
            <input type="text" name="photo_description" value="{{ $slider->photo_description }}" id="photo_description1"
                class="form-control validate" required>
        </div>

    </div>

    <div class="modal-footer">

        <div class="modal-footer d-flex justify-content-center">
            <button class="btn btn-primary">Add Slider</button>
        </div>
    </div>
</form>
