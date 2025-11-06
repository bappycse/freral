<?php

namespace App\Http\Controllers\Report;

use App\Exports\BalanceReportExport;
use App\Exports\ExpenseExport;
use App\Exports\IncomeExport;
use App\Http\Controllers\Controller;
use App\Models\ChartItem;
use App\Models\Expense;
use App\Models\Income;
use App\Models\ProductOrder;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class BalanceReportController extends Controller
{
     function __construct()
    {
        $this->middleware('permission:income', ['only' => ['incomeReport']]);
        $this->middleware('permission:expense', ['only' => ['expenseReport']]);
        $this->middleware('permission:total-balance', ['only' => ['balanceReport']]);
    }


    public function incomeReport()
    {
        $incomeItems = ChartItem::where('item_for', 'Revenue')->get();
        $warehouses = Warehouse::all();
        return view('admin.pages.reports.income-report', compact('incomeItems', 'warehouses'));
    }

    public function getIncomeReport(Request $request)
    {
        $data = Income::with('sourceName')
            ->withFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->income_source,
                $request->income_source_id,
                $request->income_name_id,
                $request->transection_type
            )
            ->get();

        $request->session()->put('income_data',  $data);

        $view = view('admin.pages.reports.income-report-list', compact('data'))->render();
        return response()->json(['html' => $view]);
    }

    public function expenseReport()
    {
        $expenseItems = ChartItem::where('item_for', 'Expense')->get();
        $warehouses = Warehouse::all();
        return view('admin.pages.reports.expense-report', compact('expenseItems', 'warehouses'));
    }

    public function getExpenseReport(Request $request)
    {
        $data = Expense::with('sourceName')
            ->withFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->expense_source,
                $request->expense_source_id,
                $request->expense_name_id,
                $request->transection_type
            )
            ->get();
        $request->session()->put('expense_data',  $data);

        $view = view('admin.pages.reports.expense-report-list', compact('data'))->render();
        return response()->json(['html' => $view]);
    }

    public function excel_income(Request $request)
    {

        $data = $request->session()->get('income_data');

        $exl = Excel::download(new IncomeExport($data), 'income-report.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function pdf_income(Request $request)
    {
        $data = $request->session()->get('income_data');
        //return Excel::download(new IncomeExport($data), 'income-report.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
		view()->share('data', $data);
        $data = $data->toArray();
		$pdf = PDF::loadView('admin.pages.reports.balance_report.income-pdf', $data);
        return $pdf->download('income Report.pdf');
    }

    public function excel_expense(Request $request)
    {
        $data = $request->session()->get('expense_data');

        $exl = Excel::download(new ExpenseExport($data), 'expense-report.xlsx');

        ob_end_clean();
        return $exl;
    }

    public function pdf_expense(Request $request)
    {
        $data = $request->session()->get('expense_data');
        return Excel::download(new ExpenseExport($data), 'expense-report.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }
	public function balanceReport(Request $request)
	{
		$expenseItems = ChartItem::where('item_for', 'Expense')->get();
		$warehouses = Warehouse::all();
		$data = [];

		if ($request->search) {
			$start_date = $request->start_date;
			$end_date = $request->end_date;
		} else {
			$date = date('Y-m-d');
			$start_date = date('Y-m-d', strtotime($date .' -1 day'));
			$end_date = date('Y-m-d', strtotime($date .' +1 day'));
		}

		// Expense Data
		$expenseData = Expense::with(['sourceName:id,item_name'])
			->withFilters(
				$start_date,
				$end_date,
				$request->warehouse_id,
				$request->expense_source,
				$request->expense_source_id,
				$request->expense_name_id,
				$request->transection_type
			)
			->select('id', 'expense_date', 'expense_amount', 'expense_name_id')
			->get();

		// Income Data
		$incomeData = Income::with(['sourceName:id,item_name'])
			->withFilters(
				$start_date,
				$end_date,
				$request->warehouse_id,
				$request->income_source,
				$request->income_source_id,
				$request->income_name_id,
				$request->transection_type
			)
			->select('id', 'income_date', 'income_amount', 'income_name_id')
			->get();

		// Sale Profit Data (Unified logic)
		$profitData = $this->getSaleProfitData(
			$start_date,
			$end_date,
			$request->warehouse_id,
			$request->order_status
		);
		//return $profitData;

		// Group sales by date
		$groupedProfitData = $profitData->groupBy('sale_date')->map(function ($group) {
			return [
				'sale_date'     => $group[0]['sale_date'],
				'head'          => 'sale',
				'grand_total'   => $group->sum('grand_total'),
				'total_cost'    => $group->sum('total_cost'),
				'total_quantity'=> $group->sum('quantity'),
				'profit'        => $group->sum('profit'),
			];
		})->values()->toArray();
		
		//return $groupedProfitData;

		// Merge all data
		$mergedData = collect($expenseData)
			->merge($incomeData)
			->merge($groupedProfitData);

		// Sort merged data by date
		$sortedData = $mergedData->sortBy(function ($item) {
			if (isset($item->expense_date)) return $item->expense_date;
			if (isset($item->income_date)) return $item->income_date;
			if (isset($item['sale_date'])) return $item['sale_date'];
		})->values()->all();

		$data['report_data'] = $sortedData;
		$data['search_data'] = [
			'start_date' => $start_date,
			'end_date'   => $end_date,
			'warehouse'  => (Warehouse::find($request->warehouse_id)->name ?? '')
		];

		$request->session()->put('balance_report_data',  $data);

		return view('admin.pages.reports.balance-report', compact('expenseItems', 'warehouses', 'data'));
	}
	
	private function getSaleProfitData($start_date, $end_date, $warehouse_id = null, $order_status = null)
	{
		$query = ProductOrder::with(['order_items' => function ($query) {
			$query->with('product.comboProducts','product:id,cost_price');
		}])
			->withFilters($start_date, $end_date, $warehouse_id, $order_status)
			->whereNotIn('order_status', [0, 1, 2, 3, 4]) // only completed orders
			->orderBy('id', 'DESC');

		$orders = $query->get();

		$profitData = [];

		foreach ($orders as $order) {
			$total_cost = 0;
			$quantity = 0;

			foreach ($order->order_items as $item) {
				if($item->product_type==3){
					foreach ($item?->product?->comboProducts as $item3) {
						$combo_cost_price = $item3->product->cost_price;
						$total_cost += $combo_cost_price * $item['quantity'];
						
					}
					$quantity += $item->quantity;
				}else {
					$cost_price = $item->quantity * ($item->product->cost_price ?? 0);
					$total_cost += $cost_price;
					$quantity += $item->quantity;
					
				}
				
			}

			$profitData[] = [
				'sale_date'   => $order->order_date,
				'order_id'   => $order->id,
				'warehouse_id'=> $order->warehouse_id,
				'grand_total' => $order->grand_total - $order->shipping_charge,
				'total_cost'  => $total_cost,
				'quantity'    => $quantity,
				'profit'      => ($order->grand_total - $order->shipping_charge) - $total_cost,
			];
		}

		return collect($profitData);
	}



    public function balanceReport_2(Request $request)
    {
        $expenseItems = ChartItem::where('item_for', 'Expense')->get();
        $warehouses = Warehouse::all();
        $data = [];

        if ($request->search) {
            $data['report_data'] =  $this->getBalanceReport($request);
            $data['search_data'] = [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'warehouse' => (Warehouse::find($request->warehouse_id)->name ?? '')
            ];
        }else{
			$date = date('Y-m-d');
			$start_date = date('Y-m-d', strtotime($date .' -1 day'));
			$end_date = date('Y-m-d', strtotime($date .' +1 day'));
			$data['report_data'] =  $this->getLatestBalanceReport($start_date,$end_date,$request);
            $data['search_data'] = [
                'start_date' => $start_date,
                'end_date' => $end_date,
                'warehouse' => (Warehouse::find($request->warehouse_id)->name ?? '')
            ];
		}

        // return $data['search_data'];

        $request->session()->put('balance_report_data',  $data);

       
        return view('admin.pages.reports.balance-report', compact('expenseItems', 'warehouses', 'data'));
    }

    public function balanceExcel(Request $request)
    {


        $data = $request->session()->get('balance_report_data');
        $exl = Excel::download(new BalanceReportExport($data), 'balance_report.xlsx');
        ob_end_clean();
        return $exl;

        // return view('admin.pages.reports.balance_report.balance-excel', compact('data'));
        //return Excel::download(new BalanceReportExport($data), 'balance_report.xlsx');
    }

    public function balancePdf(Request $request)
    {
        $data = $request->session()->get('balance_report_data');
        // return view('admin.pages.reports.balance_report.balance-pdf', compact('data'));
        view()->share('data', $data);
        //$data = $data->toArray();
        $pdf = PDF::loadView('admin.pages.reports.balance_report.balance-pdf', $data);
        return $pdf->download('Balance Report.pdf');

        //return Excel::download(new BalanceReportExport($data), 'balance_report.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }

    public function getBalanceReport($request)
    {

        //expense Data
        $expenseData = Expense::with(['sourceName:id,item_name'])
            ->withFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->expense_source,
                $request->expense_source_id,
                $request->expense_name_id,
                $request->transection_type
            )
            ->select('id', 'expense_date', 'expense_amount', 'expense_name_id')
            ->get();

        //income Data
        $incomeData = Income::with(['sourceName:id,item_name'])
            ->withFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->income_source,
                $request->income_source_id,
                $request->income_name_id,
                $request->transection_type
            )
            ->select('id', 'income_date', 'income_amount', 'income_name_id')
            ->get();

        //profit Data
        $profitData = [];
        $saleData = ProductOrder::with(['order_items' => function ($query) {
            $query->with(['product:id,cost_price']);
        },])
            ->withFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->order_status
            )
            ->orderBy('id', 'DESC')

            ->get();

        foreach ($saleData as  $value) {
            $object = [];
            $total_cost = 0;

            foreach ($value->order_items as $item) {
                $cost_price = $item->quantity * ($item->product->cost_price ?? 0);
                $total_cost = $total_cost + $cost_price;
            }

            $object['sale_date'] = $value->order_date;
            $object['head'] = 'sale';
            $object['grand_total'] = $value->grand_total-$value->shipping_charge;
            $object['quantity'] = $value->quantity;
            //$object['grand_total'] = $value->grand_total;
            $object['total_cost'] = $total_cost;
            $object['profit'] = ($value->grand_total- $value->shipping_charge)- $total_cost;

            if ($object['total_cost'] > 0) {
                array_push($profitData,  $object);
            }
        }

        // return $profitData;

        $groupedProfitData = collect($profitData)->groupBy('sale_date')->map(function ($group) {
            return [
                'sale_date' => $group[0]['sale_date'],
                'head' => 'sale',
                'grand_total' => $group->sum('grand_total'),
                'total_cost' => $group->sum('total_cost'),
                'total_quantity' => $group->sum('quantity'),
                'profit' => $group->sum('profit'),
            ];
        })->values()->toArray();

        // return $groupedProfitData;

        // Merge all data sets
        $mergedData = collect($expenseData)
            ->merge($incomeData)
            ->merge($groupedProfitData);

        // Sort the merged data by date field
        $sortedData = $mergedData->sortBy(function ($item) {
            // Adjust the date field based on the structure of each dataset
            if (isset($item->expense_date)) {
                return $item->expense_date;
            } elseif (isset($item->income_date)) {
                return $item->income_date;
            } elseif (isset($item['sale_date'])) {
                return $item['sale_date'];
            }
        });

        // return view('admin.pages.reports.balance-report', compact('expenseItems', 'warehouses'));

        return  $sortedData->values()->all();
    }
	public function getLatestBalanceReport($start_date,$end_date,$request)
    {

        //expense Data
		
        $expenseData = Expense::with(['sourceName:id,item_name'])
            ->withFilters(
                $start_date,
                $end_date,
                $request->warehouse_id,
                $request->expense_source,
                $request->expense_source_id,
                $request->expense_name_id,
                $request->transection_type
            )
            ->select('id', 'expense_date', 'expense_amount', 'expense_name_id')
            ->get();

        //income Data
        $incomeData = Income::with(['sourceName:id,item_name'])
            ->withFilters(
                $start_date,
                $end_date,
                $request->warehouse_id,
                $request->income_source,
                $request->income_source_id,
                $request->income_name_id,
                $request->transection_type
            )
            ->select('id', 'income_date', 'income_amount', 'income_name_id')
            ->get();

        //profit Data
        $profitData = [];
        $saleData = ProductOrder::with(['order_items' => function ($query) {
            $query->with(['product:id,cost_price']);
        },])
            ->withFilters(
                $start_date,
                $end_date,
                $request->warehouse_id,
                $request->order_status
            )
            ->orderBy('id', 'DESC')

            ->get();

        foreach ($saleData as  $value) {
            $object = [];
            $total_cost = 0;

            foreach ($value->order_items as $item) {
                $cost_price = $item->quantity * ($item->product->cost_price ?? 0);
                $total_cost = $total_cost + $cost_price;
            }

            $object['sale_date'] = $value->order_date;
            $object['head'] = 'sale';
            $object['grand_total'] = $value->grand_total;
            $object['grand_total'] = $value->grand_total;
            $object['total_cost'] = $total_cost;
            $object['profit'] = $value->grand_total - $total_cost;

            if ($object['total_cost'] > 0) {
                array_push($profitData,  $object);
            }
        }

        // return $profitData;

        $groupedProfitData = collect($profitData)->groupBy('sale_date')->map(function ($group) {
            return [
                'sale_date' => $group[0]['sale_date'],
                'head' => 'sale',
                'grand_total' => $group->sum('grand_total'),
                'total_cost' => $group->sum('total_cost'),
                'profit' => $group->sum('profit'),
            ];
        })->values()->toArray();

        // return $groupedProfitData;

        // Merge all data sets
        $mergedData = collect($expenseData)
            ->merge($incomeData)
            ->merge($groupedProfitData);

        // Sort the merged data by date field
        $sortedData = $mergedData->sortBy(function ($item) {
            // Adjust the date field based on the structure of each dataset
            if (isset($item->expense_date)) {
                return $item->expense_date;
            } elseif (isset($item->income_date)) {
                return $item->income_date;
            } elseif (isset($item['sale_date'])) {
                return $item['sale_date'];
            }
        });

        // return view('admin.pages.reports.balance-report', compact('expenseItems', 'warehouses'));

        return  $sortedData->values()->all();
    }
}
