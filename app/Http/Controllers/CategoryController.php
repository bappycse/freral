<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:categories-list|categories-create|categories-edit|categories-delete', ['only' => ['index','store']]);
         $this->middleware('permission:categories-create', ['only' => ['create','store']]);
         $this->middleware('permission:categories-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:categories-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
         $categories = Category::orderBy('name','ASC')->get();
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
        $this->validate($request, [
            // 'code' => 'required',
            'name' => 'required',
            'slug' => 'required',
            'cover_photo_description' => 'required',
            'cover_photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'banner_photo_description' => 'required',
            'banner_photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Cover Photo
        $file_cover = $request->file('cover_photo');
		$coverName = time() . '-c.' . $file_cover->getClientOriginalExtension();
		$file_cover->storeAs('public/images/category/', $coverName);

       // Banner Photo
        $file_banner = $request->file('banner_photo');
		$bannerName = time() . '-b.' . $file_banner->getClientOriginalExtension();
		$file_banner->storeAs('public/images/category/', $bannerName);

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
           'cover_photo_description' => 'required',
           'cover_photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
           'banner_photo_description' => 'required',
           'banner_photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $coverName = '';
        $bannerName = '';
		$category = Category::find($id);
        // Cover Photo
        if ($request->hasFile('cover_photo')) {
			$file = $request->file('cover_photo');
			$coverName = time() . '-c.' . $file->getClientOriginalExtension();
			$file->storeAs('public/images/category/', $coverName);
			if ($category->cover_photo) {
				Storage::delete('public/images/category/' . $category->cover_photo);
			}
		} else {
			$coverName = $category->cover_photo;
		}

        // Banner Photo
        if ($request->hasFile('banner_photo')) {
			$file = $request->file('banner_photo');
			$bannerName = time() . '-b.' . $file->getClientOriginalExtension();
			$file->storeAs('public/images/category/', $bannerName);
			if ($category->banner_photo) {
				Storage::delete('public/images/category/' . $category->banner_photo);
			}
		} else {
			$bannerName = $category->banner_photo;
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
		$cat = Category::find($id);
		if ($cat->cover_photo) {
			Storage::delete('public/images/category/' . $cat->cover_photo);
		}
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
            $view = view('admin.pages.settings.category.updatesepial', compact('special'))->render();
            return response()->json(['html' => $view]);
        }
    }
    public function special_update(Request $request, $id)
    {
        $category = Category::find($id);
        if ($request->hasFile('special_category_image')) {
			$file = $request->file('special_category_image');
			$bannerName = time() . '.' . $file->getClientOriginalExtension();
			$file->storeAs('public/images/offer/', $bannerName);
			if ($category->special_category_image) {
				Storage::delete('public/images/offer/' . $category->special_category_image);
			}
		} else {
			$bannerName = $category->special_category_image;
		}

		$catData = [
            'name' => $request->neme,
            'name' => $request->name,
            'special_category_image' => $bannerName,
            'special' => $request->special, 
            'status' =>1, 
        ];
        // return $catData;
        Category::where('id', $id)->update($catData);

        return redirect(route('admin.special'))->with('info', 'Update Successfully');
    }
}
