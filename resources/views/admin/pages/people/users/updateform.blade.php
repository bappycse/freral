<form action="{{ route('admin.users.update',$user->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PATCH')
    {{--  --}}
    <div class="modal-body mx-3 col-md-12">

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="name">Name</label>
            <input type="text" name="name" value="{{ $user->name }}" id="name" class="form-control validate" required>
        </div>

        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="email">Email Address</label>
            <input type="email" id="email" value="{{ $user->email }}" class="form-control validate" readonly required>
        </div>
        {{-- <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="password">Password</label>
            <input type="password" name="password" id="password" Class="form-control validate" required>
        </div>
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="password_confirmation">Confirm Password</label>
            <input type="password" name="confirm-password" id="password_confirmation" class="form-control validate" required>
        </div> --}}
        <div class="md-form mb-4">
            <label data-error="wrong" data-success="right" for="role">User Roles</label>

            <span id="selectRole">
                <select name="role[]" id="role" class="form-control" multiple="">
                    @forelse ($user->getRoleNames() as $v)
                                                    
                    <option value="{{ $v }}" >{{ $v }}</option>
                    @empty
                    <option value="">Select One</option>
                    @endforelse
                    @forelse ($roles as $role)
                        
                    <option value="{{ $role->id }}" {{ $user->getRoleNames() == $role->name  ? 'selected' : '' }} >{{ $role->name }}</option>
                    @empty
                    <option value="">Data not fund</option>
                    @endforelse
                </select>
            </span>
        </div>

    </div>


    <div class="modal-footer">

        <div class="modal-footer d-flex justify-content-center">
            <button class="btn btn-primary">Update User</button>
        </div>
    </div>
</form>