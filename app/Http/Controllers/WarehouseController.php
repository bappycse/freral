<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WarehouseController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:warehouses-list|warehouses-create|warehouses-edit|warehouses-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:warehouses-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:warehouses-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:warehouses-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $warehouses = Warehouse::all();
        return view('admin.pages.settings.warehouse.index', compact('warehouses'));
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
            // 'map' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            // 'code' => 'required',
            'name' => 'required',
            // 'phone' => 'required',
            // 'email' => 'required',
            // 'address' => 'required',
        ]);
        // $file = $request->file('map');
        // $fileName = time() . '.' . $file->getClientOriginalExtension();
        // $file->storeAs('public/images/map/', $fileName);

        $warehouseData = [
            // 'map' => $request->map,
            // 'code' => $request->code,
            'name' => $request->name,
            'type' => $request->type,
            // 'phone' => $request->phone, 
            // 'email' => $request->email, 
            // 'address' => $request->address,
        ];

        Warehouse::create($warehouseData);
        return redirect()->route('admin.warehouses.index')->with('success', 'Warehouse Created successfully!');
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
            $warehouse = Warehouse::find($id);
            $view = view('admin.pages.settings.warehouse.updateform', compact('warehouse'))->render();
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
        $this->validate($request, [
            // 'map' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            // 'code' => 'required',
            'name' => 'required',
            // 'phone' => 'required',
            // 'email' => 'required',
            // 'address' => 'required',
        ]);

        // $fileName = '';
        // $img = Warehouse::find($id);
        // if ($request->hasFile('map')) {
        // 	$file = $request->file('map');
        // 	$fileName = time() . '.' . $file->getClientOriginalExtension();
        // 	$file->storeAs('public/images/map/', $fileName);
        // 	if ($img->map) {
        // 		Storage::delete('public/images/map/' . $img->map);
        // 	}
        // } else {
        // 	$fileName = $request->map;
        // }

        $warehouseData = [
            // 'map' => $request->map,
            // 'code' => $request->code,
            'name' => $request->name,
            // 'type' => $request->type,
            // 'phone' => $request->phone, 
            // 'email' => $request->email, 
            // 'address' => $request->address,
        ];

        // return $warehouseData;

        Warehouse::where('id', $id)->update($warehouseData);

        return redirect()->route('admin.warehouses.index')->with('info', 'Warehouse Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $warehouse = Warehouse::find($id);
        // if ($warehouse->logo) {
        // 	Storage::delete('public/images/brand/' . $warehouse->logo);
        // }
        Warehouse::destroy($id);
        return redirect()->back()->with('error', 'Warehouse Deleted successfully!');
    }
}
