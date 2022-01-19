<form action="" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    <div class="modal-body">
        <div class="row">
            <div class="col-md-6">
                <div class="md-form mb-4">
                    <div class="md-form mb-4">
                        <label data-error="wrong" data-success="right" for="name">Account Name</label>
                        <input type="text" name="name" id="name" class="form-control validate" required>
                    </div>

                    <div class="md-form mb-4">
                        <label data-error="wrong" data-success="right" for="">Type</label>
                        <select name="" id="type" class="form-control">
                            <option value="retailer">Revenue</option>
                            <option value="wholesaler">Expense</option>
                        </select>
                    </div>
                    <div class="md-form mb-4">
                        <br><br>
                    </div>
            </div>
            
        </div>


    </div>

    <div class="modal-footer d-flex justify-content-center">
        <button class="btn btn-primary">Update Account</button>
    </div>
</form>
