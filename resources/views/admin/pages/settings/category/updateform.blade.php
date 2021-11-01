<form action="{{ route('admin.categories.update', $cat->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3">
        <div class="md-form mb-5">
            <label data-error="wrong" data-success="right" for="code">Code</label>
            <input type="text" id="code" value="{{ $cat->code }}" name="code" class="form-control validate" value="">
            @error('name')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="name">Name<span style="color: red">*</span></label>
            <input type="text" name="name" value="{{ $cat->name }}" id="name" class="form-control validate">
            @error('name')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="slug">Slug<span style="color: red">*</span></label>
            <input type="text" name="slug" value="{{ $cat->slug }}" id="slug" class="form-control validate">
            @error('slug')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="cover_photo_description">Description</label>
            <input type="text" name="cover_photo_description" value="{{ $cat->cover_photo_description }}"
                id="cover_photo_description" class="form-control validate">
        </div>

        <div class="md-form mb-4">

            {{-- <label data-error="wrong" data-success="right" for="form2">Image</label>
                            <input type="file" name="image" class="form-control"> --}}
            <label for="cover_photo">Cover Photo</label>
            <input type="file" id="cover_photo" name="cover_photo" class="form-control">
            <div class="mt-2">
                <img src="{{ asset('storage/images/category') }}/{{ $cat->cover_photo }}" width="100"
                    class="img-fluid img-thumbnail">

            </div>
            <div class="md-form mb-4">
                <label data-error="wrong" data-success="right" for="parent_id">Parent Category</label>
                <select id="parent_id" name="parent_id" class="form-control">
                    <option disabled selected>Select Category</option>
                    @foreach ($parent_categories as $parent_category)
                        <option value="{{ $parent_category->id }}">{{ $parent_category->name }}
                        </option>
                    @endforeach

                </select>
            </div>
        </div>

    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update</button>
    </div>

</form>
