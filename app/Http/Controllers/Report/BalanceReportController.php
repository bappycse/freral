<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\ChartItem;
use App\Models\Expense;
use App\Models\Income;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class BalanceReportController extends Controller
{
    public function incomeReport()
    {
        $incomeItems = ChartItem::where('item_for', 'Revenue')->get();
        $warehouses = Warehouse::all();
        return view('admin.pages.reports.income-report', compact('incomeItems','warehouses'));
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

        $view = view('admin.pages.reports.income-report-list', compact('data'))->render();
        return response()->json(['html' => $view]);
    }

    public function expenseReport()
    {
        $expenseItems = ChartItem::where('item_for', 'Expense')->get();
        $warehouses = Warehouse::all();
        return view('admin.pages.reports.expense-report', compact('expenseItems','warehouses'));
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

        $view = view('admin.pages.reports.expense-report-list', compact('data'))->render();
        return response()->json(['html' => $view]);
    }
}
