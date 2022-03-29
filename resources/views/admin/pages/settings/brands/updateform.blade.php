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
            <input type="text" name="brand_name" value="{{ $brand->brand_name }}" id="update_brand_name"
                class="form-control validate" required>
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="slug">Slug</label>
            <input type="text" name="slug" value="{{ $brand->slug }}" id="update_slug" class="form-control validate"
                required>
            <div class="error-msg" id="slug_error"></div>
        </div>

        <div class="md-form mb-4">
            <div class="row">
                <div class="col-md-6">
                    <label for="logo">Logo</label>
                    <input type="file" id="logo" name="logo" class="form-control">
                    <div class="mt-2">
                        <img src="{{ @App::make('url')->to('/') . $brand->logo }}" width="100"
                            class="img-fluid img-thumbnail">

                    </div>
                </div>
                <div class="col-md-6">
                    <label for="logo">Banner Photo</label>
                    <input type="file" id="banner" name="banner" class="form-control">
                    <div class="mt-2">
                        <img src="{{ @App::make('url')->to('/') . $brand->banner }}" width="100"
                            class="img-fluid img-thumbnail">

                    </div>
                </div>
            </div>
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="logo_description">Description</label>
            <textarea name="logo_description" id="logo_description" style="min-width: 100%"
                class="form-control">{{ $brand->logo_description }}</textarea>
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
                class="form-control validate">
            @error('meta_description')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update</button>
    </div>

</form>

<script>
    $("#update_brand_name").keyup(function() {
        // alert('OK');
        var Text = $(this).val();
        Text = Text.toLowerCase();
        Text = Text.replace(/[^a-zA-Z0-9]+/g, '-');

        $.ajax({
            type: "POST",
            url: "{{ route('admin.check.data') }}",
            data: {
                table_name: 'brands',
                colum_name: 'slug',
                colum_value: Text
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
            },
            success: function(res) {
                console.log(res);
                if (res == 0) {
                    $("#update_slug").val(Text);

                } else {

                    $("#update_slug").val(Text + '-' + Math.floor(Math.random() * 3) + 1);
                }

            }
        });

    });

    $("#update_slug").keyup(function() {
        var Text = $(this).val();
        Text = Text.toLowerCase();
        Text = Text.replace(/[^a-zA-Z0-9]+/g, '-');

        $.ajax({
            type: "POST",
            url: "{{ route('admin.check.data') }}",
            data: {
                table_name: 'brands',
                colum_name: 'slug',
                colum_value: Text
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
            },
            success: function(res) {
                console.log(res);
                if (res == 0) {
                    $("#update_slug").val(Text);
                    $("#slug_error").html(' ');
                } else {

                    $("#slug_error").html('<b style="color:red;">' + Text +
                        '</b> has already been used<br/>');
                }

            }
        });

    });
</script>
