<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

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
        
        if($request->step === 'step_1')
        {
             $data['product_type'] = $request->product_type;
             $data['product_name'] = $request->product_name;
             $data['product_sku'] = $request->product_sku;
             $data['product_slug'] = $request->product_slug;
             $data['product_secondary_name'] = $request->product_secondary_name;
             $data['product_kg'] = $request->product_kg;
             $data['barcode'] = $request->barcode;
             $data['brand'] = $request->brand;
        }
        if($request->step === 'step_2')
        {
            $data['category'] = $request->category;
            $data['sub_category'] = $request->sub_category;
       }
        if($request->step === 'step_3')
        {
            $data['unit'] = $request->unit;
            $data['sale_unit'] = $request->sale_unit;
            $data['purchase_unit'] = $request->purchase_unit;
            $data['product_cost'] = $request->product_cost;
            $data['product_price'] = $request->product_price;
            $data['promotion'] = $request->promotion;
        }
        if($request->step === 'step_4')
        {
            $data['tax'] = $request->tax;
            $data['method'] = $request->method;
            $data['alert'] = $request->method;
            $data['product_image'] = $request->product_image;
            $data['product_gallery_image'] = $request->product_gallery_image;
            $data['homepage'] = $request->homepage;
            $data['module'] = $request->module;
            $data['shop_module'] = $request->shop_module;
            $data['fields'] = $request->fields;
            $data['product_details'] = $request->product_details;
            $data['product_details_for_invoice'] = $request->product_details_for_invoice;
       }
       if($request->step === 'step_5')
       {
        $data['variants'] = $request->variants;
        $data['supplier'] = $request->supplier;
       }
    //    $productArr = Arr::only($data,[
    //     'product_type',
    //     'product_name',
    //     'product_sku',
    //     'product_secondary_name',
    //     'product_slug',
    //     'product_kg',
    //     'barcode',
    //     'brand',
    //     'category',
        
    //    ]);
    Log::info($data);
        return  $data;
//         $product = Product::create($productArr);
//         Product::create($product);
//         ProductImage::create();
// $product->prices()->createMany($productPrices);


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
