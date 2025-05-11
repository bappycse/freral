<?php

namespace App\Http\Controllers;

use App\Exports\ResellerBalanceReportExport;
use App\Exports\ResellerpaymentOutListReportExport;
use App\Exports\ResellerReturnReportExport;
use App\Exports\ResellerSalesReportExport;
use App\Models\Area;
use App\Models\CustomerPayment;
use App\Models\Reseller;
use App\Models\ResellerAddress;
use App\Models\ResellerPayment;
use App\Models\ResellerInvoice;
use App\Models\ResellerPaymentout;
use App\Models\ResellerStore;
use App\Models\CustomerPoint;
use App\Models\District;
use App\Models\Division;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\ProductReturn;
use App\Models\Quotation;
use App\Models\Warehouse;
use App\Models\PaymentInfo;
use Barryvdh\DomPDF\PDF as DomPDFPDF;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;
// use PDF;

class ResellerController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:resellers-list|resellers-create|resellers-edit|resellers-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:resellers-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:resellers-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:resellers-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 100;

        $resellers_query = Reseller::query();

        if ($request->reseller_id) {
            $resellers_query->where('id',  $request->reseller_id);
        }
        if ($request->name && $request->reseller_id == null) {
            $resellers_query->where('name', 'LIKE', '%' . $request->name . '%');
        }
        if ($request->email) {
            $resellers_query->where('email', $request->email);
        }
        if ($request->phone) {
            $resellers_query->where('phone', $request->phone);
        }

        $resellers = $resellers_query->orderBy('id', 'DESC')
            ->paginate($per_page)
            ->withQueryString();

        $districts = District::orderBy('district_name', 'ASC')->get();

        return view('admin.pages.people.reseller.index', compact('resellers', 'districts'));
    }

    public function create()
    {
        
    }


    public function store(Request $request)
    {
		
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required|unique:resellers',
            'nid_no' => 'required',
            'store_name' => 'required',
            'store_phone' => 'required',
            'store_type' => 'required',
            'store_url' => 'required',
            'store_address' => 'required',
            'district_id' => 'required',
            'area_id' => 'required',
        ]);

        $reseller_details = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'nid' => $request->nid_no,
            'reseller_percentage' => $request->reseller_percentage,
            'password' => bcrypt($request->password),
			'status' => 0
            
        ];
		
		$created_reseller = Reseller::create($reseller_details);
		$reseller_id=$created_reseller->id;
		
		$reseller_store_details =[
			'store_name' => $request->store_name,
			'store_address' => $request->store_address,
			'store_phone' => $request->store_phone,
			'store_type' => $request->store_type,
			'store_url ' => $request->store_url ,
			'district_id' => $request->district_id,
            'area_id' => $request->area_id,
            'zip' => $request->zip,
            'reseller_id' => $reseller_id
		];

        
		
		$created_reseller = ResellerStore::create($reseller_store_details);
		
        return redirect()->route('admin.resellers.index')->with('success', 'Customer Added Successfully');
    }


    /*public function show(Request $request, $id)
    {
        $result = Reseller::with('resellerStores', 'resellerStores.division', 'resellerStores.district')
            ->findOrFail($request->id);
        //$customer_point_earn = CustomerPoint::where('customer_id', $request->id)->sum('earned_point');
        //$customer_point_use = CustomerPoint::where('customer_id', $request->id)->sum('used_point');
        //return $result;

        $view = view('admin.pages.people.reseller.reseller-details', compact('result'))->render();
        return response()->json(['html' => $view]);
    }*/
	public function show($id)
	{
		$reseller = Reseller::find($id);

		if (!$reseller) {
			return redirect()->route('admin.resellers.index')->with('error', 'Reseller not found!');
		}

		return view('admin.reseller.show', compact('reseller'));
	}

    public function edit(request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $reseller = Reseller::with('resellerStores', 'resellerStores.division', 'resellerStores.district')
                ->findOrFail($id);
            $districts = District::orderBy('district_name', 'ASC')->get();
			return $reseller;
            $view = view('admin.pages.people.reseller.updateform', compact('reseller', 'districts'))->render();
            return response()->json(['html' => $view]);
        }
    }


    public function update(Request $request, $id)
    {
        // return $request->all();
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required|unique:resellers',
            'nid_no' => 'required',
            'store_name' => 'required',
            'store_phone' => 'required',
            'store_type' => 'required',
            'store_url' => 'required',
            'store_address' => 'required',
            'district_id' => 'required',
            'area_id' => 'required',
        ]);
		if($request->password!=''){
			$password=bcrypt($request->password);
			$reseller_details = [
				'name' => $request->name,
				'phone' => $request->phone,
				'email' => $request->email,
				'nid' => $request->nid_no,
				'reseller_percentage' => $request->reseller_percentage,
				'password' => $password,
				'status' => 0
				
			];
		}else{
			$reseller_details = [
				'name' => $request->name,
				'phone' => $request->phone,
				'email' => $request->email,
				'nid' => $request->nid_no,
				'reseller_percentage' => $request->reseller_percentage,
				'status' => 0
				
			];
		}

        // $customer->save();

        $reseller = Reseller::find($id);
        $reseller->update($reseller_details);
		
		$reseller_store_details =[
			'store_name' => $request->store_name,
			'store_address' => $request->store_address,
			'store_phone' => $request->store_phone,
			'store_type' => $request->store_type,
			'store_url ' => $request->store_url ,
			'district_id' => $request->district_id,
            'area_id' => $request->area_id,
            'zip' => $request->zip,
            'reseller_id' => $id
		];
		
        $reseller_store = ResellerStore::where('reseller_id', $id)->update($reseller_store_details);
        
        return redirect()->route('admin.reseller.index')->with('info', 'Reseller and store info Updated Successfully!');
    }

    public function destroy($id)
    {
        // $customer = Reseller::findOrFail($id);
        $customer_payment = CustomerPayment::where('customer_id', $id)->first();
        $sale = ProductOrder::where('customer_id', $id)->first();
        if ($sale || $customer_payment) {
            return redirect()->back()->with('error', 'Action failed! customer have sales!');
        } else {
            Reseller::destroy($id);
            return redirect()->back()->with('error', 'Customer Deleted successfully!');
        }
    }
    public function activeInactive(Request $request)
    {
        $this->validate($request, [
            'status' => 'required'
        ]);
        Reseller::findOrFail($request->reseller_id)->update(array('status' => $request->status));
        ResellerStore::where('reseller_id',$request->reseller_id)->update(array('status' => $request->status));
        return redirect()->back()
            ->with('info', 'Reseller Status change successfully');
    }
    
    /*public function getAllDetails(Request $request, $id)
    {
        $reseller = Reseller::find($id);

  

        $data['sales'] = ProductOrder::where('reseller_id', $id)
            ->with(['product_return' => function ($q) {
                $q->groupBy('order_id')
                    ->selectRaw('*, sum(total_amount) as order_return_amount');
            }, 'reseller_payment' => function ($q) {
                $q->groupBy('sales_id')
                    ->selectRaw('*, sum(amount) as order_payment_amount');
            }, 'warehouse', 'user'])->get();

        $data['return_without_order_id'] = ProductReturn::with('product_return_item')->where('customer_id', $id)
            ->where('order_id', NULL)->get();

        $data['payment_without_order_id'] = ResellerPayment::where('reseller_id', $id)
            ->where('sales_id', NULL)->get();

        // $data['total_amount'] = ProductOrder::where('customer_id', $id)->sum('grand_total');
        $data['total_return_amount'] = ProductReturn::where('reseller_id', $id)->sum('total_amount');
        $data['total_payment_amount'] = ResellerPayment::where('reseller_id', $id)->sum('amount');
        $data['total_return'] = ProductReturn::where('customer_id', $id)->count('customer_id');
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();

        // $data['sales'] =   $data['customer_payment'];
        // $data['sales'] =  ProductOrder::where('customer_id', $id)
        // ->with('warehouse', 'user')->get();
        $data['total_amount'] =  $data['sales']->where('order_status', '!=', 0)->sum('grand_total');
        $data['total_sales'] =  $data['sales']->where('order_status', '!=', 0)->count('reseller_id');
		
		$data_all=  DB::table('product_order_items')
        ->join('product_orders', 'product_orders.id', '=', 'product_order_items.product_order_id')
        ->select(
        DB::raw('SUM(product_order_items.quantity) as total_sale_qty'),
        DB::raw('SUM(product_order_items.return_quantity) as total_return_qty'),
        DB::raw('SUM(product_order_items.return_quantity * product_order_items.customer_price) as total_return_price'),
        DB::raw('SUM(product_order_items.return_quantity * product_order_items.customer_price) as total_return_cost_price'),
        DB::raw('SUM(product_order_items.quantity * product_order_items.cost_price) as total_cost_price'),
        DB::raw('SUM(product_order_items.quantity * product_order_items.price) as total_reseller_price'),
        DB::raw('SUM(product_order_items.quantity * product_order_items.customer_price) as total_sale_price')
        )
        ->where('product_orders.reseller_id', $id)
        ->where('product_orders.order_status', '!=',0)
        ->first();
        $data['total_profit'] =  $data_all->total_sale_price - $data_all->total_reseller_price;

        $data['return'] = ProductReturn::where('reseller_id', $id)
            ->with('order', 'warehouse')->get();
        
        $data['reseller_payment'] = ResellerPayment::where('reseller_id', $id);
        
       
            
        return view('admin.pages.people.reseller.all-details', compact('data', 'reseller'));
    }*/
	
	public function getAllDetails(Request $request, $id)
	{
		$reseller = Reseller::findOrFail($id);

		// Load only necessary order info
		$sales = ProductOrder::with(['warehouse:id,name', 'user:id,name'])
			->where('reseller_id', $id)
			->where('order_status', '!=', 0)
			->select('id', 'reseller_id', 'grand_total', 'order_status', 'warehouse_id', 'user_id')
			->get();

		$saleIds = $sales->pluck('id');

		// Order return summary grouped by order
		$orderReturnSummary = ProductReturn::whereIn('order_id', $saleIds)
			->groupBy('order_id')
			->selectRaw('order_id, SUM(total_amount) as order_return_amount')
			->get()
			->keyBy('order_id');

		// Reseller payment summary grouped by sales
		$orderPaymentSummary = ResellerPayment::whereIn('sales_id', $saleIds)
			->groupBy('sales_id')
			->selectRaw('sales_id, SUM(amount) as order_payment_amount')
			->get()
			->keyBy('sales_id');

		// Attach summaries to sales
		foreach ($sales as $sale) {
			$sale->order_return_amount = $orderReturnSummary[$sale->id]->order_return_amount ?? 0;
			$sale->order_payment_amount = $orderPaymentSummary[$sale->id]->order_payment_amount ?? 0;
		}

		// General return and payment without order_id
		$returnWithoutOrder = ProductReturn::with('product_return_item')
			->where('customer_id', $id)
			->whereNull('order_id')
			->get();

		$paymentWithoutOrder = ResellerPayment::where('reseller_id', $id)
			->whereNull('sales_id')
			->get();

		// Aggregates
		$totalReturnAmount = ProductReturn::where('reseller_id', $id)->sum('total_amount');
		$totalPaymentAmount = ResellerPayment::where('reseller_id', $id)->sum('amount');
		$totalReturnCount = ProductReturn::where('customer_id', $id)->count();

		// Sale totals
		$totalAmount = $sales->sum('grand_total');
		$totalSales = $sales->count();

		// Aggregated product order data
		$dataAll = DB::table('product_order_items')
			->join('product_orders', 'product_orders.id', '=', 'product_order_items.product_order_id')
			->where('product_orders.reseller_id', $id)
			->where('product_orders.order_status', '!=', 0)
			->selectRaw('
				SUM(product_order_items.quantity) as total_sale_qty,
				SUM(product_order_items.return_quantity) as total_return_qty,
				SUM(product_order_items.return_quantity * product_order_items.customer_price) as total_return_price,
				SUM(product_order_items.quantity * product_order_items.cost_price) as total_cost_price,
				SUM(product_order_items.quantity * product_order_items.price) as total_reseller_price,
				SUM(product_order_items.quantity * product_order_items.customer_price) as total_sale_price
			')
			->first();

		$totalProfit = ($dataAll->total_sale_price ?? 0) - ($dataAll->total_reseller_price ?? 0);

		// Returns with order/warehouse info
		$returns = ProductReturn::where('reseller_id', $id)
			->with(['order:id,invoice_no', 'warehouse:id,name'])
			->get();

		// Warehouse list (can be cached if needed)
		$warehouses = Warehouse::orderBy('id', 'DESC')->get();

		return view('admin.pages.people.reseller.all-details', [
			'data' => [
				'sales' => $sales,
				'return_without_order_id' => $returnWithoutOrder,
				'payment_without_order_id' => $paymentWithoutOrder,
				'total_return_amount' => $totalReturnAmount,
				'total_payment_amount' => $totalPaymentAmount,
				'total_return' => $totalReturnCount,
				'total_amount' => $totalAmount,
				'total_sales' => $totalSales,
				'total_profit' => $totalProfit,
				'return' => $returns,
				'warehouse' => $warehouses,
			],
			'reseller' => $reseller
		]);
	}


    // public function salesReport(Request $request)
    // {
    //     $customer = Reseller::find($request->customer_id);

    //     $data['customer_payment'] = ProductOrder::where('customer_id', $request->customer_id)
    //         ->with(['product_return' => function ($q) {
    //             $q->groupBy('order_id')
    //                 ->selectRaw('*, sum(total_amount) as order_return_amount');
    //         }, 'customer_payment' => function ($q) {
    //             $q->groupBy('sales_id')
    //                 ->selectRaw('*, sum(amount) as order_payment_amount');
    //         }])->get();

    //     $data['return_without_order_id'] = ProductReturn::with('product_return_item')
    //         ->where('customer_id', $request->customer_id)
    //         ->where('order_id', NULL)->get();

    //     $data['payment_without_order_id'] = CustomerPayment::where('customer_id', $request->customer_id)
    //         ->where('sales_id', NULL)->get();

    //     $data['total_amount'] = ProductOrder::where('customer_id', $request->customer_id)->sum('grand_total');
    //     $data['total_return_amount'] = ProductReturn::where('customer_id', $request->customer_id)->sum('total_amount');
    //     $data['total_payment_amount'] = CustomerPayment::where('customer_id', $request->customer_id)->sum('amount');

    //     $data['total_sales'] = ProductOrder::where('customer_id', $request->customer_id)->count('customer_id');
    //     $data['total_quotations'] = Quotation::where('customer_id', $request->customer_id)->count('customer_id');
    //     $data['total_return'] = ProductReturn::where('customer_id', $request->customer_id)->count('customer_id');
    //     $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();

    //     $data['sales'] =  ProductOrder::where('customer_id', $request->customer_id)
    //         ->with('warehouse', 'user')
    //         ->withFilters(
    //             $request->start_date,
    //             $request->end_date,
    //             $request->warehouse_id,
    //             $request->order_status
    //         )->get();

    //     $data['return'] = ProductReturn::where('customer_id', $request->customer_id)
    //         ->with('order', 'warehouse')->get();

    //     return view('admin.pages.people.reseller.paymentoutcreate', compact('data', 'customer'));
    // }



    public function salesReport(Request $request)
    {
        // Fetch customer details (optional)
        $customer = Reseller::find($request->customer_id);
    
        // Filter sales data from the ProductOrder table
        $reseller_sales = ProductOrder::where('customer_id', $request->customer_id)
            ->when($request->start_date && $request->end_date, function ($query) use ($request) {
                $startDate = Carbon::parse($request->start_date)->startOfDay();
                $endDate = Carbon::parse($request->end_date)->endOfDay();
                $query->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->with('warehouse', 'user') 
            ->where('order_status', '!=', 0)
            ->where('reseller_payment_status', 0)
            ->get();
    
        return response()->json(['reseller_sales' => $reseller_sales, 'customer' => $customer]);
    }
    
    public function returnReport(Request $request)
    {
        $customer = Reseller::find($request->customer_id);

        $data['customer_payment'] = ProductOrder::where('customer_id', $request->customer_id)
            ->with(['product_return' => function ($q) {
                $q->groupBy('order_id')
                    ->selectRaw('*, sum(total_amount) as order_return_amount');
            }, 'customer_payment' => function ($q) {
                $q->groupBy('sales_id')
                    ->selectRaw('*, sum(amount) as order_payment_amount');
            }])->get();

        $data['return_without_order_id'] = ProductReturn::with('product_return_item')
            ->where('customer_id', $request->customer_id)
            ->where('order_id', NULL)->get();

        $data['payment_without_order_id'] = CustomerPayment::where('customer_id', $request->customer_id)
            ->where('sales_id', NULL)->get();

        $data['total_amount'] = ProductOrder::where('customer_id', $request->customer_id)->sum('grand_total');
        $data['total_return_amount'] = ProductReturn::where('customer_id', $request->customer_id)->sum('total_amount');
        $data['total_payment_amount'] = CustomerPayment::where('customer_id', $request->customer_id)->sum('amount');

        $data['total_sales'] = ProductOrder::where('customer_id', $request->customer_id)->count('customer_id');
        $data['total_quotations'] = Quotation::where('customer_id', $request->customer_id)->count('customer_id');
        $data['total_return'] = ProductReturn::where('customer_id', $request->customer_id)->count('customer_id');
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();

        $data['sales'] =  ProductOrder::where('customer_id', $request->customer_id)
            ->with('warehouse', 'user')->get();

        $data['return'] = ProductReturn::where('customer_id', $request->customer_id)
            ->with('order', 'warehouse')
            ->withReturnFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
            )->get();

        return view('admin.pages.people.customer.all-details', compact('data', 'customer'));
    }
    
    public function getDistrict(Request $request)
    {
        if ($request->ajax()) {
            $division_id = $request->division_id;

            $data['districts'] = District::where('division_id', $division_id)->get();
            return response()->json($data);
        }
    }
    public function getallDistrict(Request $request)
    {
        if ($request->ajax()) {
            $data['districts'] = District::where('status', 1)->get();
            return response()->json($data);
        }
    }

    public function getArea(Request $request)
    {
        if ($request->ajax()) {
            $district_id = $request->district_id;

            $data['area'] = Area::where('district_id', $district_id)->get();
            return response()->json($data);
        }
    }


    public function storeFromSale(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required|unique:customers',
            'address' => 'required',
            'district_id' => 'required',
        ]);
        $customer_details = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'district_id' => $request->district_id,
            'area_id' => $request->area_id,
            'zip' => $request->zip,
        ];

        $customerData = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            // 'customer_details' => $customer_details
        ];

        // $customer->save();
        // if ($validate) {
        //     return redirect()->back();
        // }else{

        // }
        $created_customer = Reseller::create($customerData);
        $created_customer->customer_address()->create($customer_details);
        // return response()->json($created_customer->id);
        $customers = Reseller::orderBy('id', 'DESC')->get();
        $customer_id = $created_customer->id;
        $view = view('admin.pages.people.customer.updatelist', compact('customers', 'customer_id'))->render();
        return response()->json(['html' => $view]);
    }

    public function editStoreFromSale(request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $customer = Reseller::with('customer_address', 'customer_address.division', 'customer_address.district', 'customer_address.area')
                ->findOrFail($id);
            $districts = District::orderBy('district_name', 'ASC')->get();

            $view = view('admin.pages.people.customer.updateformsale', compact('customer', 'districts'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function updateStoreFromSale(Request $request)
    {
        // return $request->all();
        $customer_details = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'district_id' => $request->district_id,
            'area_id' => $request->area_id,
            'zip' => $request->zip,
        ];

        $customerData = [
            // 'company' => $request->company,
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ];

        // $customer->save();


        $customer = Reseller::find($request->id);
        $customer->update($customerData);
        $customer_address = CustomerAddress::where('customer_id', $request->id)->first();
        if ($customer_address) {
            CustomerAddress::where('customer_id', $request->id)->update($customer_details);
        } else {
            $customer->customer_address()->create($customer_details);
        }
        $customers = Reseller::where('status', 1)->get();
        $customer_id = $request->id;
        $view = view('admin.pages.people.customer.updatelist', compact('customers', 'customer_id'))->render();
        return response()->json(['html' => $view]);
    }
    
    public function storeFromPos(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required|unique:customers',
        ]);
        $customer_details = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address
        ];

        $customerData = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make('12345'),
        ];

        $created_customer = Reseller::create($customerData);
        $customer_id = $created_customer->id;
        $created_customer->customer_address()->create($customer_details);

        $customers = Reseller::orderBy('id', 'DESC')->get();

        $view = view('admin.pages.people.customer.updatelist', compact('customers', 'customer_id'))->render();
        return response()->json(['html' => $view]);
    }
    
    public function editStoreFromPos(request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $customer = Reseller::with('customer_address', 'customer_address.division', 'customer_address.district', 'customer_address.area')
                ->findOrFail($id);
            $districts = District::orderBy('district_name', 'ASC')->get();

            $view = view('admin.pages.people.customer.updateformsale', compact('customer', 'districts'))->render();
            return response()->json(['html' => $view]);
        }
    }
    public function salesPDF(Request $request, $id)
    {

        $data['sales'] =  ProductOrder::where('customer_id', $id)
            ->with('warehouse', 'user')->get();

        // return $data['sales'][0]->name;
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.people.customer.salesPDF', $data);
        return $pdf->download('Customer-Sales-Report.pdf');
        // return view('admin.pages.people.customer.all-details', compact('data', 'customer'));
    }

    public function salesXLXS(Request $request, $id)
    {
        $data['sales'] =  ProductOrder::where('customer_id', $id)
            ->with('warehouse', 'user')->get();

        $exl = Excel::download(new CustomerSalesReportExport($data), 'Customer-Sales-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function returnPDF(Request $request, $id)
    {
        $data['return'] = ProductReturn::where('customer_id', $id)
            ->with('order', 'warehouse')->get();

        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.people.customer.returnPDF', $data);
        return $pdf->download('Customer-Sales-Report.pdf');
    }

    public function returnXLXS(Request $request, $id)
    {
        $data['return'] = ProductReturn::where('customer_id', $id)
            ->with('order', 'warehouse')->get();

        $exl = Excel::download(new CustomerReturnReportExport($data), 'Customer-Return-Report.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function balancePDF(Request $request, $id)
    {

        $data['customer_payment'] = ProductOrder::where('customer_id', $id)
            ->with(['product_return' => function ($q) {
                $q->groupBy('order_id')
                    ->selectRaw('*, sum(total_amount) as order_return_amount');
            }, 'customer_payment' => function ($q) {
                $q->groupBy('sales_id')
                    ->selectRaw('*, sum(amount) as order_payment_amount');
            }])->get();
        $data['return_without_order_id'] = ProductReturn::with('product_return_item')->where('customer_id', $id)
            ->where('order_id', NULL)->get();

        $data['payment_without_order_id'] = CustomerPayment::where('customer_id', $id)
            ->where('sales_id', NULL)->get();

        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.people.customer.balancePDF', $data);
        return $pdf->download('Customer-Balance-Report.pdf');
    }

    public function balanceXLXS(Request $request, $id)
    {
        $data['customer_payment'] = ProductOrder::where('customer_id', $id)
            ->with(['product_return' => function ($q) {
                $q->groupBy('order_id')
                    ->selectRaw('*, sum(total_amount) as order_return_amount');
            }, 'customer_payment' => function ($q) {
                $q->groupBy('sales_id')
                    ->selectRaw('*, sum(amount) as order_payment_amount');
            }])->get();
        $data['return_without_order_id'] = ProductReturn::with('product_return_item')->where('customer_id', $id)
            ->where('order_id', NULL)->get();

        $data['payment_without_order_id'] = CustomerPayment::where('customer_id', $id)
            ->where('sales_id', NULL)->get();

        $exl = Excel::download(new CustomerBalanceReportExport($data), 'Customer-Balance-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function getAllCustomersPoints()
    {
        $customerpoints = CustomerPoint::with(['customers', 'product_orders'])->orderBy('id', 'DESC')->get();
        //return $customerpoints;
        $districts = District::orderBy('district_name', 'ASC')->get();
        return view('admin.pages.people.customer.pointslist', compact('customerpoints', 'districts'));
    }


    public function search_people_for_people(Request $request)
    {
        $peoples = [];
        return $search_result = $request->term;


        $peoples = Reseller::select("id", "name", 'phone')
            ->where('status', 1)
            // ->where(function ($query) {
            //     $query->where('product_type', 1)
            //         ->orWhere('product_type', 3);
            // })
            ->where('name', 'LIKE', "%" . $search_result . "%")
            ->orWhere('phone', 'LIKE', "%" . $search_result . "%")
            ->take(20)
            ->get();

        // return ($peoples);
        if (!$peoples->isEmpty()) {
            $total_items = count($peoples);
            foreach ($peoples as $product) {
                $results[] = array('value' => $product->name .'--'.$product->phone, 'data' => $product->id, 'total_item' => $total_items);
            }
            return  response()->json($results);
        } else {
            $msg = "People Not Found!";
            $results[] = array('value' =>  $msg, 'data' => 0, 'total_item' => 0);
            return response()->json($results);
        }
    }
	
	public function reseller_paymentout_list($reseller_id){
		$per_page = \Request::get('per_page') ?: 100;
		$paymentoutlist = ResellerPaymentout::where('reseller_id',$reseller_id)
		->orderBy('id', 'DESC')
        ->paginate($per_page);
		return view('admin.pages.people.reseller.paymentoutlist', compact('paymentoutlist','reseller_id'));
	}
	
    
    // public function resellerPDF(Request $request, $id)
    // {
    //     // Fetch data
    //     $paymentoutlist = ResellerPaymentout::where('id', $id)->get();

    //         // dd($paymentoutlist);
    //     // Generate PDF
    //     $pdf = Pdf::loadView('admin.pages.people.reseller.paymentoutlistPDF', ['paymentoutlist' => $paymentoutlist]);

    //     // Download PDF
    //     return $pdf->download('Reseller-Paymentout-Report.pdf');
    // }

    // public function resellerPDF(Request $request, $id)
    // {
    //     // Fetch the specific Reseller Payment Out
    //     $paymentoutlist = ResellerPaymentout::find($id);

    //     if (!$paymentoutlist) {
    //         return back()->with('error', 'No payment record found.');
    //     }

    //     // Find invoice that matches both reseller_id and payment_id
    //     $invoice = ResellerInvoice::where('reseller_id', $paymentoutlist->reseller_id)
    //                             ->first();

    //     if (!$invoice) {
    //         return back()->with('error', 'No invoice found for this reseller.');
    //     }

    //     // Ensure sale_ids is not null
    //     $sale_ids = isset($invoice->sale_ids) ? explode(',', $invoice->sale_ids) : [];

    //     if (empty($sale_ids)) {
    //         return back()->with('error', 'No sales records found for this invoice.');
    //     }

    //     // Fetch orders using sale_ids
    //     $orders = ProductOrder::with(['warehouse', 'order_items'])->whereIn('id', $sale_ids)->get();

    //     // Generate PDF
    //     $pdf = Pdf::loadView('admin.pages.people.reseller.paymentoutlistPDF', [
    //         'paymentoutlist' => $paymentoutlist,
    //         'invoice' => $invoice,
    //         'orders' => $orders,
    //     ]);

    //     return $pdf->download('Reseller-Paymentout-Report.pdf');
    // }


    public function resellerPDF(Request $request, $id)
    {
        $paymentoutlist = ResellerPaymentout::find($id);
     
        // Fetch the specific Reseller Payment Out entry
        

        if (!$paymentoutlist) {
            return back()->with('error', 'No payment record found.');
        }

        // Find the correct invoice for this reseller's payment
        $invoice = ResellerInvoice::where('reseller_id', $paymentoutlist->reseller_id)
                                ->first();

        if (!$invoice) {
            return back()->with('error', 'No invoice found for this reseller.');
        }

        // Ensure sale_ids is not null and explode them into an array
        $sale_ids = isset($invoice->sale_ids) ? explode(',', $invoice->sale_ids) : [];

        if (empty($sale_ids)) {
            return back()->with('error', 'No sales records found for this invoice.');
        }

        // Fetch only the orders related to the sale_ids
        $orders = ProductOrder::with(['warehouse', 'order_items'])
                            ->whereIn('id', $sale_ids)
                            ->get();

        // Generate the PDF for the specific payment ID
        $pdf = Pdf::loadView('admin.pages.people.reseller.paymentoutlistPDF', [
            'paymentoutlist' => $paymentoutlist,
            'invoice' => $invoice,
            'orders' => $orders,
        ]);
        return view('admin.pages.people.reseller.paymentoutlistPDF',compact('paymentoutlist','orders'));
        return $pdf->download("Reseller-Paymentout-Report-{$paymentoutlist->id}.pdf");
    }




    // public function resellerXLXS(Request $request, $id)
    // {

        
    //     $paymentoutlist = ResellerPaymentout::where('id', $id)
    //     ->get();

    //     // dd($paymentoutlist);
    //     $exl = Excel::download(new ResellerpaymentOutListReportExport($paymentoutlist), 'Reseller-Paymentout-Report.xlsx');
    //     ob_end_clean();
    //     return $exl;
    // }
    
    public function resellerXLXS(Request $request, $id)
    {
        $paymentoutlist = ResellerPaymentout::where('id', $id)
            ->get();

        return Excel::download(new ResellerpaymentOutListReportExport($paymentoutlist), 'Reseller-Paymentout-Report.xlsx');
    }

	public function reseller_paymentout_create($reseller_id){
		$per_page = \Request::get('per_page') ?: 100;
		$paymentoutlist=ResellerPaymentout::where('reseller_id',$reseller_id)
		->orderBy('id', 'DESC')
        ->paginate($per_page);
        $reseller_payment_info=PaymentInfo::where('reseller_id',$reseller_id)->first();
		$reseller_sales=  ProductOrder::where('reseller_id', $reseller_id)->where('reseller_payment_status', 0)
            ->with('warehouse', 'user')->get();
		return view('admin.pages.people.reseller.paymentoutcreate', compact('paymentoutlist','reseller_id','reseller_sales','reseller_payment_info'));
	}
		


	public function reseller_paymentout_store(Request $request)
    {

        //return $request->all();
      
        
		 $this->validate($request, [
            'payment_number' => 'required',
            'amount' => 'required'
        ]);
        $paymentOuts_data= [
            'payment_number' => $request->payment_number,
            'reseller_id' => $request->reseller_id,
            'date' => $request->date,
            'amount' => $request->amount,
            'payment_by' => $request->payment_by,
            'payment_info' => $request->payment_info,
            'status' => $request->status,
        ];
       
        // return $paymentOuts_data;
       

        $created_paymentout = ResellerPaymentout::create($paymentOuts_data);
        $paymentout_id=$created_paymentout->id;
        foreach($request->order_id as $value=>$order_id){
            if(isset($request->order_check_box[$value]) && $request->order_check_box[$value]=='on'){
                $reseller_paymetns_data= [
                    'reseller_id' => $request->reseller_id,
                    'sales_id' => $order_id,
                    'date' => $request->date,
                    'reseller_paymentout_id' => $paymentout_id,
                    'amount' => $request->profit[$value],
                    'status' => 1,
                ];
               $reseller_payment=ResellerPayment::create($reseller_paymetns_data);

                $orders_payments=[
                    'reseller_payment_status'=>1
                ];
                ProductOrder::where('id',$order_id)->update($orders_payments);
            }
        }
        return redirect()->route('admin.reseller.paymentout_list',$request->reseller_id)->with('success', 'Payment Out Added Successfully');
	}





    //invoice all method start
    public function reseller_invoice_list($reseller_id){    
 
        $per_page = \Request::get('per_page') ?: 100;
		$reseller_info=Reseller::where('id',$reseller_id)->first();
        $invoices = ResellerInvoice::where('reseller_id', $reseller_id)
        ->with('reseller', 'resellerStore')  // Eager load both reseller and resellerStore
        ->orderBy('id', 'DESC')
        ->paginate($per_page);
    
        
        return view('admin.pages.people.reseller.indexInvoice', compact('invoices','reseller_id','reseller_info'));
    }

	public function reseller_create_invoice($reseller_id){
		$per_page = \Request::get('per_page') ?: 100;
		$paymentoutlist=ResellerPaymentout::where('reseller_id',$reseller_id)
		->orderBy('id', 'DESC')
        ->paginate($per_page);
		$startDate = Carbon::now()->subDays(5)->startOfDay(); // 5 days ago, start of the day
		$endDate = Carbon::now()->endOfDay(); // Today, end of the day
        $reseller_payment_info=PaymentInfo::where('reseller_id',$reseller_id)->first();
		$reseller_sales=  ProductOrder::where('reseller_id', $reseller_id)->where('reseller_payment_status', 0)
			->when(true, function ($query) use ($startDate, $endDate) {
				$query->whereBetween('created_at', [$startDate, $endDate]);
			})
            ->with('warehouse', 'user')->get();
		return view('admin.pages.people.reseller.createinvoice', compact('paymentoutlist','reseller_id','reseller_sales','reseller_payment_info'));
	}
   
    public function sales_show_date_wise(Request $request,$reseller_id){
		$per_page = \Request::get('per_page') ?: 100;
		$startDate = $request->startDate.' 00:00:00'; // 5 days ago, start of the day
		$endDate = $request->endDate.' 23:59:59'; // Today, end of the day
		$reseller_sales=  ProductOrder::where('reseller_id', $reseller_id)->where('reseller_payment_status', 0)
			->when(true, function ($query) use ($startDate, $endDate) {
				$query->whereBetween('created_at', [$startDate, $endDate]);
			})
            ->with('warehouse', 'user')->get();
		$view = view('admin.pages.people.reseller.reseller-details-date-wise', compact('reseller_id','reseller_sales',))->render();
        return response()->json(['html' => $view]);
	}
    

    /*public function reseller_store_invoice(Request $request)
    {

        // return $request->all();

        $this->validate($request, [
            'reseller_id' => 'required',
        ]);
        $invoices_data= [
            'reseller_id' => $request->reseller_id,
            'date' => Carbon::today()->toDateString(),
        ];
        // return   $invoices_data;

        $created_invoice = ResellerInvoice::create($invoices_data);
        $paymentout_id=$created_invoice->id;
        foreach($request->order_id as $value=>$order_id){
            if(isset($request->order_check_box[$value]) && $request->order_check_box[$value]=='on'){
                $invoices_data= [
                    'reseller_id' => $request->reseller_id,
                    'sale_ids' => $order_id,
                    'date' => Carbon::today()->toDateString(),
                    // 'reseller_paymentout_id' => $paymentout_id,
                ];
                $reseller_payment= ResellerInvoice::create($invoices_data);

                
            }
        }
        return redirect()->route('admin.reseller.invoice_list',$request->reseller_id)->with('success', 'Invoice Added Successfully');
    }*/
	
	public function reseller_store_invoice(Request $request)
    {
        // Validate the request
        $this->validate($request, [
            'reseller_id' => 'required',
        ]);

        // Get all selected order IDs from the checkboxes
        $selected_order_ids = collect($request->order_check_box)
            ->filter(fn($value) => $value === 'on') // Filter only checked boxes
            ->keys() // Get the keys (order IDs)
            ->implode(','); // Convert to a comma-separated string
		
		// Prepare the payment data
        $payment_data = [
            'reseller_id' => $request->reseller_id,
            'sale_ids' => $selected_order_ids, // Store the comma-separated order IDs
            'date' => Carbon::today()->toDateString(),
        ];
		
		// Create the reseller payment entry
        ResellerInvoice::create($payment_data);
		
		// Redirect back with success message
        return redirect()->route('admin.reseller.invoice_list', $request->reseller_id)
                        ->with('success', 'Invoice Added Successfully');
	}
    

    public function reseller_invoice_details(Request $request, $id)
    {
        // $invoice = ResellerInvoice::with(['reseller', 'resellerStore', 'user'])
        // ->find($id);
        $invoice = ResellerInvoice::with(['order.warehouse', 'order.items'])->find($id);
        // dd($invoice);
        
        return view('admin.pages.people.reseller.invoice-details', compact('invoice'));
    }
    
   public function reseller_invoice_show(Request $request, $id)
	{
		$orderDetails = []; // Initialize an empty array

		// Fetch the specific ResellerInvoice by its ID
		$invoice = ResellerInvoice::with(['reseller', 'resellerStore', 'user'])
			->find($id);

		if (!$invoice) {
			return response()->json(['html' => '<p>Invoice not found.</p>']);
		}

		$sale_ids = $invoice->sale_ids = explode(',', $invoice->sale_ids);

		foreach ($sale_ids as $orders_ids) {
			// Fetch order details and convert the collection to an array
			$orderDetails_data = ProductOrderItem::where('product_order_id', $orders_ids)->get()->toArray();

			// Merge the arrays
			$orderDetails = array_merge($orderDetails, $orderDetails_data);
		}

		//return response()->json($orderDetails); // Return the result as JSON

    
        // Render the modal view with invoice details
        $view = view('admin.pages.people.reseller.show-modal', compact('invoice','orderDetails'))->render();
        return response()->json(['html' => $view]);
    }
    
    
    public function reseller_invoice_print(Request $request, $id)
    {
        $orderDetails = [];
        $invoice = ResellerInvoice::with(['reseller', 'resellerStore', 'user'])
        ->find($id);

        $sale_ids = $invoice->sale_ids = explode(',', $invoice->sale_ids);

		foreach ($sale_ids as $orders_ids) {
		
			$orderDetails_data = ProductOrderItem::where('product_order_id', $orders_ids)->get()->toArray();

			$orderDetails = array_merge($orderDetails, $orderDetails_data);
		}
        
        $pdf = PDF::loadView('admin.pages.people.reseller.invoice-print', compact('invoice','orderDetails','sale_ids'));
        return $pdf->stream('invoice.pdf'); 
    }

    
}