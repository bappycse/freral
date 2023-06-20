<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    public function index()
    {
        $system_settings = SystemSetting::where('id',1)->first();
        return view('admin.pages.settings.system_settings.index', compact('system_settings'));
    }

    public function update(Request $request,$id)
    {
        // return $request->all();

        $system_settings = [

            'site_name' => $request->site_name,
            'email' => $request->email,
            'shipping_inside' => $request->shipping_inside,
            'shipping_outside' => $request->shipping_outside,
            'free_shipping_inside' => $request->free_shipping_inside,
            'free_shipping_outside' => $request->free_shipping_outside,
            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keyword,
            'meta_description' => $request->meta_description,
            'each_point_for' => $request->for_each_point

        ];
        SystemSetting::where('id', $id)->update($system_settings);

        return redirect()->route('admin.system_settings')->with('info','System Settings Updated successfully!');

    }


}
