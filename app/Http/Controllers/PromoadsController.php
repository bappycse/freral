<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\PromoAd;
use App\Helper\File;

class PromoadsController extends Controller
{
    use File;
    function __construct()
    {
         $this->middleware('permission:promo-list|promo-create|promo-edit|promo-delete', ['only' => ['index','show']]);
         $this->middleware('permission:promo-create', ['only' => ['create','store']]);
         $this->middleware('permission:promo-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:promo-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $promoads = PromoAd::where('web_id',1)->orderBy('position_in_row','ASC')->get();
        // return $promoads;
        return view('admin.pages.settings.promoads.index',compact('promoads'));
    }


    public function create()
    {
        //
    }
    public function store(Request $request)
    {
        //
    }
    public function show($id)
    {
        //
    }


    public function edit(Request $request)
    {

        if ($request->ajax()) {
            $id = $request->id;
		    $promoads = PromoAd::findOrFail($id);
            $view = view('admin.pages.settings.promoads.updateform', compact('promoads'))->render();
            return response()->json(['html' => $view]);
        }
    }


    public function update(Request $request, $id)
    {

        $fileName1 = '';
        $fileName2 = '';
        $oldData = PromoAd::find($id);

        if ($file = $request->file('image')) {

            if ($oldData->image) {
                Storage::delete('public' . $oldData->image);
            }

            if ($oldData->id==1 ||$oldData->id==2) {
                $width=760;
                $height=400;
            } else {
                $width=500;
                $height=300;
            }

            $path = 'offerproduct/p';
            $fileName1 = $this->file($file, $path, $width, $height);

        } else {
            $fileName1 = $oldData->image;
        }

        if ($file = $request->file('title_image')) {

            if ($oldData->title_image) {
                Storage::delete('public' . $oldData->title_image);
            }

            $path = 'offerproduct/p';
            $fileName2 = $this->file($file, $path, 200, 200);
        } else {
            $fileName2 = $oldData->title_image;
        }


		$brandData = [
            'name' => $request->name,
            'web_id' => 1,
            'url' => $request->url,
            'short_description' => $request->short_description,
            'image' => $fileName1,
            'title_image' => $fileName2,
        ];

        // return $brandData;
        PromoAd::where('id', $id)->update($brandData);

        return redirect()->route('admin.promo.index')->with('info','Promo Ads Updated successfully!');
    }


    public function destroy($id)
    {
        //
    }

    public function activeInactive(Request $request)
    {
        $this->validate($request, [
            'status' => 'required'
        ]);
        PromoAd::findOrFail($request->promoad_id)->update(array('status' => $request->status));
        return redirect()->back()
            ->with('info', 'PromoAd Status change successfully');
    }
}
