<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Helper\File;
use App\Models\PromoCategory;
use App\Models\SliderCategory;

class CategoryController extends Controller
{
    use File;

    function __construct()
    {
        $this->middleware('permission:categories-list|categories-create|categories-edit|categories-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:categories-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:categories-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:categories-delete', ['only' => ['destroy']]);
    }
    public function index()
    {

        $categories = Category::orderBy('id', 'DESC')->get();
        $parent_categories = Category::whereNull('parent_id')->get();

        return view('admin.pages.settings.category.index', compact('categories', 'parent_categories'));
    }


    public function create() {}


    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'slug' => 'required',
            'cover_photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'banner_photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'special_category_image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Cover Photo
        if ($file = $request->file('cover_photo')) {
            $path = 'category/c';
            $coverName = $this->file($file, $path, 360, 400);
        } else {
            $coverName = '';
        }

        // Banner Photo
        if ($file = $request->file('banner_photo')) {
            $path = 'category/b';
            $bannerName = $this->file($file, $path, 1550, 400);
        } else {
            $bannerName = '';
        }

        // Specail Category Photo
        if ($file = $request->file('special_category_image')) {
            $path = 'category/s';
            $specialPhoto = $this->file($file, $path, 1550, 400);
        } else {
            $specialPhoto = '';
        }

        if ($request->meta_title != '') {
            $meta_title = $request->meta_title;
        } else {
            $meta_title = $request->name;
        }

        if ($request->meta_keyword != '') {
            $meta_keyword = $request->meta_keyword;
        } else {
            $meta_keyword = $request->slug;
        }

        $showing_order=0;
        $showing_order_2=0;

        if ($request->home_view != "0" ) {
            $count_showing_order = Category::where('home_view', 1)->count();
            $showing_order = $count_showing_order+1;
        }
        if ($request->home_view_2 != "0" ) {
            $count_showing_order_2 = Category::where('home_view_2', 1)->count();
            $showing_order_2 = $count_showing_order_2+1;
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
            'top_menu_2' => $request->top_menu_2,
            'parent_id' => $request->parent_id,

            'special_category_image' => $specialPhoto,
            'special' => $request->special_category,
            'home_view' => $request->home_view_category,
            'home_view_2' => $request->home_view_category_2,

            'showing_order' => $showing_order,
            'showing_order_2' => $showing_order_2,

            'meta_title' => $meta_title,
            'meta_keyword' => $meta_keyword,
            'meta_description' => $request->meta_description,
            'status' => 1,
            'status_2' => 0,
        ];

        Category::create($catData);

        return redirect(route('admin.categories.index'))->with('success', 'Category Insert Successfully');

