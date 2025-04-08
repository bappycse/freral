<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\ProductOrder;
use Codeboxr\RedxCourier\Facade\RedxCourier;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

class RedxController extends Controller
{
    public function create_new_parcel($id)
    {
        //    return $areaLists =RedxCourier::area()->list()->areas;
        $districts = District::orderBy('district_name', 'ASC')->get();

        $productOrder = ProductOrder::with('division', 'district', 'area')->find($id);
        return view('admin.pages.redx.create', compact('districts', 'productOrder'));
    }
    public function parcel_store(Request $request)
    {
        // return RedxCourier::store()->list();
        // $storeId=399245;
        // return RedxCourier::store()->storeDetails($storeId);
        // return $request->all();
        
        $order_id = $request->order_id;
        $productOrder = ProductOrder::with('order_items.product')->find($order_id);

  


     

        $parcel_details_json = $productOrder->order_items->map(function ($item) {
            return [
                'name' => $item->product->name,
                // 'category' => $item->product->sku, // Assuming category is a property of the product
                'sku' => $item->product->sku,
                'price' => $item->price,
                'quantity' => $item->quantity,
            ];
        });

        // return response()->json($parcel_details_json);


        $data = [
            "customer_name"          => $productOrder->name,
            //"customer_name"          => "test_delebery",
            "customer_phone"         => $productOrder->phone,
            "delivery_area"          => $request->delivery_area, // delivery area name
            "delivery_area_id"       => $request->delivery_area_id, // area id
            "customer_address"       => $productOrder->address,
            "merchant_invoice_id"    => "$productOrder->id",
            "cash_collection_amount" => $request->cash_collection_amount,
            "parcel_weight"          => $request->parcel_weight, //parcel weight in gram
            "instruction"            => $request->instruction,
            "value"                  => $request->cash_value, //compensation amount
            // "pickup_store_id"        => "1", // store id
            "parcel_details_json"    => $parcel_details_json,

           
        ];

        // return $data;

        $response = RedxCourier::order()->create($data);
       // return redirect()->back()->withSuccess("parcel has been created Successfully");
	   return redirect()->route("admin.sales.index")->withSuccess("Parcel has been Send RedX Successfully");
        return $response;
    }

   /* public function getAreasByDistrict($districtName)
    {
        // return  RedxCourier::area()->listByDistrict($districtName)->areas;
        $areasObject = RedxCourier::area()->listByDistrict($districtName)->areas;

        // Convert the stdClass object to an array
        $areasArray = json_decode(json_encode($areasObject), true);
    
        // Convert the array to a collection and sort by the 'name' key
        $sortedAreas = collect($areasArray)->sortBy('name')->values()->all();
    
        return $sortedAreas;
    }*/
	public function getAreasByDistrict($districtName)
	{
		$areas = RedxCourier::area()->list()->areas;

		$filteredAreas = collect($areas)
			->filter(function ($area) use ($districtName) {
				return strtolower($area->district_name) === strtolower($districtName);
			})
			->sortBy('name')
			->values()
			->all();

		return $filteredAreas;
	}
}
