<form action="{{ route('admin.customers.update', $customer->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    <div class="modal-body">
        <div class="row">
            <div class="col-md-6">
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="">Customer Group</label>
                    <select name="" id="type" class="form-control">
                        <option value="retailer">Gold</option>
                        <option value="wholesaler">Sliver</option>
                        <option value="shop">Platinum</option>
                    </select>
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="">Company</label>
                    <input type="text" id="" name="" class="form-control validate">
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="name">Name</label>
                    <input type="text" name="name" id="name" value="{{ $customer->name }}"
                        class="form-control validate" required>
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="">Vat Number</label>
                    <input type="text" name="" class="form-control validate">
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="">GST Number</label>
                    <input type="text" name="" class="form-control validate">
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="email">Email</label>
                    <input type="email" name="email" id="email" value="{{ $customer->email }}"
                        class="form-control validate">
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="phone">Phone</label>
                    <input type="text" name="phone" id="phone" value="{{ $customer->phone }}"
                        class="form-control validate" required>
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control validate"
                        value="{{ $customer->password }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="type">Price Group</label>
                    <select name="type" id="type" class="form-control">
                        <option value="retailer">Retailer</option>
                        <option value="wholesaler">Wholesaler</option>
                        <option value="shop">Shop</option>
                    </select>
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="">Postal Code</label>
                    <input type="text" name="" class="form-control">
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="country">Country</label>
                    <input type="text" name="country" class="form-control" value="Bangladesh" readonly>
                </div>

                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="address">Address</label>
                    <input type="text" name="address" id="address"
                        value="{{ $customer->customer_address ? $customer->customer_address->address : '' }}"
                        Class="form-control" required>
                </div>

                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="divison">Divison</label>
                    <select class="form-control" name="divisons" id="divison_id_modal" onChange="getDistrictModal()">
                        <option
                            value="{{ $customer->customer_address ? $customer->customer_address->division_id : '' }}">
                            {{ $customer->customer_address ? $customer->customer_address->division->division_name : '' }}
                        </option>
                        @foreach ($divisons as $item)
                            <option value="{{ $item->id }}">{{ $item->division_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md-form mb-4">
                    <label for="district_id">District</label>
                    <span id="dist_modal">
                        <select class="form-control">
                            <option
                                value="{{ $customer->customer_address ? $customer->customer_address->district_id : '' }}">
                                {{ $customer->customer_address ? $customer->customer_address->district->district_name : '' }}
                            </option>
                        </select>
                    </span>
                    <span id="district_modal"></span>
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="state">Area</label>
                    <span id="ar_modal">
                        <select class="form-control">
                            <option
                                value="{{ $customer->customer_address ? $customer->customer_address->area_id : '' }}">
                                {{ $customer->customer_address ? $customer->customer_address->area->name : '' }}
                            </option>
                        </select>
                    </span>
                    <span id="area_modal"></span>
                </div>
            </div>
        </div>


    </div>

    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update Customer</button>
    </div>
</form>
