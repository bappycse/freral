<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\QuantityAdjustment;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class QuantityAdjustmentController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:quantity_adjustments-list|quantity_adjustments-create|quantity_adjustments-edit|quantity_adjustments-delete', ['only' => ['index','show']]);
         $this->middleware('permission:quantity_adjustments-create', ['only' => ['create','store']]);
         $this->middleware('permission:quantity_adjustments-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:quantity_adjustments-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        return view('admin.pages.product.quantity-adjustments');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $quantity_adjustments = Warehouse::orderBy('name', 'ASC')->get();
        return view('admin.pages.product.add-adjustment', compact('warehouses'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\QuantityAdjustment  $quantityAdjustment
     * @return \Illuminate\Http\Response
     */
    public function show(QuantityAdjustment $quantityAdjustment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\QuantityAdjustment  $quantityAdjustment
     * @return \Illuminate\Http\Response
     */
    public function edit(QuantityAdjustment $quantityAdjustment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\QuantityAdjustment  $quantityAdjustment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, QuantityAdjustment $quantityAdjustment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\QuantityAdjustment  $quantityAdjustment
     * @return \Illuminate\Http\Response
     */
    public function destroy(QuantityAdjustment $quantityAdjustment)
    {
        //
    }
}
