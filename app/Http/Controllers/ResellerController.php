<?php

namespace App\Http\Controllers;

use App\Exports\CustomerBalanceReportExport;
use App\Exports\CustomerReturnReportExport;
use App\Exports\CustomerSalesReportExport;
use App\Models\Area;
use App\Models\Reseller;
use App\Models\CustomerAddress;
use App\Models\ResellerPayment;
use App\Models\ResellerStores;
use App\Models\CustomerPoint;
use App\Models\District;
use App\Models\Division;
use App\Models\ProductOrder;
use App\Models\ProductReturn;
use App\Models\Quotation;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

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
            'nid_no' => $request->address,
            
        ];
		
		$created_reseller = Reseller::create($reseller_details);
		$reseller_id=$created_reseller->d;
		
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

        
		
		$created_reseller = ResellerStores::create($reseller_store_details);
		
        return redirect()->route('admin.resellers.index')->with('success', 'Customer Added Successfully');
    }


    public function show(Request $request, $id)
    {
        $result = Reseller::with('reseller_store', 'reseller_store.division', 'reseller_store.district')
            ->findOrFail($request->id);
        //$customer_point_earn = CustomerPoint::where('customer_id', $request->id)->sum('earned_point');
        //$customer_point_use = CustomerPoint::where('customer_id', $request->id)->sum('used_point');
        //return $customer_point;

        $view = view('admin.pages.people.reseller.reseller-details', compact('result'))->render();
        return response()->json(['html' => $view]);
    }

    public function edit(request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $reseller = Reseller::with('reseller_store', 'reseller_store.division', 'reseller_store.district')
                ->findOrFail($id);
            $districts = District::orderBy('district_name', 'ASC')->get();

            $view = view('admin.pages.people.reseller.updateform', compact('reseller', 'districts'))->render();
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

        $customer = Reseller::find($id);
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
        Reseller::findOrFail($request->customer_id)->update(array('status' => $request->status));
        return redirect()->back()
            ->with('info', 'Customer Status change successfully');
    }
    public function getAllDetails(Request $request, $id)
    {
        $customer = Reseller::find($id);

        $data['sales'] = ProductOrder::where('customer_id', $id)
            ->with(['product_return' => function ($q) {
                $q->groupBy('order_id')
                    ->selectRaw('*, sum(total_amount) as order_return_amount');
            }, 'customer_payment' => function ($q) {
                $q->groupBy('sales_id')
                    ->selectRaw('*, sum(amount) as order_payment_amount');
            }, 'warehouse', 'user'])->get();

        $data['return_without_order_id'] = ProductReturn::with('product_return_item')->where('customer_id', $id)
            ->where('order_id', NULL)->get();

        $data['payment_without_order_id'] = CustomerPayment::where('customer_id', $id)
            ->where('sales_id', NULL)->get();

        // $data['total_amount'] = ProductOrder::where('customer_id', $id)->sum('grand_total');
        $data['total_return_amount'] = ProductReturn::where('customer_id', $id)->sum('total_amount');
        $data['total_payment_amount'] = CustomerPayment::where('customer_id', $id)->sum('amount');

        // $data['total_sales'] = ProductOrder::where('customer_id', $id)->count('customer_id');
        $data['total_quotations'] = Quotation::where('customer_id', $id)->count('customer_id');
        $data['total_return'] = ProductReturn::where('customer_id', $id)->count('customer_id');
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();

        // $data['sales'] =   $data['customer_payment'];
        // $data['sales'] =  ProductOrder::where('customer_id', $id)
        // ->with('warehouse', 'user')->get();
        $data['total_amount'] =  $data['sales']->where('order_status', '!=', 0)->sum('grand_total');
        $data['total_sales'] =  $data['sales']->where('order_status', '!=', 0)->count('customer_id');

        $data['return'] = ProductReturn::where('customer_id', $id)
            ->with('order', 'warehouse')->get();
        return view('admin.pages.people.customer.all-details', compact('data', 'customer'));
    }

    public function salesReport(Request $request)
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


    public function search_people_for_customer(Request $request)
    {
        $peoples = [];
        $search_result = $request->term;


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
}
