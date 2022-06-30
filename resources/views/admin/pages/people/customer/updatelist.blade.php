 <select name="customer_id" id="customer_id"  class="form-control select">
     @foreach ($customers as $item)
         <option value="{{ $item->id }}">
             {{ $item->name }} - {{ $item->phone }}
         </option>
     @endforeach
 </select>
