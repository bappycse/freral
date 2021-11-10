<label for="sub_category">Sub Category</label>

<select class="form-control" name="sub_category_id" id="sub_category" required>

    <option value="0">Single</option>
    @if ($subcategories)
        @foreach ($subcategories as $item)
        <option value="0">{{ $item->name }}</option>
        @endforeach
    @endif
   
</select>
