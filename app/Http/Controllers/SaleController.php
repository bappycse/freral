<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

<<<<<<< HEAD:app/Http/Controllers/QuotationController.php
class QuotationController extends Controller
=======
class SaleController extends Controller
>>>>>>> 5b5d7075c08b82ce50e88894d8558e1a03f5b168:app/Http/Controllers/SaleController.php
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
<<<<<<< HEAD:app/Http/Controllers/QuotationController.php
        return view('admin.pages.quotation.quotes');
=======
        return view('admin.pages.sales.index');
>>>>>>> 5b5d7075c08b82ce50e88894d8558e1a03f5b168:app/Http/Controllers/SaleController.php
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.pages.quotation.add');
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

    public function salesAdd()
    {
        return view('admin.pages.sales.add');
    }

    public function deliveries()
    {
        return view('admin.pages.sales.delivery');
    }
    
    public function giftCard()
    {
        return view('admin.pages.sales.giftcard');
    }
}
