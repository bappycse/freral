<form action="{{ route('admin.sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
        <div class="modal-body mx-3 col-md-12">
            <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="web_id">Web</label>
            <select name="web_id" class="form-control" id="">
                <option value="1" {{ $slider->web_id == 1 ? 'selected' : ''}}>Savershall</option>
                <option value="2" {{ $slider->web_id == 1 ? 'selected' : ''}}>Eurasia</option>
            </select>
        </div>
        <div class="md-form mb-4">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" value="{{ $slider->title }}" class="form-control validate"
                required>
        </div>
        <div class="md-form mb-4">
            <label for="photo">Image</label>
            <input type="file" id="photo" name="photo" class="form-control">
            <div class="mt-2">
                <img src="{{ @App::make('url')->to('/') . $slider->photo }}" width="100" class="img-fluid img-thumbnail">

            </div>
        </div>
        <div class="md-form mb-4">
            <label for="url">Link</label>
            <input type="text" name="url" id="url" value="{{ $slider->url }}" class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label for="photo_alt">Caption</label>
            <input type="text" name="photo_alt" id="photo_alt" value="{{ $slider->photo_alt }}"
                class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label for="photo_description">Description</label>
            <input type="text" name="photo_description" value="{{ $slider->photo_description }}"
                id="photo_description1" class="form-control validate">
        </div>

    </div>

    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update Slider</button>
    </div>
</form>
