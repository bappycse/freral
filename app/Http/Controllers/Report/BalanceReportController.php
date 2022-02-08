<?php

namespace App\Http\Controllers\Report;

use App\Exports\ExpenseExport;
use App\Exports\IncomeExport;
use App\Http\Controllers\Controller;
use App\Models\ChartItem;
use App\Models\Expense;
use App\Models\Income;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class BalanceReportController extends Controller
{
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

        return Excel::download(new IncomeExport($data), 'income-report.xlsx');
    }

    public function pdf_income(Request $request)
    {
        $data = $request->session()->get('income_data');
        return Excel::download(new IncomeExport($data), 'income-report.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }

    public function excel_expense(Request $request)
    {
        $data = $request->session()->get('expense_data');

        return Excel::download(new ExpenseExport($data), 'expense-report.xlsx');
    }

    public function pdf_expense(Request $request)
    {
        $data = $request->session()->get('expense_data');
        return Excel::download(new ExpenseExport($data), 'expense-report.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }
}
