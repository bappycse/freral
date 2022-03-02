<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\PurchaseReturn;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class PurchaseReturnController extends Controller
{
    function __construct()
{
    $this->middleware('permission:purchase-return-list|purchase-return-create|purchase-return-edit|purchase-return-delete', ['only' => ['index', 'show']]);
    $this->middleware('permission:purchase-return-create', ['only' => ['create', 'store']]);
    $this->middleware('permission:purchase-return-edit', ['only' => ['edit', 'update']]);
    $this->middleware('permission:purchase-return-delete', ['only' => ['destroy']]);
}
    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 10;
        $keyword = $request->keyword; 
        $column_name = $request->column_name;

        $returns = PurchaseReturn::with('purchase_return_item','order','customer','warehouse','user')
        ->WithFilters($request->keyword, $request->column_name)
        ->paginate($per_page)
        ->withPath('returns?keyword=' . $request->keyword . '&column_name=' . $request->column_name);

        return view('admin.pages.purchase_return.index', compact('returns','per_page', 'keyword', 'column_name'));
    }

    public function create()
    {
        
        // $request->session()->forget('product_order_data');

        $billers = Auth::user();

        // $warehouses = Warehouse::orderBy('name', 'ASC')->get();
        // $customers = Customer::orderBy('name', 'ASC')->get();


        return view('admin.pages.purchase_return.add', compact('billers'));
    }

    
    public function store(Request $request)
    {
        
    }

    public function show($id)
    {
        $purchase_return_details = PurchaseReturn::with(['purchase_return_item' => function ($query) {
            $query->with('product');
        }, 'warehouse'])->find($id);
        return view('admin.pages.purchase_return.details', compact('purchase_return_details'));
    }

    public function edit(PurchaseReturn $purchaseReturn)
    {
       
    }

    
    public function update(Request $request, PurchaseReturn $purchaseReturn)
    {
       
    }

    public function destroy($id)
    {
        $purchaseReturnItems = PurchaseReturn::with('purchase_return_item')->find($id);

        foreach ($purchaseReturnItems->purchase_return_item as $item) {
            ProductPrice::where('product_id', $item->product_id)
            ->where('warehouse_id', $item->warehouse_id)
            ->decrement('quantity', $item->quantity);
        }

        $quantity = PurchaseItem::select(DB::raw('SUM(quantity) as total_quantity'))
        ->where('product_id', $item->product_id)
        ->first();

    $amount = PurchaseItem::select(DB::raw('SUM(total_cost) as total_amount'))
        ->where('product_id', $item->product_id)
        ->first();

    $averages = ceil($amount->total_amount / $quantity->total_quantity);

    Product::where('id', $item->product_id)->update(array('cost_price' => $averages));

        PurchaseReturn::destroy($id);
        return redirect()->back()->with('error', 'Purchase Return Deleted successfully!');
    }

    public function search_purchase_for_return(Request $request)
    {
        $product_orders = [];
        $search_result = $request->term;

        $product_return = PurchaseReturn::where('purchase_id', $search_result)->first();

        if ($product_return) {
            $order = "Already added this order";
            $results[] = array('value' =>  $order, 'data' =>0);
            return response()->json($results);
        } else {
            $product_orders = Purchase::select("id")
                ->where('id', 'LIKE', "%$search_result%")
                ->get();
            
                if ($product_orders->isEmpty()) {
                    $order = "Order Not Found";
                    $results[] = array('value' =>  $order, 'data' =>0);
                    return response()->json($results);
                } else {
                    foreach ($product_orders as $product_order) {
                        $extrastr = $product_order->id;
        
                        if (strlen($product_order->id) < 6) {
                            $extrastr = substr('000000', 0, floor(6 - strlen($product_order->id)));
                        }
        
                        $order =  'PRC' . '-' . date('Ymd', strtotime($product_order->order_date)) . '-' . $extrastr . $product_order->id;
                        $results[] = array('value' =>  $order, 'data' => $product_order->id);
                    }
                    return  response()->json($results);
                }
        }
    }

    public function return_purchase_details(Request $request)
    {
        if ($request->id != 0) {
        $order_details = Purchase::with(['warehouse', 'order_items'])->find($request->id);


        foreach ($order_details->order_items as $item) {


            $return_item_list[] = array(
                "product_order_id" => $request->id,
                "warehouse_id" => $item->warehouse_id,
                "customer_id" => $order_details->customer_id,
                "product_id" => $item->product_id,

                "product_name" => $item->product_name,
                "product_sku" => $item->product_sku,
                "product_type" => $item->product_type,

                "brand_id" => $item->brand_id,
                "product_size_id" => $item->product_size_id,
                "product_color_id" => $item->product_color_id,

                "cost_price" => $item->cost_price,
                "unit_price" => $item->unit_price,
                "unit_discount" => $item->unit_discount,
                "price" => $item->price,
                "quantity" => $item->quantity,
                "total_discount" => $item->total_discount,
                "total_amount" => $item->total_amount,
            );
        }

        $data['warehouseId'] = $order_details->warehouse_id;
        $data['warehouseName'] = $order_details->warehouse->name;
        $data['customerId'] = $order_details->customer_id;
        $data['customerName'] = $order_details->name;

        $request->session()->put('product_order_data', $return_item_list);
        // return $order_details;

        $order_details =  $request->session()->get('product_order_data');

        

            $view = view('admin.pages.returns.return-list', compact('order_details'))->render();
            return response()->json(['html' => $view, 'data' => $data]);
        } else {
            return 'Order Not Found!!!';
        }
    }
}
