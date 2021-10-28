<form action="{{ route('admin.brands.update', $brand->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3">
        <div class="md-form mb-5">
            <label data-error="wrong" data-success="right" for="code">Code</label>
            <input type="text" id="code" name="code" class="form-control validate" value="">
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="name">Name<span
                    style="color: red">*</span></label>
            <input type="text" name="brand_name" value="{{$brand->brand_name}}" id="brand_name" class="form-control validate" required>
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="slug">Slug<span
                    style="color: red">*</span></label>
            <input type="text" name="slug" value="{{$brand->slug}}" id="slug" class="form-control validate" required>
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="description">Description</label>
            <input type="text" name="logo_description" value="{{$brand->logo_description}}" id="description" class="form-control validate">
        </div>

        <div class="md-form mb-4">

            {{-- <label data-error="wrong" data-success="right" for="form2">Image</label>
                            <input type="file" name="image" class="form-control"> --}}
            <label for="logo">Logo</label>
            <input type="file" id="logo" name="logo" class="form-control">
            <div class="mt-2">
                <img src="{{ asset('storage/images/brand') }}/{{ $brand->logo }}" width="100" class="img-fluid img-thumbnail">
                
            </div>
        </div>

    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update</button>
    </div>

</form>