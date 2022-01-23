<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Customer;
use App\Models\District;
use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:customers-list|customers-create|customers-edit|customers-delete', ['only' => ['index','store']]);
         $this->middleware('permission:customers-create', ['only' => ['create','store']]);
         $this->middleware('permission:customers-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:customers-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $customers = Customer::orderBy('id','DESC')->get();
        $divisons = Division::orderBy('division_name', 'ASC')->get();
        return view('admin.pages.people.customer.index', compact('customers', 'divisons'));
    }

    // public function getDistrictsByDivision(Request $request){
    //     $data=$request->all();
    //     $districts=DB::table('districts')
    //     ->where('districts.division_id','=',$data['division'])
    //     ->select('id','district_name')
    //     ->get();
    //     return Response::json($districts);
    // }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Customer $customer)
    {
        $this->validate($request, [
            // 'company' => 'required',
            'name' => 'required',
            'phone' => 'required',
            // 'email' => 'required',
            // 'Price Group' => 'required',
            // 'Customer Group' => 'required',
            // 'Vat Number' => 'required',
            // 'GST Number' => 'required',
            // 'Deposit' => 'required',
            // 'Award Points' => 'required',
        ]);
        $customerData = [
            // 'company' => $request->company,
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email, 
            'password' => $request->password,
            // 'address' => $request->address,
        ];

        // $customer->save();

        Customer::create($customerData);
        return redirect()->route('admin.customers.index')->with('success', 'Customer Added Successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
		    $customer = Customer::with('customer_address','customer_address.division','customer_address.district','customer_address.area')->find($id);
            $divisons = Division::orderBy('division_name', 'ASC')->get();

            $view = view('admin.pages.people.customer.updateform', compact('customer','divisons'))->render();
            return response()->json(['html' => $view]);
        }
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
        $this->validate($request, [
            // 'company' => 'required',
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required',
            // 'Price Group' => 'required',
            // 'Customer Group' => 'required',
            // 'Vat Number' => 'required',
            // 'GST Number' => 'required',
            // 'Deposit' => 'required',
            // 'Award Points' => 'required',
        ]);


		$customerData = [
            // 'company' => $request->company,
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email, 
            'password' => $request->password,
            // 'address' => $request->address,
        ];

        Customer::where('id', $id)->update($customerData);
        return redirect()->route('admin.customers.index')->with('info','Customer Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $customer = Customer::find($id);
		// if ($warehouse->logo) {
		// 	Storage::delete('public/images/brand/' . $warehouse->logo);
		// }
        Customer::destroy($id);
        return redirect()->back()->with('error','Customer Deleted successfully!');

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
}
