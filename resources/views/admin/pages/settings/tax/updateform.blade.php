<form action="{{ route('admin.tax.update', $tax->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3">
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="name">Name</label>
            <input type="text" name="name" value="{{ $tax->name }}" id=""
                class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="code">Code</label>
            <input type="text" id="code" name="code" class="form-control validate" value="{{ $tax->code }}">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="rate">Rate</label>
            <input type="text" id="rate" name="rate" class="form-control validate" value="{{ $tax->rate }}">
        </div>
        <div class="md-form mb-4">
            <div class="md-form mb-4">
                <label data-error="wrong" data-success="right" for="type">Type </label>
                <select name="type" id="" class="form-control">
                    <option value="{{ $tax->type }}" {{ $tax->type == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="{{ $tax->type }}" {{ $tax->type == 'un_paid' ? 'selected' : '' }}>Un Paid</option>
                </select>
            </div>
            <div class="error-msg" id="slug_error"></div>
        </div>

    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update Tax Rate</button>
    </div>

</form>

<script>
</script>
