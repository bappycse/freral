<?php

namespace App\Http\Controllers;

use App\Models\ProductUnit;
use Illuminate\Http\Request;
use SebastianBergmann\CodeCoverage\Report\Xml\Unit;

class ProductUnitController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:units-list|units-create|units-edit|units-delete', ['only' => ['index','show']]);
         $this->middleware('permission:units-create', ['only' => ['create','store']]);
         $this->middleware('permission:units-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:units-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $units = ProductUnit::orderBy('id', 'DESC')->get();
        return view('admin.pages.settings.units.index', compact('units'));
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
        $this -> validate($request,[
            'name' => 'required',
            'code' => 'required',
            'base_unit' => 'required',
            'operator' => 'required',
            'unit_value' => 'required',
            'operation_value' => 'required',
        ]);

        $units = [
            'name' => $request->name,
            'code' => $request->code,
            'base_unit' => $request->base_unit,
            'operator' => $request->operator,
            'unit_value' => $request->unit_value,
            'operation_value' => $request->operation_value,
        ];

        ProductUnit::create($units);
        return redirect()->route('admin.units.index')->with('success','Unit Created Successfully!');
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
		    $units = ProductUnit::findOrFail($id);
            $view = view('admin.pages.settings.units.updateform', compact('units'))->render();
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
        $unit = [
            'name' => $request->name,
            'code' => $request->code,
            'base_unit' => $request->base_unit,
            'operator' => $request->operator,
            'unit_value' => $request->unit_value,
            'operation_value' => $request->operation_value,
        ];

        ProductUnit::where('id', $id)->update($unit);
        return redirect()->route('admin.units.index')->with('info','Unit Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $units = ProductUnit::findOrFail($id);
        ProductUnit::destroy($id);
        return redirect()->back()->with('error','Unit Deleted successfully!');
    }
}
