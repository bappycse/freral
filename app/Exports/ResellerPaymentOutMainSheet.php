<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ResellerPaymentOutMainSheet implements FromCollection, WithHeadings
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
                'SL' => $item->id,
                'Date' => $item->date,
                'Invoice No' => $item->payment_number,
                'Payment By' => $item->payment_by,
                'Amount' => $item->amount,
                'Payment Status' => $this->getPaymentStatus($item->payment_status),
            ];
        });
    }

    public function headings(): array
    {
        return ['SL', 'Date', 'Invoice No', 'Payment By', 'Amount', 'Payment Status'];
    }

    private function getPaymentStatus($status)
    {
        if ($status == 2) {
            return 'Partial';
        } elseif ($status == 0) {
            return 'Due';
        } elseif ($status == 1) {
            return 'Paid';
        }

        return 'Unknown';
    }
}