<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductReportController extends Controller
{
    public function getProductReport()
    {
        return view('admin.pages.reports.product.product-report');
    }
}