        //    return $catData;
        // return $request->all();
    }


    public function show($id)
    {
        //
    }

    public function edit(Request $request)
    {

        if ($request->ajax()) {
            $id = $request->id;
            $cat = Category::findOrFail($id);
            $categories = Category::all();
            $view = view('admin.pages.settings.category.updateform', compact('cat', 'categories'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'slug' => 'required',
            'cover_photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'banner_photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'special_category_image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $coverName = '';
        $bannerName = '';
        $specialPhoto = '';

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
        // Special Category Photo
        if ($file = $request->file('special_category_image')) {

            if ($oldData->special_category_image) {
                Storage::delete('public' . $oldData->special_category_image);
            }

            $path = 'category/s';
            $specialPhoto = $this->file($file, $path, 1550, 400);
        } else {
            $specialPhoto = $oldData->special_category_image;
        }

        $showing_order=$oldData->showing_order;
        $showing_order_2=$oldData->showing_order_2;

        if ($request->home_view != "0" && $oldData->showing_order == '0') {
            $count_showing_order = Category::where('home_view', 1)->count();
            $showing_order = $count_showing_order+1;
        }
        if ($request->home_view_2 != "0" && $oldData->showing_order_2 == '0') {
            $count_showing_order_2 = Category::where('home_view_2', 1)->count();
            $showing_order_2 = $count_showing_order_2+1;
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
            'top_menu_2' => $request->top_menu_2,
            'parent_id' => $request->parent_id,

            'special_category_image' => $specialPhoto,
            'special' => $request->special_category,
            'home_view' => $request->home_view_category,
            'home_view_2' => $request->home_view_category_2,

            'showing_order' => $showing_order,
            'showing_order_2' => $showing_order_2,

            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keyword,
            'meta_description' => $request->meta_description,

        ];

        //return $catData;
        Category::where('id', $id)->update($catData);

        return redirect(route('admin.categories.index'))->with('info', 'Update Successfully');
    }

    public function destroy($id)
    {
        // $cat = Category::find($id);
        // if ($cat->cover_photo) {
        // 	Storage::delete('public' . $cat->cover_photo);
        // }
        $sub_category = Category::where('parent_id', $id)->first();
        if ($sub_category) {
            return redirect()->back()->with('error', 'category has subcategory');
        } else {
            Category::destroy($id);
            return redirect()->back()->with('error', 'Delete Successfully');
        }
    }
    public function status($id)
    {
        $color = Category::find($id);
        if ($color->status == 0) {
            Category::where('id', $id)->update(['status' => 1]);
        } else {
            Category::where('id', $id)->update(['status' => 0]);
        }
        return redirect()->route('admin.categories.index')->with('success', 'Category Update successfully!');
    }
    public function special()
    {
        $specials = Category::where('special', 1)->get();
        $parent_categories = Category::whereNull('parent_id')->get();

        return view('admin.pages.settings.category.special', compact('specials', 'parent_categories'));
    }

    public function special_edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $special = Category::findOrFail($id);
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
            'status' => $request->special_status,
        ];
        // return $catData;
        Category::where('id', $id)->update($catData);

        return redirect(route('admin.category.special'))->with('info', 'Special Category Update Successfully');
    }
    public function activeInactive(Request $request)
    {
        $this->validate($request, [
            'status' => 'required'
        ]);
        Category::findOrFail($request->special_id)->update(array('status' => $request->status));
        return redirect()->back()
            ->with('info', 'Special Category Status change successfully');
    }
    public function home()
    {
        $home = Category::where('home_view', 1)->orderBy('showing_order', 'ASC')->get();
        $home2 = Category::where('home_view_2', 1)->orderBy('showing_order_2', 'ASC')->get();
        $parent_categories = Category::whereNull('parent_id')->get();
        return view('admin.pages.settings.category.home', compact('home', 'home2', 'parent_categories'));
    }

    public function home_edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $home = Category::findOrFail($id);
            $view = view('admin.pages.settings.category.updatehome', compact('home'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function home_update(Request $request, $id)
    {
        // $fileName = '';
        // $oldData = Category::find($id);

        // if ($file = $request->file('special_category_image')) {

        //     if ($oldData->special_category_image) {
        //         Storage::delete('public' . $oldData->special_category_image);
        //     }

        //     $path = 'category/sc';
        //     $fileName = $this->file($file, $path, 152, 150);
        // } else {
        //     $fileName = $oldData->special_category_image;
        // }

        $catData = [
            'name' => $request->name,
            // 'special_category_image' => $fileName,
            // 'special' => 1,
            'home_view' => $request->home_status,
        ];
        // return $catData;
        Category::where('id', $id)->update($catData);

        return redirect(route('admin.home'))->with('info', 'Home Category Update Successfully');
    }
    public function homeActiveInactive(Request $request)
    {
        $this->validate($request, [
            'status' => 'required'
        ]);
        Category::findOrFail($request->home_id)->update(array('home_view' => $request->status));
        return redirect()->back()
            ->with('info', 'Home Category Status change successfully');
    }

    // category publish & unpublish for two sites
    public function Publish($id)
    {
        Category::where('id', $id)->update(array('status' => 1));
        return back();
    }
    public function UnPublish($id)
    {
        Category::where('id', $id)->update(array('status' => 0));
        return back();
    }
    public function PublishForEurasia($id)
    {
        Category::where('id', $id)->update(array('status_2' => 1));
        return back();
    }
    public function UnPublishForEurasia($id)
    {
        Category::where('id', $id)->update(array('status_2' => 0));
        return back();
    }

    public function topMenuOrderUpdate(Request $request)
    {
        // return $request->all();
        $category = Category::find($request->id);

        // $home2 = Category::where('home_view_2', 1)->orderBy('showing_order_2', 'ASC')->get();


        if ($request->from == 'home') {
            if ($request->type == 'up') {
                $prevCategory = Category::where('home_view', 1)->where('showing_order', '<', $category->showing_order)->orderBy('showing_order', 'desc')->first();

                if ($prevCategory) {
                    $currentOrder = $category->showing_order;
                    $category->showing_order = $prevCategory->showing_order;
                    $prevCategory->showing_order = $currentOrder;

                    $category->save();
                    $prevCategory->save();
                }
                // else{
                //     $category->showing_order = 1;

                //     $category->save();
                //     $prevCategory->save();
                // }
                return response()->json(['success' => true]);
            }
            if ($request->type == 'down') {
                $nextCategory = Category::where('home_view', 1)->where('showing_order', '>', $category->showing_order)->orderBy('showing_order', 'asc')->first();

                if ($nextCategory) {
                    $currentOrder = $category->showing_order;
                    $category->showing_order = $nextCategory->showing_order;
                    $nextCategory->showing_order = $currentOrder;

                    $category->save();
                    $nextCategory->save();
                }
                return response()->json(['success' => true]);
            }
            return response()->json(['success' => false]);
        }


        // for home view 2
        if ($request->from == 'home2') {
            if ($request->type == 'up') {
                $prevCategory = Category::where('home_view_2', 1)->where('showing_order_2', '<', $category->showing_order_2)->orderBy('showing_order_2', 'desc')->first();

                if ($prevCategory) {
                    $currentOrder = $category->showing_order_2;
                    $category->showing_order_2 = $prevCategory->showing_order_2;
                    $prevCategory->showing_order_2 = $currentOrder;

                    $category->save();
                    $prevCategory->save();
                }
                // else{
                //     $category->showing_order_2 = 1;

                //     $category->save();
                //     $prevCategory->save();
                // }
                return response()->json(['success' => true]);
            }
            if ($request->type == 'down') {
                $nextCategory = Category::where('home_view_2', 1)->where('showing_order_2', '>', $category->showing_order_2)->orderBy('showing_order_2', 'asc')->first();

                if ($nextCategory) {
                    $currentOrder = $category->showing_order_2;
                    $category->showing_order_2 = $nextCategory->showing_order_2;
                    $nextCategory->showing_order_2 = $currentOrder;

                    $category->save();
                    $nextCategory->save();
                }
                return response()->json(['success' => true]);
            }
            return response()->json(['success' => false]);
        }
    }


    //slider category
    public function sliderList(Request $request)
    {
        $sliderCategories = SliderCategory::orderBy('id', 'DESC')->get();
        $categories = Category::orderBy('id', 'DESC')->get();
        return view('admin.pages.settings.category.sliderlist', compact('categories','sliderCategories'));
    
    }
    

    public function sliderStore(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'url' => 'nullable|url',    
        ]);
    
        // Set default value for 'status'
        $validatedData['status'] = $request->input('status', 1);
    
        // Handle the image upload
        if ($file = $request->file('image')) {
            $path = 'sliders/';
            $imagePath = $this->file($file, $path, 960, 400); // Ensure this returns the file path as a string
            $validatedData['image'] = $imagePath;
        }
    
        // Create the slider category record
        SliderCategory::create($validatedData);
    
        // Redirect back with a success message
        return redirect()->back()->with('success', 'Slider Category created successfully!');
    }
      
    

    public function sliderEdit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $slider = SliderCategory::findOrFail($id);
            $categories = Category::orderBy('id', 'DESC')->get();
            $view = view('admin.pages.settings.category.slideredit', compact('slider', 'categories'))->render();
            return response()->json(['html' => $view]);
        }
    }
    
    
    public function sliderUpdate(Request $request, $id)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'url' => 'nullable|url',
        ]);
    
        // Default 'status' to 1 if not provided
        $validatedData['status'] = $request->input('status', 1);
    
        // Retrieve the existing record
        $sliderCategory = SliderCategory::find($id);
    
        // If the record does not exist, return an error response
        if (!$sliderCategory) {
            return redirect()->back()->withErrors(['error' => 'Slider Category not found.']);
        }
    
        // Handle image upload
        if ($file = $request->file('image')) {
            $path = 'sliders/';
            $imagePath = $this->file($file, $path, 960, 400);
            $validatedData['image'] = $imagePath;
    
            // Optionally delete the old image if it exists
            if ($sliderCategory->image) {
                \Storage::delete($sliderCategory->image);
            }
        }
    
        // Update the existing record
        $sliderCategory->update($validatedData);
    
        // Redirect back with a success message
        return redirect()->back()->with('success', 'Slider Category updated successfully!');
    }

    public function sliderDelete($id)
    {
        // Find the slider category record
        $slider = SliderCategory::findOrFail($id);
    
        // Delete the image file
        if ($slider->image) {
            Storage::delete('public/' . $slider->image);
        }
    
        // Delete the slider category record
        $slider->delete();
    
        // Redirect back with a success message
        return redirect()->back()->with('success', 'Slider Category deleted successfully!');
    }


    //slider category publish & unpublish for two sites
    public function sliderPublish($id)
    {
        SliderCategory::where('id', $id)->update(array('status' => 1));
        return back();
    }
    public function sliderUnPublish($id)
    {
        SliderCategory::where('id', $id)->update(array('status' => 0));
        return back();
    }
    

    //promo category
     public function promrList(Request $request)
    {
        $promoCategories = PromoCategory::with('category')
        ->orderBy('category_id', 'asc')
        ->orderBy('position_in_row', 'asc')
        ->get();
        $categories = Category::orderBy('id', 'asc')->get();
        return view('admin.pages.settings.category.promolist', compact('categories','promoCategories'));
    
    }
    
    // public function promoStore(Request $request)
    // {
    //     // return $request->all(); 
     
    //     $validatedData = $request->validate([
    //         'category_id' => 'required|exists:categories,id',
    //         'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
    //         'url' => 'nullable|url',    
    //     ]);
    
    //     // Set default value for 'status'
    //     $validatedData['status'] = $request->input('status', 1);
    
    //     // return $validatedData;
    //     // Handle the image upload
    //     if ($file = $request->file('image')) {
    //         $path = 'promos/';
    //         $imagePath = $this->file($file, $path, 960, 400); 
    //         $validatedData['image'] = $imagePath;
    //     }
    
    //     // Create the slider category record
    //     PromoCategory::create($validatedData);
    
    //     // Redirect back with a success message
    //     return redirect()->back()->with('success', 'Promo Category created successfully!');
    // }

    public function promoStore(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'url' => 'nullable|url',
        ]);

        // Set default value for 'status'
        $validatedData['status'] = $request->input('status', 1);

        // Handle the image upload
        if ($file = $request->file('image')) {
            $path = 'promos/';
            $imagePath = $this->file($file, $path, 960, 400);
            $validatedData['image'] = $imagePath;
        }

        // Fetch existing promos for the category and increment their positions
        PromoCategory::where('category_id', $validatedData['category_id'])
            ->increment('position_in_row');

        // Set positions for the new promo
        $validatedData['position_in_row'] = 1;
        $validatedData['position_in_column'] = 1; 

        // Create the promo category record
        PromoCategory::create($validatedData);

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Promo Category created successfully!');
    }



    public function promoEdit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $promo = PromoCategory::findOrFail($id);
            $categories = Category::orderBy('id', 'DESC')->get();
            $view = view('admin.pages.settings.category.promo_category_edit', compact('promo', 'categories'))->render();
            return response()->json(['html' => $view]);
        }
    }
    
    
    public function promoUpdate(Request $request, $id)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'url' => 'nullable|url',
        ]);
    
        // Default 'status' to 1 if not provided
        $validatedData['status'] = $request->input('status', 1);
    
        // Retrieve the existing record
        $promoCategories = PromoCategory::find($id);
    
        // If the record does not exist, return an error response
        if (!$promoCategories) {
            return redirect()->back()->withErrors(['error' => 'Promo Category not found.']);
        }
    
        // Handle image upload
        if ($file = $request->file('image')) {
            $path = 'sliders/';
            $imagePath = $this->file($file, $path, 960, 400);
            $validatedData['image'] = $imagePath;
    
            // Optionally delete the old image if it exists
            if ($promoCategories->image) {
                \Storage::delete($promoCategories->image);
            }
        }
    
        // Update the existing record
        $promoCategories->update($validatedData);
    
        // Redirect back with a success message
        return redirect()->back()->with('success', 'Promo Category updated successfully!');
    }

    public function promoDelete($id)
    {
        // Find the slider category record
        $promo = PromoCategory::findOrFail($id);
    
        // Delete the image file
        if ($promo->image) {
            Storage::delete('public/' . $promo->image);
        }
    
        // Delete the promo category record
        $promo->delete();
    
        // Redirect back with a success message
        return redirect()->back()->with('success', 'Promo Category deleted successfully!');
    }
    
    // promo publish & unpublish for two sites
    public function promoPublish($id)
    {
        PromoCategory::where('id', $id)->update(array('status' => 1));
        return back();
    }
    public function promoUnPublish($id)
    {
        PromoCategory::where('id', $id)->update(array('status' => 0));
        return back();
    }

}