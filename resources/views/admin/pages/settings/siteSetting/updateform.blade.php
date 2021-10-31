<form action="{{ route('admin.siteSettings.update', $siteSettings->id) }}" method="POST"
    enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3">
        @if ( $siteSettings->title )
            
     
        <div class="md-form mb-5">
            <label data-error="wrong" data-success="right" for="code">Title</label>
            <input type="text" id="title" value="{{ $siteSettings->title }}" name="title" class="form-control validate"
                value="">
        </div>
        @endif
        @if ($siteSettings->image)
            <label for="image">Image</label>
            <input type="file" id="image" name="image" value="{{ $siteSettings->image }}" class="form-control">
            <div class="mt-2">
                <img src="{{ asset('storage/images/setting') }}/{{ $siteSettings->image }}" width="100"
                    class="img-fluid img-thumbnail">
            </div>
        @endif

        @if ($siteSettings->icon)
        <label for="icon">Icon</label>
        <input type="file" id="icon" name="icon" value="{{ $siteSettings->icon }}" class="form-control">
        <div class="mt-2">
            <img src="{{ asset('storage/images/icon') }}/{{ $siteSettings->icon }}" width="100"
                class="img-fluid img-thumbnail">
        </div>
        @endif

        @if ($siteSettings->url)
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="url">URL<span style="color: red">*</span></label>
            <input type="text" name="url" value="{{ $siteSettings->url }}" id="url" class="form-control validate">
        </div>
        @endif
        
        @if ($siteSettings->short_info)
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="short_info">Short Info<span
                    style="color: red">*</span></label>
            <input type="text" name="short_info" value="{{ $siteSettings->short_info }}" id="short_info"
                class="form-control validate">
        </div>
        @endif

    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update</button>
    </div>

</form>
