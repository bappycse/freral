<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Helper\File;
use App\Models\Product;

class BrandController extends Controller
{
    use File;

    function __construct()
    {
        $this->middleware('permission:brands-list|brands-create|brands-edit|brands-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:brands-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:brands-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:brands-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $per_page = request()->per_page ?? 25;

        $brands_query = Brand::orderBy('id', 'DESC');

        if (request()->keyword) {
            $brands_query->where('brand_name', 'LIKE', '%' . request()->keyword . '%')
                ->orWhere('slug', 'LIKE', '%' . request()->keyword . '%');
        }

        $brands = $brands_query->paginate($per_page)->withQueryString();
        return view('admin.pages.settings.brands.index', compact('brands'));
    }


    public function create()
    {
        // $brands = Brand::all();
        // return view('admin.pages.settings.brands.create', compact('brands'));
    }


    public function store(Request $request)
    {

        // $this->validate($request, [
        //     // 'code' => 'required',
        //     'brand_name' => 'required',
        //     'meta_title' => 'required',
        //     'meta_keyword' => 'required',
        //     'slug' => 'required',
        //     'logo_description' => 'required',
        //     'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        // ]);

        if ($file = $request->file('logo')) {
            $path = 'brand/b';
            $fileName = $this->file($file, $path, 200, 95);
        } else {
            $fileName = '';
        }

        if ($file = $request->file('banner')) {
            $path = 'brand/b';
            $bannerName = $this->file($file, $path, 1550, 400);
        } else {
            $bannerName = '';
        }

        if ($request->meta_title != '') {
            $meta_title = $request->meta_title;
        } else {
            $meta_title = $request->brand_name;
        }

        if ($request->meta_keyword != '') {
            $meta_keyword = $request->meta_keyword;
        } else {
            $meta_keyword = $request->brand_name;
        }

        $brandData = [
            'code' => $request->code,
            'brand_name' => $request->brand_name,
            'slug' => $request->slug,
            'logo_description' => $request->logo_description,
            'logo' => $fileName,
            'banner' => $bannerName,
            'meta_title' => $meta_title,
            'meta_keyword' => $meta_keyword,
            'meta_description' => $request->meta_description,

            'status' => 1,
            'status_2' => 0,
        ];
        // return $brandData;
        Brand::create($brandData);

        return redirect()->route('admin.brands.index')->with('success', 'Brand Created successfully!');

        // return $brandData;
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
            $brand = Brand::findOrFail($id);
            $view = view('admin.pages.settings.brands.updateform', compact('brand'))->render();
            return response()->json(['html' => $view]);
        }
    }


    public function update(Request $request, $id)
    {
        $this->validate($request, [
            // 'code'=> 'required',
            'meta_title' => 'required',
            'meta_keyword' => 'required',
            'brand_name' => 'required',
            'slug' => 'required',
            'logo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $fileName = '';
        $oldData = Brand::find($id);

        if ($file = $request->file('logo')) {

            if ($oldData->logo) {
                Storage::delete('public' . $oldData->logo);
            }

            $path = 'brand/b';
            $fileName = $this->file($file, $path, 200, 95);
        } else {
            $fileName = $oldData->logo;
        }

        if ($file = $request->file('banner')) {

            if ($oldData->banner) {
                Storage::delete('public' . $oldData->banner);
            }

            $path = 'brand/b';
            $bannerName = $this->file($file, $path, 1550, 400);
        } else {
            $bannerName = $oldData->banner;
        }



        $brandData = [
            'code' => $request->code,
            'brand_name' => $request->brand_name,
            'slug' => $request->slug,
            'logo_description' => $request->logo_description,
            'logo' => $fileName,
            'banner' => $bannerName,
            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keyword,
            'meta_description' => $request->meta_description,
        ];

        // return $brandData;
        Brand::where('id', $id)->update($brandData);

        return redirect()->route('admin.brands.index')->with('info', 'Brand Updated successfully!');
    }


    public function destroy($id)
    {
        $product = Product::where('brand_id', $id)->first();
        if ($product) {
            return redirect()->back()->with('error', 'Brand can not be deleted as it has products attachment, please assign products to different brand then try again.');
        } else {
            Brand::destroy($id);
            return redirect()->back()->with('error', 'Brand Deleted successfully!');
        }
    }

    public function activeInactive(Request $request)
    {
        $this->validate($request, [
            'status' => 'required'
        ]);
        Brand::findOrFail($request->brand_id)->update(array('status' => $request->status));
        return redirect()->back()
            ->with('info', 'Brand Status change successfully');
    }


    // brand publish & unpublish for two sites
    public function Publish($id)
    {
        $brand = Brand::with('products')->where('id', $id)->first();
        $brand->update(['status' => 1]);
        foreach ($brand->products as $product) {
            $product->update(['status' => 1]);
        }

        return back();
    }
    public function UnPublish($id)
    {

        $brand = Brand::with('products')->where('id', $id)->first();

        $brand->update(['status' => 0]);
        foreach ($brand->products as $product) {
            $product->update(['status' => 0]);
        }

        // Brand::where('id', $id)->update(array('status' => 0));
        return back();
    }
    public function PublishForEurasia($id)
    {

        $brand = Brand::with('products')->where('id', $id)->first();
        $brand->update(['status_2' => 1]);
        foreach ($brand->products as $product) {
            $product->update(['status_2' => 1]);
        }

        // Brand::where('id', $id)->update(array('status_2' => 1));
        return back();
    }
    public function UnPublishForEurasia($id)
    {
        $brand = Brand::with('products')->where('id', $id)->first();
        $brand->update(['status_2' => 0]);
        foreach ($brand->products as $product) {
            $product->update(['status_2' => 0]);
        }

        // Brand::where('id', $id)->update(array('status_2' => 0));
        return back();
    }
}
