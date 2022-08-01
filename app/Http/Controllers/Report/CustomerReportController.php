<?php

namespace App\Http\Controllers\Report;

use App\Exports\AllCustomerReportExport;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\ProductOrder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class CustomerReportController extends Controller
{
    public function getCustomerReport()
    {
        $data['customer_report'] = ProductOrder::with('customer')->groupBy('customer_id')
            ->selectRaw('grand_total,paid,customer_id, sum(grand_total) as grand_total_amount, sum(paid) as paid_total_amount, count(customer_id) as total_sales')
            ->get();
        return view('admin.pages.reports.customer.customer-report', compact('data'));
    }
    public function allCustomerReportPdf()
    {
        $data['customer_report'] = ProductOrder::with('customer')->groupBy('customer_id')
            ->selectRaw('grand_total,paid,customer_id, sum(grand_total) as grand_total_amount, sum(paid) as paid_total_amount, count(customer_id) as total_sales')
            ->get();
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.customer.allCustomerReportPdf', $data);
        return $pdf->download('All-Customer-Report.pdf');
    }

    public function allCustomerReportExcel()
    {
        $data['customer_report'] = ProductOrder::with('customer')->groupBy('customer_id')
            ->selectRaw('grand_total,paid,customer_id, sum(grand_total) as grand_total_amount, sum(paid) as paid_total_amount, count(customer_id) as total_sales')
            ->get();
        $exl = Excel::download(new AllCustomerReportExport($data), 'All-Customer-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
}
