<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    public function index()
    {
        $system_settings = SystemSetting::firstOrFail();
        return view('admin.pages.settings.system_settings.index', compact('system_settings'));
    }

    public function update(Request $request,$id)
    {
        // return $request->all();

        $system_settings = [

            'shipping_inside' => $request->shipping_inside,
            'shipping_outside' => $request->shipping_outside,
            'free_shipping' => $request->free_shipping,  
            'meta_title' => $request->meta_title,  
            'meta_keyword' => $request->meta_keyword,  
            'meta_description' => $request->meta_description,  
            
        ];
        SystemSetting::where('id', $id)->update($system_settings);

        return redirect()->route('admin.system_settings')->with('info','System Settings Updated successfully!');
        
    }
    

}
