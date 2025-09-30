<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\SiteSetting;
use App\Models\SiteSettingDetails;

class SiteSettingDetailsController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:sitesettings-list|sitesettings-create|sitesettings-edit|sitesettings-delete', ['only' => ['index','show']]);
         $this->middleware('permission:sitesettings-create', ['only' => ['create','store']]);
         $this->middleware('permission:sitesettings-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:sitesettings-delete', ['only' => ['destroy']]);
         $this->middleware('permission:site-update', ['only' => ['siteupdate']]);
    }
    public function index()
    {
         $siteSettings = SiteSetting::orderBy('title','ASC')->where('web_id',1)->get(); 
         return view('admin.pages.settings.siteSetting.index',compact('siteSettings'));
    }

    public function siteSettingsDetails($id)
    {
         $siteSetting = SiteSetting::findOrFail($id); 
         $siteSettingsDetials = SiteSettingDetails::where('site_setting_id',$id)->get(); 
         return view('admin.pages.settings.siteSetting.siteSettingDetails',compact('siteSettingsDetials','siteSetting'));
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
		    $siteSettings = SiteSettingDetails::findOrFail($id);
            $view = view('admin.pages.settings.siteSetting.updateform', compact('siteSettings'))->render();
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
        $imageName = '';
        $iconName = '';
		$ss = SiteSettingDetails::findOrFail($id);
        if ($request->hasFile('image')) {
			$file = $request->file('image');
			$imageName = time() . '.' . $file->getClientOriginalExtension();
			$file->storeAs('public/images/setting/', $imageName);
			if ($ss->image) {
				Storage::delete('public/images/setting/' . $ss->image);
			}
		} else {
			$imageName = $ss->image;
		}

        if ($request->hasFile('icon')) {
			$file = $request->file('icon');
			$iconName = time() . '.' . $file->getClientOriginalExtension();
			$file->storeAs('public/images/setting/', $iconName);
			if ($ss->icon) {
				Storage::delete('public/images/setting/' . $ss->icon);
			}
		} else {
			$iconName = $ss->icon;
		}

		$siteData = [
            'title' => $request->title,
            'url' => $request->url,
            'short_info' => $request->short_info, 
            'image' => $imageName,
            'icon' => $iconName,
        ];

         //return $siteData;
        SiteSettingDetails::where('id', $id)->update($siteData);

        return redirect()->back()->with('info', 'Update Successfully');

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

    public function site(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
		    $siteSettings = SiteSetting::findOrFail($id);
            $view = view('admin.pages.settings.siteSetting.updatesite', compact('siteSettings'))->render();
            return response()->json(['html' => $view]);
        }
    }
     
    public function siteupdate(Request $request, $id)
    {
        $ss = SiteSetting::findOrFail($id);
		$Data = [
            'title' => $request->title
        ];
         //return $siteData;
         SiteSetting::where('id', $id)->update($Data);

        return redirect()->back()->with('info', 'Update Successfully');
    }
}
