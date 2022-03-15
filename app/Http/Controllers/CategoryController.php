<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Helper\File;

class CategoryController extends Controller
{
    use File;

    function __construct()
    {
         $this->middleware('permission:categories-list|categories-create|categories-edit|categories-delete', ['only' => ['index','show']]);
         $this->middleware('permission:categories-create', ['only' => ['create','store']]);
         $this->middleware('permission:categories-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:categories-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $per_page = \Request::get('per_page') ?: 20;

         $categories = Category::orderBy('name','ASC')->paginate($per_page);
         $parent_categories = Category::whereNull('parent_id')->get();

         return view('admin.pages.settings.category.index',compact('categories','parent_categories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // $this->validate($request, [
        //     // 'code' => 'required',
        //     'name' => 'required',
        //     'slug' => 'required',
        //     'cover_photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        //     'banner_photo_description' => 'required',
        //     'banner_photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        // ]);

        // Cover Photo
        if ($file = $request->file('cover_photo')) {
            $path = 'category/c';
            $coverName = $this->file($file, $path, 360, 400);
        }else{
            $coverName ='';
        }
        
       // Banner Photo
        if ($file = $request->file('banner_photo')) {
            $path = 'category/b';
            $bannerName = $this->file($file, $path, 1550, 400);
        }else{
            $bannerName='';
        }


        if($request->meta_title!=''){
            $meta_title=$request->meta_title;
        }else{
            $meta_title=$request->name;
        }

        if($request->meta_keyword!=''){
            $meta_keyword=$request->meta_keyword;
        }else{
            $meta_keyword=$request->slug;
        }
		$catData = [
            'code' => $request->code,
            'name' => $request->name,
            'slug' => $request->slug, 

            'cover_photo_description' => $request->cover_photo_description,  
            'cover_photo' => $coverName,
            'banner_photo_description' => $request->banner_photo_description,  
            'banner_photo' => $bannerName,
            'top_menu' => $request->top_menu,
            'parent_id' => $request->parent_id, 

            'meta_title' => $meta_title, 
            'meta_keyword' => $meta_keyword, 
            'meta_description' => $request->meta_description, 
            'status' =>1, 
        ];
        
		Category::create($catData);

        return redirect(route('admin.categories.index'))->with('success', 'Category Insert Successfully');

    //    return $catData;
        // return $request->all(); 
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        
       

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request) {

        if ($request->ajax()) {
            $id = $request->id;
		    $cat = Category::find($id);
            $parent_categories = Category::whereNull('parent_id')->get();
            $view = view('admin.pages.settings.category.updateform', compact('cat','parent_categories'))->render();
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
           // 'code' => 'required',
           'name' => 'required',
           'slug' => 'required',
           'meta_title' => 'required',
           'meta_keyword' => 'required',
           'cover_photo_description' => 'required',
           'cover_photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
           'banner_photo_description' => 'required',
           'banner_photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $coverName = '';
        $bannerName = '';
	
        $oldData = Category::find($id);

        // Cover Photo
        if ($file = $request->file('cover_photo')) {

            if ($oldData->cover_photo) {
                Storage::delete('public' . $oldData->cover_photo);
            }

            $path = 'category/c';
            $coverName = $this->file($file, $path, 360, 400);
        } else {
            $coverName = $oldData->cover_photo;
        }

        // Banner Photo
        if ($file = $request->file('banner_photo')) {

            if ($oldData->banner_photo) {
                Storage::delete('public' . $oldData->banner_photo);
            }

            $path = 'category/c';
            $bannerName = $this->file($file, $path, 1550, 400);
        } else {
            $bannerName = $oldData->banner_photo;
        }


		$catData = [
            'code' => $request->code,
            'name' => $request->name,
            'slug' => $request->slug, 

            'cover_photo_description' => $request->cover_photo_description,  
            'cover_photo' => $coverName,
            'banner_photo_description' => $request->banner_photo_description,  
            'banner_photo' => $bannerName,
            'top_menu' => $request->top_menu,
            'parent_id' => $request->parent_id, 
            
            'meta_title' => $request->meta_title, 
            'meta_keyword' => $request->meta_keyword, 
            'meta_description' => $request->meta_description, 

            'status' =>1, 
        ];

        //return $catData;
        Category::where('id', $id)->update($catData);

        return redirect(route('admin.categories.index'))->with('info', 'Update Successfully');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
		// $cat = Category::find($id);
		// if ($cat->cover_photo) {
		// 	Storage::delete('public' . $cat->cover_photo);
		// }
        Category::destroy($id);
        return redirect()->back()->with('error', 'Delete Successfully');

    }

    public function special()
    {
        $specials = Category::where('special',1)->get();
        return view('admin.pages.settings.category.special',compact('specials'));
    }

    public function special_edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
		    $special = Category::find($id);
            $view = view('admin.pages.settings.category.updatespecial', compact('special'))->render();
            return response()->json(['html' => $view]);
        }
    }
    
    public function special_update(Request $request, $id)
    {
        $fileName = '';
        $oldData = Category::find($id);

        if ($file = $request->file('special_category_image')) {

            if ($oldData->special_category_image) {
                Storage::delete('public' . $oldData->special_category_image);
            }

            $path = 'category/sc';
            $fileName = $this->file($file, $path, 152, 150);
            
        } else {
            $fileName = $oldData->special_category_image;
        }

		$catData = [
            'name' => $request->name,
            'special_category_image' => $fileName,
            'special' => 1, 
            'status' =>1, 
        ];
        // return $catData;
        Category::where('id', $id)->update($catData);

        return redirect(route('admin.special'))->with('info', 'Special Category Update Successfully');
    }
}
