<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\ComboProduct;
use App\Models\Common\StockHistory;
use App\Models\Product;
use App\Models\ProductOrderItem;
use App\Models\ProductReturnItem;
use App\Models\PurchaseItem;
use App\Models\PurchaseReturnItem;
use App\Models\QuantityAdjustmentItem;
use App\Models\QuotationItem;
use App\Models\TransferItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductAllDetailsController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request, $id)
    {
        $data['product'] = Product::with(['brand', 'unit', 'categories' => function ($query) {
            $query->with('parent');
        }, 'productPrices' => function ($query) {
            $query->with('warehouse');
        }, 'purchase_item'])->find($id);

        if ($data['product']->purchase_item->sum('quantity') > 0) {
            $data['product']->avg_cost = ceil($data['product']->purchase_item->sum('total_cost') / $data['product']->purchase_item->sum('quantity'));
        } else {
            $data['product']->avg_cost = $data['product']->cost_price;
        }
        $request->session()->put('sales', $data['product']);

        $data['histories'] = StockHistory::with([
            'product',
            'warehouse',
            'user',
            'purchase.supplier',
            'sale.customer',
        ])->where('product_id', $id)
        ->orderBy('id', 'desc')
        ->get();

        $data['sales'] = ProductOrderItem::orderBy('id', 'DESC')
            ->with(['order' => function ($query) {
                $query->with(['warehouse', 'customer', 'user']);
            }])
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->paginate(50, ['*'], 'sales');
			
		$data['sales_summary'] = ProductOrderItem::where('product_id', $id)
        ->whereNull('deleted_at')
        ->selectRaw('SUM(quantity) as total_qty, SUM(total_amount) as total_amount')
        ->first();
		
		$data['purchase_summary'] = PurchaseItem::where('product_id', $id)
        ->whereNull('deleted_at')
        ->selectRaw('SUM(quantity) as total_qty, SUM(total_cost) as total_amount, (SUM(total_cost) / NULLIF(SUM(quantity), 0)) AS avg_cost')
        ->first();

        $data['purchase'] = PurchaseItem::orderBy('purchase_id', 'DESC')
            ->with('purchase', 'warehouse')
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->paginate(50, ['*'], 'purchase');
			
			
		$data['purchase_return_summary'] = PurchaseReturnItem::where('product_id', $id)
        ->whereNull('deleted_at')
        ->selectRaw('SUM(quantity) as total_qty, SUM(total_cost) as total_amount')
        ->first();
		

        $data['purchase_return'] = PurchaseReturnItem::orderBy('id', 'DESC')
            ->with('purchase_return', 'warehouse')
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->paginate(50, ['*'], 'purchase_return');
			

        $data['return'] = ProductReturnItem::orderBy('id', 'DESC')
            ->with('product_return', 'customer', 'biller')
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->paginate(50, ['*'], 'return');
			
			
		$data['return_summary'] = ProductReturnItem::where('product_id', $id)
        ->whereNull('deleted_at')
        ->selectRaw('SUM(quantity) as total_qty, SUM(price) as total_amount')
        ->first();
		

        $data['transfer'] = TransferItem::orderBy('id', 'DESC')
            ->with(['transfer' => function ($q) {
                $q->with(['warehouse', 'toWarehouse']);
            }])
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->paginate(50, ['*'], 'transfer');
			
			
		// $data['transfer_summary'] = TransferItem::where('product_id', $id)
        // ->whereNull('deleted_at')
        // ->selectRaw('SUM(unit_quantity) as total_qty')
        // ->first();
		
		$data['transfer_summary'] = DB::table('transfer_items as ti')
		->join('transfers as t', 'ti.transfer_id', '=', 't.id')
		->leftJoin('warehouses as w1', 't.warehouse_id', '=', 'w1.id')
		->leftJoin('warehouses as w2', 't.to_warehouse_id', '=', 'w2.id')
		->where('ti.product_id', $id)
		->whereNull('ti.deleted_at')
		->selectRaw('
			t.warehouse_id,
			w1.name as from_warehouse_name,
			t.to_warehouse_id,
			w2.name as to_warehouse_name,
			SUM(ti.unit_quantity) as total_qty
		')
		->groupBy('t.warehouse_id', 'w1.name', 't.to_warehouse_id', 'w2.name')
		->get();
		
		// $data['transfer_summary'] = DB::table('transfer_items as ti')
			// ->leftJoin('warehouses as w1', 'ti.warehouse_id', '=', 'w1.id')
			// ->leftJoin('warehouses as w2', 'ti.to_warehouse_id', '=', 'w2.id')
			// ->where('ti.product_id', $id)
			// ->whereNull('ti.deleted_at')
			// ->selectRaw('
				// ti.warehouse_id,
				// w1.name as from_warehouse_name,
				// ti.to_warehouse_id,
				// w2.name as to_warehouse_name,
				// SUM(ti.unit_quantity) as total_qty
			// ')
			// ->groupBy('ti.warehouse_id', 'w1.name', 'ti.to_warehouse_id', 'w2.name')
			// ->get();
		
		

        $data['quotations'] = QuotationItem::orderBy('id', 'DESC')
            ->with(['quotation' => function ($query) {
                $query->with('biller', 'customer');
            }])
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->paginate(50, ['*'], 'quotations');
			
			
		$data['quotation_summary'] = QuotationItem::where('product_id', $id)
        ->whereNull('deleted_at')
        ->selectRaw('SUM(quantity) as total_qty, SUM(price) as total_amount')
        ->first();
		

        $data['quantity_adjustment'] = QuantityAdjustmentItem::orderBy('id', 'DESC')
            ->with(['product', 'quantity_adjustment' => function ($query) {
                $query->with('user', 'warehouse');
            }])
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->paginate(50, ['*'], 'quantity_adjustment');
			
		$data['adjustment_summary'] = QuantityAdjustmentItem::where('product_id', $id)
        ->whereNull('deleted_at')
        ->selectRaw('SUM(quantity) as total_qty')
        ->first();

        $comboProductId = ComboProduct::where('product_id', $id)->get()->pluck('combo_product_id');

        $data['ComboSales'] = ProductOrderItem::orderBy('id', 'DESC')
            ->with(['order' => function ($query) {
                $query->with(['warehouse', 'customer', 'user']);
            }])
            ->whereIn('product_id', $comboProductId)
            ->paginate(50, ['*'], 'combosales');
		
		//return $data;

        return view('admin.pages.product.latest-all-details', compact('data'));
    }
}
