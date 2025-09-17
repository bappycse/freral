<?php

namespace App\Http\Controllers;

use App\Models\Homeoffer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Helper\File;
use Illuminate\Support\Str;
use Carbon\Carbon;

class OfferController extends Controller
{
    use File;

    // function __construct()
    // {
    //     $this->middleware('permission:page-list|page-create|page-edit|page-delete', ['only' => ['index', 'show']]);
    //     $this->middleware('permission:page-create', ['only' => ['create', 'store']]);
    //     $this->middleware('permission:page-edit', ['only' => ['edit', 'update']]);
    //     $this->middleware('permission:page-delete', ['only' => ['destroy']]);
    // }
    public function index()
    {
        $data['offers'] = Homeoffer::where('web_id','!=',0)->get();
        return view('admin.pages.frontend.homeoffer.index', $data);
    }
    public function singleData($id)
    {
        $offer=Homeoffer::find($id);
		$products = Product::select('id','name', 'sku','slug')->with(['productPrices' => function ($query) {
                $query->select('id','product_id', 'warehouse_id','price_2','offer_price_2','offer_start_date_2','offer_end_date_2')->where('warehouse_id', 1)->get();
            }, 'productImages' => function ($query) {
                $query->select('id','product_id', 'web_id','image','large_image','image_thumb','status')->where('web_id', 2);
            }])
			->whereIn('id', explode(',', $offer->product_ids))
			->get();

		$offer->products = $products;
		
		return $data['edit'] = $offer;
		
    }
    public function create()
    {
        return view('admin.pages.frontend.homeoffer.create_or_edit');
    }
    public function store(Request $request)
    {
		//return $request;
        $this->validate($request, [
            'title' => 'required',
            'description' => 'required',
            'price_text' => 'required',
            'button_text' => 'required',
            'start_date_time' => 'required',
            'end_date_time' => 'required',
            'button_link' => 'required',
			'product_id'       => 'required|array|min:1',      // ✅ must have value
			'product_id.*'     => 'required|numeric|distinct'  // optional: validate each ID
        ]);

        if ($file = $request->file('image')) {
            $path = 'homeoffer/p';
            $fileName = $this->file($file, $path, 500, 400);
        }else{
			$fileName='';
		}
		
		$start_date_time = Carbon::parse($request->start_date_time)->format('Y-m-d H:i:s');
		$end_date_time   = Carbon::parse($request->end_date_time)->format('Y-m-d H:i:s');


        $homeoffer = [
            'banner_image' => $fileName,
            'title' => $request->title,
            'description' => $request->description,
            'price_text' => $request->price_text,
            'button_text' => $request->button_text,
            'start_date_time' => $start_date_time,
            'end_date_time' => $end_date_time,
            'button_link' => $request->button_link,
            'product_ids' => implode(',', $request->product_id),
            'web_id' => $request->web_id,
            'status'=>0
        ];
        // return $page;
        Homeoffer::create($homeoffer);
        return redirect()->route('admin.homeoffer')->with('success', 'Data Created successfully!');

    }
    public function edit($id)
    {
        $data['edit'] = $this->singleData($id);
		//return $data;
        return view('admin.pages.frontend.homeoffer.create_or_edit',$data);
    }
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'title' => 'required',
            'description' => 'required',
            'price_text' => 'required',
            'button_text' => 'required',
            'start_date_time' => 'required',
            'end_date_time' => 'required',
            'button_link' => 'required',
			// 'product_id'       => 'required|array|min:1',      // ✅ must have value
			// 'product_id.*'     => 'required|numeric|distinct'  // optional: validate each ID
        ]);

        $fileName = '';
        $oldData = Homeoffer::find($id);

        $fileName = $oldData->banner_image; // default to old image

		if ($file = $request->file('image')) {
			if ($oldData->banner_image && Storage::exists('public/' . $oldData->banner_image)) {
				Storage::delete('public/' . $oldData->banner_image);
			}
			$path = 'homeoffer/p';
			$fileName = $this->file($file, $path, 500, 400);
		}

		$product_id = $request->product_id ? implode(',', $request->product_id) : $oldData->product_ids;

		$homeoffer = [
			'banner_image'   => $fileName,
			'title'          => $request->title,
			'description'    => $request->description,
			'price_text'     => $request->price_text,
			'button_text'    => $request->button_text,
			'start_date_time'=> Carbon::parse($request->start_date_time)->format('Y-m-d H:i:s'),
			'end_date_time'  => Carbon::parse($request->end_date_time)->format('Y-m-d H:i:s'),
			'button_link'    => $request->button_link,
			'product_ids'    => $product_id,
			'web_id'         => $request->web_id
		];

		Homeoffer::where('id', $id)->update($homeoffer);


        return redirect()->route('admin.homeoffer')->with('info', 'Data Updated Successfully!');
    }
    public function delete($id)
    {
        Homeoffer::destroy($id);
        return redirect()->back()->with('error', 'Data Deleted successfully!');
    }

    public function activeInactive(Request $request,$id)
    {
        Homeoffer::findOrFail($id)->update(array('status' =>$request->status));
        return redirect()->back() ->with('info', 'Status change successfully');
    }
}
