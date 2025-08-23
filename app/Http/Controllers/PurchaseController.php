<?php

namespace App\Http\Controllers;

use App\Jobs\UpdateKireibdStock;
use App\Jobs\UpdateRokomariStock;
use App\Jobs\UpdateWpStock;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\PurchaseReturn;
use App\Models\Quotation;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Models\TaxRate;
use App\Models\Warehouse;
use App\Services\kireibdApiService;
use App\Services\RokomariApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use PDF;

class PurchaseController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:purchase-list|purchase-create|purchase-edit|purchase-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:purchase-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:purchase-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:purchase-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 10;
        $keyword = $request->keyword;
        $warehouse_id = $request->warehouse_id;
        $supplier_id = $request->supplier_id;
        $start_date= $request->start_date;
        $end_date =$request->end_date;
        $warehouses = Warehouse::all();
        $suppliers = Supplier::orderBy('name', 'ASC')->get();

        $purchases = Purchase::orderBy('id', 'DESC')
            ->with('supplier', 'warehouse')
            ->WithFilters($keyword, $warehouse_id, $supplier_id,$start_date,$end_date)
            ->paginate($per_page)
            ->withQueryString();
            // ->get();
            $total_data= Purchase::with('supplier', 'warehouse')
            ->WithFilters($keyword, $warehouse_id, $supplier_id,$start_date,$end_date)->get();

        return view('admin.pages.purchases.index', compact(
            'purchases',
            'suppliers',
            'warehouses',
            'per_page',
            'warehouse_id',
            'supplier_id',
            'total_data',
        ));
    }
    public function getDataByWarehouse($warehouse_id)
    {
        $warehouses = Warehouse::all();
        $suppliers = Supplier::orderBy('name', 'ASC')->get();

        $purchases = Purchase::orderBy('id', 'DESC')
            ->with('supplier', 'warehouse')
            ->where('warehouse_id', $warehouse_id)
            ->get();

        return view('admin.pages.purchases.index', compact(
            'purchases',
            'suppliers',
            'warehouses'
        ));
    }

    public function create(Request $request)
    {
        // $request->session()->forget('cart_purchase_list');

        if ($request->session()->has('product')) {
            $product = $request->session()->get('product');
        } else {
            $product = NULL;
        }
        $billers = Auth::user();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();
        $warehouses = Warehouse::where('status',1)->orderBy('id', 'ASC')->get();
        $suppliers = Supplier::orderBy('name', 'ASC')->get();
        return view('admin.pages.purchases.add', compact('warehouses', 'suppliers', 'taxes', 'billers'));
    }

    public function add_purchase_by_quotation(Request $request, $id)
    {

        if ($request->session()->has('cart_purchase_list')) {
            $request->session()->forget('cart_purchase_list');
        }
        if ($request->session()->has('purchase_warehouse_supplier')) {
            $request->session()->forget('purchase_warehouse_supplier');
        }

        $billers = Auth::user();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();
        $warehouses = Warehouse::orderBy('id', 'ASC')->get();
        $suppliers = Supplier::orderBy('name', 'ASC')->get();

        $quotation_details = Quotation::with('quotation_items', 'warehouse')->find($id);

        if ($quotation_details) {
            $purchase_warehouse_supplier = $request->session()->get('purchase_warehouse_supplier');
            if (!$purchase_warehouse_supplier) {
                $purchase_warehouse_suppliers = array(

                    "warehouse_id" => $quotation_details->warehouse_id,
                    "supplier_id" => $quotation_details->supplier_id,

                );
                $request->session()->put('purchase_warehouse_supplier', $purchase_warehouse_suppliers);
            }
        }

        // $cart_purchase_list = [];
        foreach ($quotation_details->quotation_items as $item) {
            // return $product;
            $product_details = Product::find($item->product_id);
            $purchase_items[] = array(
                "product_id" => $product_details->id,
                "brand_id" => $product_details->brand_id,
                "sku" => $product_details->sku,
                "name" => $product_details->name,
                "product_type" => $product_details->product_type,
                "product_size_id" => $product_details->product_size_id,
                "product_color_id" => $product_details->product_color_id,
                "product_exp_date" => $product_details->product_exp_date,
                "ave_cost_price" => $product_details->cost_price,
                "price" => $item->price,
                "quantity" => $item->quantity
            );
            // array_push($cart_purchase_list, $purchase_items);
            $request->session()->put('cart_purchase_list', $purchase_items);
        }
        // return $cart_purchase_list;


        return view('admin.pages.purchases.add_purchases_by_quotation', compact('quotation_details', 'warehouses', 'suppliers', 'taxes', 'billers'));
    }

    /*public function store(Request $request) Old version
    {
        //return $request->all();

        $total = $request->sub_total_amount;
        $supplier_id = $request->supplier_id;
        $supplier_id = $request->warehouse_id;

        if (Session::has('cart_purchase_list')) {
            $products = Session::get('cart_purchase_list');
            // return $products;
            $purchase_items = [];
            foreach ($products as $product) {
                $product_item = [
                    'product_id' => $product['product_id'],
                    'brand_id' => $product['brand_id'],
                    'warehouse_id' => $request->warehouse_id,
                    'supplier_id' => $request->supplier_id,
                    'purchase_date' => $request->purchase_date,
                    'purchase_cost' => $product['price'],
                    'expire_date' => $product['product_exp_date'],
                    'previous_average_cost' => $product['ave_cost_price'],
                    'quantity' => intval($product['quantity']),
                    'quantity_received' => intval($product['quantity']),
                    'total_cost' => ($product['price']) * $product['quantity'],
                    'created_by' => Auth::user()->id,
                    'status' => 3,
                ];
                array_push($purchase_items, $product_item);

				$data['product'] = Product::with(['brand', 'unit', 'categories' => function ($query) {
					$query->with('parent');
				}, 'productPrices' => function ($query2) {
					$query2->with('warehouse');
				}, 'purchase_item'=> function ($query2) {
					$query2->where('created_at','>','2023-09-20 10:28:13');
				}])->find($product['product_id']);
				if ($data['product']->purchase_item->sum('quantity') > 0) {
					$product_total_cost = $data['product']->purchase_item->sum('total_cost')+$product_item['total_cost'];
					$product_total_quntity=$data['product']->purchase_item->sum('quantity')+$product_item['quantity'];
					$product_avg_cost=ceil($product_total_cost/$product_total_quntity);
					$product_data = array(
						'cost_price'=>$product_avg_cost,
					);
					$product_model = Product::find($product['product_id']);
					$product_model->update($product_data);
				}else{
					$product_avg_cost=ceil($product_item['total_cost']/$product_item['quantity']);
					$product_data = array(
						'cost_price'=>$product_avg_cost,
					);
					$product_model = Product::find($product['product_id']);
					$product_model->update($product_data);
				}
            }

            // if ($request->hasfile('attachment')) {
            //     $attachment = $request->file('attachment');
            //     $folder = 'files';
            //     $data['attachment'] = $this->uploadLocal($attachment, null, $folder);
            // }

            $product_purchase = [
                'supplier_id' => $request->supplier_id,
                'warehouse_id' => $request->warehouse_id,
                'biller_id' => Auth::user()->id,

                'purchase_date' => $request->purchase_date,
                'purchase_order_publish' => 1,
                'reference_no' => $request->reference_no,

                'note' => $request->note,
                'attachment' => 1,
                'payment_term' => $request->payment_term,
                'payment_gateway' => $request->payment_gateway,
                'transaction_id' => $request->transaction_id,
                'status' => $request->status,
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

                //'product_items' =>$purchase_items

            ];

            $created_purchase = Purchase::create($product_purchase);
            $created_purchase->purchase_items()->createMany($purchase_items);

            $extrastr = $created_purchase->id;
            if (strlen($created_purchase->id) < 6) {
                $extrastr = substr('000000', 0, floor(6 - strlen($created_purchase->id)));
            }
            $prsId = 'PRS-' . date('Ymd', strtotime($request->purchase_date)) . '-' . $extrastr . $created_purchase->id;

            if ($request->paid > 0) {
                $supplier_payment = [
                    'supplier_id' => $request->supplier_id,
                    'purchase_id' => $created_purchase->id,
                    'amount' => $request->paid,
                    'paid_by' => $request->payment_gateway,
                    'mobile_banking' => $request->transaction_id,
                    'note' => "This payment on Purchase <strong> $prsId </strong>",
                    'date' => now(),
                    'status' => 1,
                ];
                SupplierPayment::create($supplier_payment);
            }

            foreach ($purchase_items as $item) {
                // return  $item['product_id'];
                ProductPrice::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $item['warehouse_id'])
                    ->increment('quantity', $item['quantity']);

                Product::where('id', $item['product_id'])->update(array('last_cost_price' => $item['purchase_cost']));

                // $quantity = PurchaseItem::select(DB::raw('SUM(quantity) as total_quantity'))
                //     ->where('product_id', $item['product_id'])
                //     ->first();
                // $amount = PurchaseItem::select(DB::raw('SUM(total_cost) as total_amount'))
                //     ->where('product_id', $item['product_id'])
                //     ->first();
                // if($quantity->total_quantity!=0){
                //     $averages = ceil($amount->total_amount / $quantity->total_quantity);
                // }else{
                //     $averages = ceil($amount->total_amount);
                // }
                // Product::where('id', $item['product_id'])->update(array('cost_price' => $averages));

            }

            $request->session()->forget('cart_purchase_list');
            $request->session()->forget('purchase_warehouse_supplier');

            return redirect()->route('admin.purchase.index')->with('success', 'Purchase Successfully!!!');
        } else {
            $request->session()->forget('cart_purchase_list');
            $request->session()->forget('purchase_warehouse_supplier');

            return redirect()->back()->with('error', 'Plese add minimum one items !!!');
        }
    }*/

    public function store(Request $request)
    {
        $total = $request->sub_total_amount;

        if (!Session::has('cart_purchase_list')) {
            $request->session()->forget('cart_purchase_list');
            $request->session()->forget('purchase_warehouse_supplier');
            return redirect()->back()->with('error', 'Please add at least one item!');
        }

        DB::beginTransaction();
        try {
            $products = Session::get('cart_purchase_list');
            $purchase_items = [];
            $update_stocks = [];

            foreach ($products as $product) {
                $product_item = [
                    'product_id' => $product['product_id'],
                    'brand_id' => $product['brand_id'],
                    'warehouse_id' => $request->warehouse_id,
                    'supplier_id' => $request->supplier_id,
                    'purchase_date' => $request->purchase_date,
                    'purchase_cost' => $product['price'],
                    'expire_date' => $product['product_exp_date'],
                    'previous_average_cost' => $product['ave_cost_price'],
                    'quantity' => intval($product['quantity']),
                    'quantity_received' => intval($product['quantity']),
                    'total_cost' => ($product['price']) * $product['quantity'],
                    'created_by' => Auth::id(),
                    'status' => 3,
                ];
                $purchase_items[] = $product_item;

                $data['product'] = Product::with([
                    'brand',
                    'unit',
                    'categories.parent',
                    'productPrices.warehouse',
                    'purchase_item' => function ($query2) {
                        $query2->where('created_at', '>', '2023-09-20 10:28:13');
                    }
                ])->find($product['product_id']);

                if ($data['product']->purchase_item->sum('quantity') > 0) {
                    $product_total_cost = $data['product']->purchase_item->sum('total_cost') + $product_item['total_cost'];
                    $product_total_quantity = $data['product']->purchase_item->sum('quantity') + $product_item['quantity'];
                    $product_avg_cost = ceil($product_total_cost / $product_total_quantity);
                } else {
                    $product_avg_cost = ceil($product_item['total_cost'] / $product_item['quantity']);
                }

                Product::find($product['product_id'])->update([
                    'cost_price' => $product_avg_cost
                ]);
            }

            $product_purchase = [
                'supplier_id' => $request->supplier_id,
                'warehouse_id' => $request->warehouse_id,
                'biller_id' => Auth::id(),
                'purchase_date' => $request->purchase_date,
                'purchase_order_publish' => 1,
                'reference_no' => $request->reference_no,
                'note' => $request->note,
                'attachment' => 1,
                'payment_term' => $request->payment_term,
                'payment_gateway' => $request->payment_gateway,
                'transaction_id' => $request->transaction_id,
                'status' => $request->status,
                'payment_status' => $request->payment_status,
                'total_qty' => $request->purchase_total_qty,
                'total_amount' => $request->purchase_total_amount,
                'discount_amount' => $request->discount_amount,
                'net_total_amount' => $request->net_total_amount,
                'paid' => $request->paid,
                'due' => $request->due,
                'due_date' => $request->due_date,
                'process_by' => Auth::id(),
                'created_by' => Auth::id(),
            ];

            $created_purchase = Purchase::create($product_purchase);
            $created_purchase->purchase_items()->createMany($purchase_items);

            $extrastr = strlen($created_purchase->id) < 6
                ? substr('000000', 0, 6 - strlen($created_purchase->id))
                : '';
            $prsId = 'PRS-' . date('Ymd', strtotime($request->purchase_date)) . '-' . $extrastr . $created_purchase->id;

            if ($request->paid > 0) {
                SupplierPayment::create([
                    'supplier_id' => $request->supplier_id,
                    'purchase_id' => $created_purchase->id,
                    'amount' => $request->paid,
                    'paid_by' => $request->payment_gateway,
                    'mobile_banking' => $request->transaction_id,
                    'note' => "This payment on Purchase <strong> $prsId </strong>",
                    'date' => now(),
                    'status' => 1,
                ]);
            }

            foreach ($purchase_items as $item) {
                $productPrice = ProductPrice::firstOrNew([
                    'product_id' => $item['product_id'],
                    'warehouse_id' => $item['warehouse_id']
                ]);

                $productPrice->quantity = ($productPrice->quantity ?? 0) + $item['quantity'];
                $productPrice->save();

                $product = Product::find($item['product_id']);

                $update_stocks[] = [
                    'product_id' => $item['product_id'],
                    "sku" => $product->sku ?? '',
                    "supplier" => 'AzanWholeSale',
                    "name" => $product->name ?? '',
                    "price" => $product->price_2 ?? '',
                    "wholesale_price" => $product->wholesale_price ?? '',
                    "stock" => $productPrice->quantity ?? '',
                ];

                // dispatch after commit
                DB::afterCommit(function () use ($update_stocks, $item, $productPrice) {
                    $tokenData = (new RokomariApiService('sales', $update_stocks))->getRokomariToken();
                    Log::info('Generate Token', [$tokenData]);
                    //UpdateRokomariStock::dispatch('sales', $update_stocks);
                    UpdateWpStock::dispatch($update_stocks);
                    UpdateKireibdStock::dispatch($update_stocks);
                });

                Product::where('id', $item['product_id'])->update([
                    'last_cost_price' => $item['purchase_cost']
                ]);
            }

            $request->session()->forget('cart_purchase_list');
            $request->session()->forget('purchase_warehouse_supplier');

            DB::commit();
            return redirect()->route('admin.purchase.index')->with('success', 'Purchase Successfully!!!');

        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Purchase failed: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $purchase_details = Purchase::with(['supplier', 'warehouse', 'purchase_items' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->findOrFail($id);

        $purchase_return = PurchaseReturn::with(['supplier', 'warehouse', 'purchase_return_item' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->where('purchase_id', $id)->get();

        return view('admin.pages.purchases.details', compact('purchase_details', 'purchase_return'));
        // return 'opps';
    }

    public function purchase_modal(Request $request, $id)
    {
        $result =  Purchase::with(['supplier', 'warehouse', 'purchase_items' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->findOrFail($request->id);

        $purchase_return = PurchaseReturn::with(['supplier', 'warehouse', 'purchase_return_item' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->where('purchase_id', $request->id)->get();

        $view = view('admin.pages.purchases.show-modal', compact('result', 'purchase_return'))->render();
        return response()->json(['html' => $view]);
    }

    public function details(Request $request, $id)
    {
        $purchase_details = Purchase::with(['supplier', 'warehouse', 'purchase_items' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->findOrFail($request->id);

        $purchase_return = PurchaseReturn::with(['supplier', 'warehouse', 'purchase_return_item' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->where('purchase_id', $request->id)->get();

        $view = view('admin.pages.purchases.details_for_modal', compact('purchase_details', 'purchase_return'))->render();
        return response()->json(['html' => $view]);
    }

    public function edit(Request $request, $id)
    {
        $request->session()->forget('update_cart_purchase_list');

        $product_details = Purchase::with(['purchase_items' => function ($q) {
            $q->with('product');
        }])->findOrFail($id);

        // $cart_purchase_list = [];
        foreach ($product_details->purchase_items as $item) {
            // return $product;
            $purchase_items[] = array(
                "purchase_item_id" => $item->id,
                "product_id" => $item->product_id,
                "brand_id" => $item->product->brand_id,
                "sku" => $item->product->sku,
                "product_type" => $item->product->product_type,
                "product_size_id" => $item->product->product_size_id,
                "product_color_id" => $item->product->product_color_id,
                "name" => $item->product->name,
                "product_exp_date" => $item->product->product_exp_date,
                "ave_cost_price" => $item->previous_average_cost,
                "price" => $item->purchase_cost,
                "quantity" => $item->quantity
            );


            // array_push($cart_purchase_list, $purchase_items);
            $request->session()->put('update_cart_purchase_list', $purchase_items);
        }
        // return $cart_purchase_list;


        $billers = Auth::user();
        $warehouses = Warehouse::orderBy('id', 'ASC')->get();
        $suppliers = Supplier::orderBy('name', 'ASC')->get();
        return view('admin.pages.purchases.edit', compact('billers', 'warehouses', 'suppliers', 'product_details'));
    }

    //last update
    public function update(Request $request, $id)
    {
        // return $request->all();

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






    public function destroy($id)
    {

        $purchase = Purchase::with('purchase_items')->findOrFail($id);

        Purchase::destroy($id);

        foreach ($purchase->purchase_items as $item) {
            // return  $item['product_id'];
            ProductPrice::where('product_id', $item->product_id)
                ->where('warehouse_id', $item->warehouse_id)
                ->decrement('quantity', $item->quantity);

			$item->delete();
            // $quantity = PurchaseItem::select(DB::raw('SUM(quantity) as total_quantity'))
            //     ->where('product_id', $item['product_id'])
            //     ->first();
            // $amount = PurchaseItem::select(DB::raw('SUM(total_cost) as total_amount'))
            //     ->where('product_id', $item['product_id'])
            //     ->first();
            // $averages = ceil($amount->total_amount / $quantity->total_quantity);
            // Product::where('id', $item['product_id'])->update(array('cost_price' => $averages));
        }

        return redirect()->back()->with('error', 'Purchase Deleted successfully!');
    }
    public function expenses()
    {
        return view('admin.pages.purchases.expenses');
    }
    public function add_expenses()
    {
        return view('admin.pages.purchases.create');
    }
    // for Add purchase item
    public function purchase_product_details(Request $request)
    {

        $product_id = $request->product_id;
        $warehouse_id = $request->warehouse_id;
        $purchase_quantity = $request->sale_quantity;
        $supplier_id = $request->supplier_id;
        $type = $request->type;

        $product_details = Product::find($product_id);
        if ($product_details) {
            $cart_product_list_data = Session::get('cart_purchase_list');

            $product_details['last_sl'] = $cart_product_list_data ? count($cart_product_list_data) : 0;

            $purchase_warehouse_supplier = $request->session()->get('purchase_warehouse_supplier');
            if (!$purchase_warehouse_supplier) {
                $purchase_warehouse_suppliers = array(

                    "warehouse_id" => $warehouse_id,
                    "supplier_id" => $supplier_id,

                );
                $request->session()->put('purchase_warehouse_supplier', $purchase_warehouse_suppliers);
            }
            $cart_list = $request->session()->get('cart_purchase_list');
            if (!$cart_list) {

                $cart_purchase_list[] = array(
                    "product_id" => $product_details->id,
                    "brand_id" => $product_details->brand_id,
                    "sku" => $product_details->sku,
                    "product_type" => $product_details->product_type,
                    "product_size_id" => $product_details->product_size_id,
                    "product_color_id" => $product_details->product_color_id,
                    "name" => $product_details->name,
                    "product_exp_date" => $product_details->product_exp_date,
                    "ave_cost_price" => $product_details->cost_price,
                    "price" => $product_details->cost_price,
                    "quantity" => 1
                );
                $request->session()->put('cart_purchase_list', $cart_purchase_list);
            } else {

                $product_has = 0;
                $cart_purchase_list_pp = Session::get('cart_purchase_list');
                foreach ($cart_list as $key => $value) {

                    if ($value['product_id'] == $product_id) {

                        if ($type == 1) {
                            $purchase_quantity = $value['quantity'] + $purchase_quantity;
                        }

                        $purchase_price = $request->purchase_price;
                        $cart_purchase_list_ar = array(
                            "product_id" => $product_details->id,
                            "brand_id" => $product_details->brand_id,
                            "sku" => $product_details->sku,
                            "product_type" => $product_details->product_type,
                            "product_size_id" => $product_details->product_size_id,
                            "product_color_id" => $product_details->product_color_id,
                            "name" => $product_details->name,
                            "product_exp_date" => $product_details->product_exp_date,
                            "ave_cost_price" => $product_details->cost_price,
                            "price" => $purchase_price,
                            "quantity" => $purchase_quantity
                        );
                        $product_has = 1;
                    } else {

                        $cart_purchase_list_ar = array(
                            "product_id" => $value['product_id'],
                            "brand_id" => $value['brand_id'],
                            "sku" => $value['sku'],
                            "product_type" => $value['product_type'],
                            "product_size_id" => $value['product_size_id'],
                            "product_color_id" => $value['product_color_id'],
                            "name" => $value['name'],
                            "product_exp_date" => $value['product_exp_date'],
                            "price" => $value['price'],
                            "ave_cost_price" => $value['ave_cost_price'],
                            "quantity" => $value['quantity']
                        );
                    }
                    $cart_purchase_list[] = $cart_purchase_list_ar;
                }

                $request->session()->forget('cart_purchase_list');

                $request->session()->put('cart_purchase_list', $cart_purchase_list);

                if ($product_has == 0) {
                    $cart_purchase_list = array(
                        "product_id" => $product_details->id,
                        "name" => $product_details->name,
                        "product_exp_date" => $product_details->product_exp_date,
                        "brand_id" => $product_details->brand_id,
                        "sku" => $product_details->sku,
                        "product_type" => $product_details->product_type,
                        "product_size_id" => $product_details->product_size_id,
                        "product_color_id" => $product_details->product_color_id,
                        "ave_cost_price" => $product_details->cost_price,
                        "price" => $product_details->cost_price,
                        "quantity" => 1
                    );
                    $request->session()->push('cart_purchase_list', $cart_purchase_list);
                }
            }
            //$request->session()->forget('cart_purchase_list');
            //return $cart_purchase_list;

            return response()->json($product_details);
        } else {
            $request->session()->forget('purchase_warehouse_supplier');
            $request->session()->forget('cart_purchase_list');

            return redirect()->route('admin.purchase.create')
                ->with('info', 'Purchase Reset Successfully!');
        }
    }
    // for Edit purchase item
    public function edit_purchase_product_details(Request $request)
    {

        $product_id = $request->product_id;
        $warehouse_id = $request->warehouse_id;
        $purchase_quantity = $request->sale_quantity;
        $supplier_id = $request->supplier_id;
        $type = $request->type;

        $product_details = Product::find($product_id);
        if ($product_details) {
            $purchase_warehouse_supplier = $request->session()->get('update_purchase_warehouse_supplier');
            if (!$purchase_warehouse_supplier) {
                $purchase_warehouse_suppliers = array(

                    "warehouse_id" => $warehouse_id,
                    "supplier_id" => $supplier_id,

                );
                $request->session()->put('update_purchase_warehouse_supplier', $purchase_warehouse_suppliers);
            }
            $cart_list = $request->session()->get('update_cart_purchase_list');
            if (!$cart_list) {

                $cart_purchase_list[] = array(
                    "product_id" => $product_details->id,
                    "brand_id" => $product_details->brand_id,
                    "sku" => $product_details->sku,
                    "product_type" => $product_details->product_type,
                    "product_size_id" => $product_details->product_size_id,
                    "product_color_id" => $product_details->product_color_id,
                    "name" => $product_details->name,
                    "product_exp_date" => $product_details->product_exp_date,
                    "ave_cost_price" => $product_details->cost_price,
                    "price" => $product_details->cost_price,
                    "quantity" => 1
                );
                $request->session()->put('update_cart_purchase_list', $cart_purchase_list);
            } else {

                $product_has = 0;
                $cart_purchase_list_pp = Session::get('update_cart_purchase_list');
                foreach ($cart_list as $key => $value) {

                    if ($value['product_id'] == $product_id) {

                        if ($type == 1) {
                            $purchase_quantity = $value['quantity'] + $purchase_quantity;
                        }

                        $purchase_price = $request->purchase_price;
                        $cart_purchase_list_ar = array(
                            "product_id" => $product_details->id,
                            "brand_id" => $product_details->brand_id,
                            "sku" => $product_details->sku,
                            "product_type" => $product_details->product_type,
                            "product_size_id" => $product_details->product_size_id,
                            "product_color_id" => $product_details->product_color_id,
                            "name" => $product_details->name,
                            "product_exp_date" => $product_details->product_exp_date,
                            "ave_cost_price" => $product_details->cost_price,
                            "price" => $purchase_price,
                            "quantity" => $purchase_quantity
                        );
                        $product_has = 1;
                    } else {

                        $cart_purchase_list_ar = array(
                            "product_id" => $value['product_id'],
                            "brand_id" => $value['brand_id'],
                            "sku" => $value['sku'],
                            "product_type" => $value['product_type'],
                            "product_size_id" => $value['product_size_id'],
                            "product_color_id" => $value['product_color_id'],
                            "name" => $value['name'],
                            "product_exp_date" => $value['product_exp_date'],
                            "price" => $value['price'],
                            "ave_cost_price" => $value['ave_cost_price'],
                            "quantity" => $value['quantity']
                        );
                    }
                    $cart_purchase_list[] = $cart_purchase_list_ar;
                }

                $request->session()->forget('update_cart_purchase_list');

                $request->session()->put('update_cart_purchase_list', $cart_purchase_list);

                if ($product_has == 0) {
                    $cart_purchase_list = array(
                        "product_id" => $product_details->id,
                        "name" => $product_details->name,
                        "product_exp_date" => $product_details->product_exp_date,
                        "brand_id" => $product_details->brand_id,
                        "sku" => $product_details->sku,
                        "product_type" => $product_details->product_type,
                        "product_size_id" => $product_details->product_size_id,
                        "product_color_id" => $product_details->product_color_id,
                        "ave_cost_price" => $product_details->cost_price,
                        "price" => $product_details->cost_price,
                        "quantity" => 1
                    );
                    $request->session()->push('update_cart_purchase_list', $cart_purchase_list);
                }
            }
            //$request->session()->forget('cart_purchase_list');
            //return $cart_purchase_list;

            return response()->json($product_details);
        } else {
            $request->session()->forget('update_purchase_warehouse_supplier');
            $request->session()->forget('update_cart_purchase_list');

            return redirect()->route('admin.purchase.create')
                ->with('info', 'Purchase Reset Successfully!');
        }
    }
    // for Add
    public function get_total_amount_quantity(Request $request)
    {
        $cart_list = $request->session()->get('cart_purchase_list');
        $data['quantity'] = 0;
        $data['amount'] = 0;
        foreach ($cart_list as $key => $value) {

            $data['quantity'] +=  $value['quantity'];
            $data['amount'] +=  $value['quantity'] * $value['price'];
        }
        return response()->json($data);
        // return $amount;
    }
    // for Edit
    public function edit_get_total_amount_quantity(Request $request)
    {
        $cart_list = $request->session()->get('update_cart_purchase_list');
        $data['quantity'] = 0;
        $data['amount'] = 0;
        foreach ($cart_list as $key => $value) {

            $data['quantity'] +=  $value['quantity'];
            $data['amount'] +=  $value['quantity'] * $value['price'];
        }
        return response()->json($data);
        // return $amount;
    }
    // for Add delete purchase items
    public function purchase_cart_product_delete(Request $request)
    {
        $product_id = $request->product_id;
        $cart_list = $request->session()->get('cart_purchase_list');
        if (!$cart_list) {
            $request->session()->forget('cart_purchase_list');
            return 0;
        } else {
            $cart_purchase_list_pp = Session::get('cart_purchase_list');
            foreach ($cart_list as $key => $value) {

                if ($cart_purchase_list_pp[$key]['product_id'] == $product_id) {
                } else {

                    $cart_purchase_list_ar = array(
                        "product_id" => $cart_purchase_list_pp[$key]['product_id'],
                        "brand_id" => $cart_purchase_list_pp[$key]['brand_id'],
                        "sku" => $cart_purchase_list_pp[$key]['sku'],
                        "product_exp_date" => $cart_purchase_list_pp[$key]['product_exp_date'],
                        "product_type" => $cart_purchase_list_pp[$key]['product_type'],
                        "product_size_id" => $cart_purchase_list_pp[$key]['product_size_id'],
                        "product_color_id" => $cart_purchase_list_pp[$key]['product_color_id'],
                        "name" => $cart_purchase_list_pp[$key]['name'],
                        "price" => $cart_purchase_list_pp[$key]['price'],
                        "ave_cost_price" => $cart_purchase_list_pp[$key]['ave_cost_price'],
                        "quantity" => $cart_purchase_list_pp[$key]['quantity']
                    );
                    $cart_purchase_list[] = $cart_purchase_list_ar;
                }
            }

            $request->session()->forget('cart_purchase_list');

            $request->session()->put('cart_purchase_list', $cart_purchase_list);
            return response()->json($cart_purchase_list);
        }
    }

    // for Edit delete purchase items
    public function edit_purchase_cart_product_delete(Request $request)
    {
        $product_id = $request->product_id;

        $cart_list = $request->session()->get('update_cart_purchase_list');
        if (!$cart_list) {
            $request->session()->forget('update_cart_purchase_list');
            return 0;
        } else {
            $cart_purchase_list_pp = Session::get('update_cart_purchase_list');
            foreach ($cart_list as $key => $value) {

                if ($cart_purchase_list_pp[$key]['product_id'] == $product_id) {
                } else {

                    $cart_purchase_list_ar = array(
                        "product_id" => $cart_purchase_list_pp[$key]['product_id'],
                        "brand_id" => $cart_purchase_list_pp[$key]['brand_id'],
                        "sku" => $cart_purchase_list_pp[$key]['sku'],
                        "product_exp_date" => $cart_purchase_list_pp[$key]['product_exp_date'],
                        "product_type" => $cart_purchase_list_pp[$key]['product_type'],
                        "product_size_id" => $cart_purchase_list_pp[$key]['product_size_id'],
                        "product_color_id" => $cart_purchase_list_pp[$key]['product_color_id'],
                        "name" => $cart_purchase_list_pp[$key]['name'],
                        "price" => $cart_purchase_list_pp[$key]['price'],
                        "ave_cost_price" => $cart_purchase_list_pp[$key]['ave_cost_price'],
                        "quantity" => $cart_purchase_list_pp[$key]['quantity']
                    );
                    $cart_purchase_list[] = $cart_purchase_list_ar;
                }
            }

            $request->session()->forget('update_cart_purchase_list');

            $request->session()->put('update_cart_purchase_list', $cart_purchase_list);
            return response()->json($cart_purchase_list);
        }
    }

    public function printPurchase($id)
    {
        $result =  Purchase::with(['supplier', 'warehouse', 'purchase_items' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->findOrFail($id);

        $purchase_return = PurchaseReturn::with(['supplier', 'warehouse', 'purchase_return_item' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->where('purchase_id', $id)->get();

        //$view = view('admin.pages.purchases.show-modal', compact('result', 'purchase_return'))->render();
       // return response()->json(['html' => $view]);
		return view('admin.pages.purchases.printpurchase', compact('result','purchase_return'));
    }
	public function generatePDF($id)
    {
        $purchase_details = Purchase::with(['warehouse', 'purchase_items' => function ($query) {
            $query->with('product');
        }],)->findOrFail($id);
        view()->share('purchase_details', $purchase_details);
        $pdf = PDF::loadView('admin.pages.purchases.myPDF', $purchase_details);

        return $pdf->download('Purchase-' . $purchase_details->purchase_date . '-' . $purchase_details->id . '.pdf');
    }

    public function paymnent_histroy(Request $request, $id)
    {
        $result =  SupplierPayment::where('purchase_id', $request->id)->get();
        $view = view('admin.pages.purchases.payment-histroy', compact('result'))->render();
        return response()->json(['html' => $view]);
    }

    //last update
    // public function purchase_payment(Request $request)
    // {
    //     // return $request->all();
    //     $old_due_amount = $request->old_due_amount;
    //     $amount = $request->amount;
    //     $paid_amount = $request->paid_amount;
    //     $total_amount = $request->total_amount;
    //     $present_due = $old_due_amount - $amount;
    //     $present_paid = $paid_amount + $amount;
    //     $payment_status = '';

    //     if ($request->total_amount == $present_paid) {
    //         // Paid
    //         $payment_status = 1;
    //     } elseif ($request->total_amount == $present_due) {
    //         // Due
    //         $payment_status = 0;
    //     } else {
    //         // Partial
    //         $payment_status = 2;
    //     }

    //     $purchase_payment = [
    //         'due' => $present_due,
    //         'paid' => $present_paid,
    //         'payment_status' => $payment_status,
    //         // 'id' =>$request->purchase_id,
    //     ];
    //     return $purchase_payment;


    //     Purchase::where('id', $request->purchase_id)->update($purchase_payment);

    //     $purchase_payment = [
    //         'supplier_id' => $request->supplier_id,
    //         'purchase_id' => $request->purchase_id,
    //         'amount' => $request->amount,
    //         'date' => $request->date,
    //         'reference_no' => $request->reference_no,
    //         'paid_by' => $request->paid_by,
    //         'pcc_no' => $request->pcc_no,
    //         'pcc_holder' => $request->pcc_holder,
    //         'phone' => $request->phone,
    //         'cheque_no' => $request->cheque_no,
    //         'mobile_banking' => $request->mobile_banking,
    //         'attachment' => $request->attachment,
    //         'note' => $request->note,
    //         'status' => 1,
    //     ];
    //     SupplierPayment::create($purchase_payment);
    //     return redirect()->back()->with('success', 'Payment  successfully!');
    // }


    public function purchase_payment(Request $request)
    {

        $old_due_amount = (float) $request->old_due_amount;
        $amount = (float) $request->amount;
        $paid_amount = (float) $request->paid_amount;
        $total_amount = (float) $request->total_amount;
        $present_due = $old_due_amount - $amount;
        $present_paid = $paid_amount + $amount;

        // Determine the payment status
        $payment_status = 0; // Default to due
        $net_total_amount = (float) $request->net_total_amount;

        // Debug logs to verify values
        \Log::info("Net Total Amount: $net_total_amount, Present Paid: $present_paid, Present Due: $present_due");

        if ($present_due <= 0) {
            $payment_status = 1; // Fully paid
        } elseif ($present_paid > 0) {
            $payment_status = 2; // Partially paid
        }

        // Update the purchase record
        $purchase_payment = [
            'due' => $present_due,
            'paid' => $present_paid,
            'payment_status' => $payment_status,
        ];

        // return $purchase_payment;
        Purchase::where('id', $request->purchase_id)->update($purchase_payment);

        // Create the supplier payment record
        $supplier_payment = [
            'supplier_id' => $request->supplier_id,
            'purchase_id' => $request->purchase_id,
            'amount' => $request->amount,
            'date' => $request->date,
            'reference_no' => $request->reference_no,
            'paid_by' => $request->paid_by,
            'pcc_no' => $request->pcc_no,
            'pcc_holder' => $request->pcc_holder,
            'phone' => $request->phone,
            'cheque_no' => $request->cheque_no,
            'mobile_banking' => $request->mobile_banking,
            'attachment' => $request->attachment,
            'note' => $request->note,
            'status' => 1,
        ];

        SupplierPayment::create($supplier_payment);

        return redirect()->back()->with('success', 'Payment successfully!');
    }


    public function get_paymnent_histroy(Request $request, $id)
    {
        $result = Purchase::findOrFail($request->id);
        return response()->json($result);
    }

	public function editPayments(Request $request, Purchase $purchase)
    {
        if ($request->ajax()) {
            $payments = SupplierPayment::where('purchase_id', $purchase->id)
                    ->where('supplier_id', $purchase->supplier_id)
                    ->orderBy('id', 'desc')
                    ->get();


            return response()->json([
                'html' => view('admin.pages.purchases.edit-payments', [
                    'supplier' => $purchase->supplier,
                    'payments' => $payments,
                    'purchase' => $purchase
                ])->render()
            ]);
        }
    }


    public function updatePayments(Request $request, )
    {
        // return $request->all();

        // Validate the request data
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'payments' => 'required|array',
            'payments.*.date' => 'required|date',
            'payments.*.amount' => 'required|numeric',
        ]);

        // return $validated;

        $supplierId = $request->supplier_id;
        $paymentsData = $request->payments;

        $supplier = Supplier::findOrFail($supplierId);
        $purchase = Purchase::where('supplier_id', $supplier->id)
                ->orderBy('id', 'desc')
                ->first();

        DB::beginTransaction();
        try {
            $totalAdjustment = 0;
            $deletedPaymentsTotal = 0;

            foreach ($paymentsData as $paymentId => $payment) {
                $originalPayment = SupplierPayment::find($paymentId);

                if (isset($payment['delete']) && $payment['delete'] == 1) {
                    $deletedPaymentsTotal += $originalPayment->amount;
                    $originalPayment->delete();
                } else {
                    $amountDifference = $payment['amount'] - $originalPayment->amount;
                    $totalAdjustment += $amountDifference;

                    $originalPayment->update([
                        'amount' => $payment['amount'],
                        'date' => $payment['date'],
                    ]);
                }
            }

            $netChange = $totalAdjustment - $deletedPaymentsTotal;
            $purchase->paid += $netChange;

            if ($purchase->paid < 0) {
                $purchase->paid = 0;
            }

            $purchase->due = $purchase->total - $purchase->paid;

            if ($purchase->paid > $purchase->total) {
                $purchase->due = $purchase->total - $purchase->paid;
            }

            $purchase->save();
            DB::commit();

            // Check if the request is AJAX
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Payments updated successfully!',
                    'redirect' => url()->previous()
                ]);
            }

            return redirect()->back()->with('success', 'Payments updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error updating payments: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Error updating payments: ' . $e->getMessage());
        }
    }
}
