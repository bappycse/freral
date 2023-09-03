<?php

namespace App\Http\Controllers\Report;

use App\Exports\CategoryReportExport;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class CategoryReportController extends Controller
{
    public function getCategoryReport(Request $request)
    {
        $categories = Category::orderby('name', 'ASC')->get();
        $warehouse = Warehouse::orderby('name', 'ASC')->get();
		$per_page = \Request::get('per_page') ?: 10;
		$keyword = $request->keyword;
        if ($request->category_id) {
			
            $data = Category::with(['products' => function ($q) use ($request) {
                $q->with([
                    'prs_item' => function ($q) use ($request) {
                        $q->groupBy('product_id')
                            ->selectRaw('product_id,quantity,total_cost, sum(total_cost) as total_purchased_amount, sum(quantity) as total_purchased')
                            ->withBrandFilters(
                                $request->start_date,
                                $request->end_date,
                                $request->warehouse_id,
                                $request->brand_id,
                            );
                    }, 'ord_item' => function ($q)  use ($request) {
                        $q->groupBy('product_id')
                            ->selectRaw('product_id,quantity,total_amount, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold')->withBrandFilters(
                                $request->start_date,
                                $request->end_date,
                                $request->warehouse_id,
                                $request->brand_id,
                            );
                    }
                ]);
            }])->orderby('name', 'ASC')
                ->where('id', $request->category_id)
				->paginate($per_page)
				->withQueryString();
        } else {
            $data = Category::with(['products' => function ($q) use ($request) {
                $q->with([
                    'prs_item' => function ($q) use ($request) {
                        $q->groupBy('product_id')
                            ->selectRaw('product_id,quantity,total_cost, sum(total_cost) as total_purchased_amount, sum(quantity) as total_purchased')
                            ->withBrandFilters(
                                $request->start_date,
                                $request->end_date,
                                $request->warehouse_id,
                                $request->brand_id,
                            );
                    }, 'ord_item' => function ($q)  use ($request) {
                        $q->groupBy('product_id')
                            ->selectRaw('product_id,quantity,total_amount, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold')->withBrandFilters(
                                $request->start_date,
                                $request->end_date,
                                $request->warehouse_id,
                                $request->brand_id,
                            );
                    }
                ]);
            }])
                ->orderby('name', 'ASC')
                ->paginate($per_page)
				->withQueryString();
        }

        $request->session()->put('category_report', $data);

        return view('admin.pages.reports.category.category-report', compact('categories', 'warehouse', 'data'));
    }

    public function categoryExcel(Request $request)
    {
        $data = $request->session()->get('category_report');
        $exl = Excel::download(new CategoryReportExport($data), 'Category-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function categoryPdf(Request $request)
    {
        $data = $request->session()->get('category_report');
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.category.categoryReportPdf', $data);
        return $pdf->download('Category-Report.pdf');
    }

}
