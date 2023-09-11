<?php

namespace App\Http\Controllers;

use App\Models\StockNotify;
use Illuminate\Http\Request;

class ProductStockNotifyController extends Controller
{
    public function index(Request $request)
    {	
		$per_page = \Request::get('per_page') ?: 10;
		$keyword = $request->keyword;
        $data = StockNotify::with('product', 'customer')->latest()->paginate($per_page)
            ->withQueryString();
        return view('admin.pages.stock_notify.index', compact('data','per_page','keyword'));
    }
}
