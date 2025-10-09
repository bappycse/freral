<form action="{{ route('admin.resellers.update', $reseller->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')


    <div class="modal-body">
        <div class="row">
            <div class="col-md-6">
                <div class="md-form mb-6">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" value="{{ $reseller->name }}"
                           class="form-control validate" placeholder="Name" required>
                    @error('name')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="md-form mb-6">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" value="{{ $reseller->email }}"
                           class="form-control validate" placeholder="Email">
                    <span id="email_error"></span>
                    @error('email')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="md-form mb-6">
                    <label for="phone">Phone</label>
                    <input type="text" name="phone" id="phone" value="{{ $reseller->phone }}"
                           class="form-control validate" value="" placeholder="Phone" required>
                    <span id="phone_error"></span>
                    @error('phone')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="md-form mb-6">
                    <label for="nid_no">NID No</label>
                    <input type="text" name="nid_no" id="nid_no" value="{{ $reseller->nid }}"
                           class="form-control validate" value="" placeholder="NID no" required>
                    <span id="nid_no_error"></span>
                    @error('nid_no')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="md-form mb-4">
                    <label for="reseller_percentage">Reseller Percentage</label>
                    <input type="number" name="reseller_percentage" id="reseller_percentage"
                           value="{{ $reseller->reseller_percentage }}" class="form-control validate"
                           placeholder="Reseller Percentage" required>
                </div>
                <div class="md-form mb-6">
                    <label for="password">Password</label>
                    <input type="text" name="password" id="password" class="form-control validate" value=""
                           placeholder="Password">
                </div>

            </div>
            <div class="col-md-6">
                @php
                    $store = $reseller->resellerStores[0] ?? null; // Safely assign the first store or null
                @endphp

                @if ($store)
                    <div class="md-form mb-4">
                        <label for="address">Store Name</label>
                        <input type="text" name="store_name" id="store_name" value="{{ $store->store_name }}"
                               class="form-control validate" placeholder="Store Name" required>
                        @error('store_name')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="md-form mb-4">
                        <label for="district_id">Store Phone</label>
                        <input type="text" name="store_phone" id="store_phone" value="{{ $store->store_phone }}"
                               class="form-control validate" placeholder="Store Phone" required>
                        @error('store_phone')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="md-form mb-4">
                        <label for="district_id">Store Type</label>
                        <select class="form-control" name="store_type" id="store_type" required>
                            <option value="">Select Type</option>
                            <option value="1" {{ $store->store_type == 1 ? 'selected' : '' }}>Facebook</option>
                            <option value="2" {{ $store->store_type == 2 ? 'selected' : '' }}>Youtube</option>
                            <option value="3" {{ $store->store_type == 3 ? 'selected' : '' }}>Instagram</option>
                            <option value="4" {{ $store->store_type == 4 ? 'selected' : '' }}>Website</option>
                            <option value="5" {{ $store->store_type == 5 ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('store_type')
                        <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <!-- Other form fields for the store go here -->
                @else
                    <p>No store data available for this reseller.</p>
                @endif
                <div class="md-form mb-4">
                    <label for="district_id">Store Url</label>
                    <input type="text" name="store_url" id="store_url" Class="form-control validate"
                           placeholder="Store Url" required>
                    @error('store_phone')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="md-form mb-4">
                    <label for="store_address">Store Address</label>
                    <input type="text" name="store_address" id="store_address" Class="form-control validate"
                           placeholder="Store Address" required>
                    @error('store_address')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="md-form mb-4">
                    <label for="district_id">District</label>
                    <select class="form-control" name="district_id" id="edit_district_id"
                            onChange="getAreaForEdit()" required>
                        <option value="">Select District</option>
                        @foreach ($districts as $item)
                            <option value="{{ $item->id }}"
                                {{ optional($reseller->resellerStores[0])->district_id == $item->id ? 'selected' : '' }}>
                                {{ $item->district_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('district_id')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="md-form mb-4">
                    <label for="area_id">Area</label>
                    <span id="ar_edit">
                        <select class="form-control" id="edit_area_id" name="area_id" required>
                            <option value="">Select Area</option>
                            @if (optional($reseller->resellerStores[0])->area)
                                <option value="{{ $reseller->resellerStores[0]->area_id }}" selected>
                                    {{ $reseller->resellerStores[0]->area->name }}
                                </option>
                            @endif
                        </select>
                    </span>
                    @error('area_id')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="md-form mb-4">
                    <label for="zip">Postal Code</label>
                    <input type="text" name="zip" class="form-control validate" placeholder="Zip Code">
                </div>

            </div>
        </div>

    </div>

    <div class="modal-footer">
        <button class="btn btn-primary">Update Reseller</button>
    </div>
</form>
<script>
    function getAreaForEdit() {
        var district_id = $('#edit_district_id').val();
        console.log('Edit District ID:', district_id);

        if (!district_id) {
            $('#ar_edit').html(
                '<select class="form-control" id="edit_area_id" name="area_id"><option value="">Select Area</option></select>'
            );
            return;
        }

        $.ajax({
            type: "GET",
            url: "{{ route('admin.people.getArea') }}",
            data: {
                district_id: district_id
            },
            dataType: "json",
            success: function(response) {
                console.log('Area Response:', response);

                if (response.area && response.area.length > 0) {
                    var ht = '<select class="form-control" id="edit_area_id" name="area_id" required>';
                    ht += '<option value="">Select Area</option>';
                    $.each(response.area, function(key, value) {
                        ht += '<option value="' + value.id + '">' + value.name + '</option>';
                    });
                    ht += '</select>';
                    $('#ar_edit').html(ht);
                } else {
                    $('#ar_edit').html(
                        '<select class="form-control" id="edit_area_id" name="area_id"><option value="">No areas available</option></select>'
                    );
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                console.error('Response:', xhr.responseText);
            }
        });
    }
</script>
