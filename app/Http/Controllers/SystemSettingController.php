<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    public function index()
    {
        $system_settings = SystemSetting::orderBy('id', 'ASC')->get();
        return view('admin.pages.settings.system_settings.index', compact('system_settings'));
    }

    public function update(Request $request,$id)
    {
        // return $request->all();

        $couponData = [

            'shipping_inside' => $request->shipping_inside,
            'shipping_outside' => $request->shipping_outside,
            'free_shipping' => $request->free_shipping,  
            
        ];
        SystemSetting::where('id', $id)->update($couponData);

        return redirect()->route('admin.system_settings')->with('info','System Settings Updated successfully!');
        
    }
    

}
