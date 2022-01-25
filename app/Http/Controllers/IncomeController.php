<?php

namespace App\Http\Controllers;

use App\Models\ChartItem;
use App\Models\Income;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IncomeController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:income-list|income-create|income-edit|income-delete', ['only' => ['index','show']]);
         $this->middleware('permission:income-create', ['only' => ['create','store']]);
         $this->middleware('permission:income-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:income-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $incomeItems = ChartItem::where('item_for', 'Revenue')->get();
        return view('admin.pages.accounts.income', compact('incomeItems'));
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
        // return $request->all();
        $this->validate($request, [
            'income_date' => 'required',
            'income_source' => 'required',
            'income_source_id' => 'required',
            'income_name_id' => 'required',
            'transection_type' => 'required',
            'income_des' => 'required',
            'income_amount' => 'required',
        ]);
        foreach ($request->income_source as $key => $value) {
            $data = [
                'income_date' => $request->income_date,
                'income_source' => $request->income_source[$key],
                'income_source_id' => $request->income_source_id[$key],
                'income_name_id' => $request->income_name_id[$key],
                'transection_type' => $request->transection_type[$key],
                'income_des' => $request->income_des[$key],
                'income_amount' => $request->income_amount[$key],
            ];
            Income::create($data);
        }
       
        // return $data;
       
        return redirect()->route('admin.income.index')->with('success', 'Data Created successfully!');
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
    public function edit($id)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
    public function getData(Request $request)
    {
        $tableName = $request->income_source;

        $data['result'] = DB::table($tableName)->select('id', 'name')->get();
        return response()->json($data);
    }
    public function getDataById(Request $request)
    {
        $tableName = $request->income_source;
        $id = $request->income_source_id;

        $data = DB::table($tableName)->where('id', $id)->select('name')->first();
        return response()->json($data);
    }
    public function getIncomeNameById(Request $request)
    {
        $id = $request->income_name_id;

        $data = ChartItem::where('id', $id)->select('item_name')->first();
        return response()->json($data);
    }
}
