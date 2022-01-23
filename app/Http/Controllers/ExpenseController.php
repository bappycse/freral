<?php

namespace App\Http\Controllers;

use App\Models\ChartItem;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:expense-list|expense-create|expense-edit|expense-delete', ['only' => ['index','store']]);
         $this->middleware('permission:expense-create', ['only' => ['create','store']]);
         $this->middleware('permission:expense-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:expense-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $expenseItems = ChartItem::where('item_for', 'Expense')->get();
        return view('admin.pages.accounts.expense', compact('expenseItems'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        // return $request->all();
        $this->validate($request, [
            'expense_date' => 'required',
            'expense_source' => 'required',
            'expense_source_id' => 'required',
            'expense_name_id' => 'required',
            'transection_type' => 'required',
            'expense_des' => 'required',
            'expense_amount' => 'required',
        ]);
        foreach ($request->expense_source as $key => $value) {
            $data = [
                'expense_date' => $request->expense_date,
                'expense_source' => $request->expense_source[$key],
                'expense_source_id' => $request->expense_source_id[$key],
                'expense_name_id' => $request->expense_name_id[$key],
                'transection_type' => $request->transection_type[$key],
                'expense_des' => $request->expense_des[$key],
                'expense_amount' => $request->expense_amount[$key],
            ];
            Expense::create($data);
        }

        // return $data;

        return redirect()->route('admin.expense.index')->with('success', 'Data Created successfully!');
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

    public function getData(Request $request)
    {
        $tableName = $request->expense_source;

        $data['result'] = DB::table($tableName)->select('id', 'name')->get();
        return response()->json($data);
    }
}
