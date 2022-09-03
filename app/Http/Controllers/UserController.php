<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:user-list|user-create|user-edit|user-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:user-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:user-edit', ['only' => ['edit', 'update','activeInactive']]);
        $this->middleware('permission:user-delete', ['only' => ['destroy','activeInactive']]);
    }
    public function index(Request $request)
    {
        $roles = Role::all();
        $users = User::where('is_deleted', 0)
            ->orderBy('id', 'DESC')
            ->paginate(5);
        $warehouse = Warehouse::where('status',1)->get();
        return view('admin.pages.people.users.index', compact('users', 'roles','warehouse'))
            ->with('i', ($request->input('page', 1) - 1) * 5);
    }

    public function create()
    {
        // $roles = Role::pluck('name', 'name')->all();
        $roles = Role::all();
        return view('admin.pages.people.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        return $this->validate($request, [
            'name' => 'required',
            'phone' => 'required|unique:users,email',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|same:confirm-password',
            'role' => 'required',
            'status' => 'required'
        ]);

        $input = $request->all();
        $input['password'] = Hash::make($input['password']);

        $user = User::create($input);
        $user->assignRole($request->input('role'));

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully');
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('admin.pages.people.users.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all();
        $userRole = $user->roles->all();
        $warehouse = Warehouse::where('status',1)->get();
        return view('admin.pages.people.users.edit', compact('user', 'roles', 'userRole','warehouse'));

        // if ($request->ajax()) {
        //     $id = $request->id;
        //     $user = User::findOrFail($id);
        //     $roles = Role::all();
        //     $view = view('admin.pages.people.users.updateform', compact('user','roles'))->render();
        //     return response()->json(['html' => $view]);
        // }
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|unique:users,phone,' . $id,
            // 'password' => 'same:confirm-password',
            'role' => 'required',
            'status' => 'required'
        ]);

        $input = $request->all();
        // if(!empty($input['password'])){
        //     $input['password'] = Hash::make($input['password']);
        // }else{
        //     $input = Arr::except($input,array('password'));
        // }

        $user = User::findOrFail($id);
        $user->update($input);
        DB::table('model_has_roles')->where('model_id', $id)->delete();

        $user->assignRole($request->input('role'));

        return redirect()->route('admin.users.index')
            ->with('info', 'User updated successfully');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->update(array('is_deleted' => '1'));
        return redirect()->route('admin.users.index')
            ->with('error', 'User deleted successfully');
    }
    public function activeInactive(Request $request)
    {
        $this->validate($request, [
            'status' => 'required'
        ]);
        User::findOrFail($request->user_id)->update(array('status' =>$request->status));
        return redirect()->back()
            ->with('info', 'User Status change successfully');
    }

}
