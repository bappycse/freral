<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\SiteSetting;
use App\Models\SiteSettingDetails;
use App\Helper\File;

class SiteSettingDetailsController extends Controller
{
    use File;

    function __construct()
    {
         $this->middleware('permission:sitesettings-list|sitesettings-create|sitesettings-edit|sitesettings-delete', ['only' => ['index','show']]);
         $this->middleware('permission:sitesettings-create', ['only' => ['create','store']]);
         $this->middleware('permission:sitesettings-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:sitesettings-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
         $siteSettings = SiteSetting::orderBy('title','ASC')->get(); 
         return view('admin.pages.settings.siteSetting.index',compact('siteSettings'));
    }

    public function siteSettingsDetails($id)
    {
         $siteSetting = SiteSetting::find($id); 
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
		    $siteSettings = SiteSettingDetails::find($id);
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
        $oldData = SiteSettingDetails::find($id);

        if ($file = $request->file('image')) {

            if ($oldData->image) {
                Storage::delete('public' . $oldData->image);
            }

            $path = 'setting/s';
            $imageName = $this->file($file, $path, 200, 95);
        } else {
            $imageName = $oldData->image;
        }

        if ($file = $request->file('icon')) {

            if ($oldData->icon) {
                Storage::delete('public' . $oldData->icon);
            }

            $path = 'setting/s';
            $iconName = $this->file($file, $path, 200, 95);
        } else {
            $iconName = $oldData->icon;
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
		    $siteSettings = SiteSetting::find($id);
            $view = view('admin.pages.settings.sitesetting.updatesite', compact('siteSettings'))->render();
            return response()->json(['html' => $view]);
        }
    }
     
    public function siteupdate(Request $request, $id)
    {
        $ss = SiteSetting::find($id);
		$Data = [
            'title' => $request->title
        ];
         //return $siteData;
         SiteSetting::where('id', $id)->update($Data);

        return redirect()->back()->with('info', 'Update Successfully');
    }
}
