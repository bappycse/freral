<form action="{{ route('admin.promo.update', $promoads->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body mx-3">
        <div class="md-form mb-5">
            <label data-error="wrong" data-success="right" for="web_id">Web</label>
            <select name="web_id" class="form-control" id="">
                <option value="1" {{ $promoads->web_id == 1 ? 'selected' : ''}}>Savershall</option>
                <option value="2" {{ $promoads->web_id == 2 ? 'selected' : ''}}>Eurasia</option>
            </select>
        </div>
        <div class="md-form mb-5">
            <label data-error="wrong" data-success="right" for="name">Name or Title</label>
            <input type="text" id="name" name="name" class="form-control validate" value="{{ $promoads->name }}">
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="url">URL</label>
            <input type="text" name="url" value="{{ $promoads->url }}" id="url" class="form-control validate" required>
        </div>


        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="short_description">Short Description</label>
            <textarea name="short_description" id="short_description" style="min-width: 100%"
                class="form-control">{{ $promoads->short_description }}</textarea>
        </div>


        <div class="md-form mb-4">
            <label for="image">Image</label>
            <input type="file" id="image" name="image" class="form-control">
            <div class="mt-2">
                <img src="{{ @App::make('url')->to('/') . $promoads->image }}" width="100"
                    class="img-fluid img-thumbnail">

            </div>
        </div>
        @if ($promoads->title_image)
            <div class="md-form mb-4">
                <label for="title_image">Title Image</label>
                <input type="file" id="title_image" name="title_image" class="form-control">
                <div class="mt-2">
                    <img src="{{ @App::make('url')->to('/') . $promoads->title_image }}" width="100"
                        class="img-fluid img-thumbnail">

                </div>
            </div>
        @endif
        {{-- <div class="md-form mb-4">
            <label for="title_image">Position</label>
           <select name="position" class="form-control">
               <option value="1">1</option>
               <option value="2">2</option>
               <option value="3">3</option>
               <option value="4">4</option>
               <option value="5">5</option>
               <option value="6">6</option>
               <option value="7">7</option>
               <option value="8">8</option>
           </select>
        </div> --}}
    </div>
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update</button>
    </div>

</form>
