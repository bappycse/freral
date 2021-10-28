<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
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
        ]);
        $file = $request->file('cover_photo');
		$fileName = time() . '.' . $file->getClientOriginalExtension();
		$file->storeAs('public/images/category/', $fileName);

    //  if($request->parent_id != '' || $request->parent_id != null){
    //     $parent_id =  $request->parent_id;
    //  }else{
    //     $parent_id = NULL;
    //  }
		$catData = [
            'code' => $request->code,
            'name' => $request->name,
            'slug' => $request->slug, 
            'cover_photo_description' => $request->cover_photo_description,  
            'cover_photo' => $fileName,
            'parent_id' => $request->parent_id, 
            'status' =>0, 
        ];
		Category::create($catData);

        return redirect(route('admin.categories.index'))->with('success', 'Category Insert Successfully');

        // return $catData;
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
            $parent_categories = Category::whereNotNull('parent_id')->get();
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
        //    'cover_photo_description' => 'required',
           'cover_photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:10048',
        ]);

        $fileName = '';
		$img = Category::find($id);
        if ($request->hasFile('cover_photo')) {
			$file = $request->file('cover_photo');
			$fileName = time() . '.' . $file->getClientOriginalExtension();
			$file->storeAs('public/images/category/', $fileName);
			if ($img->cover_photo) {
				Storage::delete('public/images/category/' . $img->cover_photo);
			}
		} else {
			$fileName = $img->cover_photo;
		}

		$catData = [
            'code' => $request->code,
            'name' => $request->name,
            'slug' => $request->slug, 
            'cover_photo_description' => $request->cover_photo_description,  
            'cover_photo' => $fileName,
            'parent_id' => $request->parent_id, 
            'status' =>0, 
        ];

        // return $brandData;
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
        return redirect()->back()->with('error', 'Delete Successfully');;

    }
}
