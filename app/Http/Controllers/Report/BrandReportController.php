<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandReportController extends Controller
{
    public function getBrandReport(Request $request)
    {
        $data = Brand::orderBy('id', 'DESC')->get();
        return view('admin.pages.reports.brand.brand-report', compact('data'));
    }
}
