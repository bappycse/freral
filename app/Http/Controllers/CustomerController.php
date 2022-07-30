<?php

namespace App\Http\Controllers;

use App\Exports\CustomerBalanceReportExport;
use App\Exports\CustomerReturnReportExport;
use App\Exports\CustomerSalesReportExport;
use App\Models\Area;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\CustomerPayment;
use App\Models\District;
use App\Models\Division;
use App\Models\ProductOrder;
use App\Models\ProductReturn;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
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
    public function index()
    {
        $customers = Customer::orderBy('id', 'DESC')->get();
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
            'email' => 'required|email|unique:customers',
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
        $view = view('admin.pages.people.customer.customer-details', compact('result'))->render();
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
        // $this->validate($request, [
        //     'name' => 'required',
        //     'phone' => 'required|unique:customers',
        //     'email' => 'required|email|unique:customers,email,'. $id,
        //     'address' => 'required',
        //     'district_id' => 'required',
        // ]);
        $customer_details = [
            'name' => $request->edit_name,
            'phone' => $request->edit_phone,
            'email' => $request->edit_email,
            'address' => $request->edit_address,
            'district_id' => $request->edit_district_id,
            'area_id' => $request->edit_area_id,
            'zip' => $request->edit_zip,
        ];

        $customerData = [
            'name' => $request->edit_name,
            'phone' => $request->edit_phone,
            'email' => $request->edit_email,
            'password' => Hash::make($request->edit_password),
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
        $customer = Customer::findOrFail($id);
        // if ($warehouse->logo) {
        // 	Storage::delete('public/images/brand/' . $warehouse->logo);
        // }
        Customer::destroy($id);
        return redirect()->back()->with('error', 'Customer Deleted successfully!');
    }

    public function getAllDetails($id)
    {

        $customer = Customer::with(['customer_payment', 'product_orders' => function ($q) {
            $q->with(['order_items', 'warehouse', 'product_returns' => function ($q) {
                $q->with('product_return_item', 'order');
            }]);
        }])->find($id);

        $data['customer_payment'] = CustomerPayment::where('customer_id', $id)
            ->with(['order' => function ($q) {
                $q->with('product_returns');
            }])->get();
        $data['return_without_order_id'] = ProductReturn::with('product_return_item')->where('customer_id', $id)
            ->where('order_id', NULL)->get();
        $data['total_amount'] = ProductOrder::where('customer_id', $id)->sum('grand_total');
        $data['total_return_amount'] = ProductReturn::where('customer_id', $id)->sum('total_amount');
        $data['total_payment_amount'] = CustomerPayment::where('customer_id', $id)->sum('amount');

        $data['total_sales'] = ProductOrder::where('customer_id', $id)->count('customer_id');
        $data['total_return'] = ProductReturn::where('customer_id', $id)->count('customer_id');
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();

        $data['sales'] = $customer->product_orders;
        $data['return'] = $customer->product_returns;
        return view('admin.pages.people.customer.all-details', compact('data', 'customer'));
    }

    public function salesReport(Request $request)
    {
        $customer = Customer::with(['customer_payment', 'product_orders' => function ($q) use ($request) {
            $q->with(['order_items', 'warehouse', 'product_returns' => function ($q) {
                $q->with('product_return_item', 'order');
            }])
                ->withFilters(
                    $request->start_date,
                    $request->end_date,
                    $request->warehouse_id,
                    $request->order_status
                );
        }])->find($request->customer_id);

        $data['customer_payment'] = CustomerPayment::where('customer_id', $request->customer_id)
            ->with(['order' => function ($q) {
                $q->with('product_returns');
            }])->get();

        $data['return_without_order_id'] = ProductReturn::with('product_return_item')->where('customer_id', $request->customer_id)
            ->where('order_id', NULL)->get();
        $data['total_amount'] = ProductOrder::where('customer_id', $request->customer_id)->sum('grand_total');
        $data['total_return_amount'] = ProductReturn::where('customer_id', $request->customer_id)->sum('total_amount');
        $data['total_payment_amount'] = CustomerPayment::where('customer_id', $request->customer_id)->sum('amount');

        $data['total_sales'] = ProductOrder::where('customer_id', $request->customer_id)->count('customer_id');
        $data['total_return'] = ProductReturn::where('customer_id', $request->customer_id)->count('customer_id');
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();

        $data['sales'] = $customer->product_orders;
        $data['return'] = $customer->product_returns;
        return view('admin.pages.people.customer.all-details', compact('data', 'customer'));
    }

    public function returnReport(Request $request)
    {
        $customer = Customer::with(['customer_payment', 'product_orders' => function ($q) {
            $q->with(['order_items', 'warehouse', 'product_returns' => function ($q) {
                $q->with('product_return_item', 'order');
            }]);
        }])->find($request->customer_id);

        $data['customer_payment'] = CustomerPayment::where('customer_id', $request->customer_id)
            ->with(['order' => function ($q) {
                $q->with('product_returns');
            }])->get();

        $data['return_without_order_id'] = ProductReturn::with('product_return_item')->where('customer_id', $request->customer_id)
            ->where('order_id', NULL)->get();
        $data['total_amount'] = ProductOrder::where('customer_id', $request->customer_id)->sum('grand_total');
        $data['total_return_amount'] = ProductReturn::where('customer_id', $request->customer_id)->sum('total_amount');
        $data['total_payment_amount'] = CustomerPayment::where('customer_id', $request->customer_id)->sum('amount');

        $data['total_sales'] = ProductOrder::where('customer_id', $request->customer_id)->count('customer_id');
        $data['total_return'] = ProductReturn::where('customer_id', $request->customer_id)->count('customer_id');
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();

        $data['sales'] = $customer->product_orders;
        $data['return'] =ProductReturn::where('customer_id', $request->customer_id)
        ->with('product_return_item', 'order')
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
            'email' => 'required|email|unique:customers',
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
        $view = view('admin.pages.people.customer.updatelist', compact('customers'))->render();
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

    public function updateStoreFromSale(Request $request, $id)
    {

        $customer_details = [
            'name' => $request->edit_name,
            'phone' => $request->edit_phone,
            'email' => $request->edit_email,
            'address' => $request->edit_address,
            'district_id' => $request->edit_district_id,
            'area_id' => $request->edit_area_id,
            'zip' => $request->edit_zip,
        ];

        $customerData = [
            // 'company' => $request->company,
            'name' => $request->edit_name,
            'phone' => $request->edit_phone,
            'email' => $request->edit_email,
            'password' => Hash::make($request->edit_password),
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
        return redirect()->route('admin.sales.add')->with('info', 'Customer Updated Successfully!');
    }
    public function salesPDF(Request $request, $id)
    {
        
        $customer = Customer::with(['customer_payment', 'product_orders' => function ($q) {
            $q->with(['order_items', 'warehouse', 'product_returns' => function ($q) {
                $q->with('product_return_item','order');
            }]);
        }])->find($id);

        $data['customer_payment'] = CustomerPayment::where('customer_id',$id)
        ->with(['order'=>function($q){
            $q->with('product_returns');
        }])->get();
        $data['return_without_order_id'] = ProductReturn::with('product_return_item')->where('customer_id', $id)
        ->where('order_id', NULL)->get();
        $data['total_amount'] = ProductOrder::where('customer_id', $id)->sum('grand_total');
        $data['total_return_amount'] = ProductReturn::where('customer_id', $id)->sum('total_amount');
        $data['total_payment_amount'] = CustomerPayment::where('customer_id', $id)->sum('amount');

        $data['total_sales'] = ProductOrder::where('customer_id', $id)->count('customer_id');
        $data['total_return'] = ProductReturn::where('customer_id', $id)->count('customer_id');
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();

        $data['sales'] = $customer->product_orders;
        $data['return'] = $customer->product_returns;
        // return $data['sales'][0]->name;
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.people.customer.salesPDF', $data);
        return $pdf->download('Customer-Sales-Report.pdf');
        // return view('admin.pages.people.customer.all-details', compact('data', 'customer'));
    }

    public function salesXLXS(Request $request, $id)
    {
        $customer = Customer::with(['customer_payment', 'product_orders' => function ($q) {
            $q->with(['order_items', 'warehouse', 'product_returns' => function ($q) {
                $q->with('product_return_item','order');
            }]);
        }])->find($id);

        $data['customer_payment'] = CustomerPayment::where('customer_id',$id)
        ->with(['order'=>function($q){
            $q->with('product_returns');
        }])->get();
        $data['return_without_order_id'] = ProductReturn::with('product_return_item')->where('customer_id', $id)
        ->where('order_id', NULL)->get();
        $data['total_amount'] = ProductOrder::where('customer_id', $id)->sum('grand_total');
        $data['total_return_amount'] = ProductReturn::where('customer_id', $id)->sum('total_amount');
        $data['total_payment_amount'] = CustomerPayment::where('customer_id', $id)->sum('amount');

        $data['total_sales'] = ProductOrder::where('customer_id', $id)->count('customer_id');
        $data['total_return'] = ProductReturn::where('customer_id', $id)->count('customer_id');
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();

        $data['sales'] = $customer->product_orders;
        $data['return'] = $customer->product_returns;

        $exl = Excel::download(new CustomerSalesReportExport($data), 'Customer-Sales-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function returnPDF(Request $request, $id)
    {
        $customer = Customer::with(['customer_payment', 'product_orders' => function ($q) {
            $q->with(['order_items', 'warehouse', 'product_returns' => function ($q) {
                $q->with('product_return_item','order');
            }]);
        }])->find($id);

        $data['customer_payment'] = CustomerPayment::where('customer_id',$id)
        ->with(['order'=>function($q){
            $q->with('product_returns');
        }])->get();
        $data['return_without_order_id'] = ProductReturn::with('product_return_item')->where('customer_id', $id)
        ->where('order_id', NULL)->get();
        $data['total_amount'] = ProductOrder::where('customer_id', $id)->sum('grand_total');
        $data['total_return_amount'] = ProductReturn::where('customer_id', $id)->sum('total_amount');
        $data['total_payment_amount'] = CustomerPayment::where('customer_id', $id)->sum('amount');

        $data['total_sales'] = ProductOrder::where('customer_id', $id)->count('customer_id');
        $data['total_return'] = ProductReturn::where('customer_id', $id)->count('customer_id');
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();

        $data['sales'] = $customer->product_orders;
        $data['return'] = $customer->product_returns;
        // return $data['sales'][0]->name;
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.people.customer.returnPDF', $data);
        return $pdf->download('Customer-Sales-Report.pdf');
    }

    public function returnXLXS(Request $request, $id)
    {
        $customer = Customer::with(['customer_payment', 'product_orders' => function ($q) {
            $q->with(['order_items', 'warehouse', 'product_returns' => function ($q) {
                $q->with('product_return_item','order');
            }]);
        }])->find($id);

        $data['customer_payment'] = CustomerPayment::where('customer_id',$id)
        ->with(['order'=>function($q){
            $q->with('product_returns');
        }])->get();
        $data['return_without_order_id'] = ProductReturn::with('product_return_item')->where('customer_id', $id)
        ->where('order_id', NULL)->get();
        $data['total_amount'] = ProductOrder::where('customer_id', $id)->sum('grand_total');
        $data['total_return_amount'] = ProductReturn::where('customer_id', $id)->sum('total_amount');
        $data['total_payment_amount'] = CustomerPayment::where('customer_id', $id)->sum('amount');

        $data['total_sales'] = ProductOrder::where('customer_id', $id)->count('customer_id');
        $data['total_return'] = ProductReturn::where('customer_id', $id)->count('customer_id');
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();

        $data['sales'] = $customer->product_orders;
        $data['return'] = $customer->product_returns;

        $exl = Excel::download(new CustomerReturnReportExport($data), 'Customer-Return-Report.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function balancePDF(Request $request, $id)
    {
        $customer = Customer::with(['customer_payment', 'product_orders' => function ($q) {
            $q->with(['order_items', 'warehouse', 'product_returns' => function ($q) {
                $q->with('product_return_item','order');
            }]);
        }])->find($id);

        $data['customer_payment'] = CustomerPayment::where('customer_id',$id)
        ->with(['order'=>function($q){
            $q->with('product_returns');
        }])->get();
        $data['return_without_order_id'] = ProductReturn::with('product_return_item')->where('customer_id', $id)
        ->where('order_id', NULL)->get();
        $data['total_amount'] = ProductOrder::where('customer_id', $id)->sum('grand_total');
        $data['total_return_amount'] = ProductReturn::where('customer_id', $id)->sum('total_amount');
        $data['total_payment_amount'] = CustomerPayment::where('customer_id', $id)->sum('amount');

        $data['total_sales'] = ProductOrder::where('customer_id', $id)->count('customer_id');
        $data['total_return'] = ProductReturn::where('customer_id', $id)->count('customer_id');
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();

        $data['sales'] = $customer->product_orders;
        $data['return'] = $customer->product_returns;
        // return $data['sales'][0]->name;
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.people.customer.balancePDF', $data);
        return $pdf->download('Customer-Balance-Report.pdf');
    }

    public function balanceXLXS(Request $request, $id)
    {
        $customer = Customer::with(['customer_payment', 'product_orders' => function ($q) {
            $q->with(['order_items', 'warehouse', 'product_returns' => function ($q) {
                $q->with('product_return_item','order');
            }]);
        }])->find($id);

        $data['customer_payment'] = CustomerPayment::where('customer_id',$id)
        ->with(['order'=>function($q){
            $q->with('product_returns');
        }])->get();
        $data['return_without_order_id'] = ProductReturn::with('product_return_item')->where('customer_id', $id)
        ->where('order_id', NULL)->get();
        $data['total_amount'] = ProductOrder::where('customer_id', $id)->sum('grand_total');
        $data['total_return_amount'] = ProductReturn::where('customer_id', $id)->sum('total_amount');
        $data['total_payment_amount'] = CustomerPayment::where('customer_id', $id)->sum('amount');

        $data['total_sales'] = ProductOrder::where('customer_id', $id)->count('customer_id');
        $data['total_return'] = ProductReturn::where('customer_id', $id)->count('customer_id');
        $data['warehouse'] = Warehouse::orderBy('id', "DESC")->get();

        $data['sales'] = $customer->product_orders;
        $data['return'] = $customer->product_returns;

        $exl = Excel::download(new CustomerBalanceReportExport($data), 'Customer-Balance-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
}
