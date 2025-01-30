<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ResellerPaymentOutPaymentInfoSheet implements FromCollection, WithHeadings
{
    protected $paymentoutlist;

    public function __construct($paymentoutlist)
    {
        $this->paymentoutlist = $paymentoutlist;
    }

    public function collection()
    {
        return $this->paymentoutlist->map(function ($item) {
            return [
                'Payment Info' => $item->payment_info, // Just export payment info
            ];
        });
    }

    public function headings(): array
    {
        return ['Payment Info'];
    }
}