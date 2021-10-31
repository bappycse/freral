<form action="{{ route('admin.siteupdate', $siteSettings->id) }}" method="POST"
    enctype="multipart/form-data">
    @csrf
    <div class="modal-body mx-3">
        @if ( $siteSettings->title )
            
     
        <div class="md-form mb-5">
            <label data-error="wrong" data-success="right" for="code">Title</label>
            <input type="text" id="title" value="{{ $siteSettings->title }}" name="title" class="form-control validate"
                value="">
        </div>
        @endif
        

    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update</button>
    </div>

</form>
