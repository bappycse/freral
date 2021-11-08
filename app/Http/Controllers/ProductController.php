<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $products = Product::all();
        return view('admin.pages.product.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $product = $request->session()->get('product');

        $catgories = Category::orderBy('name', 'ASC')->get();
        $brands = Brand::orderBy('brand_name', 'ASC')->get();
        return view('admin.pages.product.create', compact('brands', 'catgories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $product = $request->all();
        // if ($request->step === 'step_1') {
        //     $validatedData = $request->validate([
        //         'product_type' => 'required',
        //         'product_name' => 'required',
        //         'product_sku' => 'required',
        //         'product_slug' => 'required',
        //         'product_secondary_name' => 'required',
        //         'product_kg' => 'required',
        //         'barcode' => 'required',
        //         'brand' => 'required',
        //     ]);
        // }
       
           
            // $request->session()->put('product', $product);
       

        // if(empty($request->session()->get('product'))){
        //     $product = new Product();
        //     $product->fill($validatedData);
        //     $request->session()->put('product', $product);
        // }else{
        //     $product = $request->session()->get('product');
        //     $product->fill($validatedData);
        //     $request->session()->put('product', $product);
        // }

        // $data = $request->all();

        // print_r($data);
        $data = $request->session()->all();
        // Product::create($data);
        // return back();
        return $data;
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
    public function edit($id)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function import_csv()
    {
        return 'Ok';
    }
}
