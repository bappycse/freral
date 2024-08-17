<?php

namespace App\Http\Controllers;

use App\Http\Resources\BrandforProductsResource;
use App\Http\Resources\BrandResource;
use App\Http\Resources\CategoriesForBrandResource;
use App\Http\Resources\CategoryResource;
use App\Http\Traits\ApiResponser;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ComboProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class BrandController extends Controller
{
    use ApiResponser;

    public function index()
    {
        $brands = BrandResource::collection(Brand::with('categories')->withFilters(
            request()->input('keyword')
        )->where('status_2',1)->orderBy('brand_name', 'ASC')->get());

        if(count($brands)==0){
            $brands = BrandResource::collection(Brand::with('categories')
            ->where('status_2',1)->orderBy('brand_name', 'ASC')->get());
        }
        return $this->success($brands, 'Brand fetch Successfully', 200);
    }

    public function productByBrand($slug)
    {
        // $brand = new BrandforProductsResource(Brand::with('products', 'categories')->find($id));
        // return $this->success($brand, 'Brand featech successfully', 200);

        $per_page = \Request::get('per_page') ?: 20;
        // $data = Brand::with([
        //     'products' => function ($query) use ($per_page) {
        //         $query->with(['productPrices' => function ($query) {
        //             $query->where('warehouse_id', 1)
        //                 ->withFilters(
        //                     request()->input('min_price'),
        //                     request()->input('max_price')
        //                 );
        //         }, 'wishlistProducts'])
        //             ->where('group_display_type', 0)
        //             ->where('status_2', 1)
        //             ->withFilters(
        //                 request()->input('name'),
        //                 request()->input('brand'),
        //                 request()->input('category')

        //             )->orderBy('id', 'DESC')->paginate($per_page);
        //     }, 'categories'
        // ])->where('slug', $slug)->first();

        $data = Brand::with([
            'products' => function ($query) use ($per_page) {
                $query->with(['productPrices' => function ($query) {
                    $query->where('warehouse_id', 1);
                }, 'productImages' => function ($query) {
                    $query->where('web_id', 2);
                }, 'wishlistProducts'])
                    ->where('group_display_type', 0)
                    ->where('status_2', 1)
                    ->withFilters(
                        request()->input('name'),
                        request()->input('brand'),
                        request()->input('category'),
                        request()->input('min_price'),
                        request()->input('max_price'),

                    )
                    ->withCount(['productPrices as quantity_sum' => function ($query) {
                        $query->where('warehouse_id', 1)
                            ->withFilters(
                                request()->input('min_price'),
                                request()->input('max_price'),

                            )
                            ->select(DB::raw('sum(quantity)'));
                    }])
                    ->orderByDesc('quantity_sum')
                    ->paginate($per_page);
            }, 'categories'
        ])
            ->where('slug', $slug)->first();
		
		
		foreach ($data->products as $product) {

            if ($product->product_type == 3) {
                $comboProduct = ComboProduct::with(['product.productPrices' => function ($query) {
                    $query->where('warehouse_id', 1);
                }])->where('combo_product_id', $product->id)->get();

                $quantity0Found = $comboProduct->pluck('product.productPrices')
                    ->flatten()
                    ->contains(function ($price) {
                        return $price->quantity == 0;
                    });

                if ($quantity0Found) {
                    $product->productPrices->first()['quantity'] = 0;
                }
            }
        }
		
        // $result = Brand::with([
        //     'products' => function ($query) {
        //         $query->with(['productPrices' => function ($query) {
        //             $query->where('warehouse_id', 1)
        //                 ->withFilters(
        //                     request()->input('min_price'),
        //                     request()->input('max_price')
        //                 );
        //         }, 'wishlistProducts'])
        //             ->where('group_display_type', 0)
        //             ->where('status_2', 1)
        //             ->withFilters(
        //                 request()->input('name'),
        //                 request()->input('brand'),
        //                 request()->input('category')

        //             )->get();
        //     }
        // ])
        //     ->where('slug', $slug)->first();

        $result = Brand::with([
            'products' => function ($query) {
                $query->with(['productPrices' => function ($query) {
                    $query->where('warehouse_id', 1);
                }, 'wishlistProducts'])
                    ->where('group_display_type', 0)
                    ->where('status_2', 1)
                    ->withFilters(
                        request()->input('name'),
                        request()->input('brand'),
                        request()->input('category'),
                        request()->input('min_price'),
                        request()->input('max_price'),

                    )->get();
            }
        ])
            ->where('slug', $slug)->first();
        $data->setAttribute('total_product', $result->products->count());

        if ($data->id === null) {

            return $this->error('Page not found', 404);
        } else {
            $data =  new brandforProductsResource($data);
            return $this->success($data, 'Brands fetch Succeessfully', 200);
        }
    }

    public function CategorySearchByName(Request $request, $brand_id)
    {
        $keyword = $request->keyword;
        $category_data = array();
        if ($keyword == '' || $keyword == NULL) {
            $brand = Brand::with('categories')->find($brand_id);
            $category_ids = $brand->categories->pluck('id')->toArray();
            $i = 0;
            foreach ($category_ids as $category_id) {
                $category = Category::where('id', $category_id)
                    // ->where('status_2', 1)
                    ->first();
                if ($category) {
                    $category_data[$i] = $category;
                    $i++;
                }
            }
        } else {
            $brand = Brand::with('categories')->find($brand_id);
            $category_ids = $brand->categories->pluck('id')->toArray();
            $i = 0;
            foreach ($category_ids as $category_id) {
                $category = Category::where('name', 'LIKE', "%$keyword%")
                    ->where('id', $category_id)
                    // ->where('status_2', 1)
                    ->first();
                if ($category) {
                    $category_data[$i] = $category;
                    $i++;
                }
            }
        }
        // return $category_data;
        $data = CategoriesForBrandResource::collection($category_data);

        if ($data === null) {
            return $this->error('Brand not found', 404);
        } else {
            return $this->success($data, 'Brand fetch Succeessfully', 200);
        }
    }
}
