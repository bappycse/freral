<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerReportController extends Controller
{
    public function getCustomerReport()
    {
       return $data = Customer::with('product_orders')->get();
        return view('admin.pages.reports.customer.customer-report');
    }
}
