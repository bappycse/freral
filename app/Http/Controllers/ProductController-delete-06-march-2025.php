<?php

namespace App\Http\Controllers;

use App\Exports\ProductPurchaseReportExport;
use App\Exports\ProductPurchaseReturnReportExport;
use App\Exports\ProductQuantityAdjustmentReportExport;
use App\Exports\ProductQuatationReportExport;
use App\Exports\ProductReturnReportExport;
use App\Exports\ProductSalesReportExport;
use App\Exports\ProductTransferReportExport;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ManufactureCountry;
use App\Models\ProductAvailability;
use App\Models\ProductColor;
use App\Models\ProductPrice;
use App\Models\ProductSize;
use App\Models\ProductUnit;
use App\Models\Warehouse;
use App\Models\ComboProduct;
use App\Traits\ImageUpload;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Helper\File;
use App\Imports\ImportProduct;
use App\Models\ProductImage;
use App\Models\ProductOrderItem;
use App\Models\ProductReturnItem;
use App\Models\PurchaseItem;
use App\Models\PurchaseReturnItem;
use App\Models\QuantityAdjustmentItem;
use App\Models\QuotationItem;
use App\Models\TransferItem;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;
use PDF;

class ProductController extends Controller
{
    use ImageUpload; // for file upload ..
    use File; // for only image file upload and resize image, with multiple image.

    // for controller Permission manage
    function __construct()
    {
        $this->middleware('permission:products-list|products-create|products-edit|products-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:products-create', ['only' => ['create', 'store', 'importProduct']]);
        $this->middleware('permission:products-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:products-delete', ['only' => ['destroy',]]);
    }

    public function index(Request $request)
    {
        $warehouses = Warehouse::where('status', 1)->get();
        $per_page = \Request::get('per_page') ?: 10;
        $keyword = $request->keyword;
        $products = Product::with([
            'brand',
            'unit'

        ])
            ->where('product_type', 1)
            ->orderBy('id', 'DESC')
            ->withFilters($keyword)
            ->paginate($per_page)
            ->withQueryString();
        //return $products;
        //exit;
        return view('admin.pages.product.index', compact('products', 'warehouses', 'per_page', 'keyword'));

        // ,'productPrices' => function ($query) {
        // $query->with('warehouse');
        // }
    }
    // for get filtered result by warehouse
    public function getDataByWarehouse($warehouse_id)
    {
        $result = ProductPrice::where('warehouse_id', $warehouse_id)
            ->where('quantity', '>', 0)
            ->pluck('product_id')->toArray();
        $warehouses = Warehouse::all();
        $products = Product::with([
            'brand',
            'categories',
            'unit',
            'productImages' => function ($query) {
                $query->where('web_id', 1);
            },
            'productPrices' => function ($query) {
                $query->with('warehouse');
            }
        ])
            ->where('product_type', 1)
            ->whereIn('id', $result)
            ->orderBy('id', 'DESC')
            ->get();

        return view('admin.pages.product.index', compact('products', 'warehouses'));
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

        $brands = Brand::orderBy('brand_name', 'ASC')->get();
        $colors = ProductColor::orderBy('name', 'ASC')->get();
        $sizes = ProductSize::orderBy('name', 'ASC')->get();
        $m_countries = ManufactureCountry::all();
        $warehouses = Warehouse::orderBy('id', 'ASC')->get();
        $product_units = ProductUnit::orderBy('id', 'ASC')->get();
        $product_availability = ProductAvailability::orderBy('title', 'ASC')->get();

        return view('admin.pages.product.create', compact(
            'brands',
            'catgories',
            'product',
            'colors',
            'sizes',
            'm_countries',
            'warehouses',
            'product_units',
            'product_availability'
        ));
    }

    /*
    for get sub categories result under parent category, it's return sub categories html by render.
    */

