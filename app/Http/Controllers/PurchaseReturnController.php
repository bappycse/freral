<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\PurchaseItem;
use App\Models\PurchaseReturn;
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

        return view('admin.pages.purchasereturn.index', compact('returns','per_page', 'keyword', 'column_name'));
    }

    public function create()
    {
        
    }

    
    public function store(Request $request)
    {
        
    }

    public function show($id)
    {
        $purchase_return_details = PurchaseReturn::with(['purchase_return_item' => function ($query) {
            $query->with('product');
        }, 'warehouse'])->find($id);
        return view('admin.pages.purchasereturn.details', compact('purchase_return_details'));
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
}
