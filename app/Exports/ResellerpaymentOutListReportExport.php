<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

use App\Exports\ResellerPaymentOutMainSheet;
use App\Exports\ResellerPaymentOutPaymentInfoSheet;

class ResellerpaymentOutListReportExport implements WithMultipleSheets
{
    protected $paymentoutlist;

    public function __construct($paymentoutlist)
    {
        $this->paymentoutlist = $paymentoutlist;
    }

    public function sheets(): array
    {
        // Main data sheet
        $mainSheet = new ResellerPaymentOutMainSheet($this->paymentoutlist);

        // Payment info sheet
        $paymentInfoSheet = new ResellerPaymentOutPaymentInfoSheet($this->paymentoutlist);

        return [
            $mainSheet,
            $paymentInfoSheet,
        ];
    }
}