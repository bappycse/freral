<form action="{{ route('admin.categories.update', $cat->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3">
        <div class="row">
            <div class="col-md-6">
                <div class="md-form mb-5">
                    <label data-error="wrong" data-success="right" for="code">Code</label>
                    <input type="text" id="code" value="{{ $cat->code }}" name="code" class="form-control validate"
                        value="">
                    @error('name')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="name">Category Name<span
                            style="color: red">*</span></label>
                    <input type="text" name="name" value="{{ $cat->name }}" id="update_name" class="form-control validate">
                    @error('name')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="slug">Slug<span
                            style="color: red">*</span></label>
                    <input type="text" name="slug" value="{{ $cat->slug }}" id="update_slug" class="form-control validate">
                    @error('slug')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    <div class="error-msg" id="update_slug_error"></div>
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="meta_title">Meta Title<span
                        style="color: red">*</span></label>
                    <input type="text" name="meta_title" value="{{ $cat->meta_title }}" id="meta_title"
                        class="form-control validate" required>
                    @error('meta_title')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="meta_keyword">Meta Keyword <span
                        style="color: red">*</span></label>
                    <input type="text" name="meta_keyword" value="{{ $cat->meta_keyword }}" id="meta_keyword"
                        class="form-control validate" required>
                    @error('meta_keyword')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="meta_description">Meta Description</label>
                    <input type="text" name="meta_description" value="{{ $cat->meta_description }}"
                        id="meta_description" class="form-control validate">
                    @error('meta_description')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

            </div>
            <div class="col-md-6">
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="parent_id">Parent Category</label>
                    <select name="parent_id" id="update_parent_cateory" class="form-control">
                        <option value="">Select Category</option>

                        @forelse($parent_categories as $category)
                            @if($category->parent_id == $category->id)
                                <option selected value="{{ $category->id }}"> {{ Str::upper($category->name) }}</option>
                            @else
                            <option  value="{{ $category->id }}"> {{ Str::upper($category->name) }}</option>
                            @endif
                            @forelse($category->subcategories as $subcategory)
                                @if($subcategory->id == $category->id)
                                <option selected value="{{ $subcategory->id }}">--{{ $subcategory->name }}</option>
                                @else
                                <option  value="{{ $subcategory->id }}">--{{ $subcategory->name }}</option>
                                @endif
                                @empty
                            @endforelse

                        @empty
                        @endforelse

                    </select>

                </div>
                
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="parent_id">Top Menu<span
                        style="color: red">*</span></label>
                    <select id="top_menu" name="top_menu" class="form-control" required>
                        <option value="0" selected>No</option>
                        <option value="1">Yes</option>
                    </select>
                </div>

                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="cover_photo_description">Cover
                        Description</label>
                    <input type="text" name="cover_photo_description" value="{{ $cat->cover_photo_description }}"
                        id="cover_photo_description" class="form-control validate">
                </div>

                <div class="md-form mb-4">
                    <label for="cover_photo">Cover Photo</label>
                    <input type="file" id="cover_photo" name="cover_photo" class="form-control">
                    <div class="mt-2">
                        <img src="{{ @App::make('url')->to('/') . $cat->cover_photo }}" width="100"
                            class="img-fluid img-thumbnail">

                    </div>
                    <div class="md-form mb-4">
                        <label data-error="wrong" data-success="right" for="banner_photo_description">Banner
                            Description</label>
                        <input type="text" name="banner_photo_description"
                            value="{{ $cat->banner_photo_description }}" id="banner_photo_description"
                            class="form-control validate">
                    </div>
                    <label for="banner_photo">Banner Photo</label>
                    <input type="file" id="banner_photo" name="banner_photo" class="form-control">
                    <div class="mt-2">
                        <img src="{{ @App::make('url')->to('/') . $cat->banner_photo }}" width="100"
                            class="img-fluid img-thumbnail">

                    </div>
                   
                </div>

            </div>

        </div>

    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update Category</button>
    </div>

</form>

<script>
    $(document).ready(function() {
        $('#update_parent_cateory').select2({
            dropdownParent: $('#modalEditForm')
        });
    });
    $("#update_name").keyup(function() {
            // alert('OK');
            var Text = $(this).val();
            Text = Text.toLowerCase();
            Text = Text.replace(/[^a-zA-Z0-9]+/g, '-');

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.data') }}",
                data: {
                    table_name: 'categories',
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
                    table_name: 'categories',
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
                        $("#update_slug_error").html(' ');
                    } else {

                        $("#update_slug_error").html('<b style="color:red;">' + Text +
                            '</b> has already been used<br/>');
                    }

                }
            });

        });
</script>