<?php

namespace App\Http\Controllers;

use App\Models\ProductDelivery;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductDeliveryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    function __construct()
    {
        $this->middleware('permission:delivery-list|delivery-create|delivery-edit|delivery-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:delivery-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:delivery-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delivery-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 10;
        $keyword = $request->keyword;
        $delivery = ProductDelivery::orderBy('id', 'DESC')
            ->with('product_order', 'user')
            ->paginate($per_page)
            ->withQueryString();
        return view('admin.pages.delivery.index', compact('delivery'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $delivery_man = User::whereHas(
            'roles',
            function ($q) {
                $q->where('name', 'Delivery-Man');
            }
        )->get();
        return view('admin.pages.delivery.create', compact('delivery_man'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $condition = $request->product_order_id;
        if (is_array($condition) || is_object($condition)) {
            foreach ($condition as $key => $condition) {
                $delivery = new ProductDelivery;
                $delivery->product_order_id = $request->product_order_id[$key];
                $delivery->created_at = $request->order_date;
                $delivery->user_id = $request->delivery_man;
                $delivery->created_by = Auth::user()->id;
                $delivery->save();
            }
            return redirect()->route('admin.delivery.index')->with('success', 'Delivery Created successfully!');
        } else {
            return back()->with('error', "Please select must be one order.");
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\ProductDelivery  $productDelivery
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {

        $result = ProductOrder::with([
            'customer', 'order_items', 'warehouse', 'product_delivery'
            => function ($query) {
                $query->with('user');
            }
        ])->findOrFail($request->id);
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
        $product_orders = [];
        $search_result = $request->term;

        // $search_result = ltrim($search_result,'0'); //it's also working
        $search_result = intval($search_result);


        $product_delivery = ProductDelivery::where('product_order_id', $search_result)->firstOrFail();

        if ($product_delivery) {
            $order = "Already added this order";
            $results[] = array('value' =>  $order, 'data' => 0);
            return response()->json($results);
        } else {
            $product_orders = ProductOrder::select("id", "order_date")
                ->where('id', 'LIKE', "%$search_result%")
                ->get();

            if ($product_orders->isEmpty()) {
                $order = "Order Not Found";
                $results[] = array('value' =>  $order, 'data' => 0);
                return response()->json($results);
            } else {
                foreach ($product_orders as $product_order) {
                    $extrastr = $product_order->id;

                    if (strlen($product_order->id) < 6) {
                        $extrastr = substr('000000', 0, floor(6 - strlen($product_order->id)));
                    }

                    $order =  'ORD' . '-' . date('Ymd', strtotime($product_order->order_date)) . '-' . $extrastr . $product_order->id;
                    $results[] = array('value' =>  $order, 'data' => $product_order->id);
                }
                return  response()->json($results);
            }
        }
    }

    public function details(Request $request)
    {

        $quantitytSum = ProductOrderItem::selectRaw('sum(quantity)')
            ->whereColumn('product_order_id', 'product_orders.id')
            ->getQuery();
        if ($request->id == 0) {
            $details['id'] = $request->id;
            return response()->json($details);
        } else {
            $details = ProductOrder::select('product_orders.*')
                ->selectSub($quantitytSum, 'totalQuantity')
                ->where('id', $request->id)
                ->firstOrFail();
            return response()->json($details);
        }
    }

    public function status(Request $request, $id)
    {

        ProductDelivery::where('id', $id)->update(array('delivery_status' => $request->delivery_status, 'reason_status' => $request->reason_status));
        return redirect()->route('admin.delivery.index')->with('success', 'Delivery Status change successfully!');
    }
}
