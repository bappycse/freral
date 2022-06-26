<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;

class ExpenseCategoryController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:expense_categories-list|expense_categories-create|expense_categories-edit|expense_categories-delete', ['only' => ['index','show']]);
         $this->middleware('permission:expense_categories-create', ['only' => ['create','store']]);
         $this->middleware('permission:expense_categories-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:expense_categories-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $expensecat = ExpenseCategory::orderBy('id', 'DESC')->get();
        return view('admin.pages.settings.expensecategory.index', compact('expensecat'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            
            'code' => 'required',
            'name' => 'required',
        ]);

        $expCat = [
            'code' => $request->code,
            'name' => $request->name,
        ];

        
        ExpenseCategory::create($expCat);
        return redirect()->route('admin.expense_categories.index')->with('success','Expense Category Created Successfully!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
		    $expCat = ExpenseCategory::findOrFail($id);
            $view = view('admin.pages.settings.expensecategory.updateform', compact('expCat'))->render();
            return response()->json(['html' => $view]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        
        $expCat = [
            'code' => $request->code,
            'name' => $request->name,
        ];

        ExpenseCategory::where('id', $id)->update($expCat);
        return redirect()->route('admin.expense_categories.index')->with('info','Expense Category Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $expCat = ExpenseCategory::findOrFail($id);
        ExpenseCategory::destroy($id);
        return redirect()->back()->with('error','Expense Category Deleted successfully!');
    }
}
