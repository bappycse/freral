<form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3 col-md-12">

        <div class="md-form mb-4">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" value="{{ $blog->title }}" class="form-control validate"
                required>
        </div>
        <div class="md-form mb-4">
            <label for="image">Image</label>
            <input type="file" id="image" name="image" class="form-control">
            <div class="mt-2">
                <img src="{{ @App::make('url')->to('/').'/storage'.$blog->image }}" width="100"
                    class="img-fluid img-thumbnail">

            </div>
        </div>
        <div class="md-form mb-4">
            <label for="url">Url</label>
            <input type="text" name="url" id="url" value="{{ $blog->url }}" class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label for="status">Status</label>
            <input type="text" name="status" id="status" value="{{ $blog->status }}" class="form-control validate" required>
        </div>

    </div>

        <div class="modal-footer d-flex justify-content-center">
            <button class="btn btn-primary">Update Blog</button>
        </div>
</form>
