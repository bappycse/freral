<?php

namespace App\Http\Controllers;

use App\Exports\CustomerBalanceReportExport;
use App\Exports\CustomerReturnReportExport;
use App\Exports\CustomerSalesReportExport;
use App\Models\Area;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\CustomerPayment;
use App\Models\CustomerPoint;
use App\Models\District;
use App\Models\Division;
use App\Models\ProductOrder;
use App\Models\ProductReturn;
use App\Models\Quotation;
use App\Models\Warehouse;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\ProductOrderItem;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use PDF;

class CustomerController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:customers-list|customers-create|customers-edit|customers-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:customers-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:customers-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:customers-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 100;

        $customers_query = Customer::query();

        if ($request->customer_id) {
            $customers_query->where('id',  $request->customer_id);
        }
        if ($request->name && $request->customer_id == null) {
            $customers_query->where('name', 'LIKE', '%' . $request->name . '%');
        }
        if ($request->email) {
            $customers_query->where('email', $request->email);
        }
        if ($request->phone) {
            $customers_query->where('phone', $request->phone);
        }

        $customers = $customers_query->orderBy('id', 'DESC')
            ->paginate($per_page)
            ->withQueryString();

        $districts = District::orderBy('district_name', 'ASC')->get();

        return view('admin.pages.people.customer.index', compact('customers', 'districts'));
    }

    // public function getDistrictsByDivision(Request $request){
    //     $data=$request->all();
    //     $districts=DB::table('districts')
    //     ->where('districts.division_id','=',$data['division'])
    //     ->select('id','district_name')
    //     ->get();
    //     return Response::json($districts);
    // }


    public function create()
    {
        //
    }


    public function store(Request $request, Customer $customer)
    {
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required|unique:customers',
            'address' => 'required',
            'district_id' => 'required',
            'area_id' => 'required',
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

        $created_customer = Customer::create($customerData);
        $created_customer->customer_address()->create($customer_details);
        return redirect()->route('admin.customers.index')->with('success', 'Customer Added Successfully');
    }


    public function show(Request $request, $id)
    {
        $result = Customer::with('customer_address', 'customer_address.division', 'customer_address.district', 'customer_address.area')
            ->findOrFail($request->id);
        $customer_point_earn = CustomerPoint::where('customer_id', $request->id)->sum('earned_point');
        $customer_point_use = CustomerPoint::where('customer_id', $request->id)->sum('used_point');
        //return $customer_point;

        $view = view('admin.pages.people.customer.customer-details', compact('result', 'customer_point_earn', 'customer_point_use'))->render();
        return response()->json(['html' => $view]);
    }

    public function edit(request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $customer = Customer::with('customer_address', 'customer_address.division', 'customer_address.district', 'customer_address.area')
                ->findOrFail($id);
            $districts = District::orderBy('district_name', 'ASC')->get();

            $view = view('admin.pages.people.customer.updateform', compact('customer', 'districts'))->render();
            return response()->json(['html' => $view]);
        }
    }


    public function update(Request $request, $id)
    {
        // return $request->all();
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required|unique:customers,phone,' . $id,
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
        ];

        // $customer->save();

        $customer = Customer::find($id);
        $customer->update($customerData);
        $customer_address = CustomerAddress::where('customer_id', $id)->first();
        if ($customer_address) {
            CustomerAddress::where('customer_id', $id)->update($customer_details);
        } else {
            $customer->customer_address()->create($customer_details);
        }
        return redirect()->route('admin.customers.index')->with('info', 'Customer Updated Successfully!');
    }

    public function destroy($id)
    {
        // $customer = Customer::findOrFail($id);
        $customer_payment = CustomerPayment::where('customer_id', $id)->first();
        $sale = ProductOrder::where('customer_id', $id)->first();
        if ($sale || $customer_payment) {
            return redirect()->back()->with('error', 'Action failed! customer have sales!');
        } else {
            Customer::destroy($id);
            return redirect()->back()->with('error', 'Customer Deleted successfully!');
        }
    }
    public function activeInactive(Request $request)
    {
        $this->validate($request, [
            'status' => 'required'
        ]);
        Customer::findOrFail($request->customer_id)->update(array('status' => $request->status));
        return redirect()->back()
            ->with('info', 'Customer Status change successfully');
    }
    public function getAllDetails(Request $request, $id)
    {
        $customer = Customer::find($id);

        $data['sales'] = ProductOrder::where('customer_id', $id)
            ->with(['product_return' => function ($q) {
                $q->groupBy('order_id')
                    ->selectRaw('*, sum(total_amount) as order_return_amount');
            }, 'customer_payment' => function ($q) {
                $q->groupBy('sales_id')
                    ->selectRaw('*, sum(amount) as order_payment_amount');
            }, 'warehouse', 'user'])->get();

        $data['return_without_order_id'] = ProductReturn::with('product_return_item')->where('customer_id', $id)
            ->where('order_id', NULL)->where('deleted_at',null)->get();

        $data['payment_without_order_id'] = CustomerPayment::where('customer_id', $id)->where('deleted_at',null)
            ->where('sales_id', NULL)->get();

        // $data['total_amount'] = ProductOrder::where('customer_id', $id)->sum('grand_total');
        $data['total_return_amount'] = ProductReturn::where('customer_id', $id)->where('deleted_at',null)->sum('total_amount');
        $data['total_payment_amount'] = CustomerPayment::where('customer_id', $id)->where('deleted_at',null)->sum('amount');

        // $data['total_sales'] = ProductOrder::where('customer_id', $id)->count('customer_id');
        $data['total_quotations'] = Quotation::where('customer_id', $id)->count('customer_id');
        $data['total_return'] = ProductReturn::where('customer_id', $id)->where('deleted_at',null)->count('customer_id');
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();

        // $data['sales'] =   $data['customer_payment'];
        // $data['sales'] =  ProductOrder::where('customer_id', $id)
        // ->with('warehouse', 'user')->get();
        $data['total_amount'] =  $data['sales']->where('order_status', '!=', 0)->sum('grand_total');
        $data['total_sales'] =  $data['sales']->where('order_status', '!=', 0)->count('customer_id');

        $data['return'] = ProductReturn::where('customer_id', $id)
            ->where('deleted_at',null)->with('order', 'warehouse')->get();
        return view('admin.pages.people.customer.all-details', compact('data', 'customer'));
    }

    public function salesReport(Request $request)
    {
        $customer = Customer::find($request->customer_id);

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
            ->with('warehouse', 'user')
            ->withFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->order_status
            )->get();

        $data['return'] = ProductReturn::where('customer_id', $request->customer_id)
            ->with('order', 'warehouse')->get();

        return view('admin.pages.people.customer.all-details', compact('data', 'customer'));
    }

    public function returnReport(Request $request)
    {
        $customer = Customer::find($request->customer_id);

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
        $created_customer = Customer::create($customerData);
        $created_customer->customer_address()->create($customer_details);
        // return response()->json($created_customer->id);
        $customers = Customer::orderBy('id', 'DESC')->get();
        $customer_id = $created_customer->id;
        $view = view('admin.pages.people.customer.updatelist', compact('customers', 'customer_id'))->render();
        return response()->json(['html' => $view]);
    }

    public function editStoreFromSale(request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $customer = Customer::with('customer_address', 'customer_address.division', 'customer_address.district', 'customer_address.area')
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


        $customer = Customer::find($request->id);
        $customer->update($customerData);
        $customer_address = CustomerAddress::where('customer_id', $request->id)->first();
        if ($customer_address) {
            CustomerAddress::where('customer_id', $request->id)->update($customer_details);
        } else {
            $customer->customer_address()->create($customer_details);
        }
        $customers = Customer::where('status', 1)->get();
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

        $created_customer = Customer::create($customerData);
        $customer_id = $created_customer->id;
        $created_customer->customer_address()->create($customer_details);

        $customers = Customer::orderBy('id', 'DESC')->get();

        $view = view('admin.pages.people.customer.updatelist', compact('customers', 'customer_id'))->render();
        return response()->json(['html' => $view]);
    }
    public function editStoreFromPos(request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $customer = Customer::with('customer_address', 'customer_address.division', 'customer_address.district', 'customer_address.area')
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


    public function search_people_for_customer(Request $request)
    {
        $peoples = [];
        $search_result = $request->term;


        $peoples = Customer::select("id", "name", 'phone')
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
	
	 public function getProductReport(Request $request, $id)
    {
        $categories = Category::orderby('name', 'ASC')->get();
        $warehouse = Warehouse::orderby('name', 'ASC')->get();
        $brand = Brand::orderby('brand_name', 'ASC')->get();
		$start_date=$request->start_date ?? '2023-01-01';
		$end_date=$request->end_date ?? Carbon::today()->toDateString();
        // return $request->all();
        $per_page = \Request::get('per_page') ?: 100;
		
		$customer = Customer::find($id);
      
        $keyword = $request->keyword;
		$per_page = \Request::get('per_page') ?: 100;
		if($keyword!=''){
			$data= ProductOrderItem::whereHas('order', function ($query) use ($id, $start_date, $end_date) {
				$query->where('order_status', '!=', 0) // Exclude canceled orders
					  ->where('customer_id', $id) // Filter by customer_id
					  ->whereBetween('order_date', [$start_date, $end_date]); // Filter by date range
			})
			->select('product_name', 'product_sku', 'product_id', \DB::raw('SUM(quantity) as total_quantity'))
			->where('product_name','like',"%$keyword%")
			->where('quantity','>',0)
			->groupBy('product_order_id', 'product_id') // Ensure correct grouping
			->orderByDesc('total_quantity') // Order by total quantity in descending order
			->paginate($per_page);
		}elseif($request->product_id!=''){
			$data= ProductOrderItem::whereHas('order', function ($query) use ($id, $start_date, $end_date) {
				$query->where('order_status', '!=', 0) // Exclude canceled orders
					  ->where('customer_id', $id) // Filter by customer_id
					  ->whereBetween('order_date', [$start_date, $end_date]); // Filter by date range
			})
			->select('product_name', 'product_sku', 'product_id', \DB::raw('SUM(quantity) as total_quantity'))
			->where('product_id',$request->product_id)
			->where('quantity','>',0)
			->groupBy('product_order_id', 'product_id') // Ensure correct grouping
			->orderByDesc('total_quantity') // Order by total quantity in descending order
			->paginate($per_page);
		}else{
			$data= ProductOrderItem::whereHas('order', function ($query) use ($id, $start_date, $end_date) {
				$query->where('order_status', '!=', 0) // Exclude canceled orders
					  ->where('customer_id', $id) // Filter by customer_id
					  ->whereBetween('order_date', [$start_date, $end_date]); // Filter by date range
			})
			->select('product_name', 'product_sku', 'product_id', \DB::raw('SUM(quantity) as total_quantity'))
			->where('quantity','>',0)
			->groupBy('product_order_id', 'product_id') // Ensure correct grouping
			->orderByDesc('total_quantity') // Order by total quantity in descending order
			->paginate($per_page);
		}
		

        $search_data = [
            'start_date' => $request->start_date ?? Carbon::yesterday()->toDateString(),
            'end_date' => $request->end_date ?? Carbon::today()->toDateString(),
            'warehouse_id' => $request->warehouse_id ?? '',
            //'brand_id' => $request->brand_id ?? '',
            //'category_id' => $request->category_id ?? '',
            'product_id' => $request->product_id ?? '',
        ];
		//return $data;
        //$request->session()->put('product_report_search',  $search_data);
        return view('admin.pages.people.customer.product-report', compact('data', 'categories', 'warehouse', 'brand','customer','keyword'));
    }

}