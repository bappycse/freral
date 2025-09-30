<?php


namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use App\Models\ProductPrice;
use App\Models\PurchaseItem;
use App\Models\SupplierPayment;
use App\Services\CartService;
use App\Services\PurchaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class PurchaseUpdateController extends Controller
{
    public function __invoke(Request $request, $id, CartService $cartService, PurchaseService $purchaseService)
    {
        $request->all();

        $total = $request->sub_total_amount;
        $supplier_id = $request->supplier_id;
        $warehouse_id = $request->warehouse_id;

        $purchases = Purchase::with('purchase_items')->findOrFail($id);

        foreach ($purchases->purchase_items as $item) {

            ProductPrice::where('product_id', $item->product_id)
                ->where('warehouse_id', $item->warehouse_id)
                ->decrement('quantity', $item->quantity);
        }
        // Purchase::where('product_id', $item->product_id)
        //     ->where('warehouse_id', $item->warehouse_id)
        //     ->decrement('quantity', $item->quantity);

        $purchase_item_id = $purchases->purchase_items()->pluck('id')->toArray();
        PurchaseItem::destroy($purchase_item_id);

        $data = Session::get('update_cart_purchase_list');


        foreach ($data as $item) {
            $purchase_item = [
                'purchase_id' => $id,
                'product_id' => $item['product_id'],
                'brand_id' => $item['brand_id'],
                'warehouse_id' => $request->warehouse_id,
                'supplier_id' => $request->supplier_id,
                'purchase_date' => $request->purchase_date,
                'purchase_cost' => $item['price'],
                'expire_date' => $item['product_exp_date'],
                'previous_average_cost' => $item['ave_cost_price'],
                'quantity' => intval($item['quantity']),
                'quantity_received' => intval($item['quantity']),
                'total_cost' => ($item['price']) * $item['quantity'],
                'created_by' => Auth::user()->id,
            ];
            PurchaseItem::create($purchase_item);
        }
        // $purchase = [
        //     'reference_no' => $request->reference_no,
        //     'biller_id' => Auth::user()->id,

        //     'note' => $request->note,
        //     'attachment' => 1,
        //     'payment_term' => $request->payment_term,
        //     'payment_gateway' => $request->payment_gateway,
        //     'transaction_id' => $request->transaction_id,
        //     'payment_status' => $request->payment_status,
        //     'total_qty' => $request->purchase_total_qty,
        //     'total_amount' => $request->purchase_total_amount,
        //     'discount_amount' => $request->discount_amount,
        //     'net_total_amount' => $request->net_total_amount,
        //     'paid' => $request->paid,
        //     'due' => $request->due,
        //     'due_date' => $request->due_date,
        //     'process_by' => Auth::user()->id,
        //     'created_by' => Auth::user()->id,
        //     'status' => $request->status,
        // ];

        $purchase = [
            'reference_no' => $request->reference_no,
            'biller_id' => Auth::user()->id,
            'note' => $request->note,
            'attachment' => 1,
            'payment_term' => $request->payment_term,
            'payment_gateway' => $request->payment_gateway,
            'transaction_id' => $request->transaction_id,
            'payment_status' => $request->payment_status,
            'total_qty' => $request->purchase_total_qty,
            'total_amount' => $request->purchase_total_amount,
            'discount_amount' => $request->discount_amount,
            'net_total_amount' => $request->net_total_amount,
            'paid' => $request->paid,
            'due' => $request->due,
            'due_date' => $request->due_date,
            'process_by' => Auth::user()->id,
            'created_by' => Auth::user()->id,
            'status' => $request->status,
        ];
        // return $purchase;
        Purchase::where('id', $id)->update($purchase);

        // Calculate the total paid amount
        $total_paid_amount = SupplierPayment::where('purchase_id', $id)->sum('amount');
        $update_payment_amount = $request->paid - $total_paid_amount;

        if ($update_payment_amount > 0) {
            $supplier_payment = [
                'supplier_id' => $request->supplier_id,
                'purchase_id' => $id,
                'amount' => $update_payment_amount,
                'paid_by' => $request->payment_gateway,
                'mobile_banking' => $request->transaction_id,
                'note' => "This payment on updated Purchase $id",
                'date' => now(),
                'status' => 1,
            ];
            SupplierPayment::create($supplier_payment);
        }

        // Update payment status based on the paid amount, due amount, and net total amount
        $payment_status = 0; // Default to due
        $net_total_amount = (float) $request->net_total_amount;
        $paid = (float) $request->paid;
        $due = (float) $request->due;

        // Debug logs to verify values
        \Log::info("Net Total Amount: $net_total_amount, Paid: $paid, Due: $due");

        if ($due <= 0) {
            $payment_status = 1; // Fully paid
        } elseif ($paid > 0) {
            $payment_status = 2; // Partially paid
        }

        // Debug log to verify payment status
        \Log::info("Payment Status: $payment_status");

        // Update the payment status in the purchase record
        Purchase::where('id', $id)->update(['payment_status' => $payment_status]);

        // return $update_payment_amount;
        // if ($request->hasfile('attachment')) {
        //     $attachment = $request->file('attachment');
        //     $folder = 'files';
        //     $data['attachment'] = $this->uploadLocal($attachment, null, $folder);
        // }

        foreach ($data as $item) {
            ProductPrice::where('product_id', $item['product_id'])
                ->where('warehouse_id', $request->warehouse_id)
                ->increment('quantity', $item['quantity']);

            Product::where('id', $item['product_id'])
                ->update(array('last_cost_price' => $item['price']));

            // $quantity = PurchaseItem::select(DB::raw('SUM(quantity) as total_quantity'))
            //     ->where('product_id', $item['product_id'])
            //     ->first();
            // $amount = PurchaseItem::select(DB::raw('SUM(total_cost) as total_amount'))
            //     ->where('product_id', $item['product_id'])
            //     ->first();
            // $averages = ceil($amount->total_amount / $quantity->total_quantity);
            // Product::where('id', $item['product_id'])->update(array('cost_price' => $averages));

        }

        $request->session()->forget('update_cart_purchase_list');
        $request->session()->forget('update_purchase_warehouse_supplier');

        return redirect()->route('admin.purchase.index')
            ->with('success', 'Purchase Update Successfully!!!');
    }
}
