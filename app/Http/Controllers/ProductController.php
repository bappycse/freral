<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ProductColor;
use App\Models\ProductSize;
use Illuminate\Support\Facades\Log;
use Session;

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
        if ($request->session()->has('product')) {
            $product = $request->session()->get('product');
        } else {
            $product = NULL;
        }

        $catgories = Category::orderBy('name', 'ASC')->whereNull('parent_id')->get();
        $brands = Brand::orderBy('brand_name', 'ASC')->get();
        $colors = ProductColor::orderBy('name', 'ASC')->get();
        $sizes = ProductSize::orderBy('name', 'ASC')->get();
        return view('admin.pages.product.create', compact('brands', 'catgories', 'product','colors','sizes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function receiveData(Request $request)
    {
        $sdata = $request->session()->get('product');
     
    switch($request->step){
    case('step_1'):
        $data['product_type'] = $request->product_type;
        $data['product_name'] = $request->product_name;
        $data['product_sku'] = $request->product_sku;
        $data['product_slug'] = $request->product_slug;
        $data['brand_id'] = $request->brand_id;
        $data['product_size_id'] = $request->product_size_id;
        $data['product_color_id'] = $request->product_color_id;
        $data['visibility'] = $request->visibility;
        $data['top_selling'] = $request->top_selling;
        $data['stock_avilability'] = $request->stock_avilability;
        $data['category_id'] = $request->category_id;
        $data['barcode'] = $request->barcode;
        $data['shipping_type'] = $request->shipping_type;
        $data['flat_rate_value'] = $request->flat_rate_value;
        $data['product_availability'] = $request->product_availability;
        $data['manufacture_country'] = $request->manufacture_country;

        $request->session()->put('product', $data);
        break;

        // case('step_2'):
        //     $data = $sdata;
        //     $data['price'] = $request->price;
        //     $data['quantity'] = $request->quantity;
        //     $request->session()->put('product',  $data);
        // break;

        case('step_3'):
            $data = $sdata;
            $data['unit'] = $request->unit;
            $data['weight'] = $request->weight;
            $data['length'] = $request->length;
            $data['width'] = $request->width;
            $data['height'] = $request->height;
            $data['packaging'] = $request->packaging;
            $data['tax_rate'] = $request->tax_rate;
            $data['featured'] = $request->featured;
            $data['hsn_code'] = $request->hsn_code;
            $request->session()->put('product',  $data);
            Log::info($sdata);
        break;

        // case('step_4'):
        //     $data = $sdata;
        //     $data['group_display_type'] = $request->group_display_type;
        //     $data['product_created_date'] = $request->product_created_date;
        //     $data['mfr_part_number'] = $request->mfr_part_number;
        //     $data['warning'] = $request->warning;
        //     $data['manual'] = $request->manual;
        //     $data['product_image'] = $request->product_image;
        //     $data['homepage'] = $request->homepage;
        //     $data['module'] = $request->module;
        //     $data['shop_module'] = $request->shop_module;
        //     $data['fields'] = $request->fields;
        //     $data['product_details'] = $request->product_details;
        //     $data['short_description'] = $request->short_description;
        //     $data['specifications'] = $request->short_description;
        //     $request->session()->put('product',  $data);
        //     Log::info($sdata);
        // break;

<<<<<<< HEAD
            if($request->step === 'step_3')
            {
                $data['unit'] = $request->unit;
                $data['sale_unit'] = $request->sale_unit;
                $data['purchase_unit'] = $request->purchase_unit;
                $data['product_cost'] = $request->product_cost;
                $data['product_price'] = $request->product_price;
                $data['promotion'] = $request->promotion;
            }
        //     if($request->step === 'step_4')
        //     {
        //         $data['tax'] = $request->tax;
        //         $data['method'] = $request->method;
        //         $data['alert'] = $request->method;
        //         $data['product_image'] = $request->product_image;
        //         $data['product_gallery_image'] = $request->product_gallery_image;
        //         $data['homepage'] = $request->homepage;
        //         $data['module'] = $request->module;
        //         $data['shop_module'] = $request->shop_module;
        //         $data['fields'] = $request->fields;
        //         $data['product_details'] = $request->product_details;
        //         $data['product_details_for_invoice'] = $request->product_details_for_invoice;
        //    }
        //    if($request->step === 'step_5')
        //    {
        //     $data['variants'] = $request->variants;
        //     $data['supplier'] = $request->supplier;
        //    }
        print_r($sdata);
=======
        // case('step_5'):
        //     $data = $sdata;
        //     $data['company'] = $request->company;
        //     $data['name'] = $request->name;
        //     $data['vat'] = $request->vat;
        //     $data['gst'] = $request->gst;
        //     $data['email'] = $request->email;
        //     $data['phone'] = $request->phone;
        //     $request->session()->put('product',  $data);
        //     Log::info($sdata);
        // break;

    default:
        'Empty';
    }
        print_r($sdata);
        
>>>>>>> c728cc756c09918ec4936e885809a233381c6b94
        //     Product::create($data);


    }
    public function store(Request $request)
    {
        $sdata = $request->session()->get('product');
     
    switch($request->step){
    case('step_1'):
        $data['product_type'] = $request->product_type;
        $data['product_name'] = $request->product_name;
        $data['product_sku'] = $request->product_sku;
        $data['product_slug'] = $request->product_slug;
        $data['brand_id'] = $request->brand_id;
        $data['product_size_id'] = $request->product_size_id;
        $data['product_color_id'] = $request->product_color_id;
        $data['visibility'] = $request->visibility;
        $data['top_selling'] = $request->top_selling;
        $data['stock_avilability'] = $request->stock_avilability;
        $data['category_id'] = $request->category_id;
        $data['barcode'] = $request->barcode;
        $data['shipping_type'] = $request->shipping_type;
        $data['flat_rate_value'] = $request->flat_rate_value;
        $data['product_availability'] = $request->product_availability;
        $data['manufacture_country'] = $request->manufacture_country;

        $request->session()->put('product', $data);
        break;

        // case('step_2'):
        //     $data = $sdata;
        //     $data['price'] = $request->price;
        //     $data['quantity'] = $request->quantity;
        //     $request->session()->put('product',  $data);
        // break;

        case('step_3'):
            $data = $sdata;
            $data['unit'] = $request->unit;
            $data['weight'] = $request->weight;
            $data['length'] = $request->length;
            $data['width'] = $request->width;
            $data['height'] = $request->height;
            $data['packaging'] = $request->packaging;
            $data['tax_rate'] = $request->tax_rate;
            $data['featured'] = $request->featured;
            $data['hsn_code'] = $request->hsn_code;
            $request->session()->put('product',  $data);
        break;

        case('step_4'):
            $data = $sdata;
            $data['group_display_type'] = $request->group_display_type;
            $data['product_created_date'] = $request->product_created_date;
            $data['mfr_part_number'] = $request->mfr_part_number;
            $data['warning'] = $request->warning;
            $data['manual'] = $request->manual;
            $data['product_image'] = $request->product_image;
            $data['homepage'] = $request->homepage;
            $data['module'] = $request->module;
            $data['shop_module'] = $request->shop_module;
            $data['fields'] = $request->fields;
            $data['product_details'] = $request->product_details;
            $data['short_description'] = $request->short_description;
            $data['specifications'] = $request->short_description;
            $request->session()->put('product',  $data);
            Log::info($sdata);
            $request->session()->forget('product');
        break;

        // case('step_5'):
        //     $data = $sdata;
        //     $data['company'] = $request->company;
        //     $data['name'] = $request->name;
        //     $data['vat'] = $request->vat;
        //     $data['gst'] = $request->gst;
        //     $data['email'] = $request->email;
        //     $data['phone'] = $request->phone;
        //     $request->session()->put('product',  $data);
        //     Log::info($sdata);
        // break;

    default:
        'Empty';
    }
        print_r($sdata);
        
        //     Product::create($data);

        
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
