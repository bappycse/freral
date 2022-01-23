<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;

class SupplierController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:suppliers-list|suppliers-create|suppliers-edit|suppliers-delete', ['only' => ['index','store']]);
         $this->middleware('permission:suppliers-create', ['only' => ['create','store']]);
         $this->middleware('permission:suppliers-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:suppliers-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $suppliers = Supplier::orderBy('id','DESC')->get();
        return view('admin.pages.people.supplier.index',compact('suppliers'));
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
            'company' => 'required',
            'name' => 'required',
            'vat' => 'required',
            'gst' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'postal' => 'required'
        ]);
        $supplierData = [
            'company' => $request->company,
            'name' => $request->name,
            'vat' => $request->vat, 
            'gst' => $request->gst, 
            'email' => $request->email, 
            'phone' => $request->phone, 
            'address' => $request->address, 
            'city' => $request->city, 
            'state' => $request->state, 
            'postal' => $request->postal,
            'country' => $request->country,
            'status' =>1, 
        ];
        //return $supplierData;
		Supplier::create($supplierData);

        return redirect(route('admin.suppliers.index'))->with('success', 'Supplier Insert Successfully');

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
		    $supplier = Supplier::find($id);
            $view = view('admin.pages.people.supplier.updateform', compact('supplier'))->render();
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
            // 'company' => 'required',
            'name' => 'required',
            // 'vat' => 'required',
            // 'gst' => 'required',
            'email' => 'required',
            'phone' => 'required'
        ]);
        $supplierData = [
            'company' => $request->company,
            'name' => $request->name,
            'vat' => $request->vat, 
            'gst' => $request->gst, 
            'email' => $request->email, 
            'phone' => $request->phone, 
            'address' => $request->address, 
            'city' => $request->city, 
            'state' => $request->state,
            'country' => $request->country,
            'status' =>1, 
        ];
        Supplier::where('id', $id)->update($supplierData);

        return redirect(route('admin.suppliers.index'))->with('info', 'Update Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Supplier::destroy($id);
        return redirect()->back()->with('error', 'Delete Successfully');
    }

    
}
