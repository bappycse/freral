<form action="{{ route('admin.customers-payment.update', $data['customer_payment']->id) }}" method="POST"
    enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    <div class="modal-body">
        <div class="row">
            <div class="col-md-12">
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="customer">Supplier Name</label>
                    <select name="customer" id="customer" class="form-control">
                        @foreach ($data['customer'] as $item)
                            <option value="{{ $item->id }}" {{ (  $item->id == $data['customer_payment']->customer_id) ? 'selected' : '' }}>{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="amount">Amount</label>
                    <input type="text" name="amount" id="amount"   value="{{ $data['customer_payment']->payment_amount }}" class="form-control validate" required>
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="date">Payment Date</label>
                    <input type="date" name="date" id="date"  value="{{ $data['customer_payment']->payment_date }}" class="form-control validate">
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="payment_type">Payment Type</label>
                    <select name="payment_type" id="payment_type" class="form-control">
                        <option value="Cash" {{ ('Cash' == $data['customer_payment']->payment_type) ? 'selected' : '' }}>Cash</option>
                        <option value="Check" {{ ('Check' == $data['customer_payment']->payment_type) ? 'selected' : '' }}>Check</option>
                        <option value="Bkash" {{ ('Bkash' == $data['customer_payment']->payment_type) ? 'selected' : '' }}>Bkash</option>
                        <option value="Rocket" {{ ('Rocket' == $data['customer_payment']->payment_type) ? 'selected' : '' }}>Rocket</option>
                    </select>
                </div>
                <div class="md-form mb-4">
                    <label data-error="wrong" data-success="right" for="comment">Comment</label>
                    <input type="text" name="comment" id="comment" value="{{ $data['customer_payment']->comments }}" class="form-control validate">
                </div>

                <div class="modal-footer">
                    <input type="submit" name="add_supplier" value="Update Supplier Payment" class="btn btn-primary">
                </div>
            </div>
        </div>
</form>
