<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Helper\File;

class BlogController extends Controller
{
    use File;

    function __construct()
    {
         $this->middleware('permission:blogs-list|blogs-create|blogs-edit|blogs-delete', ['only' => ['index','show']]);
         $this->middleware('permission:blogs-create', ['only' => ['create','store']]);
         $this->middleware('permission:blogs-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:blogs-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $blogs = Blog::all();
        return view('admin.pages.frontend.blog.index', compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'url' => 'required',
        ]);

        // $file = $request->file('image');
        // $fileName = time() . '.' . $file->getClientOriginalExtension();
        // $file->storeAs('public/images/blog/', $fileName);

        if( $file = $request->file('image') ) {
            $path = 'blog/b';
            $fileName = $this->file($file,$path,380,214);
        }

        $blog = [
            'title' => $request->title,
            'image' => $fileName,
            'url' => $request->url,
            'status' => $request->status,
        ];
        // return $blog;
        Blog::create($blog);
        return redirect()->route('admin.blogs.index')->with('success', 'Blog Created successfully!');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        
        if ($request->ajax()) {
            $id = $request->id;
		    $blog = Blog::find($id);
            $view = view('admin.pages.frontend.blog.updateform',compact('blog'))->render();
            return response()->json(['html' => $view]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'title' => 'required',
        ]);

        $fileName = '';
		$img = Blog::find($id);

        // if ($request->hasFile('image')) {
		// 	$file = $request->file('image');
		// 	$fileName = time() . '.' . $file->getClientOriginalExtension();
		// 	$file->storeAs('public/images/blog/', $fileName);
		// 	if ($img->image) {
		// 		Storage::delete('public/images/blog/' . $img->image);
		// 	}
		// } else {
		// 	$fileName = $request->image;
		// }

        if( $file = $request->file('image') ) {

            if ($img->image) {
				Storage::delete('public' . $img->image);
			}

            $path = 'blog/b';
            $fileName = $this->file($file,$path,380,214);
            
        }

		$blog = [
            'title' => $request->title,
            'image' => $fileName,
            'url' => $request->url,
            'status' => $request->status,
        ];

        // return $warehouseData;

        Blog::where('id', $id)->update($blog);

        return redirect()->route('admin.blogs.index')->with('info','Blog Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $blog = Blog::find($id);
		// if ($warehouse->logo) {
		// 	Storage::delete('public/images/brand/' . $warehouse->logo);
		// }
        Blog::destroy($id);
        return redirect()->back()->with('error','Blog Deleted successfully!');
    }
}
