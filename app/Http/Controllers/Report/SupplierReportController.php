<?php

namespace App\Http\Controllers\Report;

use App\Exports\AllSupplierReportExport;
use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class SupplierReportController extends Controller
{function __construct()
    {
        $this->middleware('permission:supplier-report', ['only' => ['getSupplierReport']]);
    }
    public function getSupplierReport()
    {
        $data['supplier_report'] = Supplier::with(['purchas' => function ($query) {
            $query->groupBy('supplier_id')
                ->selectRaw('total_amount,paid,total_qty,supplier_id, sum(total_amount) as grand_total_amount, sum(paid) as paid_total_amount, sum(total_qty) as total_sales');
        }])->get();
        return view('admin.pages.reports.supplier.supplier-report', compact('data'));
    }
    public function allSupplierReportPdf()
    {
        $data['supplier_report'] = Supplier::with(['purchas' => function ($query) {
            $query->groupBy('supplier_id')
                ->selectRaw('total_amount,paid,total_qty,supplier_id, sum(total_amount) as grand_total_amount, sum(paid) as paid_total_amount, sum(total_qty) as total_sales');
        }])->get();
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.supplier.allSupplierReportPdf', $data);
        return $pdf->download('Suppliers-Report.pdf');
    }
    public function allSupplierReportExcel()
    {
        $data['supplier_report'] = Supplier::with(['purchas' => function ($query) {
            $query->groupBy('supplier_id')
                ->selectRaw('total_amount,paid,total_qty,supplier_id, sum(total_amount) as grand_total_amount, sum(paid) as paid_total_amount, sum(total_qty) as total_sales');
        }])->get();
        $exl = Excel::download(new AllSupplierReportExport($data), 'Suppliers-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
}
