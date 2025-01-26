<form action="{{ route('admin.category.slider_update', $slider->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="modal-body mx-3">
        <div class="row">
            <div class="col-md-6">
                {{-- <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="name">
                        Category Name
                    </label>
                    <select name="category_id" id="category_id" class="form-control ">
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
                </div> --}}

                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="name">Category Name</label>

                    <select name="category_id" id="edit_category_id" class="form-control">
                        <option value="" disabled>Select Category</option>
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
                            <img src="{{ asset($slider->image) }}" alt=" Image" class="img-fluid"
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

<script>
    $(document).ready(function() {
        // Initialize Select2 for the Edit Form
        function initializeEditSelect2() {
            $('#edit_category_id').select2({
                placeholder: "Select Category",
                allowClear: true,
                dropdownParent: $('#modalEditForm') // Attach dropdown to the modal
            });
        }

        // Call Select2 Initialization
        initializeEditSelect2();

        // When the modal is shown, ensure Select2 is reinitialized
        $('#modalEditForm').on('shown.bs.modal', function() {
            $('#edit_category_id').select2('destroy'); // Destroy any previous instances
            initializeEditSelect2(); // Reinitialize
        });

        // Handle category selection dynamically (if needed)
        $('#edit_category_id').on('change', function() {
            let selectedCategory = $(this).val(); // Get selected category value
            console.log("Selected Category ID:", selectedCategory);
            // Add any custom logic for handling the change here
        });
    });
</script>
