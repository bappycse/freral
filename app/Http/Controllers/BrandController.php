<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:brands-list|brands-create|brands-edit|brands-delete', ['only' => ['index','store']]);
         $this->middleware('permission:brands-create', ['only' => ['create','store']]);
         $this->middleware('permission:brands-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:brands-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $brands = Brand::orderBy('brand_name','ASC')->get();
        return view('admin.pages.settings.brands.index', compact('brands'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // $brands = Brand::all();
        // return view('admin.pages.settings.brands.create', compact('brands'));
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
            'brand_name' => 'required',
            'slug' => 'required',
            'logo_description' => 'required',
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $file = $request->file('logo');
		$fileName = time() . '.' . $file->getClientOriginalExtension();
		$file->storeAs('public/images/brand/', $fileName);

		$brandData = [
            // 'code' => $request->code,
            'brand_name' => $request->brand_name,
            'slug' => $request->slug, 
            'logo_description' => $request->logo_description,  
            'logo' => $fileName,
        ];
		Brand::create($brandData);

        return redirect()->route('admin.brands.index')->with('success','Brand Created successfully!');

        // return $brandData;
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
        //
    }

    
    public function edit(Request $request) {

        if ($request->ajax()) {
            $id = $request->id;
		    $brand = Brand::find($id);
            $view = view('admin.pages.settings.brands.updateform', compact('brand'))->render();
            return response()->json(['html' => $view]);
        }
	}
    

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            // 'code'=> 'required',
            'brand_name' => 'required',
            'slug' => 'required',
            'logo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $fileName = '';
		$img = Brand::find($id);
        if ($request->hasFile('logo')) {
			$file = $request->file('logo');
			$fileName = time() . '.' . $file->getClientOriginalExtension();
			$file->storeAs('public/images/brand/', $fileName);
			if ($img->logo) {
				Storage::delete('public/images/brand/' . $img->logo);
			}
		} else {
			$fileName = $request->logo;
		}

		$brandData = [
            // 'code' => $request->code,
            'brand_name' => $request->brand_name,
            'slug' => $request->slug, 
            'logo_description' => $request->logo_description,  
            'logo' => $fileName,
        ];

        // return $brandData;
        Brand::where('id', $id)->update($brandData);

        return redirect()->route('admin.brands.index')->with('info','Brand Updated successfully!');
    }

    
    public function destroy($id)
    {
		$brand = Brand::find($id);
		if ($brand->logo) {
			Storage::delete('public/images/brand/' . $brand->logo);
		}
        Brand::destroy($id);
        return redirect()->back()->with('error','Brand Deleted successfully!');

    }
}
