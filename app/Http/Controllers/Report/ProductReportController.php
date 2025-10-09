<?php

namespace App\Http\Controllers\Report;

use App\Exports\ProductQuantityAlertExport;
use App\Exports\ProductReportExport;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use Carbon\Carbon;

class ProductReportController extends Controller
{
     function __construct()
    {
        $this->middleware('permission:product-quantity-alert', ['only' => ['getProductQuantityAlerts']]);
        $this->middleware('permission:product-reports', ['only' => ['getProductReport']]);
    }


    public function getProductReport(Request $request)
    {
        $categories = Category::orderby('name', 'ASC')->get();
        $warehouse = Warehouse::orderby('name', 'ASC')->get();
        $brand = Brand::orderby('brand_name', 'ASC')->get();
        // return $request->all();
        $per_page = \Request::get('per_page') ?: 100;

        // $start_date = $request->start_date ? $request->start_date : Carbon::now()->subDays(30)->toDateString();
        // $end_date = $request->end_date ? $request->end_date : Carbon::now()->toDateString();

        $keyword = $request->keyword;


        //   return  $data = Product::with('prs_item', 'ord_item', 'productPrice' )
        //     ->withProductFilters(
        //         $request->product_id,
        //         $request->brand_id
        //     )->paginate($per_page)
        //     ->withQueryString();


        if ($request->category_id) {

            $data = Product::with([
                // 'categories' => function ($query) use ($request) {
                //     $query->where('category_id', $request->category_id);
                // },
                'categories' => function ($query) use ($request) {
                    $query->select('categories.*')
                        ->join('category_product as cp', 'categories.id', '=', 'cp.category_id')
                        ->where('cp.category_id', $request->category_id);
                },
                'prs_item' => function ($query) use ($request) {
                    $query->groupBy('product_id')
                        ->selectRaw('total_cost,product_id,quantity, sum(total_cost) as total_purchase_amount, sum(quantity) as total_purchase')
                        ->withReportFilters(
                            $request->start_date,
                            $request->end_date,
                            $request->warehouse_id,
                        );
                },
                'ord_item' => function ($query) use ($request) {
                    $query->groupBy('product_id')
                        ->selectRaw('total_amount,product_id,quantity,cost_price, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold, sum(cost_price) as total_cost_price')
                        ->withReportFilters(
                            $request->start_date,
                            $request->end_date,
                            $request->warehouse_id,
                        );
                }, 'productPrice' => function ($query) {
                    $query->groupBy('product_id')
                        ->selectRaw('price,product_id,quantity, sum(price) as total_prooduct_price, sum(quantity) as total_product_quantity');
                }
            ])->whereHas('categories', function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
                ->withProductFilters(
                    $request->product_id,
                    $request->brand_id
                )->paginate($per_page)
                ->withQueryString();

            // $total_data = Product::with([
            //     // 'categories' => function ($query) use ($request) {
            //     //     $query->where('category_id', $request->category_id);
            //     // },
            //     'categories' => function ($query) use ($request) {
            //         $query->select('categories.*')
            //             ->join('category_product as cp', 'categories.id', '=', 'cp.category_id')
            //             ->where('cp.category_id', $request->category_id);
            //     },
            //     'prs_item' => function ($query) use ($request,$start_date,$end_date) {
            //         $query->groupBy('product_id')
            //             ->selectRaw('total_cost,product_id,quantity, sum(total_cost) as total_purchase_amount, sum(quantity) as total_purchase')
            //             ->withReportFilters(
            //                 $start_date,
            //                 $end_date,
            //                 $request->warehouse_id,
            //             );
            //     },
            //     'ord_item' => function ($query) use ($request,$start_date,$end_date) {
            //         $query->groupBy('product_id')
            //             ->selectRaw('total_amount,product_id,quantity,cost_price, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold, sum(cost_price) as total_cost_price')
            //             ->withReportFilters(
            //                 $start_date,
            //                 $end_date,
            //                 $request->warehouse_id,
            //             );
            //     }, 'productPrice' => function ($query) {
            //         $query->groupBy('product_id')
            //             ->selectRaw('price,product_id,quantity, sum(price) as total_prooduct_price, sum(quantity) as total_product_quantity');
            //     }
            // ])->whereHas('categories', function ($query) use ($request) {
            //     $query->where('category_id', $request->category_id);
            // })
            //     ->withProductFilters(
            //         $request->product_id,
            //         $request->brand_id
            //     )->paginate($per_page)
            //     ->withQueryString();
        } else {


            $data = Product::with([
                'productPrice' => function ($query) use ($request) {
                    if ($request->warehouse_id) {
                        $query->where('warehouse_id', $request->warehouse_id);
                    }
                    $query->groupBy('product_id')
                        ->selectRaw('price,product_id,quantity, sum(price) as total_prooduct_price, sum(quantity) as total_product_quantity');
                }, 'prs_item' => function ($query) use ($request) {
                    $query->groupBy('product_id')
                        ->selectRaw('total_cost,product_id,quantity, sum(total_cost) as total_purchase_amount, sum(quantity) as total_purchase')
                        ->withReportFilters(
                            $request->start_date,
                            $request->end_date,
                            $request->warehouse_id
                        );
                }, 'ord_item' => function ($query) use ($request) {
                    $query->groupBy('product_id')
                        ->selectRaw('total_amount,product_id,quantity,cost_price, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold, sum(cost_price) as total_cost_price')
                        ->withReportFilters(
                            $request->start_date,
                            $request->end_date,
                            $request->warehouse_id
                        );
                },
            ])
                ->withProductFilters(
                    $request->product_id,
                    $request->brand_id
                )->paginate($per_page)
                ->withQueryString();


            // $total_data = Product::with([
            //     'productPrice' => function ($query) {
            //         $query->groupBy('product_id')
            //             ->selectRaw('price,product_id,quantity, sum(price) as total_prooduct_price, sum(quantity) as total_product_quantity');
            //     }, 'prs_item' => function ($query) use ($request,$start_date,$end_date) {
            //         $query->groupBy('product_id')
            //             ->selectRaw('total_cost,product_id,quantity, sum(total_cost) as total_purchase_amount, sum(quantity) as total_purchase')
            //             ->withReportFilters(
            //                 $start_date,
            //                 $end_date,
            //                 $request->warehouse_id
            //             );
            //     }, 'ord_item' => function ($query) use ($request,$start_date,$end_date) {
            //         $query->groupBy('product_id')
            //             ->selectRaw('total_amount,product_id,quantity,cost_price, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold, sum(cost_price) as total_cost_price')
            //             ->withReportFilters(
            //                 $start_date,
            //                 $end_date,
            //                 $request->warehouse_id
            //             );
            //     },
            // ])
            //     ->withProductFilters(
            //         $request->product_id,
            //         $request->brand_id
            //     )->get();
        }

        // return $data;

        $search_data = [
            'start_date' => $request->start_date ?? '',
            'end_date' => $request->end_date ?? '',
            'warehouse_id' => $request->warehouse_id ?? '',
            'brand_id' => $request->brand_id ?? '',
            'category_id' => $request->category_id ?? '',
            'product_id' => $request->product_id ?? '',
        ];

        $request->session()->put('product_report_search',  $search_data);
        return view('admin.pages.reports.product.product-report', compact('data', 'categories', 'warehouse', 'brand'));
    }
	
	public function getProductSalesReturnReport(Request $request)
    {
        $categories = Category::orderby('name', 'ASC')->get();
        $warehouse = Warehouse::orderby('name', 'ASC')->get();
        $brand = Brand::orderby('brand_name', 'ASC')->get();
        $per_page = \Request::get('per_page') ?: 100;

        $keyword = $request->keyword;

            $data = Product::with([
                'productPrice' => function ($query) use ($request) {
                    if ($request->warehouse_id) {
                        $query->where('warehouse_id', $request->warehouse_id);
                    }
                    $query->groupBy('product_id')
                        ->selectRaw('price,product_id,quantity, sum(price) as total_prooduct_price, sum(quantity) as total_product_quantity');
                },'return_items' => function ($query) use ($request) {
					$query->groupBy('product_id')
                        ->selectRaw('product_id, sum(price) as total_return_amount, sum(quantity) as total_return')
                        ->WithFilters(
                            $request->start_date,
                            $request->end_date,
                            $request->warehouse_id
                        );
					
				}, 'ord_item' => function ($query) use ($request) {
                    $query->groupBy('product_id')
                        ->selectRaw('total_amount,product_id,quantity,cost_price, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold, sum(cost_price) as total_cost_price')
                        ->withReportFilters(
                            $request->start_date,
                            $request->end_date,
                            $request->warehouse_id
                        );
                },
            ])
                ->withProductFilters(
                    $request->product_id,
                    $request->brand_id
                )->paginate($per_page)
                ->withQueryString();


           
        

		//return $data;
        $search_data = [
            'start_date' => $request->start_date ?? '',
            'end_date' => $request->end_date ?? '',
            'warehouse_id' => $request->warehouse_id ?? '',
            'brand_id' => $request->brand_id ?? '',
            'category_id' => $request->category_id ?? '',
            'product_id' => $request->product_id ?? '',
        ];

        $request->session()->put('product_report_search',  $search_data);
        return view('admin.pages.reports.product.product-sales-return-report', compact('data', 'categories', 'warehouse', 'brand'));
    }



    public function getProductReportExcel(Request $request)
    {
        $search_data = $request->session()->get('product_report_search');

        if ($search_data['category_id']) {
            $keyword = $request->keyword;
            $data = Product::with(['categories' => function ($query) use ($request, $search_data) {
                $query->where('category_id', $search_data['category_id']);
            }, 'prs_item' => function ($query) use ($request, $search_data) {
                $query->groupBy('product_id')
                    ->selectRaw('total_cost,product_id,quantity, sum(total_cost) as total_purchase_amount, sum(quantity) as total_purchase')
                    ->withReportFilters(
                        $search_data['start_date'],
                        $search_data['end_date'],
                        $search_data['warehouse_id'],
                    );
            }, 'ord_item' => function ($query) use ($request, $search_data) {
                $query->groupBy('product_id')
                    ->selectRaw('total_amount,product_id,quantity,cost_price, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold, sum(cost_price) as total_cost_price')
                    ->withReportFilters(
                        $search_data['start_date'],
                        $search_data['end_date'],
                        $search_data['warehouse_id'],
                    );
            }, 'productPrice' => function ($query) {
                $query->groupBy('product_id')
                    ->selectRaw('price,product_id,quantity, sum(price) as total_prooduct_price, sum(quantity) as total_product_quantity');
            }])
                ->withProductFilters(
                    $search_data['product_id'],
                    $search_data['brand_id'],
                )->get();
        } else {

            $data = Product::with(['prs_item' => function ($query) use ($search_data) {
                $query->groupBy('product_id')
                    ->selectRaw('total_cost,product_id,quantity, sum(total_cost) as total_purchase_amount, sum(quantity) as total_purchase')
                    ->withReportFilters(
                        $search_data['start_date'],
                        $search_data['end_date'],
                        $search_data['warehouse_id'],
                    );
            }, 'ord_item' => function ($query) use ($search_data) {
                $query->groupBy('product_id')
                    ->selectRaw('total_amount,product_id,quantity,cost_price, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold, sum(cost_price) as total_cost_price')
                    ->withReportFilters(
                        $search_data['start_date'],
                        $search_data['end_date'],
                        $search_data['warehouse_id'],
                    );
            }, 'productPrice' => function ($query) {
                $query->groupBy('product_id')
                    ->selectRaw('price,product_id,quantity, sum(price) as total_prooduct_price, sum(quantity) as total_product_quantity');
            }])
                ->withProductFilters(
                    $search_data['product_id'],
                    $search_data['brand_id'],
                )->get();
        }
        // return $data;

        $exl = Excel::download(new ProductReportExport($data), 'Product-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function getProductReportPdf(Request $request)
    {
        $search_data = $request->session()->get('product_report_search');

        if ($search_data['category_id']) {
            $keyword = $request->keyword;
            $data = Product::with(['categories' => function ($query) use ($request, $search_data) {
                $query->where('category_id', $search_data['category_id']);
            }, 'prs_item' => function ($query) use ($request, $search_data) {
                $query->groupBy('product_id')
                    ->selectRaw('total_cost,product_id,quantity, sum(total_cost) as total_purchase_amount, sum(quantity) as total_purchase')
                    ->withReportFilters(
                        $search_data['start_date'],
                        $search_data['end_date'],
                        $search_data['warehouse_id'],
                    );
            }, 'ord_item' => function ($query) use ($request, $search_data) {
                $query->groupBy('product_id')
                    ->selectRaw('total_amount,product_id,quantity,cost_price, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold, sum(cost_price) as total_cost_price')
                    ->withReportFilters(
                        $search_data['start_date'],
                        $search_data['end_date'],
                        $search_data['warehouse_id'],
                    );
            }, 'productPrice' => function ($query) {
                $query->groupBy('product_id')
                    ->selectRaw('price,product_id,quantity, sum(price) as total_prooduct_price, sum(quantity) as total_product_quantity');
            }])
                ->withProductFilters(
                    $search_data['product_id'],
                    $search_data['brand_id'],
                )->get();
        } else {

            $data = Product::with(['prs_item' => function ($query) use ($search_data) {
                $query->groupBy('product_id')
                    ->selectRaw('total_cost,product_id,quantity, sum(total_cost) as total_purchase_amount, sum(quantity) as total_purchase')
                    ->withReportFilters(
                        $search_data['start_date'],
                        $search_data['end_date'],
                        $search_data['warehouse_id'],
                    );
            }, 'ord_item' => function ($query) use ($search_data) {
                $query->groupBy('product_id')
                    ->selectRaw('total_amount,product_id,quantity,cost_price, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold, sum(cost_price) as total_cost_price')
                    ->withReportFilters(
                        $search_data['start_date'],
                        $search_data['end_date'],
                        $search_data['warehouse_id'],
                    );
            }, 'productPrice' => function ($query) {
                $query->groupBy('product_id')
                    ->selectRaw('price,product_id,quantity, sum(price) as total_prooduct_price, sum(quantity) as total_product_quantity');
            }])
                ->withProductFilters(
                    $search_data['product_id'],
                    $search_data['brand_id'],
                )->get();
        }
        // return view('admin.pages.reports.product.productReportPdf', compact('data'));

        $data = $data->toArray();
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.product.productReportPdf', $data);
        return $pdf->download('Product-Report.pdf');
    }

    public function getProductQuantityAlerts(Request $request)
    {
        $warehouse = Warehouse::all();
        $per_page = $request->per_page  ??  100;

        $result = ProductPrice::where('quantity', '<', 5)
            ->pluck('product_id')->toArray();

        $data = Product::with(['productImages', 'productPrices' => function ($query) {
            $query->with('warehouse');
        }])
            ->where('status', 1)
            ->whereIn('id', $result)
            ->orderBy('id', 'DESC')
            ->paginate($per_page)
            ->withQueryString();

        // return   $data;
        // $request->session()->put('product_quantity_alert', $data);

        return view('admin.pages.reports.product.quantity-alerts', compact('data', 'warehouse'));
    }


    public function getProductQuantityAlertsByWarehouse(Request $request, $warehouse_id)
    {
        $warehouse = Warehouse::all();
        $result = ProductPrice::where('warehouse_id', $warehouse_id)
            ->where('quantity', '<', 5)
            ->pluck('product_id')->toArray();
        $per_page = \Request::get('per_page') ?: 30;
        $keyword = $request->keyword;
        $data = Product::with(['productImages', 'productPrices' => function ($query) {
            $query->with('warehouse');
        }])
            ->where('status', 1)
            ->whereIn('id', $result)
            ->orderBy('id', 'DESC')
            ->paginate($per_page)
            ->withQueryString();

        $request->session()->put('search_warehouse', $result);

        return view('admin.pages.reports.product.quantity-alerts', compact('data', 'warehouse'));
    }

    public function getProductQuantityAlertsExcel(Request $request)
    {
        $search_warehouse = $request->session()->get('search_warehouse') ?? [];

        if (count($search_warehouse) > 0) {
            $data = Product::with(['productImages', 'productPrices' => function ($query) {
                $query->with('warehouse');
            }])
                ->where('status', 1)
                ->whereIn('id', $search_warehouse)
                ->orderBy('id', 'DESC')
                ->get();
        } else {

            $result = ProductPrice::where('quantity', '<', 5)
                ->pluck('product_id')->toArray();
            $data = Product::with(['productImages', 'productPrices' => function ($query) {
                $query->with('warehouse');
            }])
                ->where('status', 1)
                ->whereIn('id', $result)
                ->orderBy('id', 'DESC')
                ->get();
        }
        $exl = Excel::download(new ProductQuantityAlertExport($data), 'Product-quantity-alert.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function getProductQuantityAlertsPdf(Request $request)
    {
        $data = $request->session()->get('product_quantity_alert');
        $data = $data->toArray();
        // return $data;
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.product.quantity-alert-Pdf', $data);
        return $pdf->download('Product-Report.pdf');
    }
}
