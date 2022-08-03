<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class AllSupplierReportExport implements FromView
{
    public function __construct($data)
    {
        $this->data = $data;
    }
    public function view(): View
    {
        return view('admin.pages.reports.supplier.allSupplierReportExcel',[
            'data' => $this->data
        ]);

    }
}
