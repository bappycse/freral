<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\ManufactureCountry;
use App\Models\Product;
use App\Models\ProductAvailability;
use App\Models\ProductColor;
use App\Models\ProductSize;
use App\Models\ProductUnit;
use App\Models\Warehouse;
use App\Traits\ImageUpload;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

class GroupProductController extends Controller
{
    use ImageUpload;

    public function index()
    {
        //
    }

    
    public function create(Request $request)
    {
        if ($request->session()->has('product')) {
            $product = $request->session()->get('product');
        } else {
            $product = NULL;
        }

        $catgories = Category::with(['subcategories' => function ($query) {
            $query->with('subcategories');
        }, 'parent'])->orderBy('name', 'ASC')->whereNull('parent_id')->get();

        $singleProducts = Product::with('brand')->orderBy('name', 'ASC')->where('product_type', 1)->get();
        $brands = Brand::orderBy('brand_name', 'ASC')->get();
        $colors = ProductColor::orderBy('name', 'ASC')->get();
        $sizes = ProductSize::orderBy('name', 'ASC')->get();
        $m_countries = ManufactureCountry::orderBy('name', 'ASC')->get();
        $warehouses = Warehouse::orderBy('name', 'ASC')->get();
        $product_units = ProductUnit::orderBy('name', 'ASC')->get();
        $product_availability = ProductAvailability::orderBy('title', 'ASC')->get();

        return view('admin.pages.product.create-group-product', compact(
            'brands',
            'catgories',
            'product',
            'colors',
            'sizes',
            'm_countries',
            'warehouses',
            'product_units',
            'product_availability',
            'singleProducts'
        ));
    }

    public function receiveData(Request $request)
    {
        $sdata = $request->session()->get('product');

        // return $request->all();
        switch ($request->step) {
            case ('step_1'):
                $data = $sdata;
                $data['product_type'] = $request->product_type;
                $data['name'] = $request->name;
                $data['sku'] = $request->sku;
                $data['slug'] = $request->slug;
                $data['brand_id'] = $request->brand_id;
                $data['product_size_id'] = $request->product_size_id;
                $data['product_color_id'] = $request->product_color_id;
                $data['top_selling'] = $request->top_selling;
                $data['stock_aleart'] = $request->stock_aleart;
                $data['shipping_type'] = $request->shipping_type;
                $data['flat_rate_value'] = $request->flat_rate_value;
                $data['product_availability_id'] = $request->product_availability_id;
                $data['stock_avilability'] = $request->stock_avilability;
                $data['manufacture_country_id'] = $request->manufacture_country_id;

                $cc = [];
                foreach ($request->category_id as $key => $value) {
                    $category = [
                        'category_id' => $request->category_id[$key],
                    ];
                    array_push($cc, $category);
                }
                $data['categories'] = $cc;

                // Log::info($data);

                $request->session()->put('product', $data);
                break;
       
            case ('step_2'):
                $data = $sdata;
               
                $g_p = [];
                foreach ($request->product_id as $key => $value) {
                    $product = [
                        'product_id' => $request->product_id[$key],
                    ];
                    array_push($g_p, $product);
                }
                $data['product_id'] = $g_p;

                // Log::info($data);

                $request->session()->put('product', $data);
                break;

            case ('step_3'):
                $data = $sdata;

                $g_pp = [];
                // $warehouses = Warehouse::all();
                foreach ($request->g_warehouse_id as $key => $value) {
                    $price = [
                        'warehouse_id' => $request->g_warehouse_id[$key],
                        'price' => 0,
                        'offer_price' => 0,
                        'quantity' => 0,
                        'offer_start_date' => NULL,
                        'offer_end_date' => NULL,
                        'tier_price_one' => $request->g_tier_price_one[$key],
                        'tier_quantity_one' => $request->g_tier_quantity_one[$key],
                        'tier_price_two' => $request->g_tier_price_two[$key],
                        'tier_quantity_two' => $request->g_tier_quantity_two[$key],
                        'tier_price_three' => $request->g_tier_price_three[$key],
                        'tier_quantity_three' => $request->g_tier_quantity_three[$key],
                    ];
                    array_push($g_pp, $price);
                }
                $data['prices'] = $g_pp;

                // Log::info($data);
                $request->session()->put('product',  $data);
                break;


            case ('step_4'):
                $data = $sdata;
                $data['product_unit_id'] = $request->product_unit_id;
                $data['weight'] = $request->weight;
                $data['length'] = $request->length;
                $data['width'] = $request->width;
                $data['height'] = $request->height;
                $data['tax_rate'] = $request->tax_rate;
                $data['featured'] = $request->featured;
                $data['hsn_code'] = $request->hsn_code;

                $request->session()->put('product',  $data);
                // Log::info($sdata);
                break;

            default:
                $data = NULL;
        }

        print_r($data['product_id']);

        // return $sdata;


    }
 
    public function store(Request $request)
    {
        $sdata = $request->session()->get('product');

        $data = $sdata;
        $data['visibility'] = $request->visibility;
        $data['group_display_type'] = $request->group_display_type;
        $data['product_created_date'] = $request->product_created_date;
        $data['product_exp_date'] = $request->product_exp_date;
        $data['mfr_part_number'] = $request->mfr_part_number;

        $data['description'] = $request->description;
        $data['short_description'] = $request->short_description;
        $data['specifications'] = $request->specifications;
        $data['warning'] = $request->warning;

        $data['hide_pos'] = $request->has('hide_pos');
        $data['hide_shop'] = $request->has('hide_shop');

        $data['created_by'] = Auth::user()->id;

        // file upload //
        if ($request->hasfile('manual')) {
            $manual = $request->file('manual');
            $folder = 'files';
            $data['manual'] = $this->uploadLocal($manual, null, $folder);
        }
        // multiple image upload //
        if ($request->hasfile('image')) {
            $dt['img'] = $request->file('image');
            $folder = 'images/product';

            $gg = [];
            foreach ($dt['img'] as $key => $value) {
                $imageName = $this->uploadLocal($value, null, $folder);
                $img = [
                    'image' => $imageName,
                ];
                array_push($gg, $img);
            }
            $data['images'] = $gg;
        }

        // Log::info($data);

        $product = Arr::only($data, [
            'product_type',
            'name',
            'sku',
            'slug',
            'brand_id',
            'product_size_id',
            'product_color_id',
            'manufacture_country_id',
            'top_selling',
            'stock_aleart',
            'product_availability_id',
            'stock_avilability',
            'shipping_type',
            'flat_rate_value',

            'product_unit_id',
            'weight',
            'length',
            'width',
            'height',
            'tax_rate',
            'featured',
            'hsn_code',

            'visibility',
            'group_display_type',
            'product_created_date',
            'product_exp_date',
            'mfr_part_number',
            'description',
            'short_description',
            'specifications',
            'warning',
            'manual',
            'hide_pos',
            'hide_shop',
            'created_by',

        ]);

        // return $data;

        $saved_product = Product::create($product);
        $saved_product->categories()->attach($data['categories']);
        $saved_product->groupProducts()->createMany($data['product_id']);
        $saved_product->productPrices()->createMany($data['prices']);
        $saved_product->productImages()->createMany($data['images']);

        // Log::info($data);
        $request->session()->forget('product');
        return back();
    }

   
    public function show($id)
    {
        //
    }

   
    public function edit($id)
    {
        //
    }

    
    public function update(Request $request, $id)
    {
        //
    }


    public function destroy($id)
    {
        //
    }
}
