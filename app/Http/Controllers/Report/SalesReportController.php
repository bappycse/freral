<?php

namespace App\Http\Controllers\Report;

use App\Exports\AllItemExport;
use App\Exports\AllProductReportExport;
use App\Exports\AllSalesReportExport;
use App\Exports\SalesExport;
use App\Exports\SalesItemExport;
use App\Exports\SalesReportProductExport;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class SalesReportController extends Controller
{
     function __construct()
    {
        $this->middleware('permission:report-by-sale', ['only' => ['saleReport']]);
        $this->middleware('permission:sale-report-by-product', ['only' => ['getProductReport']]);
        $this->middleware('permission:sale-report-by-item', ['only' => ['getItem']]);
    }


    public function index()
    {
        //
    }

    /*public function saleProfit(Request $request)
    {
        if ($request->start_date == '') {
            $start_date = date('Y-m-d');
            $end_date = date('Y-m-d');
        } else {
            $start_date = $request->start_date;
            $end_date = $request->end_date;
        }
        $per_page = \Request::get('per_page') ?: 100;
        $warehouse = Warehouse::orderBy('name', 'ASC')->get();
        if ($request->order_status == '') {

            $data = ProductOrder::with(['order_items' => function ($query) {
                $query->with('product');
            }, 'warehouse', 'customer', 'user'])
                ->withFilters(
                    $start_date,
                    $end_date,
                    $request->warehouse_id,
                    $request->order_status
                )->whereNotIn('order_status', [0, 1, 2, 3, 4])
                ->orderBy('id', 'DESC')
                ->paginate($per_page)
                ->withQueryString();

            $total_data = ProductOrder::with(['order_items' => function ($query) {
                $query->with('product');
            }, 'warehouse'])->withFilters(
                $start_date,
                $end_date,
                $request->warehouse_id,
                $request->order_status
            )->whereNotIn('order_status', [0, 1, 3, 4])
                ->orderBy('id', 'DESC')
                ->get();
        } else {
            $data = ProductOrder::with(['order_items' => function ($query) {
                $query->with('product.comboProducts');
            }, 'warehouse', 'customer', 'user'])
                ->withFilters(
                    $start_date,
                    $end_date,
                    $request->warehouse_id,
                    $request->order_status
                )->where('order_status', $request->order_status)
                ->orderBy('id', 'DESC')
                ->paginate($per_page)
                ->withQueryString();

            $total_data = ProductOrder::with(['order_items' => function ($query) {
                $query->with('product.comboProducts');
            }, 'warehouse'])->withFilters(
                $start_date,
                $end_date,
                $request->warehouse_id,
                $request->order_status
            )->where('order_status', $request->order_status)
                ->orderBy('id', 'DESC')
                ->get();
        }

        //return $data;
        $request->session()->put('sale_data',  $data);
        return view('admin.pages.reports.sales.sales-profit', compact('warehouse', 'data', 'total_data'));
    }*/
	public function saleProfit(Request $request)
	{
		$start_date = $request->start_date ?: date('Y-m-d');
		$end_date = $request->end_date ?: date('Y-m-d');
		$per_page = $request->get('per_page', 100);
		$warehouses = Warehouse::orderBy('name', 'ASC')->get();

		// Get sale data (paginated)
		$query = ProductOrder::with(['order_items' => function ($query) {
			$query->with(['product:id,cost_price','product.comboProducts']);
		}, 'warehouse', 'customer', 'user'])
			->withFilters($start_date, $end_date, $request->warehouse_id, $request->order_status)
			//->whereNotIn('order_status', [0, 1, 2, 3, 4])
			->orderBy('id', 'DESC');

		$data = $query->paginate($per_page)->withQueryString();

		// Get total profit data (same logic as balanceReport)
		$total_data = $this->getSaleProfitData(
			$start_date,
			$end_date,
			$request->warehouse_id,
			$request->order_status
		);
		
		//return $total_data;

		$request->session()->put('sale_data', $data);
		
		$search_data = [
            'start_date' => $request->start_date ?? '',
            'end_date' => $request->end_date ?? '',
            'warehouse_id' => $request->warehouse_id ?? '',
            'order_status' => $request->order_status ?? '',
        ];
        $request->session()->put('sale_search_data',  $search_data);

		return view('admin.pages.reports.sales.sales-profit', compact('warehouses', 'data', 'total_data'));
	}

	private function getSaleProfitData($start_date, $end_date, $warehouse_id = null, $order_status = null)
	{
		$query = ProductOrder::with(['order_items' => function ($query) {
			$query->with(['product:id,cost_price','product.comboProducts']);
		}])
			->withFilters($start_date, $end_date, $warehouse_id, $order_status)
			//->whereNotIn('order_status', [0, 1, 2, 3, 4]) // only completed orders
			->orderBy('id', 'DESC');

		$orders = $query->get();

		

		return collect($orders);
	}



    public function saleReport(Request $request)
    {

        $warehouse = Warehouse::orderBy('name', 'ASC')->get();
        $per_page = \Request::get('per_page') ?: 100;
        $keyword = $request->keyword;

        $data = ProductOrder::with('order_items', 'warehouse', 'customer', 'user')
            ->withFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->order_status
            )->orderBy('id', 'DESC')->paginate($per_page)
            ->withQueryString();
        // $request->session()->flush();
        // return $data;
        // $request->session()->put('sale_data',  $data);
        $search_data = [
            'start_date' => $request->start_date ?? '',
            'end_date' => $request->end_date ?? '',
            'warehouse_id' => $request->warehouse_id ?? '',
            'order_status' => $request->order_status ?? '',
        ];
        $request->session()->put('sale_search_data',  $search_data);



        $reportData = ProductOrder::withFilters(
            $request->start_date,
            $request->end_date,
            $request->warehouse_id,
            $request->order_status
        )->selectRaw(
            'SUM(total_qty) as total_quantity,
         SUM(sub_total) as total_sub_total,
          SUM(order_discount) as total_order_discount,
           SUM(shipping_charge) as total_shipping_charge,
            SUM(grand_total) as total_grand_total,
             SUM(paid) as total_paid_total,
              SUM(CASE WHEN grand_total >= paid THEN grand_total - paid ELSE 0 END) as total_due_total,
     SUM(CASE WHEN grand_total < paid THEN paid - grand_total ELSE 0 END) as total_advance_total'
        )->first();


        return view('admin.pages.reports.sales.sales-report', compact('warehouse', 'data', 'reportData'));
    }
    public function salesPdf(Request $request)
    {
        $search_data = $request->session()->get('sale_search_data');
		if (empty($search_data)) {
			return back()->with('error', 'No sale data found in session.');
		}
		//return $search_data;
        $data = ProductOrder::with('order_items', 'warehouse', 'customer', 'user')
            ->withFilters(
                $search_data['start_date'],
                $search_data['end_date'],
                $search_data['warehouse_id'],
                $search_data['order_status'],
            )->get();
		//return $data;
        view()->share('data', $data);
        $data = $data->toArray();
        //   return  mb_strlen(json_encode($data), '8bit') / 1024 / 1024;
        $pdf = PDF::loadView('admin.pages.reports.sales.sales-pdf', $data);
        return $pdf->download('All Sale Report.pdf');
        // return Excel::download(new SalesExport($data), 'Sale Report.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }
    public function salesExcel(Request $request)
    {
        $search_data = $request->session()->get('sale_search_data');
		if (empty($search_data)) {
			return back()->with('error', 'No sale data found in session.');
		}
        $data = ProductOrder::with('order_items', 'warehouse', 'customer', 'user')
            ->withFilters(
                $search_data['start_date'],
                $search_data['end_date'],
                $search_data['warehouse_id'],
                $search_data['order_status'],
            )->get();

        $exl = Excel::download(new SalesExport($data), 'Sales Report.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function getProductReport(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 100;
        $keyword = $request->keyword;

        $data = ProductOrderItem::with(['order', 'warehouse', 'product' => function ($q) {
            $q->with('productPrices');
        }])
		->whereHas('order', function ($q) {
			$q->where('order_status', '!=', 0);
		})
            // ->withFilters(
            //     $request->start_date,
            //     $request->end_date,
            //     $request->warehouse_id,
            //     $request->brand_id,
            //     $request->order_status
            // )
            ->orderBy('id', 'DESC')->paginate($per_page)
            ->withQueryString();


        //   return  $total_data = ProductOrder::sum('total_qty');


        $sum_quantity = ProductOrder::sum('total_qty') ?? 0;
        // $total_data = ProductOrder::get();
        // $total_stock_price = 0;
        // foreach ($total_data as $report_data) {
        //     $total_stock_price += $report_data->total_amount - ($report_data->discount + $report_data->coupon_discount);
        // }

        $total_stock_price = ProductOrder::selectRaw('SUM(total_amount - (discount + coupon_discount)) as total_stock_price')->value('total_stock_price');

        // $total_data = [];

        $warehouse = Warehouse::get();

        // $request->session()->put('get_sale_by_product',  $data);


        return view('admin.pages.reports.sales.search-by-product', compact('data', 'sum_quantity', 'warehouse', 'total_stock_price'));
    }
    public function getReportAllProductPdf(Request $request)
    {
        // $data = $request->session()->get('get_sale_by_product');
        $data = ProductOrderItem::with(['order', 'warehouse', 'product' => function ($q) {
            $q->with('productPrices');
        }])->orderBy('id', 'DESC')->get();
        $data = $data->toArray();
        view()->share('data', $data);
        // return $data;

        $pdf = PDF::loadView('admin.pages.reports.sales.getReportAllProductPdf', $data);
        return $pdf->download('Sales Report All Product.pdf');
    }
    public function getReportAllProductExcel(Request $request)
    {
        // $data = $request->session()->get('get_sale_by_product');
        $data = ProductOrderItem::with(['order', 'warehouse', 'product' => function ($q) {
            $q->with('productPrices');
        }])->orderBy('id', 'DESC')->get();

        $exl = Excel::download(new AllProductReportExport($data), 'Sale All Report.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function getReportByProduct(Request $request)
    {
        if ($request->ajax()) {
            $product_id = $request->product_id;
            $data = ProductOrderItem::with(['order', 'warehouse', 'product' => function ($q) {
                $q->with(['productPrices', 'comboProducts' => function ($q) {
                    $q->with(['product' => function ($q) {
                        $q->with('brand', 'productPrices');
                    }]);
                }]);
            }])
                ->withFilters(
                    $request->start_date,
                    $request->end_date,
                    $request->warehouse_id,
                    $request->brand_id,
                    $request->order_status
                )
                ->where('product_id', $request->product_id)->get();

            // return $data;


            $request->session()->put('get_sale_by_single_product',  $data);
            $warehouse = Warehouse::get();

            // $total_data = ProductOrder::get();

            $view = view('admin.pages.reports.sales.report-by-product', compact('data', 'product_id', 'warehouse',))->render();
            return response()->json(['html' => $view]);
        }
    }
    public function getReportByProductPdf(Request $request)
    {
        $data = $request->session()->get('get_sale_by_single_product');
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.sales.getReportByProductPdf', $data);
        return $pdf->download('Sales Report By Product.pdf');
    }

    public function getReportByProductExcel(Request $request)
    {
        $data = $request->session()->get('get_sale_by_single_product');

        $exl = Excel::download(new SalesReportProductExport($data), 'Sales Report By Product.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function getItem(Request $request)
    {
        $warehouses = Warehouse::orderBy('id', 'ASC')->get();
        $brands = Brand::orderBy('brand_name', 'ASC')->get();
        $per_page = \Request::get('per_page') ?: 100;
        $keyword = $request->keyword;
        // $data = ProductOrderItem::with(['order', 'warehouse', 'product'])->orderBy('id', 'DESC')
            // ->withFilters(
                // $request->start_date,
                // $request->end_date,
                // $request->warehouse_id,
                // $request->brand_id,
                // $request->status,
            // )->paginate($per_page)
            // ->withQueryString();
		$data = ProductOrderItem::with(['order', 'warehouse', 'product'])
		->whereHas('order', function ($query) {
			$query->where('order_status', '!=', 0);
		})
		->orderBy('id', 'DESC')
		->withFilters(
			$request->start_date,
			$request->end_date,
			$request->warehouse_id,
			$request->brand_id,
			$request->status,
		)
		->paginate($per_page)
		->withQueryString();

        $search_data = [
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'warehouse_id' => $request->warehouse_id,
            'brand_id' => $request->brand_id,
            'status' => $request->status,
        ];
        $request->session()->put('sales_item_search_data', $search_data);
        return view('admin.pages.reports.sales.item-create', compact('warehouses', 'data', 'brands'));
    }

    public function itemExcel(Request $request)
    {
        $search_data = $request->session()->get('sales_item_search_data');

        $data = ProductOrderItem::with(['order', 'warehouse', 'product'])->orderBy('id', 'DESC')
            ->withFilters(
                $search_data['start_date'],
                $search_data['end_date'],
                $search_data['warehouse_id'],
                $search_data['brand_id'],
                $search_data['status'],
            )->get();

        $exl = Excel::download(new SalesItemExport($data), 'Sales-Item Report.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function itemPdf(Request $request)
    {
        $search_data = $request->session()->get('sales_item_search_data');

        $data = ProductOrderItem::with(['order', 'warehouse', 'product'])->orderBy('id', 'DESC')
            ->withFilters(
                $search_data['start_date'],
                $search_data['end_date'],
                $search_data['warehouse_id'],
                $search_data['brand_id'],
                $search_data['status'],
            )->get();

        $data = $data->toArray();

        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.sales.item-pdf', $data);
        return $pdf->download('Sales Item Report.pdf');
    }
}
