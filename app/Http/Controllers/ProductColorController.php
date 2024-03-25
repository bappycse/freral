<?php

namespace App\Http\Controllers;

use App\Models\ProductColor;
use Illuminate\Http\Request;
use App\Helper\File;
use Illuminate\Support\Facades\Storage;

class ProductColorController extends Controller
{
    use File;
	/*function __construct()
    {
        $this->middleware('permission:productcolor-list|productcolor-create|productcolor-edit|productcolor-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:productcolor-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:productcolor-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:productcolor-delete', ['only' => ['destroy']]);
    }*/
   
    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 100;

        $productcolor_query = ProductColor::query();

        if ($request->keyword) {
            $productcolor_query->where('name', 'LIKE', '%'. $request->keyword . '%');
        }

        $productcolor=$productcolor_query->orderBy('id', 'DESC')->paginate($per_page)->withQueryString();
        return view('admin.pages.settings.productcolor.index', compact('productcolor','per_page'));
    }

   
    public function create()
    {
        //
    }

    
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'color_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($file = $request->file('color_image')) {
            $path = 'color/c';
            $fileName = $this->file($file, $path, 40, 40);
        }

        $product_color = [
            'name' => $request->name,
            'color_image' => $fileName,
            'status' => 1,
        ];
        // return $blog;
        ProductColor::create($product_color);
        return redirect()->route('admin.productcolor.index')->with('success', 'Product Color Created successfully!');
    }

    
    public function show($id)
    {
        //
    }

   
    public function edit(Request $request, $id)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $product_color = ProductColor::find($id);
            $view = view('admin.pages.settings.productcolor.updateform', compact('product_color'))->render();
            return response()->json(['html' => $view]);
        }
    }

    
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'color_image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $fileName = '';
        $oldData = ProductColor::find($id);

        if ($file = $request->file('color_image')) {

            if ($oldData->color_image) {
                Storage::delete('public' . $oldData->color_image);
            }

            $path = 'color/c';
            $fileName = $this->file($file, $path, 40, 40);
        } else {
            $fileName = $oldData->color_image;
        }

        $product_color = [
            'name' => $request->name,
            'color_image' => $fileName,
        ];

        // return $warehouseData;

        ProductColor::where('id', $id)->update($product_color);

        return redirect()->route('admin.productcolor.index')->with('info', 'Color Updated Successfully!');
    }

   
    public function destroy($id)
    {
        // $product_color = ProductColor::find($id);
        // if ($product_color->color_image) {
        //     Storage::delete('public' . $product_color->color_image);
        // }
        ProductColor::destroy($id);
        return redirect()->back()->with('error', 'Color Deleted successfully!');
    }

    public function status($id)
    {
        $color = ProductColor::find($id);
        if ($color->status == 0) {
            ProductColor::where('id', $id)->update(['status'=>1]);
        } else {
            ProductColor::where('id', $id)->update(['status'=>0]);
        }
        return redirect()->route('admin.productcolor.index')->with('success', 'Product Color Update successfully!');
    }
}
