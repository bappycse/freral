<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PosController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:poses-list|poses-create|poses-edit|poses-delete', ['only' => ['index','show']]);
         $this->middleware('permission:poses-create', ['only' => ['create','store']]);
         $this->middleware('permission:poses-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:poses-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        return view('admin.pages.pos.index');
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
