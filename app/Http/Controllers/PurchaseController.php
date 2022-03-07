<?php

namespace App\Http\Controllers;

use App\Models\CustomerAddress;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use App\Models\TaxRate;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
    public function index()
    {
        $purchases = Purchase::with('supplier')->get();
        return view('admin.pages.purchases.index', compact('purchases'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        if ($request->session()->has('product')) {
            $product = $request->session()->get('product');
        } else {
            $product = NULL;
        }
        $billers = Auth::user();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();
        $warehouses = Warehouse::orderBy('id', 'ASC')->get();
        $suppliers = Supplier::orderBy('name', 'ASC')->get();
        return view('admin.pages.purchases.add', compact('warehouses', 'suppliers', 'taxes', 'billers'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $total = $request->sub_total_amount;
        $order_discount = $request->discounts;
        $shipping = $request->shipping_charge;
        $tax_id = $request->taxes_id;
        $tax = TaxRate::where('id', $tax_id)->pluck('rate')->first();
        $grand_total = $total - $order_discount;
        $taxes_value = ceil(($total * $tax) / 100);
        $grand_total_2 = ceil(($grand_total * $tax) / 100 + $grand_total) + $shipping;

        $supplier_id = $request->supplier_id;
        // $customer_details = Customer::where('id', $supplier_id)->with('customer_address')->first();
        //$customer_details = CustomerAddress::where('supplier_id', $supplier_id)->first();
        // $customer_address = CustomerAddress::where('id', $supplier_id)->first();


        $products = Session::get('cart_purchase_list');
        // return $products;
        $purchase_items = [];
        foreach ($products as $product) {
            $product_item = [
                'product_id' => $product['product_id'],
                'product_name' => $product['name'],
                'product_sku' => $product['sku'],
                //    'cost_price' => $product['cost_price'],
                'warehouse_id' => intval($product['warehouse_id']),
                'brand_id' => $product['brand_id'],
                'product_size_id' => $product['product_size_id'],
                'product_color_id' => $product['product_color_id'],
                // 'unit_price' => $product['price'],
                //    'unit_discount' => $product['price'] - $product['offer_price'],
                'price' => $product['offer_price'],
                'quantity' => intval($product['sale_quantity']),
                //    'total_discount' => $request->discounts,
                // 'tax_rate_id' => $request->tax_rate_id,
                // 'taxes_value' => ceil(($product['offer_price'] / 100) * $product['tax_rate']),
                'total_amount' => ($product['price'] - $product['offer_price']) * $product['quantity'],
                'product_type' => $product['product_type'],
                'supplier_id' => $request->supplier_id,
            ];
            array_push($purchase_items, $product_item);
        }

        // if ($request->hasfile('attachment')) {
        //     $attachment = $request->file('attachment');
        //     $folder = 'files';
        //     $data['attachment'] = $this->uploadLocal($attachment, null, $folder);
        // }

        $product_purchase = [
            'supplier_id' => $request->supplier_id,
            'biller_id' => Auth::user()->id,
            'warehouse_id' => $request->warehouse_id,

            //    'division_id' => $customer_details->division_id,
            //    'district_id' => $customer_details->district_id,
            //    'area_id' => $customer_details->area_id,

            //    'billing_division_id' => $customer_details->division_id,
            //    'billing_district_id' => $customer_details->district_id,
            //    'billing_area_id' => $customer_details->area_id,


            //    'name' => $customer_details->name,
            //    'phone' => $customer_details->phone,
            //    'email' => $customer_details->email,
            //    'address' => $customer_details->address,

            //    'company' => 'ABCD',

            //    'billing_name' => $customer_details->name,
            //    'billing_phone' => $customer_details->phone,
            //    'billing_email' => $customer_details->email,
            //    'billing_address' => $customer_details->address,
            //    'billing_company' => 'ABCD',

            'tax_rate_id' => $request->taxes_id,
            'taxes_value' => $taxes_value,

            'reference_no' => $request->reference_no,
            'total_amount' => $request->total_price,
            'taxes_value' => $request->taxes_id,
            'sub_total' => $total,
            'grand_total' => $grand_total_2,
            'shipping_charge' => $request->shipping_charge,
            'shipping_charge' => $request->shipping_charge,

            'order_status' => $request->sale_status,
            'payment_term' => $request->payment_term,
            'payment_status' => $request->payment_status,
            'payment_status' => $request->payment_status,
            // 'attachment' => $attachment,

            'order_date' => $request->order_date,
            'sale_note' => $request->sale_note,
            'staff_note' => $request->staff_note,

            //    'product_items' =>$purchase_items 

        ];

        $created_purchase = Purchase::create($product_purchase);
        $created_purchase->purchase_items()->createMany($purchase_items);

        foreach ($purchase_items as $item) {
            // return  $item['product_id'];
            ProductPrice::where('product_id', $item['product_id'])
                ->where('warehouse_id', $item['warehouse_id'])
                ->increment('quantity', $item['quantity']);

            $quantity = PurchaseItem::select(DB::raw('SUM(quantity) as total_quantity'))
                ->where('product_id', $item['product_id'])
                ->first();

            $amount = PurchaseItem::select(DB::raw('SUM(total_amount) as total_amount'))
                ->where('product_id', $item['product_id'])
                ->first();

            $averages = ceil($amount->total_amount / $quantity->total_quantity);

            Product::where('id', $item['product_id'])->update(array('cost_price' => $averages));
        }


        $request->session()->forget('cart_purchase_list');
        $request->session()->forget('purchase_warehouse_supplier');


        return redirect()->back()->with('success', 'Purchase Successfully!!!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $purchase_details = Purchase::with(['supplier', 'warehouse', 'purchase_items' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->find($id);
        return view('admin.pages.purchases.details', compact('purchase_details'));
        // return 'opps';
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
    public function expenses()
    {
        return view('admin.pages.purchases.expenses');
    }
    public function add_expenses()
    {
        return view('admin.pages.purchases.create');
    }

    public function purchase_product_details(Request $request)
    {

        $product_id = $request->product_id;
        $warehouse_id = $request->warehouse_id;
        $purchase_quantity = $request->sale_quantity;
        $supplier_id = $request->supplier_id;
        $product_details = Product::where('id', $product_id)->first();
        if ($product_details) {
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
                    "ave_cost_price" => $product_details->cost_price,
                    "price" => $product_details->cost_price,
                    "quantity" => 1
                );
				
                $request->session()->put('cart_purchase_list', $cart_purchase_list);
            } else {

                $product_has = 0;
                $cart_purchase_list_pp = Session::get('cart_purchase_list');
                foreach ($cart_list as $key => $value) {

                    if ($cart_purchase_list_pp[$key]['product_id'] == $product_id) {
                        
                        
                        $purchase_price = $request->purchase_price;
                        $cart_purchase_list_ar = array(
                            "product_id" => $product_details->id,
                            "brand_id" => $product_details->brand_id,
                            "sku" => $product_details->sku,
                            "product_type" => $product_details->product_type,
                            "product_size_id" => $product_details->product_size_id,
                            "product_color_id" => $product_details->product_color_id,
                            "name" => $product_details->name,
                            "ave_cost_price" => $product_details->cost_price,
                            "price" => $purchase_price,
                            "quantity" => $purchase_quantity
                        );
                        $product_has = 1;
                    } else {

                        $cart_purchase_list_ar = array(
                            "product_id" => $cart_purchase_list_pp[$key]['product_id'],
                            "brand_id" => $cart_purchase_list_pp[$key]['brand_id'],
                            "sku" => $cart_purchase_list_pp[$key]['sku'],
                            "product_type" => $cart_purchase_list_pp[$key]['product_type'],
                            "product_size_id" => $cart_purchase_list_pp[$key]['product_size_id'],
                            "product_color_id" => $cart_purchase_list_pp[$key]['product_color_id'],
                            "name" => $cart_purchase_list_pp[$key]['name'],
                            "price" => $cart_purchase_list_pp[$key]['price'],
                            "ave_cost_price" => $cart_purchase_list_pp[$key]['ave_cost_price'],
                            "quantity" => $cart_purchase_list_pp[$key]['quantity']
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
            return 'Session Destroy Successfully!!!';
        }
    }
	public function purchase_cart_product_delete(Request $request){
		$product_id=$request->product_id;
		$cart_list = $request->session()->get('cart_purchase_list');
		if(!$cart_list){
			$request->session()->forget('cart_purchase_list');
			return 0;
		}else{
			$cart_purchase_list_pp = Session::get('cart_purchase_list');
			foreach ($cart_list as $key => $value) {

				if ($cart_purchase_list_pp[$key]['product_id'] == $product_id) {
					
				} else {

					$cart_purchase_list_ar = array(
						"product_id" => $cart_purchase_list_pp[$key]['product_id'],
						"brand_id" => $cart_purchase_list_pp[$key]['brand_id'],
						"sku" => $cart_purchase_list_pp[$key]['sku'],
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
    public function generatePDF($id)
    {
		$data =  $purchase_details = Purchase::with('purchase_items')->find($id);;
		view()->share('purchase_details', $data);
		$pdf = PDF::loadView('admin.pages.purchases.myPDF', $data);

		return $pdf->download('order_ddetail.pdf');
        
    }

    public function checkPurchaseDetails()
    {
        return 'ok';
    }
}
