<form action="{{ route('admin.sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')


    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">

                <p class="introtext">Please update the information below. The field labels marked with * are
                    required input fields.
                </p>

                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="title1">Title</label> 1
                            <input type="text" name="title" id="title1" value="{{ $slider->title }}" class="form-control validate" required>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <label for="photo_1">Image</label>
                        <input type="file" id="photo_1" name="photo" class="form-control">
                        <div class="mt-2">
                            <img src="{{ asset('storage/images/slider') }}/{{ $slider->photo }}" width="100"
                                class="img-fluid img-thumbnail">

                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="url1">Link</label> 1
                            <input type="text" name="url" id="url1" value="{{ $slider->url }}" class="form-control validate" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="photo_alt1">Caption</label> 1
                            <input type="text" name="photo_alt" id="photo_alt2" value="{{ $slider->photo_alt }}" class="form-control validate" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="photo_description1">Description</label> 1
                            <input type="text" name="photo_description" id="photo_description1" value="{{ $slider->photo_description }}" class="form-control validate" required>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>

    <div class="modal-footer d-flex justify-content-center">
        <input type="submit" name="update" value="Update" class="btn btn-primary">
    </div>
</form>
