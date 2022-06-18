<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Quotation;
use App\Models\Supplier;
use App\Models\TaxRate;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuotationController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:quotes-list|quotes-create|quotes-edit|quotes-delete', ['only' => ['index','show']]);
         $this->middleware('permission:quotes-create', ['only' => ['create','store']]);
         $this->middleware('permission:quotes-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:quotes-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $quotes = Quotation::orderBy('id', 'DESC')->get();
        return view('admin.pages.quotation.index', compact('quotes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $biller = Auth::user();
        $customers = Customer::orderBy('name', 'ASC')->get();
        $warehouses = Warehouse::orderBy('name', 'ASC')->get();
        $supplier = Supplier::orderBy('name', 'ASC')->get();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();
        return view('admin.pages.quotation.add', 
        compact('biller', 'customers', 'warehouses', 'supplier','taxes'));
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
}
