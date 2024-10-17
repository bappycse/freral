<?php

namespace App\Http\Controllers\Report;

use App\Exports\AllCustomerReportExport;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class CustomerReportController extends Controller
{
    public function getCustomerReport()
    {
        $per_page = 100;
        $data['customer_report'] = Customer::with(['product_order' => function ($query){
            $query->groupBy('customer_id')
            ->selectRaw('grand_total,paid,total_qty,customer_id, sum(grand_total) as grand_total_amount, sum(paid) as paid_total_amount, sum(total_qty) as total_sales');
            
        }])->paginate($per_page)
        ->withQueryString();
        return view('admin.pages.reports.customer.customer-report', compact('data'));
    }
	 public function getCustomerReportbysearch(Request $request)
    {
        $per_page = 100;
		$customer_id=$request->customer_id;
        $data['customer_report'] = Customer::with(['product_order' => function ($query){
            $query->groupBy('customer_id')
            ->selectRaw('grand_total,paid,total_qty,customer_id, sum(grand_total) as grand_total_amount, sum(paid) as paid_total_amount, sum(total_qty) as total_sales');
            
        }])->where('id', $customer_id)->paginate($per_page)
        ->withQueryString();
        return view('admin.pages.reports.customer.customer-report', compact('data'));
    }
    public function allCustomerReportPdf()
    {
        $data['customer_report'] = Customer::with(['product_order' => function ($query){
            $query->groupBy('customer_id')
            ->selectRaw('grand_total,paid,customer_id, sum(grand_total) as grand_total_amount, sum(paid) as paid_total_amount, sum(total_qty) as total_sales');
            
        }])->get();
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.customer.allCustomerReportPdf', $data);
        return $pdf->download('Customers-Report.pdf');
    }

    public function allCustomerReportExcel()
    {
        $data['customer_report'] = Customer::with(['product_order' => function ($query){
            $query->groupBy('customer_id')
            ->selectRaw('grand_total,paid,total_qty,customer_id,  sum(grand_total) as grand_total_amount, sum(paid) as paid_total_amount, sum(total_qty) as total_sales');
            
        }])->get();
        $exl = Excel::download(new AllCustomerReportExport($data), 'Customers-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
}
