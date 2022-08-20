<?php

namespace App\Http\Controllers;

use App\Models\StockNotify;
use Illuminate\Http\Request;

class ProductStockNotifyController extends Controller
{
    public function index()
    {
        $data = StockNotify::with('product', 'customer')->latest()->get();
        return view('admin.pages.stock_notify.index', compact('data'));
    }
}
