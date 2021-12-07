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

    public function update(Request $request, $id)
    {
        return $request->all();
        
    }
    

}
