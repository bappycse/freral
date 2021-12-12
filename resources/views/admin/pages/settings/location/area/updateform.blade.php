<form action="{{ route('admin.areas.update', $area->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3 col-md-12">

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="district_id">District Name</label>
            <select name="district_id" id="district_id" class="form-control" required>
                @foreach ($district as $item)
                <option value="{{ $item->id }}">{{ $item->district_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="name">Area Name</label>
            <input type="text" name="name" id="name" value="{{$area->name}}" class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="bn_name">Area Bangla Name</label>
            <input type="text" name="bn_name" id="bn_name" value="{{$area->bn_name}}" class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="url">Url</label>
            <input type="text" name="url" id="url" value="{{$area->url}}" class="form-control validate">
        </div>

    </div>
    <div class="modal-footer">

        <div class="modal-footer d-flex justify-content-center">
            <button class="btn btn-primary">Update Area</button>
        </div>
    </div>

</form>