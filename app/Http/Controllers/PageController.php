<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Helper\File;
use Illuminate\Support\Str;

class PageController extends Controller
{
    use File;

    // function __construct()
    // {
    //     $this->middleware('permission:page-list|page-create|page-edit|page-delete', ['only' => ['index', 'show']]);
    //     $this->middleware('permission:page-create', ['only' => ['create', 'store']]);
    //     $this->middleware('permission:page-edit', ['only' => ['edit', 'update']]);
    //     $this->middleware('permission:page-delete', ['only' => ['destroy']]);
    // }
    public function index()
    {
        $data['pages'] = Page::where('web_id',1)->get();
        return view('admin.pages.frontend.sample_page.index', $data);
    }
    public function singleData($id)
    {
        return $data['edit'] = Page::find($id);
    }
    public function create()
    {
        return view('admin.pages.frontend.sample_page.create_or_edit');
    }
    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required',
            'slug' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($file = $request->file('image')) {
            $path = 'page/p';
            $fileName = $this->file($file, $path, 380, 214);
        }

        $page = [
            'image' => $fileName,
            'title' => $request->title,
            'slug' => rand(3,9).'-'.Str::slug($request->title),
            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keyword,
            'meta_description' => $request->meta_description,
            'description' => $request->description,
            'web_id' => 1,
            'status'=>1
        ];
        // return $page;
        Page::create($page);
        return redirect()->route('admin.page')->with('success', 'Data Created successfully!');

    }
    public function edit($id)
    {
        $data['edit'] = $this->singleData($id);
        return view('admin.pages.frontend.sample_page.create_or_edit',$data);
    }
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'title' => 'required',
            'slug' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $fileName = '';
        $oldData = Page::find($id);

        if ($file = $request->file('image')) {

            if ($oldData->image) {
                Storage::delete('public' . $oldData->image);
            }

            $path = 'page/p';
            $fileName = $this->file($file, $path, 380, 214);
        } else {
            $fileName = $oldData->image;
        }

        $page = [
            'image' => $fileName,
            'title' => $request->title,
            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keyword,
            'meta_description' => $request->meta_description,
            'description' => $request->description,
            'web_id' => 1,
            'status'=>1
        ];

        // return $page;

        Page::where('id', $id)->update($page);

        return redirect()->route('admin.page')->with('info', 'Data Updated Successfully!');
    }
    public function delete($id)
    {
        Page::destroy($id);
        return redirect()->back()->with('error', 'Data Deleted successfully!');
    }

    public function activeInactive(Request $request)
    {
        $this->validate($request, [
            'status' =>'required'
        ]);
        Page::findOrFail($request->blog_id)->update(array('status' =>$request->status));
        return redirect()->back() ->with('info', 'Status change successfully');
    }
}
