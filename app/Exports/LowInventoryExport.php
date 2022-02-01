<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class LowInventoryExport implements FromView
{
    public function __construct($products)
    {
        $this->products = $products;
    }
    public function view(): View{
        return view('admin.pages.reports.inventory.low-excel',[
            'products' => $this->products
        ]);
    }

    public function low_pdf(): View
    {
        return view('admin.pages.reports.inventory.low-pdf',[
            'products' => $this->products
        ]);

    }
}
