<?php

namespace App\Http\Controllers;

use App\Models\ProductSize;
use Illuminate\Http\Request;
use App\Helper\File;
use Illuminate\Support\Facades\Storage;

class ProductSizeController extends Controller
{
    use file;

    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 5;

        $productsize = ProductSize::orderBy('id', 'DESC')->paginate($per_page);
        return view('admin.pages.settings.productsize.index', compact('productsize'));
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
        $this-> validate($request, [
            'name' => 'required',
        ]);
        
        $product_size = [
            'name' => $request->name,
            'status' => 1,
        ];

        ProductSize::create($product_size);
        return redirect()->route('admin.productsize.index')->with('success', 'Product Size Created successfully!');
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
            $product_size = ProductSize::findOrFail($id);
            $view = view('admin.pages.settings.productsize.updateform', compact('product_size'))->render();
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
        $this -> validate($request, [
            'name' => 'required',
        ]);

        $product_size = [
            'name' => $request->name,
        ];

        ProductSize::where('id', $id)->update($product_size);
        return redirect()->route('admin.productsize.index')->with('info', 'Size Updated Successfully!');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product_size = ProductSize::findOrFail($id);
        
        ProductSize::destroy($id);
        return redirect()->back()->with('error', 'Size Deleted successfully!');
    }

    public function status($id)
    {
        $size = ProductSize::findOrFail($id);
        if ($size->status == 0) {
            ProductSize::where('id', $id)->update(['status'=>1]);
        } else {
            ProductSize::where('id', $id)->update(['status'=>0]);
        }
        return redirect()->route('admin.productsize.index')->with('success', 'Product Size Update successfully!');
    }
}
