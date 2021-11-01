<form action="{{ route('admin.customers.update', $customer->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    <div class="modal-body mx-3 col-md-6">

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
            <input type="text" name="name" id="name" value="{{$customer->name}}" class="form-control validate" required>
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
            <input type="email" name="email" id="email" value="{{$customer->email}}" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="phone">Phone</label>
            <input type="text" name="phone" id="phone" value="{{$customer->phone}}" class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="password">Password</label>
            <input type="password" name="password" id="password" class="form-control validate" value="12345">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="address">Address</label>
            <input type="text" name="address" id="address" Class="form-control validate" >
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="city">City</label>
            <input type="text" name="city" id="city" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="state">State</label>
            <input type="text" name="state" id="state" class="form-control validate">
        </div>

    </div>

    <div class="modal-body mx-3 col-md-6">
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
            <input type="text" name="" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="country">Country</label>
            <input type="text" name="country" class="form-control validate" value="Bangladesh" readonly>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="">Customer Custom Field 1</label>
            <input type="text" name="" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="">Customer Custom Field 2</label>
            <input type="text" name="" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="">Customer Custom Field 3</label>
            <input type="text" name="" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="">Customer Custom Field 4</label>
            <input type="text" name="" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="">Customer Custom Field 5</label>
            <input type="text" name="" class="form-control validate">
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="">Customer Custom Field 6</label>
            <input type="text" name="" class="form-control validate">
        </div>

    </div>
    
    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Add Customer</button>
    </div>
</form>