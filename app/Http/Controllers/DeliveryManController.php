<?php

namespace App\Http\Controllers;

use App\Models\ProductDelivery;
use App\Models\ProductOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeliveryManController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:delivery_man-list|delivery_man-create|delivery_man-edit|delivery_man-delete', ['only' => ['index','show','status']]);
         $this->middleware('permission:delivery_man-create', ['only' => ['create','store']]);
         $this->middleware('permission:delivery_man-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:delivery_man-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $orders = ProductDelivery::where('user_id',Auth::user()->id)->get();
        return view('admin.pages.deliveryman.index',compact('orders'));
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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        $result = ProductOrder::with(['customer','order_items','product_delivery'
        =>function($query){
            $query->with('user');
        }
        ])->find($request->id);
        $view = view('admin.pages.deliveryman.delivery-details', compact('result'))->render();
        return response()->json(['html' => $view]);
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

    public function profile()
    {
        return view('admin.pages.deliveryman.profile');
    }

    public function status(Request $request, $id)
    {

        ProductDelivery::where('id', $id)->update(array('delivery_status' => $request->delivery_status, 'reason_status' => $request->reason_status ));
        return redirect()->route('admin.delivery.index')->with('success', 'Delivery Status change successfully!');
    }
}