    public function getSubCategories(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $subcategories = Category::where('parent_id', $id)->get();
            $view = view('admin.pages.product.sub_category_data', compact('subcategories'))->render();
            return response()->json(['html' => $view]);
        }
    }

    /*
    this method used for create product data, at first received data and store in session click step by step using by step-from ajax.
    */
    public function receiveData(Request $request)
    {
        $sdata = $request->session()->get('product');

        // return $request->all();
        switch ($request->step) {
            case ('step_1'):
                $data = $sdata;
                $data['product_type'] = $request->product_type;
                $data['nameeditcheck'] = $request->nameeditcheck;
                $data['name'] = $request->name;
                $data['skueditcheck'] = $request->skueditcheck;
                $data['sku'] = $request->sku;
                $data['slug'] = $request->slug;
                $data['slugeditcheck'] = $request->slugeditcheck;
                $data['brand_id'] = $request->brand_id;
                $data['product_size_id'] = $request->product_size_id;
                $data['product_color_id'] = $request->product_color_id;
                $data['top_selling'] = $request->top_selling;
                $data['stock_aleart'] = $request->stock_aleart;
                $data['buy_with_point'] = $request->buy_with_point;
                $data['shipping_type'] = $request->shipping_type;
                $data['flat_rate_value'] = $request->flat_rate_value;
                $data['product_availability_id'] = $request->product_availability_id;
                $data['stock_avilability'] = $request->stock_avilability;
                $data['manufacture_country_id'] = $request->manufacture_country_id;
                $data['cost_price'] = $request->cost_price != NULL ? $request->cost_price : 0;
                $data['wholesale_price'] = $request->wholesale_price != NULL ? $request->wholesale_price : 0;
                $data['status'] = $request->cost_price == 0 ? 0 : 1;
                $data['status_2'] = 0;

                if ($request->category_id) {

                    $cc = [];
                    foreach ($request->category_id as $key => $value) {
                        $category = [
                            'category_id' => $request->category_id[$key],
                        ];
                        if (!in_array($category, $cc, true)) {
                            array_push($cc, $category);
                        }
                    }
                    $data['categories'] = $cc;
                } else {
                    $data['categories'] = [];
                }
                // Log::info($data);

                $request->session()->put('product', $data);
                break;

            case ('step_2'):
                $data = $sdata;

                $pp = [];
                $warehouses = Warehouse::where('status', 1)->get();
                foreach ($warehouses as $key => $value) {
					if($value->id==3){
						$price = [
							'warehouse_id' => $value->id,
							'price' => $request->price[$key],
							'price_2' => $request->price_2[$key],
							'offer_price' => $request->offer_price[$key],
							'offer_price_2' => $request->offer_price_2[$key],
							'quantity' => $request->quantity[$key],
							'offer_start_date' => '2024-12-10',
							'offer_start_date_2' => '2024-12-10',
							'offer_end_date' => '2024-12-31',
							'offer_end_date_2' => '2024-12-31',
							'tier_price_one' => $request->tier_price_one[$key],
							'tier_quantity_one' => $request->tier_quantity_one[$key],
							'tier_price_two' => $request->tier_price_two[$key],
							'tier_quantity_two' => $request->tier_quantity_two[$key],
							'tier_price_three' => $request->tier_price_three[$key],
							'tier_quantity_three' => $request->tier_quantity_three[$key],
						];
					}else{
						$price = [
							'warehouse_id' => $value->id,
							'price' => $request->price[$key],
							'price_2' => $request->price_2[$key],
							'offer_price' => $request->offer_price[$key],
							'offer_price_2' => $request->offer_price_2[$key],
							'quantity' => $request->quantity[$key],
							'offer_start_date' => $request->offer_start_date[$key],
							'offer_start_date_2' => $request->offer_start_date_2[$key],
							'offer_end_date' => $request->offer_end_date[$key],
							'offer_end_date_2' => $request->offer_end_date_2[$key],
							'tier_price_one' => $request->tier_price_one[$key],
							'tier_quantity_one' => $request->tier_quantity_one[$key],
							'tier_price_two' => $request->tier_price_two[$key],
							'tier_quantity_two' => $request->tier_quantity_two[$key],
							'tier_price_three' => $request->tier_price_three[$key],
							'tier_quantity_three' => $request->tier_quantity_three[$key],
						];
					}
                    
                    array_push($pp, $price);
                }
                $data['prices'] = $pp;

                Log::info($data);
                $request->session()->put('product',  $data);
                break;

            case ('step_3'):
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

        print_r($sdata);
        // return $sdata;

    }

    public function store(Request $request)
    {
        $sdata = $request->session()->get('product');

        // dd($sdata);
        $data = $sdata;
        $data['visibility'] = $request->visibility;
        $data['group_display_type'] = $request->group_display_type;
        $data['product_created_date'] = $request->product_created_date;
        $data['product_exp_date'] = $request->product_exp_date;
        $data['mfr_part_number'] = $request->mfr_part_number;
        $data['packaging'] = $request->packaging;

        $data['description'] = $request->description;
        $data['short_description'] = $request->short_description;
        $data['specifications'] = $request->specifications;
        $data['warning'] = $request->warning;

        $data['meta_title'] = $request->meta_title;
        $data['meta_keyword'] = $request->meta_keyword;
        $data['meta_description'] = $request->meta_description;

        $data['hide_pos'] = $request->has('hide_pos');
        $data['hide_shop'] = $request->has('hide_shop');

        $data['created_by'] = Auth::user()->id;

        // file upload using trait //
        if ($request->hasfile('manual')) {
            $manual = $request->file('manual');
            $folder = 'files';
            $data['manual'] = $this->uploadLocal($manual, null, $folder);
        }

        // multiple image upload using File trait//
        $data['images'] = [];
        if ($request->file('image')) {
            $file['img'] = $request->file('image');

            $path1 = 'product/normal';
            $path2 = 'product/large';
            $path3 = 'product/thumb';
            $path4 = 'product/thumb2';

            foreach ($file['img'] as $key => $value) {

                $url_1 = $this->file($value, $path1, 470, 470);
                $url_2 = $this->file($value, $path2, NULL, NULL);
                $url_3 = $this->file($value, $path3, 150, 150);
                $url_4 = $this->file($value, $path4, 150, 150);

                $img = [
                    'image' => $url_1,
                    'large_image' => $url_2,
                    'image_thumb' => $url_3,
                    'image_thumb2' => $url_4,
                    'web_id' => 1,
                ];
                array_push($data['images'], $img);
            }
        }
        // Log::info($data);
        // dd($data['images']);


        if ($data['slug'] == null || $data['slug'] == '') {
            $data['slug'] = Str::slug($data['name']);
            $prd_slg = Product::where('slug', $data['slug'])->first();
            if ($prd_slg) {
                $data['slug'] = $data['sku'] . Str::slug($data['name']);
            }
        }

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
            'buy_with_point',
            'product_availability_id',
            'stock_avilability',
            'shipping_type',
            'flat_rate_value',
            'cost_price',
            'wholesale_price',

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
            'packaging',
            'description',
            'short_description',
            'specifications',
            'warning',
            'manual',
            'hide_pos',
            'hide_shop',
            'created_by',
            'meta_title',
            'meta_keyword',
            'meta_description',
            'status',
            'status_2',

        ]);
        $prices_data = [];
        $i = 1;
        foreach ($data['prices'] as $key => $value) {
            if ($i == 1) {
                $price = $value['price'];
                $price_2 = $value['price_2'];
                $offer_price = $value['offer_price'];
                $offer_price_2 = $value['offer_price_2'];
                $offer_start_date = $value['offer_start_date'];
                $offer_start_date_2 = $value['offer_start_date_2'];
                $offer_end_date = $value['offer_end_date'];
                $offer_end_date_2 = $value['offer_end_date_2'];
            }
            $price_data = [
                'warehouse_id' => $value['warehouse_id'],
                'price' => $price,
                'price_2' => $price_2,
                'offer_price' => $offer_price,
                'offer_price_2' => $offer_price_2,
                'quantity' => 0,//$value['quantity'],
                'offer_start_date' => $offer_start_date,
                'offer_start_date_2' => $offer_start_date_2,
                'offer_end_date' => $offer_end_date,
                'offer_end_date_2' => $offer_end_date_2,
                'tier_price_one' => $value['tier_price_one'],
                'tier_quantity_one' => $value['tier_quantity_one'],
                'tier_price_two' => $value['tier_price_two'],
                'tier_quantity_two' => $value['tier_quantity_two'],
                'tier_price_three' => $value['tier_price_three'],
                'tier_quantity_three' => $value['tier_quantity_three'],
            ];
            array_push($prices_data, $price_data);
            $i++;
        }
        // dd($price_data);
        // Log::info($prices_data);

        $brand = Brand::findOrFail($product['brand_id']);

        $saved_product = Product::create($product);

        $saved_product->categories()->attach($data['categories']);
        $brand->categories()->attach($data['categories']);

        $saved_product->productPrices()->createMany($prices_data);
        $saved_product->productImages()->createMany($data['images']);

        // Log::info($data);
        $request->session()->forget('product');
        return redirect()->route('admin.products.index')->with('success', 'Product Created successfully!');

        // dd($data);
    }

    public function show(Request $request, $id)
    {
        $result = Product::with(['brand', 'unit', 'categories' => function ($query) {
            $query->with('parent');
        }, 'productImages' => function ($query) {
            $query->where('web_id', 1);
        }, 'productPrices' => function ($query) {
            $query->with(['warehouse' => function ($query) {
                $query->where('status', 1);
            }]);
        }, 'purchase_item'])->findOrFail($request->id);
        if ($result->purchase_item->sum('quantity') > 0) {
            $result->avg_cost = ceil($result->purchase_item->sum('total_cost') / $result->purchase_item->sum('quantity'));
        } else {
            $result->avg_cost = $result->cost_price;
        }

        $view = view('admin.pages.product.product_details_modal_body', compact('result'))->render();
        return response()->json(['html' => $view]);
    }


    public function edit(Request $request, $id)
    {
        if ($request->session()->has('product')) {
            $product = $request->session()->get('product');
        } else {
            $product = NULL;
        }

        $product = Product::with([
            'categories',
            'productPrices',
            'productImages' => function ($query) {
                $query->where('web_id', 1);
            },
            'brand'
        ])->findOrFail($id);

        $catgories = Category::with(['subcategories' => function ($query) {
            $query->with('subcategories');
        }, 'parent'])->orderBy('name', 'ASC')->whereNull('parent_id')->get();

        $brands = Brand::orderBy('brand_name', 'ASC')->get();
        $colors = ProductColor::orderBy('name', 'ASC')->get();
        $sizes = ProductSize::orderBy('name', 'ASC')->get();
        $m_countries = ManufactureCountry::all();
        $warehouses = Warehouse::where('status', 1)->orderBy('id', 'ASC')->get();
        $product_units = ProductUnit::orderBy('id', 'ASC')->get();
        $product_availability = ProductAvailability::orderBy('title', 'ASC')->get();

        return view('admin.pages.product.edit', compact(
            'product',
            'catgories',
            'brands',
            'colors',
            'sizes',
            'm_countries',
            'warehouses',
            'product_units',
            'product_availability'
        ));
    }


    public function update(Request $request, $id)
    {
        $sdata = $request->session()->get('product');
        //echo $sdata['sku'];exit;

        $product_model = Product::find($id);
        //print_r($product_model);exit;

        $data = $sdata;
        if($sdata['nameeditcheck']==1 && $sdata['nameeditcheck']!=''){
			$data['name'] = $sdata['name'];
		}else{
			$data['name'] = $product_model->name;
		}

		if($sdata['skueditcheck']==1 && $sdata['skueditcheck']!=''){
			$data['sku'] = $sdata['sku'];
		}else{
			$data['sku'] = $product_model->sku;
		}
        $data['visibility'] = $request->visibility;
        $data['group_display_type'] = $request->group_display_type;
        $data['product_created_date'] = $request->product_created_date;
        $data['product_exp_date'] = $request->product_exp_date;
        $data['mfr_part_number'] = $request->mfr_part_number;
        $data['packaging'] = $request->packaging;

        $data['description'] = $request->description;
        $data['short_description'] = $request->short_description;
        $data['specifications'] = $request->specifications;
        $data['warning'] = $request->warning;

        $data['meta_title'] = $request->meta_title;
        $data['meta_keyword'] = $request->meta_keyword;
        $data['meta_description'] = $request->meta_description;

        $data['hide_pos'] = $request->has('hide_pos');
        $data['hide_shop'] = $request->has('hide_shop');

        $data['created_by'] = Auth::user()->id;

        // file upload using trait//
        if ($request->hasfile('manual')) {
            $manual = $request->file('manual');
            $folder = 'files';
            $data['manual'] = $this->uploadLocal($manual, null, $folder);
        }

        // multiple image upload using File trait//

        $data['images'] = [];
        if ($request->file('image')) {
            $file['img'] = $request->file('image');

            $path1 = 'product/normal';
            $path2 = 'product/large';
            $path3 = 'product/thumb';
            $path4 = 'product/thumb2';

            foreach ($file['img'] as $key => $value) {

                $url_1 = $this->file($value, $path1, 470, 470);
                $url_2 = $this->file($value, $path2, NULL, NULL);
                $url_3 = $this->file($value, $path3, 150, 150);
                $url_4 = $this->file($value, $path4, 150, 150);

                $img = [
                    'image' => $url_1,
                    'large_image' => $url_2,
                    'image_thumb' => $url_3,
                    'image_thumb2' => $url_4,
                    'web_id' => 1,
                ];
                array_push($data['images'], $img);
            }
        } else {
            $data['images'] = [];
        }

        // Log::info($data);

        // dd($data['images']);

        // if ($data['slug'] == null || $data['slug'] == '') {
        // $data['slug'] = Str::slug($data['name']);
        // $prd_slg = Product::where('slug',$data['slug'])->first();
        // if ($prd_slg) {
        // $data['slug'] = $data['sku'].Str::slug($data['name']);
        // }
        // }

        $product = Arr::only($data, [
            'product_type',
            'name',
            'sku',
            'brand_id',
            'product_size_id',
            'product_color_id',
            'manufacture_country_id',
            'top_selling',
            'stock_aleart',
            'buy_with_point',
            'product_availability_id',
            'stock_avilability',
            'shipping_type',
            'flat_rate_value',
            'cost_price',
            'wholesale_price',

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
            'packaging',
            'description',
            'short_description',
            'specifications',
            'warning',
            'manual',
            'hide_pos',
            'hide_shop',
            'created_by',

            'meta_title',
            'meta_keyword',
            'meta_description',

        ]);

        $product_model = Product::find($id);
        $product_model->update($product);

        if (isset($data['categories']) && $data['categories'] != []) {
            $brand = Brand::find($product['brand_id']);
            if (isset($brand) && $brand != []) {
                $brand->categories()->detach();
                $brand->categories()->attach($data['categories']);
            }
            if ($product_model) {
                $product_model->categories()->detach();
                $product_model->categories()->attach($data['categories']);
            }
        }
        if (isset($data['prices'])) {
            $product_model->productPrices()->forcedelete();
            $product_model->productPrices()->createMany($data['prices']);
        }



        if (isset($data['images'])) {
            // dd($data['images']);
            // $product_model->productImages()->forcedelete();
            $product_model->productImages()->createMany($data['images']);
        }

        // Log::info($data);
        $request->session()->forget('product');
        return redirect()->route('admin.products.index')->with('info', 'Product Updated successfully!');
    }

    public function destroy($id)
    {
        $product_on_purchase_item = PurchaseItem::where('product_id', $id)->first();
        $product_on_adjustment_item = QuantityAdjustmentItem::where('product_id', $id)->first();
        if ($product_on_purchase_item ||  $product_on_adjustment_item) {
            return redirect()->back()->with('error', 'Product can not be deleted as it has purchase attachment.');
        } else {
            $product_model = Product::findOrFail($id);
            $product_model->delete();
            $product_model->categories()->detach();
            $product_model->productPrices()->delete();
            $product_model->productImages()->delete();

            return redirect()->back()->with('error', 'Product Deleted successfully!');
        }
    }

    public function remove_product_image(Request $request)
    {
        if ($request->ajax()) {
            $productImage = ProductImage::findOrFail($request->id);

            Storage::delete('public' . $productImage->image);
            Storage::delete('public' . $productImage->large_image);
            Storage::delete('public' . $productImage->image_thumb);
            Storage::delete('public' . $productImage->image_thumb2);

            $productImage->forcedelete();

            return response()->json($productImage);
        }
    }

    public function productPublish($id)
    {
        Product::where('id', $id)->update(array('status' => 1));
        return back();
    }
    public function productUnPublish($id)
    {
        Product::where('id', $id)->update(array('status' => 0));
        return back();
    }
    public function productPublishForEurasia($id)
    {
        Product::where('id', $id)->update(array('status_2' => 1));
        return back();
    }
    public function productUnPublishForEurasia($id)
    {
        Product::where('id', $id)->update(array('status_2' => 0));
        return back();
    }

    /* product search result by product sku or name for sale or like that.. */
    public function search_product(Request $request)
	{
		$search_result = $request->term;
		$products = collect(); // Start with an empty collection
		$results = [];

		// First, check if there's a full match for the SKU
		$product = Product::select("id", "name", "sku")
			->where('status', 1)
			->where('product_type', 1)
			->where('sku', $search_result)
			->first();

		// If no full match, check for other conditions
		if (!$product && strlen($search_result) >= 5) {
			// Check if SKU contains the last 5 characters of the search result
			$products = Product::select("id", "name", "sku")
				->where('status', 1)
				->where('product_type', 1)
				->where(function ($query) use ($search_result) {
					$query->where('sku', 'like', '%' . substr($search_result, -5)) // Last 5 characters
						  ->orWhere('sku', 'like', '%' . $search_result . '-%'); // SKU with -1,-2, etc.
				})
				->get();
		}

		// If no product yet, check if it's a name match
		if (!$product && $products->isEmpty()) {
			$products = Product::select("id", "name", "sku")
				->where('status', 1)
				->where('product_type', 1)
				->where('name', 'LIKE', "%$search_result%")
				->orWhere('sku', 'LIKE', "%$search_result%")
				->get();
		}

		// If we have a single product (from full match), return it
		if ($product) {
			$results[] = array('value' => $product->name, 'data' => $product->id, 'total_item' => 1);
		} elseif (!$products->isEmpty()) {
			// If multiple products, return the list
			$total_items = $products->count();
			foreach ($products as $product) {
				$results[] = array('value' => $product->sku . ' - ' . $product->name, 'data' => $product->id, 'total_item' => $total_items);
			}
		} else {
			// No products found
			$results[] = array('value' => "Product Not Found!", 'data' => 0, 'total_item' => 0);
		}

		return response()->json($results);
	}


	/* product search result by product sku or name for sale or like that.. */
    public function search_product_list(Request $request)
    {
        $products = [];
        $search_result = $request->term;

        $product = Product::select("id", "name")
            ->where('status', 1)
            ->where('product_type', 1)
            ->where('sku', $search_result)
            ->first();

        if ($product == '') {
            $product = Product::select("id", "name")
                ->where('status', 1)
                ->where('product_type', 3)
                ->where('sku', $search_result)
                ->first();
            if ($product == '') {
                $product = Product::select("id", "name")
                    ->where('status_2', 1)
                    ->where('product_type', 3)
                    ->where('sku', $search_result)
                    ->first();
            }
        }

        if ($product == '' || $product == null) {
            $products = Product::select("id", "name")
                ->where('status', 1)
                ->where('product_type', 1)
                ->where('name', 'LIKE', "%$search_result%")
                ->get();

            if ($products->isEmpty()) {
                $products = Product::select("id", "name")
                    ->where('status', 1)
                    ->where('product_type', 1)
                    ->where('sku', 'LIKE', "%$search_result%")
                    ->get();
            }
        }
        // return ($products);
        if ($product) {
            $results[] = array('value' => $product->name, 'data' => $product->id, 'total_item' => 1);
            return  response()->json($results);
        } elseif (!$products->isEmpty()) {
            $total_items = count($products);
            foreach ($products as $product) {
                $results[] = array('value' => $product->name, 'data' => $product->id, 'total_item' => $total_items);
            }
            return  response()->json($results);
        } else {
            $msg = "Product Not Found!";
            $results[] = array('value' =>  $msg, 'data' => 0, 'total_item' => 0);
            return response()->json($results);
        }
    }
    public function search_group_product(Request $request)
    {
        $products = [];
        $search_result = $request->term;

        $product = Product::select("id", "name")
            // ->where('status', 1)
            ->where('product_type', 2)
            ->where('sku', $search_result)
            ->first();

        if ($product == '' || $product == null) {
            $products = Product::select("id", "name")
                // ->where('status', 1)
                ->where('product_type', 2)
                ->where('name', 'LIKE', "%$search_result%")
                ->get();

            if ($products->isEmpty()) {
                $products = Product::select("id", "name")
                    // ->where('status', 1)
                    ->where('product_type', 2)
                    ->where('sku', 'LIKE', "%$search_result%")
                    ->get();
            }
        }
        // return ($products);
        if ($product) {
            $results[] = array('value' => $product->name, 'data' => $product->id, 'total_item' => 1);
            return  response()->json($results);
        } elseif (!$products->isEmpty()) {
            $total_items = count($products);
            foreach ($products as $product) {
                $results[] = array('value' => $product->name, 'data' => $product->id, 'total_item' => $total_items);
            }
            return  response()->json($results);
        } else {
            $msg = "Product Not Found!";
            $results[] = array('value' =>  $msg, 'data' => 0, 'total_item' => 0);
            return response()->json($results);
        }
    }

    public function search_combo_product(Request $request)
    {
        $products = [];
        $search_result = $request->term;

        $product = Product::select("id", "name")
            // ->where('status', 1)
            ->where('product_type', 3)
            ->where('sku', $search_result)
            ->first();

        if ($product == '' || $product == null) {
            $products = Product::select("id", "name")
                // ->where('status', 1)
                ->where('product_type', 3)
                ->where('name', 'LIKE', "%$search_result%")
                ->get();

            if ($products->isEmpty()) {
                $products = Product::select("id", "name")
                    // ->where('status', 1)
                    ->where('product_type', 3)
                    ->where('sku', 'LIKE', "%$search_result%")
                    ->get();
            }
        }
        // return ($products);
        if ($product) {
            $results[] = array('value' => $product->name, 'data' => $product->id, 'total_item' => 1);
            return  response()->json($results);
        } elseif (!$products->isEmpty()) {
            $total_items = count($products);
            foreach ($products as $product) {
                $results[] = array('value' => $product->name, 'data' => $product->id, 'total_item' => $total_items);
            }
            return  response()->json($results);
        } else {
            $msg = "Product Not Found!";
            $results[] = array('value' =>  $msg, 'data' => 0, 'total_item' => 0);
            return response()->json($results);
        }
    }

    /* product search result by product sku or name for purchase or like that.. */
    public function search_product_for_purchase(Request $request)
    {
        $products = [];
        $search_result = $request->term;

        $product = Product::select("id", "name")
            // ->where('status', 1)
            ->where(function ($query) {
                $query->where('product_type', 1)
                    ->orWhere('product_type', 3);
            })
            ->where('sku', $search_result)
            ->first();

        if ($product == '' || $product == null) {
            $products = Product::select("id", "name")
                // ->where('status', 1)
                ->where(function ($query) {
                    $query->where('product_type', 1)
                        ->orWhere('product_type', 3);
                })
                ->where('sku', 'LIKE', "%$search_result%")
                ->get();

            if ($products->isEmpty()) {
                $products = Product::select("id", "name")
                    // ->where('status', 1)
                    ->where(function ($query) {
                        $query->where('product_type', 1)
                            ->orWhere('product_type', 3);
                    })
                    ->where('name', 'LIKE', "%$search_result%")
                    ->get();
            }
        }

        // return ($products);
        if ($product) {
            $results[] = array('value' => $product->name, 'data' => $product->id, 'total_item' => 1);
            return  response()->json($results);
        } elseif (!$products->isEmpty()) {
            $total_items = count($products);
            foreach ($products as $product) {
                $results[] = array('value' => $product->name, 'data' => $product->id, 'total_item' => $total_items);
            }
            return  response()->json($results);
        } else {
            $msg = "Product Not Found!";
            $results[] = array('value' =>  $msg, 'data' => 0, 'total_item' => 0);
            return response()->json($results);
        }
    }

    /* this method is retured product details for sale or return sale or like that */
    /*public function search_product_details(Request $request)
    {

        $product_id = $request->id;
        $warehouse_id = $request->warehouse_id;
        $web_id = $request->web_id;
        $sale_quantity = $request->sale_quantity;
        $customer_id = $request->customer_id;
        $sale_price = $request->sale_price;
        $type = $request->type;

        $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->where('products.id', $product_id)
            ->where('product_prices.warehouse_id', $warehouse_id)
            ->where('product_prices.quantity', '>', 0)
            ->where('product_prices.deleted_at', NULL)
            ->first();

        if ($product_details) {
            $cart_product_list_data = Session::get('cart_product_list');

            $product_details['last_sl'] = $cart_product_list_data ? count($cart_product_list_data) : 0;
            $order_warehouse_customer = $request->session()->get('order_warehouse_customer');
            if (!$order_warehouse_customer) {
                $order_warehouse_customers = array(

                    "warehouse_id" => $warehouse_id,
                    "customer_id" => $customer_id,
                    "web_id" =>  $web_id ?? '',


                );
                $request->session()->put('order_warehouse_customer', $order_warehouse_customers);
            }
            $cart_list = $request->session()->get('cart_product_list');
            if ($web_id == 2) {

                if (!$cart_list) {
                    // return strtotime($product_details->offer_end_date);
                    if (strtotime($product_details->offer_start_date_2)  <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date_2) >= strtotime(date('Y-m-d'))) {
                        $offer_price = $product_details->offer_price_2;
                        $sale_price = $product_details->offer_price_2;
                    } else {
                        $sale_price = $product_details->price_2;
                        $offer_price = 0;
                    }
                    $cart_product_list[] = array(
                        "product_id" => $product_details->product_id,
                        "warehouse_id" => $product_details->warehouse_id,
                        "brand_id" => $product_details->brand_id,
                        "product_size_id" => $product_details->product_size_id,
                        "product_color_id" => $product_details->product_color_id,
                        "name" => $product_details->name,
                        "sku" => $product_details->sku,
                        "product_type" => $product_details->product_type,
                        "cost_price" => $product_details->cost_price,
                        "price" => $product_details->price_2,
                        "sale_price" => $sale_price,
                        "adminsaleing_price" => 0,
                        "offer_price" => $offer_price,
                        "quantity" => $product_details->quantity,
                        "sale_quantity" => $sale_quantity,
                        "tax_rate" => $product_details->tax_rate,
                        "offer_start_date" => $product_details->offer_start_date_2,
                        "offer_end_date" => $product_details->offer_end_date_2,
                        "customer_id" => $customer_id,
                    );
                    $request->session()->put('cart_product_list', $cart_product_list);
                } else {

                    $product_has = 0;
                    $cart_product_list_pp = Session::get('cart_product_list');
                    foreach ($cart_list as $key => $value) {

                        if ($value['product_id'] == $product_id && $value['warehouse_id'] == $warehouse_id) {
                            if ($type == 1) {
                                $sale_quantity = $value['sale_quantity'] + $sale_quantity;
                            } else {
                                $sale_quantity = $sale_quantity;
                            }
                            if ($type != 3) {

                                if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
                                    $sale_price = $product_details->tier_price_three;
                                } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
                                    $sale_price = $product_details->tier_price_two;
                                } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
                                    $sale_price = $product_details->tier_price_one;
                                } elseif ($product_details->offer_price_2 > 0) {
                                    if ($type == 2) {
                                        $sale_price = $sale_price;
                                    } else {
                                        if (strtotime($product_details->offer_start_date_2)  <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date_2) >= strtotime(date('Y-m-d'))) {
                                            $offer_price = $product_details->offer_price_2;
                                        } else {
                                            $offer_price = $product_details->price_2;
                                        }
                                        $sale_price = $offer_price;
                                    }
                                } else {
                                    $sale_price = $product_details->price_2;
                                }
                            }else{
								$sale_price = $sale_price;
							}

                            $cart_product_list_ar = array(
                                "product_id" => $product_details->product_id,
                                "warehouse_id" => $product_details->warehouse_id,
                                "brand_id" => $product_details->brand_id,
                                "sku" => $product_details->sku,
                                "product_type" => $product_details->product_type,
                                "product_size_id" => $product_details->product_size_id,
                                "product_color_id" => $product_details->product_color_id,
                                "cost_price" => $product_details->cost_price,
                                "name" => $product_details->name,
                                "price" => $product_details->price_2,
                                "sale_price" => $sale_price,
                                "adminsaleing_price" => $sale_price,
                                "offer_price" => $sale_price,
                                "quantity" => $product_details->quantity,
                                "sale_quantity" => $sale_quantity,
                                "tax_rate" => $product_details->tax_rate,
                                "offer_start_date" => $product_details->offer_start_date_2,
                                "offer_end_date" => $product_details->offer_end_date_2,
                                "customer_id" => $customer_id,
                            );

                            $product_has = 1;
                        } else {

                            $cart_product_list_ar = array(
                                "product_id" => $value['product_id'],
                                "warehouse_id" => $value['warehouse_id'],
                                "brand_id" => $value['brand_id'],
                                "sku" => $value['sku'],
                                "product_type" => $value['product_type'],
                                "product_size_id" => $value['product_size_id'],
                                "product_color_id" => $value['product_color_id'],
                                "cost_price" => $value['cost_price'],
                                "name" => $value['name'],
                                "price" => $value['price'],
                                "sale_price" => $value['sale_price'],
								"adminsaleing_price" => $value['adminsaleing_price'],
                                "offer_price" => $value['offer_price'],
                                "quantity" => $value['quantity'],
                                "sale_quantity" => $value['sale_quantity'],
                                "tax_rate" => $value['tax_rate'],
                                "offer_start_date" => $value['offer_start_date'],
                                "offer_end_date" => $value['offer_end_date'],
                                "customer_id" => $customer_id,
                            );
                        }
                        $cart_product_list[] = $cart_product_list_ar;
                    }

                    $request->session()->forget('cart_product_list');

                    $request->session()->put('cart_product_list', $cart_product_list);

                    if ($product_has == 0) {
                        $cart_product_list = array(
                            "product_id" => $product_details->product_id,
                            "warehouse_id" => $product_details->warehouse_id,
                            "name" => $product_details->name,
                            "brand_id" => $product_details->brand_id,
                            "sku" => $product_details->sku,
                            "product_type" => $product_details->product_type,
                            "product_size_id" => $product_details->product_size_id,
                            "product_color_id" => $product_details->product_color_id,
                            "cost_price" => $product_details->cost_price,
                            "price" => $product_details->price_2,
							"adminsaleing_price" => 0,
                            "sale_price" => $product_details->price_2,
                            "offer_price" => $product_details->offer_price_2,
                            "quantity" => $product_details->quantity,
                            "sale_quantity" => $sale_quantity,
                            "tax_rate" => $product_details->tax_rate,
                            "offer_start_date" => $product_details->offer_start_date_2,
                            "offer_end_date" => $product_details->offer_end_date_2,
                            "customer_id" => $customer_id,
                        );
                        $request->session()->push('cart_product_list', $cart_product_list);
                    }
                }
            } else {
                if (!$cart_list) {
                    // return strtotime($product_details->offer_end_date);
                    if (strtotime($product_details->offer_start_date)  <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date) >= strtotime(date('Y-m-d'))) {
                        $offer_price = $product_details->offer_price;
                        $sale_price = $product_details->offer_price;
                    } else {
                        $sale_price = $product_details->price;
                        $offer_price = 0;
                    }
                    $cart_product_list[] = array(
                        "product_id" => $product_details->product_id,
                        "warehouse_id" => $product_details->warehouse_id,
                        "brand_id" => $product_details->brand_id,
                        "product_size_id" => $product_details->product_size_id,
                        "product_color_id" => $product_details->product_color_id,
                        "name" => $product_details->name,
                        "sku" => $product_details->sku,
                        "product_type" => $product_details->product_type,
                        "cost_price" => $product_details->cost_price,
                        "price" => $product_details->price,
                        "sale_price" => $sale_price,
                        "adminsaleing_price" => $sale_price,
                        "offer_price" => $offer_price,
                        "quantity" => $product_details->quantity,
                        "sale_quantity" => $sale_quantity,
                        "tax_rate" => $product_details->tax_rate,
                        "offer_start_date" => $product_details->offer_start_date,
                        "offer_end_date" => $product_details->offer_end_date,
                        "customer_id" => $customer_id,
                    );
                    $request->session()->put('cart_product_list', $cart_product_list);
                } else {

                    $product_has = 0;
                    $cart_product_list_pp = Session::get('cart_product_list');
                    foreach ($cart_list as $key => $value) {

                        if ($value['product_id'] == $product_id && $value['warehouse_id'] == $warehouse_id) {
                            if ($type == 1) {
                                $sale_quantity = $value['sale_quantity'] + $sale_quantity;
                            } else {
                                $sale_quantity = $sale_quantity;
                            }
                            if ($type != 3) {

                                if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
                                    $sale_price = $product_details->tier_price_three;
                                } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
                                    $sale_price = $product_details->tier_price_two;
                                } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
                                    $sale_price = $product_details->tier_price_one;
                                } elseif ($product_details->offer_price > 0) {
                                    if ($type == 2) {
                                        $sale_price = $sale_price;
                                    } else {
                                        if (strtotime($product_details->offer_start_date)  <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date) >= strtotime(date('Y-m-d'))) {
                                            $offer_price = $product_details->offer_price;
                                        } else {
                                            $offer_price = $product_details->price;
                                        }
                                        $sale_price = $offer_price;
                                    }
                                } else {
                                    $sale_price = $product_details->price;
                                }
                            }

                            $cart_product_list_ar = array(
                                "product_id" => $product_details->product_id,
                                "warehouse_id" => $product_details->warehouse_id,
                                "brand_id" => $product_details->brand_id,
                                "sku" => $product_details->sku,
                                "product_type" => $product_details->product_type,
                                "product_size_id" => $product_details->product_size_id,
                                "product_color_id" => $product_details->product_color_id,
                                "cost_price" => $product_details->cost_price,
                                "name" => $product_details->name,
                                "price" => $product_details->price,
                                "sale_price" => $sale_price,
                                "adminsaleing_price" => $sale_price,
                                "offer_price" => $sale_price,
                                "quantity" => $product_details->quantity,
                                "sale_quantity" => $sale_quantity,
                                "tax_rate" => $product_details->tax_rate,
                                "offer_start_date" => $product_details->offer_start_date,
                                "offer_end_date" => $product_details->offer_end_date,
                                "customer_id" => $customer_id,
                            );

                            $product_has = 1;
                        } else {

                            $cart_product_list_ar = array(
                                "product_id" => $value['product_id'],
                                "warehouse_id" => $value['warehouse_id'],
                                "brand_id" => $value['brand_id'],
                                "sku" => $value['sku'],
                                "product_type" => $value['product_type'],
                                "product_size_id" => $value['product_size_id'],
                                "product_color_id" => $value['product_color_id'],
                                "cost_price" => $value['cost_price'],
                                "name" => $value['name'],
                                "price" => $value['price'],
                                "sale_price" => $value['sale_price'],
                                "adminsaleing_price" => $value['sale_price'],
                                "offer_price" => $value['offer_price'],
                                "quantity" => $value['quantity'],
                                "sale_quantity" => $value['sale_quantity'],
                                "tax_rate" => $value['tax_rate'],
                                "offer_start_date" => $value['offer_start_date'],
                                "offer_end_date" => $value['offer_end_date'],
                                "customer_id" => $customer_id,
                            );
                        }
                        $cart_product_list[] = $cart_product_list_ar;
                    }

                    $request->session()->forget('cart_product_list');

                    $request->session()->put('cart_product_list', $cart_product_list);

                    if ($product_has == 0) {
                        $cart_product_list = array(
                            "product_id" => $product_details->product_id,
                            "warehouse_id" => $product_details->warehouse_id,
                            "name" => $product_details->name,
                            "brand_id" => $product_details->brand_id,
                            "sku" => $product_details->sku,
                            "product_type" => $product_details->product_type,
                            "product_size_id" => $product_details->product_size_id,
                            "product_color_id" => $product_details->product_color_id,
                            "cost_price" => $product_details->cost_price,
                            "price" => $product_details->price,
                            "sale_price" => $product_details->price,
                            "adminsaleing_price" => 0,
                            "offer_price" => $product_details->offer_price,
                            "quantity" => $product_details->quantity,
                            "sale_quantity" => $sale_quantity,
                            "tax_rate" => $product_details->tax_rate,
                            "offer_start_date" => $product_details->offer_start_date,
                            "offer_end_date" => $product_details->offer_end_date,
                            "customer_id" => $customer_id,
                        );
                        $request->session()->push('cart_product_list', $cart_product_list);
                    }
                }
            }


            //$request->session()->forget('cart_product_list');
            //return $cart_product_list;

            return response()->json($product_details);
        } else {
            // $request->session()->forget('order_warehouse_customer');
            // $request->session()->forget('cart_product_list');

            $msg = ['msg' => "Quantity not found!", 'data' => 0];
            return response()->json($msg);
        }
    }*/

    /* this method is retured product details for purchase or purchase return or like that */

    /*public function search_product_details(Request $request)
    {
        $product_id = $request->id;
        $warehouse_id = $request->warehouse_id;
        $web_id = $request->web_id;
        $sale_quantity = $request->sale_quantity;
        $customer_id = $request->customer_id;
        $sale_price = $request->sale_price;
        $type = $request->type;

        $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->where('products.id', $product_id)
            ->where('product_prices.warehouse_id', $warehouse_id)
            ->where('product_prices.quantity', '>', 0)
            ->whereNull('product_prices.deleted_at')
            ->first();

        if ($product_details) {
            $cart_product_list = $request->session()->get('cart_product_list', []);
            $product_details['last_sl'] = $cart_product_list ? count($cart_product_list) : 0;
            $order_warehouse_customer = $request->session()->get('order_warehouse_customer');
            if (!$order_warehouse_customer) {
                $order_warehouse_customers = array(

                    "warehouse_id" => $warehouse_id,
                    "customer_id" => $customer_id,
                    "web_id" =>  $web_id ?? '',


                );
                $request->session()->put('order_warehouse_customer', $order_warehouse_customers);
            }
            $product_found = false;

            foreach ($cart_product_list as &$item) {
                if ($item['product_id'] == $product_id && $item['warehouse_id'] == $warehouse_id) {
                    $product_found = true;

                    // Adjust quantity or price based on type
                    if ($type == 1) {
                        $sale_quantity += $sale_quantity;
                    } elseif ($type == 2) {
                        $sale_quantity = $sale_quantity;
                    } elseif ($type == 3) {
                        $sale_price = $sale_price;
                        $adminsaleing_price = $sale_price;
                        $offer_price = 0; // Disable offer price after manual price change
                    }

                    // Update sale price for type 1 or 2
                    if ($type != 3) {
						if($web_id ==2){
							if ($product_details->tier_quantity_three-2 <= $item['sale_quantity'] && $product_details->tier_quantity_three_2 != 0) {
								$sale_price = $product_details->tier_price_three_2;
							} elseif ($product_details->tier_quantity_two_2 <= $item['sale_quantity'] && $product_details->tier_quantity_two_2 != 0) {
								$sale_price = $product_details->tier_price_two_2;
							} elseif ($product_details->tier_quantity_one_2 <= $item['sale_quantity'] && $product_details->tier_quantity_one_2 != 0) {
								$sale_price = $product_details->tier_price_one_2;
							} else {
								$sale_price = $product_details->price_2;
							}
						}else{
							if ($product_details->tier_quantity_three <= $item['sale_quantity'] && $product_details->tier_quantity_three != 0) {
								$sale_price = $product_details->tier_price_three;
							} elseif ($product_details->tier_quantity_two <= $item['sale_quantity'] && $product_details->tier_quantity_two != 0) {
								$sale_price = $product_details->tier_price_two;
							} elseif ($product_details->tier_quantity_one <= $item['sale_quantity'] && $product_details->tier_quantity_one != 0) {
								$sale_price = $product_details->tier_price_one;
							} else {
								$sale_price = $product_details->price;
							}
						}
                    }
                }
            }

            // Add product if not found in the cart
            if (!$product_found) {
				if($web_id ==2){
					$new_product = [
						"product_id" => $product_details->product_id,
						"warehouse_id" => $product_details->warehouse_id,
						"name" => $product_details->name,
						"brand_id" => $product_details->brand_id,
						"sku" => $product_details->sku,
						"product_type" => $product_details->product_type,
						"product_size_id" => $product_details->product_size_id,
						"product_color_id" => $product_details->product_color_id,
						"cost_price" => $product_details->cost_price,
						"price" => $product_details->price_2,
						"sale_price" => $sale_price ?? $product_details->offer_price,
						"adminsaleing_price" => $type == 3 ? $sale_price : 0,
						"offer_price" => $type == 3 ? 0 : $product_details->offer_price_2,
						"quantity" => $product_details->quantity,
						"sale_quantity" => $sale_quantity,
						"tax_rate" => $product_details->tax_rate,
						"offer_start_date" => $product_details->offer_start_date_2,
						"offer_end_date" => $product_details->offer_end_date_2,
						"customer_id" => $customer_id,
					];
				}else{
				$new_product = [
						"product_id" => $product_details->product_id,
						"warehouse_id" => $product_details->warehouse_id,
						"name" => $product_details->name,
						"brand_id" => $product_details->brand_id,
						"sku" => $product_details->sku,
						"product_type" => $product_details->product_type,
						"product_size_id" => $product_details->product_size_id,
						"product_color_id" => $product_details->product_color_id,
						"cost_price" => $product_details->cost_price,
						"price" => $product_details->price,
						"sale_price" => $sale_price ?? $product_details->offer_price,
						"adminsaleing_price" => $type == 3 ? $sale_price : 0,
						"offer_price" => $type == 3 ? 0 : $product_details->offer_price,
						"quantity" => $product_details->quantity,
						"sale_quantity" => $sale_quantity,
						"tax_rate" => $product_details->tax_rate,
						"offer_start_date" => $product_details->offer_start_date,
						"offer_end_date" => $product_details->offer_end_date,
						"customer_id" => $customer_id,
					];
				}
                $cart_product_list[] = $new_product;
            }

            $request->session()->put('cart_product_list', $cart_product_list);
            return response()->json($product_details);
        } else {
            return response()->json(['msg' => "Quantity not found!", 'data' => 0]);
        }
    }*/
	/*public function search_product_details(Request $request)
	{
		$product_id = $request->id;
		$warehouse_id = $request->warehouse_id;
		$web_id = $request->web_id;
		$sale_quantity = $request->sale_quantity;
		$customer_id = $request->customer_id;
		$sale_price = $request->sale_price;
		$type = $request->type;

		$product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
			->where('products.id', $product_id)
			->where('product_prices.warehouse_id', $warehouse_id)
			->where('product_prices.quantity', '>', 0)
			->whereNull('product_prices.deleted_at')
			->first();

		if ($product_details) {
			$cart_product_list = $request->session()->get('cart_product_list', []);
			
			$product_found = false;

			foreach ($cart_product_list as &$item) {
				if ($item['product_id'] == $product_id && $item['warehouse_id'] == $warehouse_id) {
					$product_found = true;

					// Update quantity or price
					if ($type == 1) {
						$item['sale_quantity'] += $sale_quantity;
					} elseif ($type == 2) {
						$item['sale_quantity'] = $sale_quantity;
					} elseif ($type == 3) {
						$item['sale_price'] = $sale_price;
						$item['adminsaleing_price'] = $sale_price;
						$item['offer_price'] = 0; // Disable offer price
					}

					// Update tier-based sale price
					if ($type != 3) {
						if ($web_id == 2) {
							$item['sale_price'] = $this->getTierPrice($product_details, $item['sale_quantity'], true);
						} else {
							$item['sale_price'] = $this->getTierPrice($product_details, $item['sale_quantity'], false);
						}
					}
					break;
				}
			}

			// Add product to cart if not found
			if (!$product_found) {
				$product_details['last_sl'] = $cart_product_list ? count($cart_product_list) : 0;
				$order_warehouse_customer = $request->session()->get('order_warehouse_customer');
				if (!$order_warehouse_customer) {
					$order_warehouse_customers = array(

						"warehouse_id" => $warehouse_id,
						"customer_id" => $customer_id,
						"web_id" =>  $web_id ?? '',


					);
					$request->session()->put('order_warehouse_customer', $order_warehouse_customers);
				}
				$new_product = $this->prepareProductData($product_details, $sale_quantity, $sale_price, $web_id, $type, $customer_id);
				$cart_product_list[] = $new_product;
			}

			$request->session()->put('cart_product_list', $cart_product_list);
			return response()->json($product_details);
		} else {
			return response()->json(['msg' => "Quantity not found!", 'data' => 0]);
		}
	}*/
	public function search_product_details(Request $request)
	{
		$product_id = $request->id;
		$warehouse_id = $request->warehouse_id;
		$web_id = $request->web_id;
		$sale_quantity = $request->sale_quantity;
		$customer_id = $request->customer_id;
		$sale_price = $request->sale_price;
		$type = $request->type;

		// Fetch product details
		$product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
			->where('products.id', $product_id)
			->where('product_prices.warehouse_id', $warehouse_id)
			->where('product_prices.quantity', '>', 0)
			->whereNull('product_prices.deleted_at')
			->first();

		if (!$product_details) {
			return response()->json(['msg' => "Quantity not found!", 'data' => 0]);
		}

		// Fetch cart from session
		$cart_product_list = session()->get('cart_product_list', []);

		// Convert to a new array to avoid reference issues
		$updated_cart_product_list = [];
		$product_found = false;

		foreach ($cart_product_list as $item) {
			if ($item['product_id'] == $product_id && $item['warehouse_id'] == $warehouse_id) {
				$product_found = true;

				// Update quantity or price based on type
				if ($type == 1) {
					$item['sale_quantity'] += $sale_quantity;
				} elseif ($type == 2) {
					$item['sale_quantity'] = $sale_quantity;
				} elseif ($type == 3) {
					$item['sale_price'] = $sale_price;
					$item['adminsaleing_price'] = $sale_price;
					$item['offer_price'] = 0; // Disable offer price
				}

				// Update tier-based sale price if type is not 3
				if ($type != 3) {
					$item['sale_price'] = $this->getTierPrice($product_details, $item['sale_quantity'], $web_id == 2);
				}
			}
			$updated_cart_product_list[] = $item;
		}

		// If product is not in cart, add it
		if (!$product_found) {
			$product_details['last_sl'] = count($updated_cart_product_list);
			
			// Check if order_warehouse_customer exists in session
			if (!session()->has('order_warehouse_customer')) {
				session()->put('order_warehouse_customer', [
					"warehouse_id" => $warehouse_id,
					"customer_id" => $customer_id,
					"web_id" => $web_id ?? ''
				]);
			}

			$new_product = $this->prepareProductData($product_details, $sale_quantity, $sale_price, $web_id, $type, $customer_id);
			$updated_cart_product_list[] = $new_product;
		}

		// Save the updated cart back to session and immediately commit it
		session()->put('cart_product_list', $updated_cart_product_list);
		session()->save(); // Force save session to avoid data loss

		return response()->json($product_details);
	}

	/**
	 * Prepare product data for adding to the cart.
	 */
	private function prepareProductData($product_details, $sale_quantity, $sale_price, $web_id, $type, $customer_id)
	{
		$is_web_2 = ($web_id == 2);

		return [
			"product_id" => $product_details->product_id,
			"warehouse_id" => $product_details->warehouse_id,
			"name" => $product_details->name,
			"brand_id" => $product_details->brand_id,
			"sku" => $product_details->sku,
			"product_type" => $product_details->product_type,
			"product_size_id" => $product_details->product_size_id,
			"product_color_id" => $product_details->product_color_id,
			"cost_price" => $product_details->cost_price,
			"price" => $is_web_2 ? $product_details->price_2 : $product_details->price,
			"sale_price" => $type == 3 ? $sale_price : ($is_web_2 ? $product_details->offer_price_2 : $product_details->offer_price),
			"adminsaleing_price" => $type == 3 ? $sale_price : 0,
			"offer_price" => $type == 3 ? 0 : ($is_web_2 ? $product_details->offer_price_2 : $product_details->offer_price),
			"quantity" => $product_details->quantity,
			"sale_quantity" => $sale_quantity,
			"tax_rate" => $product_details->tax_rate,
			"offer_start_date" => $is_web_2 ? $product_details->offer_start_date_2 : $product_details->offer_start_date,
			"offer_end_date" => $is_web_2 ? $product_details->offer_end_date_2 : $product_details->offer_end_date,
			"customer_id" => $customer_id,
		];
	}

	/**
	 * Get tier price based on the quantity.
	 */
	private function getTierPrice($product_details, $quantity, $is_web_2)
	{
		if ($is_web_2) {
			if ($quantity >= $product_details->tier_quantity_three_2 && $product_details->tier_quantity_three_2 > 0) {
				return $product_details->tier_price_three_2;
			} elseif ($quantity >= $product_details->tier_quantity_two_2 && $product_details->tier_quantity_two_2 > 0) {
				return $product_details->tier_price_two_2;
			} elseif ($quantity >= $product_details->tier_quantity_one_2 && $product_details->tier_quantity_one_2 > 0) {
				return $product_details->tier_price_one_2;
			}
			return $product_details->price_2;
		} else {
			if ($quantity >= $product_details->tier_quantity_three && $product_details->tier_quantity_three > 0) {
				return $product_details->tier_price_three;
			} elseif ($quantity >= $product_details->tier_quantity_two && $product_details->tier_quantity_two > 0) {
				return $product_details->tier_price_two;
			} elseif ($quantity >= $product_details->tier_quantity_one && $product_details->tier_quantity_one > 0) {
				return $product_details->tier_price_one;
			}
			return $product_details->price;
    }
}


    public function search_purchase_product_details(Request $request)
    {
        $product_id = $request->id;
        $warehouse_id = $request->warehouse_id;
        $sale_quantity = $request->sale_quantity;
        $customer_id = $request->customer_id;
        $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->where('products.id', $product_id)->where('product_prices.warehouse_id', $warehouse_id)
            ->where('product_prices.quantity', '>', 0)->first();

        if ($product_details) {
            $order_warehouse_customer = $request->session()->get('order_warehouse_customer');

            if (!$order_warehouse_customer) {
                $order_warehouse_customers = array(
                    "warehouse_id" => $warehouse_id,
                    "customer_id" => $customer_id,
                );
                $request->session()->put('order_warehouse_customer', $order_warehouse_customers);
            }

            $cart_list = $request->session()->get('cart_product_list');
            if (!$cart_list) {
                if (strtotime($product_details->offer_start_date)  <= now() && strtotime($product_details->offer_end_date) >= now()) {
                    $offer_price = $product_details->offer_price;
                } else {
                    $offer_price = 0;
                }
                $cart_product_list[] = array(
                    "product_id" => $product_details->product_id,
                    "warehouse_id" => $product_details->warehouse_id,
                    "brand_id" => $product_details->brand_id,
                    "sku" => $product_details->sku,
                    "product_type" => $product_details->product_type,
                    "product_size_id" => $product_details->product_size_id,
                    "product_color_id" => $product_details->product_color_id,
                    "cost_price" => $product_details->cost_price,
                    "name" => $product_details->name,
                    "price" => $product_details->price,
                    "sale_price" => $request->sale_price,
                    "offer_price" =>  $offer_price,
                    "quantity" => $product_details->quantity,
                    "sale_quantity" => $sale_quantity,
                    "tax_rate" => $product_details->tax_rate,
                    "offer_start_date" => $product_details->offer_start_date,
                    "offer_end_date" => $product_details->offer_end_date,
                    "customer_id" => $customer_id,
                );
                $request->session()->put('cart_product_list', $cart_product_list);
            } else {

                $product_has = 0;
                $cart_product_list_pp = Session::get('cart_product_list');
                foreach ($cart_list as $key => $value) {

                    if ($cart_product_list_pp[$key]['product_id'] == $product_id && $cart_product_list_pp[$key]['warehouse_id'] == $warehouse_id) {
                        if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
                            $sale_price = $product_details->tier_price_three;
                        } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
                            $sale_price = $product_details->tier_price_two;
                        } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
                            $sale_price = $product_details->tier_price_one;
                        } elseif ($product_details->offer_price > 0) {
                            $sale_price = $product_details->offer_price;
                        } else {
                            $sale_price = $product_details->price;
                        }
                        $cart_product_list_ar = array(
                            "product_id" => $product_details->product_id,
                            "warehouse_id" => $product_details->warehouse_id,
                            "brand_id" => $product_details->brand_id,
                            "sku" => $product_details->sku,
                            "product_type" => $product_details->product_type,
                            "product_size_id" => $product_details->product_size_id,
                            "product_color_id" => $product_details->product_color_id,
                            "cost_price" => $product_details->cost_price,
                            "name" => $product_details->name,
                            "price" => $product_details->price,
                            "sale_price" => $request->sale_price,
                            "offer_price" => $sale_price,
                            "quantity" => $product_details->quantity,
                            "sale_quantity" => $sale_quantity,
                            "tax_rate" => $product_details->tax_rate,
                            "offer_start_date" => $product_details->offer_start_date,
                            "offer_end_date" => $product_details->offer_end_date,
                            "customer_id" => $customer_id,
                        );

                        $product_has = 1;
                    } else {

                        $cart_product_list_ar = array(
                            "product_id" => $cart_product_list_pp[$key]['product_id'],
                            "warehouse_id" => $cart_product_list_pp[$key]['warehouse_id'],
                            "brand_id" => $cart_product_list_pp[$key]['brand_id'],
                            "sku" => $cart_product_list_pp[$key]['sku'],
                            "product_type" => $cart_product_list_pp[$key]['product_type'],
                            "product_size_id" => $cart_product_list_pp[$key]['product_size_id'],
                            "product_color_id" => $cart_product_list_pp[$key]['product_color_id'],
                            "cost_price" => $cart_product_list_pp[$key]['cost_price'],
                            "name" => $cart_product_list_pp[$key]['name'],
                            "price" => $cart_product_list_pp[$key]['price'],
                            "sale_price" => $request->sale_price,
                            "offer_price" => $cart_product_list_pp[$key]['offer_price'],
                            "quantity" => $cart_product_list_pp[$key]['quantity'],
                            "sale_quantity" => $cart_product_list_pp[$key]['sale_quantity'],
                            "tax_rate" => $cart_product_list_pp[$key]['tax_rate'],
                            "offer_start_date" => $cart_product_list_pp[$key]['offer_start_date'],
                            "offer_end_date" => $cart_product_list_pp[$key]['offer_end_date'],
                            "customer_id" => $customer_id,
                        );
                    }
                    $cart_product_list[] = $cart_product_list_ar;
                }

                $request->session()->forget('cart_product_list');

                $request->session()->put('cart_product_list', $cart_product_list);

                if ($product_has == 0) {
                    $cart_product_list = array(
                        "product_id" => $product_details->product_id,
                        "warehouse_id" => $product_details->warehouse_id,
                        "name" => $product_details->name,
                        "brand_id" => $product_details->brand_id,
                        "sku" => $product_details->sku,
                        "product_type" => $product_details->product_type,
                        "product_size_id" => $product_details->product_size_id,
                        "product_color_id" => $product_details->product_color_id,
                        "cost_price" => $product_details->cost_price,
                        "price" => $product_details->price,
                        "sale_price" => $request->sale_price,
                        "offer_price" => $product_details->offer_price,
                        "quantity" => $product_details->quantity,
                        "sale_quantity" => $sale_quantity,
                        "tax_rate" => $product_details->tax_rate,
                        "offer_start_date" => $product_details->offer_start_date,
                        "offer_end_date" => $product_details->offer_end_date,
                        "customer_id" => $customer_id,
                    );
                    $request->session()->push('cart_product_list', $cart_product_list);
                }
            }
            //$request->session()->forget('cart_product_list');
            //return $cart_product_list;

            return response()->json($product_details);
        } else {
            $request->session()->forget('order_warehouse_customer');
            $request->session()->forget('cart_product_list');

            $msg = ['msg' => "Quantity not found!", 'data' => 0];
            return response()->json($msg);
        }
    }

    /* for product all details with tabing */


    public function all_details(Request $request, $id)
	{
		$data['product'] = Product::with(['brand', 'unit', 'categories' => function ($query) {
			$query->with('parent');
		}, 'productPrices' => function ($query) {
			$query->with('warehouse');
		}, 'purchase_item'])->find($id);

		if ($data['product']->purchase_item->sum('quantity') > 0) {
			$data['product']->avg_cost = ceil($data['product']->purchase_item->sum('total_cost') / $data['product']->purchase_item->sum('quantity'));
		} else {
			$data['product']->avg_cost = $data['product']->cost_price;
		}
		$request->session()->put('sales', $data['product']);

		$data['sales'] = ProductOrderItem::orderBy('id', 'DESC')
			->with(['order' => function ($query) {
				$query->with(['warehouse', 'customer', 'user']);
			}])
			->where('product_id', $id)
			->where('deleted_at', NULL)
			->paginate(50, ['*'], 'sales');

		$data['purchase'] = PurchaseItem::orderBy('id', 'DESC')
			->with('purchase', 'warehouse')
			->where('product_id', $id)
			->where('deleted_at', NULL)
			->paginate(50, ['*'], 'purchase');

		$data['purchase_return'] = PurchaseReturnItem::orderBy('id', 'DESC')
			->with('purchase_return', 'warehouse')
			->where('product_id', $id)
			->where('deleted_at', NULL)
			->paginate(50, ['*'], 'purchase_return');

		$data['return'] = ProductReturnItem::orderBy('id', 'DESC')
			->with('product_return', 'customer', 'biller')
			->where('product_id', $id)
			->where('deleted_at', NULL)
			->paginate(50, ['*'], 'return');

		$data['transfer'] = TransferItem::orderBy('id', 'DESC')
			->with(['transfer' => function ($q) {
				$q->with(['warehouse', 'toWarehouse']);
			}])
			->where('product_id', $id)
			->where('deleted_at', NULL)
			->paginate(50, ['*'], 'transfer');

		$data['quotations'] = QuotationItem::orderBy('id', 'DESC')
			->with(['quotation' => function ($query) {
				$query->with('biller', 'customer');
			}])
			->where('product_id', $id)
			->where('deleted_at', NULL)
			->paginate(50, ['*'], 'quotations');

		$data['quantity_adjustment'] = QuantityAdjustmentItem::orderBy('id', 'DESC')
			->with(['product', 'quantity_adjustment' => function ($query) {
				$query->with('user', 'warehouse');
			}])
			->where('product_id', $id)
			->where('deleted_at', NULL)
			->paginate(50, ['*'], 'quantity_adjustment');

		$comboProductId = ComboProduct::where('product_id', $id)->get()->pluck('combo_product_id');

		$data['ComboSales'] = ProductOrderItem::orderBy('id', 'DESC')
			->with(['order' => function ($query) {
				$query->with(['warehouse', 'customer', 'user']);
			}])
			->whereIn('product_id', $comboProductId)
			->paginate(50, ['*'], 'combosales');

		return view('admin.pages.product.all-details', compact('data'));
	}


    public function product_details_pdf($id)
    {
        $data['product'] = Product::with(['brand', 'unit', 'categories' => function ($query) {
            $query->with('parent');
        }, 'productPrices' => function ($query) {
            $query->with('warehouse');
        }, 'purchase_item'])->find($id);

        if ($data['product']->purchase_item->sum('quantity') > 0) {
            $data['product']->avg_cost = ceil($data['product']->purchase_item->sum('total_cost') / $data['product']->purchase_item->sum('quantity'));
        } else {
            $data['product']->avg_cost = $data['product']->cost_price;
        }
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.product.product-details-pdf', $data);
        return $pdf->download($data['product']->sku . '.pdf');
    }

    public function product_sales_pdf(Request $request)
    {
        $data = $request->session()->get('sales');
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.product.product-sales-pdf', $data);
        return $pdf->download('Product-Sale-Report.pdf');
    }
    public function product_sales_excel(Request $request)
    {
        $data = $request->session()->get('sales');
        $exl = Excel::download(new ProductSalesReportExport($data), 'Product-Sales-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function product_return_pdf(Request $request)
    {
        $data = $request->session()->get('return');
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.product.product-return-pdf', $data);
        return $pdf->download('Product-Return-Report.pdf');
    }
    public function product_return_excel(Request $request)
    {
        $data = $request->session()->get('return');
        $exl = Excel::download(new ProductReturnReportExport($data), 'Product-Return-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function product_purchase_pdf(Request $request)
    {
        $data = $request->session()->get('purchase');
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.product.product-purchase-pdf', $data);
        return $pdf->download('Product-Purchase-Report.pdf');
    }
    public function product_purchase_excel(Request $request)
    {
        $data = $request->session()->get('purchase');
        $exl = Excel::download(new ProductPurchaseReportExport($data), 'Product-Purchase-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function product_purchase_return_pdf(Request $request)
    {
        $data = $request->session()->get('purchase_return');
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.product.product-purchase-return-pdf', $data);
        return $pdf->download('Product-Purchase-Return-Report.pdf');
    }
    public function product_purchase_return_excel(Request $request)
    {
        $data = $request->session()->get('purchase_return');
        $exl = Excel::download(new ProductPurchaseReturnReportExport($data), 'Product-Purchase-Return-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function product_tranfer_pdf(Request $request)
    {
        $data = $request->session()->get('transfer');
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.product.product-transfer-pdf', $data);
        return $pdf->download('Product-Transfer-Report.pdf');
    }
    public function product_tranfer_excel(Request $request)
    {
        $data = $request->session()->get('transfer');
        $exl = Excel::download(new ProductTransferReportExport($data), 'Product-Transfer-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function product_quatation_pdf(Request $request)
    {
        $data = $request->session()->get('quotations');
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.product.product-quotation-pdf', $data);
        return $pdf->download('Product-Quotation-Report.pdf');
    }
    public function product_quatation_excel(Request $request)
    {
        $data = $request->session()->get('quotations');
        $exl = Excel::download(new ProductQuatationReportExport($data), 'Product-Quotation-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function product_quantity_adjustment_pdf(Request $request)
    {
        $data = $request->session()->get('quantity_adjustment');
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.product.product-quantity-adjustment-pdf', $data);
        return $pdf->download('Product-Quantity-Adjustment-Report.pdf');
    }
    public function product_quantity_adjustment_excel(Request $request)
    {
        $data = $request->session()->get('quantity_adjustment');
        $exl = Excel::download(new ProductQuantityAdjustmentReportExport($data), 'Product-Quantity-Adjustment-Report.xlsx');
        ob_end_clean();
        return $exl;
    }

    /* following methods are import products by csv  */
    public function importView(Request $request)
    {
        return view('admin.pages.product.importFile');
    }

    public function importProduct(Request $request)
    {
        // return $request->file('product_file');
        Excel::import(new ImportProduct, $request->file('product_file')->store('files'));
        return redirect()->route('admin.products.index')
            ->with('success', 'Product Imported Successfully!');
    }
}
