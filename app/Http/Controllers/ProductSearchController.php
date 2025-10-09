<?php

namespace App\Http\Controllers;

use App\Exports\SearchHistoryExport;
use App\Models\Brand;
use App\Models\Product;
use App\Models\SearchHistory;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class ProductSearchController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:search-history', ['only' => ['searchHistory']]);
    }

    public function searchHistory()
    {
        $data = SearchHistory::latest()->get();
        return view('admin.pages.product.search-history',compact('data'));
    }

    public function  searchHistoryPdf(Request $request)
    {
        $data = SearchHistory::latest()->get();
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.product.search-history-pdf', $data);
        return $pdf->download('Search-history.pdf');
    }
    public function searchHistoryExcel(Request $request)
    {
        $data = SearchHistory::latest()->get();
        $exl = Excel::download(new SearchHistoryExport($data), 'Search-history.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function searchProducts()
    {
        return view('admin.pages.product.search-products');
    }
    public function getDataBySearch(Request $request)
    {
        $keyword = $request->keyword;

        $result['full_word'] = Product::where('name', 'LIKE', "%$keyword%")
            ->where('group_display_type', 0)
            ->where('status', 1)
            ->latest()->take(10)->get();
        if ($result['full_word']->isEmpty()) {
            $result['full_word'] = Product::where('sku', 'LIKE', "%$keyword%")
                ->where('group_display_type', 0)
                ->where('status', 1)
                ->latest()->take(10)->get();
        }
        if ($result['full_word']->isEmpty()) {
            $brand_ids = Brand::where('brand_name', 'LIKE', "%$keyword%")->pluck('id')->toArray();
            $result['full_word'] = Product::whereIn('brand_id', $brand_ids)
                ->where('group_display_type', 0)
                ->where('status', 1)
                ->latest()->take(10)->get();
        }


        $exploded_keywords = explode(" ", $keyword);

        $result_full_word_ids = $result['full_word']->pluck('id')->toArray();

        $result['partial_word'] = [];
        foreach ($exploded_keywords as $keyword) {
            $partial_results = Product::whereNotIn('id', $result_full_word_ids)
                ->where('name', 'LIKE', "%$keyword%")
                ->where('group_display_type', 0)
                ->where('status', 1)
                ->latest()->take(10)->get();
            if ($partial_results->isEmpty()) {
                $partial_results = Product::whereNotIn('id', $result_full_word_ids)
                    ->where('sku', 'LIKE', "%$keyword%")
                    ->where('group_display_type', 0)
                    ->where('status', 1)
                    ->latest()->take(10)->get();
            }
            if ($partial_results->isEmpty()) {
                $partial_results = Product::with(['brand' => function ($q) use ($keyword) {
                    $q->where('brand_name', 'LIKE', "%$keyword%");
                }])
                    ->whereNotIn('id', $result_full_word_ids)
                    ->where('group_display_type', 0)
                    ->where('status', 1)
                    ->latest()->take(10)->get();
            }
            foreach ($partial_results as  $value) {
                array_push($result['partial_word'], $value);
            }
        }

        function unique_multidim_array($array, $key)
        {
            $temp_array = array();
            $i = 0;
            $key_array = array();

            foreach ($array as $val) {
                if (!in_array($val[$key], $key_array)) {
                    $key_array[$i] = $val[$key];
                    $temp_array[$i] = $val;
                }
                $i++;
            }
            return $temp_array;
        }
        $result['partial_word'] = unique_multidim_array($result['partial_word'], 'id');

        return $result;
    }
}
