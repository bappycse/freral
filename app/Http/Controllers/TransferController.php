<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Transfer;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class TransferController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:transfer-list|transfer-create|transfer-edit|transfer-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:transfer-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:transfer-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:transfer-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $transfers = Transfer::with('transfer_items')->orderBy('id', 'DESC')->get();
        return view('admin.pages.transfers.index', compact('transfers'));
    }

    public function create(Request $request)
    {
        if ($request->session()->has('product')) {
            $product = $request->session()->get('product');
        } else {
            $product = NULL;
        }
        $billers = Auth::user();
        $warehouses = Warehouse::orderBy('id', 'ASC')->get();
        return view('admin.pages.transfers.add', compact('warehouses', 'billers'));
    }


    public function store(Request $request)
    {


        $products = Session::get('session_transfer_list');
        //    return $products;
        $transfer_items = [];

        if (is_array($products) || is_object($products)) {

            foreach ($products as $product) {
                $product_item = [
                    'product_id' => $product['product_id'],
                    'to_warehouse_id' => intval($request->to_warehouse_id),
                    'warehouse_id' => intval($product['warehouse_id']),
                    'unit_quantity' => $product['transfer_quantity'],

                ];
                array_push($transfer_items, $product_item);
            }
        } else // If $myList was not an array, then this block is executed. 
        {
            echo "Unfortunately, an error occured.";
        }

        //    return $transfer_items;

        $product_transfer = [

            // 'biller_id' => Auth::user()->id,
            'warehouse_id' => $request->warehouse_id,
            'to_warehouse_id' => $request->to_warehouse_id,
            'reference_no' => $request->reference_no,
            'quantity' => $request->total_quantity,
            'date' => $request->date,
            'note' => $request->note,

            // 'product_items' =>$transfer_items


        ];

        foreach ($transfer_items as $item) {
            // return  $item['to_warehouse_id'];
            ProductPrice::where('product_id', $item['product_id'])
                ->where('warehouse_id', $item['warehouse_id'])
                ->decrement('quantity', $item['unit_quantity']);

            ProductPrice::where('product_id', $item['product_id'])
                ->where('warehouse_id', $item['to_warehouse_id'])
                ->increment('quantity', $item['unit_quantity']);
        }

        $created_purchase = Transfer::create($product_transfer);
        $created_purchase->transfer_items()->createMany($transfer_items);

        $request->session()->forget('session_transfer_list');
        $request->session()->forget('from_warehouse_id');
        $request->session()->forget('to_warehouse_id');

        return redirect()->route('admin.transfer.index')->with('success', 'Transfer Added Successfully!!!');
    }


    public function show($id)
    {
        $transfer_details = Transfer::with(['transfer_items' => function ($query) {
            $query->with('product');
        }, 'warehouse', 'toWarehouse'])->find($id);
        return view('admin.pages.transfers.transfer_details', compact('transfer_details'));
        // return 'opps';
    }


    public function edit(Transfer $transfer)
    {
        //
    }


    public function update(Request $request, Transfer $transfer)
    {
        //
    }

    public function destroy($id)
    {
        $transfer = Transfer::with('transfer_items')->find($id);

        foreach ($transfer->transfer_items as $item) {
            // return  $item['to_warehouse_id'];
            ProductPrice::where('product_id', $item['product_id'])
                ->where('warehouse_id', $item['warehouse_id'])
                ->increment('quantity', $item['unit_quantity']);

            ProductPrice::where('product_id', $item['product_id'])
                ->where('warehouse_id', $item['to_warehouse_id'])
                ->decrement('quantity', $item['unit_quantity']);
        }
        Transfer::destroy($id);
        return redirect()->route('admin.transfer.index')->with('error', 'Transfer Deleted successfully!');
    }

    public function transfer_details(Request $request)
    {
        $product_id = $request->product_id;
        $warehouse_id = $request->warehouse_id;
        $to_warehouse_id = $request->to_warehouse_id;
        $transfer_quantity = $request->transfer_quantity;
        $type = $request->type;

        $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')->where('products.id', $product_id)->where('product_prices.warehouse_id', $warehouse_id)->where('product_prices.quantity', '>', 0)->first();

        if ($product_details) {
            $from_warehouse_id = $request->session()->get('from_warehouse_id');

            if (!$from_warehouse_id) {
                $from_warehouse_ids = array(
                    "warehouse_id" => $warehouse_id,
                );
                $request->session()->put('from_warehouse_id', $from_warehouse_ids);
            }

            $to_warehouse = $request->session()->get('to_warehouse_id');
            if (!$to_warehouse) {
                $to_warehouse_ids = array(
                    "warehouse_id" => $to_warehouse_id,
                );
                $request->session()->put('to_warehouse_id', $to_warehouse_ids);
            }

            $transfer_list = $request->session()->get('session_transfer_list');
            if (!$transfer_list) {

                $session_transfer_list[] = array(
                    "product_id" => $product_details->product_id,
                    "name" => $product_details->name,
                    "sku" => $product_details->sku,
                    "warehouse_id" => $product_details->warehouse_id,
                    "quantity" => $product_details->quantity,
                    "transfer_quantity" => $transfer_quantity,
                );
                $request->session()->put('session_transfer_list', $session_transfer_list);
            } else {

                $product_has = 0;
                $session_transfer_list_pp = Session::get('session_transfer_list');
                foreach ($transfer_list as $key => $value) {

                    if ($session_transfer_list_pp[$key]['product_id'] == $product_id && $session_transfer_list_pp[$key]['warehouse_id'] == $warehouse_id) {

                        if ($type == 1) {
                            $transfer_quantity = $value['transfer_quantity'] + $transfer_quantity;
                        }

                        $session_transfer_list_ar = array(
                            "product_id" => $product_details->product_id,
                            "name" => $product_details->name,
                            "sku" => $product_details->sku,
                            "warehouse_id" => $product_details->warehouse_id,
                            "quantity" => $product_details->quantity,
                            "transfer_quantity" => $transfer_quantity,
                        );

                        $product_has = 1;
                    } else {

                        $session_transfer_list_ar = array(
                            "product_id" => $session_transfer_list_pp[$key]['product_id'],
                            "name" => $session_transfer_list_pp[$key]['name'],
                            "sku" => $session_transfer_list_pp[$key]['sku'],
                            "warehouse_id" => $session_transfer_list_pp[$key]['warehouse_id'],
                            "quantity" => $session_transfer_list_pp[$key]['quantity'],
                            "transfer_quantity" => $session_transfer_list_pp[$key]['transfer_quantity'],
                        );
                    }
                    $session_transfer_list[] = $session_transfer_list_ar;
                }

                $request->session()->forget('session_transfer_list');

                $request->session()->put('session_transfer_list', $session_transfer_list);

                if ($product_has == 0) {
                    $session_transfer_list = array(
                        "product_id" => $product_details->product_id,
                        "name" => $product_details->name,
                        "sku" => $product_details->sku,
                        "warehouse_id" => $product_details->warehouse_id,
                        "quantity" => $product_details->quantity,
                        "transfer_quantity" => $transfer_quantity,

                    );
                    $request->session()->push('session_transfer_list', $session_transfer_list);
                }
            }
            //$request->session()->forget('session_transfer_list');
            // return $session_transfer_list;

            return response()->json($product_details);
        } else {
            $request->session()->forget('from_warehouse_id');
            $request->session()->forget('to_warehouse_id');
            $request->session()->forget('session_transfer_list');
            return back()->with('info', 'Transfer Reset Successfuly');
        }
    }

    public function transfer_towarehouse(Request $request)
    {
        // return $request->warehouse_id;
        $data['warehouse']  = Warehouse::where('id', '!=', $request->warehouse_id)->get();
        return response()->json($data);
    }

    public function get_total_quantity(Request $request)
    {
        $cart_list = $request->session()->get('session_transfer_list');
        $data['quantity'] = 0;
        foreach ($cart_list as $key => $value) {

            $data['quantity'] +=  $value['transfer_quantity'];
        }
        return response()->json($data);
        // return $amount;
    }

    public function transfer_cart_product_delete(Request $request)
    {
        $product_id = $request->product_id;
        $cart_list = $request->session()->get('session_transfer_list');
        if (!$cart_list) {
            $request->session()->forget('session_transfer_list');
            return 0;
        } else {
            $session_transfer_list_pp = Session::get('session_transfer_list');
            foreach ($cart_list as $key => $value) {

                if ($session_transfer_list_pp[$key]['product_id'] == $product_id) {
                } else {

                    $session_transfer_list_ar = array(
                        "product_id" => $session_transfer_list_pp[$key]['product_id'],
                        "name" => $session_transfer_list_pp[$key]['name'],
                        "sku" => $session_transfer_list_pp[$key]['sku'],
                        "warehouse_id" => $session_transfer_list_pp[$key]['warehouse_id'],
                        "quantity" => $session_transfer_list_pp[$key]['quantity'],
                        "transfer_quantity" => $session_transfer_list_pp[$key]['transfer_quantity'],
                    );
                    $session_transfer_list[] = $session_transfer_list_ar;
                }
            }

            $request->session()->forget('session_transfer_list');

            $request->session()->put('session_transfer_list', $session_transfer_list);
            return response()->json($session_transfer_list);
        }
    }
    public function transfer_modal(Request $request, $id)
    {
        $result = Transfer::with(['transfer_items' => function ($query) {
            $query->with('product');
        }, 'warehouse', 'toWarehouse'])->find($request->id);
        $view = view('admin.pages.transfers.transfer_modal', compact('result'))->render();
        return response()->json(['html' => $view]);
    }
}
