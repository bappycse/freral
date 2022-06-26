<?php

namespace App\Http\Controllers;

use App\Models\ChartItem;
use App\Models\Income;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IncomeController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:income-list|income-create|income-edit|income-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:income-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:income-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:income-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $incomeItems = ChartItem::orderBy('id', 'DESC')->where('item_for', 'Revenue')->get();
        $warehouses = Warehouse::all();
        return view('admin.pages.accounts.income', compact('incomeItems','warehouses'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        // return $request->all();
        $this->validate($request, [
            'income_date' => 'required',
            'warehouse_id' => 'required',
            'income_source' => 'required',
            'transection_type' => 'required',
            'income_des' => 'required',
            'income_amount' => 'required',
        ]);
        foreach ($request->income_source as $key => $value) {

            if ($request->income_source[$key] == 'others') {
                $data = [
                    'income_date' => $request->income_date,
                    'warehouse_id' => $request->warehouse_id,
                    'income_source' => $request->income_source[$key],
                    'income_source_name' => $request->income_source_name[$key],
                    'income_name_id' => $request->income_name_id[$key],
                    'transection_type' => $request->transection_type[$key],
                    'check_number' => $request->check_number[$key] ? $request->check_number[$key] : '',
                    'income_des' => $request->income_des[$key],
                    'income_amount' => $request->income_amount[$key],
                ];
            } else {
                $data = [
                    'income_date' => $request->income_date,
                    'warehouse_id' => $request->warehouse_id,
                    'income_source' => $request->income_source[$key],
                    'income_source_id' => $request->income_source_id[$key],
                    'income_source_name' => $request->income_source_nameByid[$key],
                    'income_name_id' => $request->income_name_id[$key],
                    'transection_type' => $request->transection_type[$key],
                    'check_number' => $request->check_number[$key] ? $request->check_number[$key] : '',
                    'income_des' => $request->income_des[$key],
                    'income_amount' => $request->income_amount[$key],
                ];
            }
            // return $data;
            Income::create($data);
        }

        // return $data;

        return redirect()->route('admin.income.index')->with('success', 'Data Created successfully!');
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
        $tableName = $request->income_source;

        $data['result'] = DB::table($tableName)->select('id', 'name')->get();
        return response()->json($data);
    }

    public function getDataById(Request $request)
    {
        $tableName = $request->income_source;
        $id = $request->income_source_id;

        $data = DB::table($tableName)->where('id', $id)->select('name')->firstOrFail();
        return response()->json($data);
    }

    public function getIncomeNameById(Request $request)
    {
        $id = $request->income_name_id;

        $data = ChartItem::where('id', $id)->select('item_name')->firstOrFail();
        return response()->json($data);
    }
}
