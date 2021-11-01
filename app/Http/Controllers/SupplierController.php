<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $suppliers = Supplier::orderBy('name','ASC')->get();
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
            'postal' => 'required',
            // 'country' => 'required',
            // 'field_1' => 'required',
            // 'field_2' => 'required',
            // 'field_3' => 'required',
            // 'field_4' => 'required',
            // 'field_5' => 'required',
            // 'field_6' => 'required',
            // 'country' => 'required',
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
            'field_1' => $request->field_1, 
            'field_2' => $request->field_2, 
            'field_3' => $request->field_3, 
            'field_4' => $request->field_4, 
            'field_5' => $request->field_5, 
            'field_6' => $request->field_6, 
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
            'phone' => 'required',
            // 'address' => 'required',
            // 'city' => 'required',
            // 'state' => 'required',
            // 'postal' => 'required',
            // 'country' => 'required',
            // 'field_1' => 'required',
            // 'field_2' => 'required',
            // 'field_3' => 'required',
            // 'field_4' => 'required',
            // 'field_5' => 'required',
            // 'field_6' => 'required',
            // 'country' => 'required',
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
            'field_1' => $request->field_1, 
            'field_2' => $request->field_2, 
            'field_3' => $request->field_3, 
            'field_4' => $request->field_4, 
            'field_5' => $request->field_5, 
            'field_6' => $request->field_6, 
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
    public function product_list()
    {
        return view('admin.pages.people.supplier.list');
    }
}
