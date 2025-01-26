<form action="{{ route('admin.category.slider_update', $slider->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="modal-body mx-3">
        <div class="row">
            <div class="col-md-6">
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="name">
                        Category Name
                    </label>
                    <select name="category_id" id="category_id" class="form-control select2">
                        <option value="" selected disabled>Select Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id || $slider->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="image">Slider Image</label>
                    <input type="file" id="image" name="image" class="form-control validate">

                    @if ($slider->image)
                        <div class="mt-2">
                            <img src="{{ asset( $slider->image) }}" alt=" Image" class="img-fluid"
                            style="width:50px; height:50px;">
                        </div>
                    @endif
                   

                    @error('image')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>


                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="url">Slider
                        Url</label>
                    <input type="text" id="url" name="url" class="form-control"
                        value="{{ old('url', $slider->url) }}">
                </div>

            </div>

        </div>


    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update Slider Category</button>
    </div>
</form>
