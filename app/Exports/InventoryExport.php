<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class InventoryExport implements FromView
{
    public function __construct($products)
    {
        $this->products = $products;
    }
    public function view(): View
    {
        return view('admin.pages.reports.inventory.excel',[
            'products' => $this->products
        ]);

    }

    public function inventory_pdf(): View
    {
        return view('admin.pages.reports.inventory.pdf',[
            'products' => $this->products
        ]);

    }


}
