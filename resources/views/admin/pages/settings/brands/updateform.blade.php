<form action="{{ route('admin.brands.update', $brand->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3">
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="code">Code</label>
            <input type="text" id="code" name="code" class="form-control validate" value="{{ $brand->code }}">
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="brand_name">Name</label>
            <input type="text" name="brand_name" value="{{ $brand->brand_name }}" id="brand_name"
                class="form-control validate" required>
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="slug">Slug</label>
            <input type="text" name="slug" value="{{ $brand->slug }}" id="slug" class="form-control validate" required>
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="description">Description</label>
            <label data-error="wrong" data-success="right" for="logo_description">Description</label>
            <textarea name="logo_description" id="logo_description" style="min-width: 100%"
                class="form-control">{{ $brand->logo_description }}</textarea>
        </div>

        <div class="md-form mb-4">

            <label for="logo">Logo</label>
            <input type="file" id="logo" name="logo" class="form-control">
            <div class="mt-2">
                <img src="{{ @App::make('url')->to('/') . '/storage' . $brand->logo }}" width="100"
                    class="img-fluid img-thumbnail">

            </div>
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="meta_title">Meta Title</label>
            <input type="text" name="meta_title" value="{{ $brand->meta_title }}" id="meta_title"
                class="form-control validate" required>
            @error('meta_title')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="meta_keyword">Meta Keyword</label>
            <input type="text" name="meta_keyword" value="{{ $brand->meta_keyword }}" id="meta_keyword"
                class="form-control validate" required>
            @error('meta_keyword')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="meta_description">Meta Description</label>
            <input type="text" name="meta_description" value="{{ $brand->meta_description }}" id="meta_description"
                class="form-control validate" required>
            @error('meta_description')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update</button>
    </div>

</form>
