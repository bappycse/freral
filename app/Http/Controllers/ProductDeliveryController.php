<?php

namespace App\Http\Controllers;

use App\Models\ProductDelivery;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\User;
use Illuminate\Http\Request;

class ProductDeliveryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    function __construct()
    {
         $this->middleware('permission:delivery-list|delivery-create|delivery-edit|delivery-delete', ['only' => ['index','store']]);
         $this->middleware('permission:delivery-create', ['only' => ['create','store']]);
         $this->middleware('permission:delivery-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:delivery-delete', ['only' => ['destroy']]);
    }
    
    public function index()
    {
        $delivery = ProductDelivery::with('product_order','user')->get();
        return view('admin.pages.delivery.index',compact('delivery'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $delivery_man = User::whereHas(
            'roles', function($q){
                $q->where('name', 'Delivery Man');
            }
        )->get();
        return view('admin.pages.delivery.create',compact('delivery_man'));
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
     * @param  \App\Models\ProductDelivery  $productDelivery
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {

        // $result = ProductOrderItem::with(['brand', 'unit', 'categories' => function ($query) {
        //     $query->with('parent');
        // }, 'productPrices' => function ($query) {
        //     $query->with('warehouse');
        // }])->find($request->id);
        $result = ProductOrderItem::find($request->id);
        $view = view('admin.pages.delivery.delivery-details', compact('result'))->render();
        return response()->json(['html' => $view]);
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\ProductDelivery  $productDelivery
     * @return \Illuminate\Http\Response
     */
    public function edit(ProductDelivery $productDelivery)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\ProductDelivery  $productDelivery
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ProductDelivery $productDelivery)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\ProductDelivery  $productDelivery
     * @return \Illuminate\Http\Response
     */
    public function destroy(ProductDelivery $productDelivery)
    {
        //
    }

    public function search_delivery(Request $request)
    {
        $products = [];
        $search_result = $request->term;

        $products = ProductOrder::select("id")
            ->where('id', 'LIKE', "%$search_result%")
            ->get();

        // return ($products);

        foreach ($products as $product) {
            $results[] = array('value' => $product->id, 'data' => $product->id);
        }
        return  response()->json($results);
    }

    public function search_delivery_details(Request $request)
    {
        $product_id = $request->id;
        $product_details = ProductOrder::first();
         return response()->json($product_details);
    }
}
