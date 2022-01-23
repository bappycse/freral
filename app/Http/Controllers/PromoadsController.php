<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\PromoAd;

class PromoadsController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:promo-list|promo-create|promo-edit|promo-delete', ['only' => ['index','store']]);
         $this->middleware('permission:promo-create', ['only' => ['create','store']]);
         $this->middleware('permission:promo-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:promo-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $promoads = PromoAd::orderBy('position_in_row','ASC')->get();
        // return $promoads; 
        return view('admin.pages.settings.promoads.index',compact('promoads'));
    }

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
    public function store(Request $request)
    {
        //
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
    public function edit(Request $request)
    {
        
        if ($request->ajax()) {
            $id = $request->id;
		    $promoads = PromoAd::find($id);
            $view = view('admin.pages.settings.promoads.updateform', compact('promoads'))->render();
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
        $fileName = '';
        $titleImage = '';
		$img = PromoAd::find($id);
        if ($request->hasFile('image')) {
			$file = $request->file('image');
			$fileName = time() . '-i.' . $file->getClientOriginalExtension();
			$file->storeAs('public/images/offerproduct/', $fileName);
			if ($img->image) {
				Storage::delete('public/images/offerproduct/' . $img->image);
			}
		} else {
			$fileName = $request->image;
		}

        if ($request->hasFile('title_image')) {
			$file = $request->file('title_image');
			$titleImage = time() . '-t.' . $file->getClientOriginalExtension();
			$file->storeAs('public/images/offerproduct/', $titleImage);
			if ($img->title_image) {
				Storage::delete('public/images/offerproduct/' . $img->title_image);
			}
		} else {
			$titleImage = $request->title_image;
		}

		$brandData = [
            'name' => $request->name,
            'url' => $request->url, 
            'short_description' => $request->short_description,  
            'image' => $fileName,
            'title_image' => $titleImage,
        ];

        // return $brandData;
        PromoAd::where('id', $id)->update($brandData);

        return redirect()->route('admin.promo.index')->with('info','Promo Ads Updated successfully!');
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
}
