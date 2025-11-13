<?php

namespace App\Http\Controllers\Product;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductSearchController extends Controller
{
    function __invoke(Request $request)
    {
        $searchTerm = trim($request->term);

        // Cache key for this search term
        $cacheKey = 'product_search_' . md5($searchTerm);

        // Try to get from cache first (store for 10 minutes)
        $results = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($searchTerm) {

            $products = collect();
            $product = null;

            // 1️⃣ Exact SKU match
            $product = Product::select('id', 'name', 'sku')
                ->where('status', 1)
                ->whereIn('product_type', [1, 3])
                ->where('sku', $searchTerm)
                ->first();

            // 2️⃣ If not found, check for SKU patterns
            if (!$product && strlen($searchTerm) >= 5) {
                $products = Product::select('id', 'name', 'sku')
                    ->where('status', 1)
                    ->whereIn('product_type', [1, 3])
                    ->where(function ($query) use ($searchTerm) {
                        $query->where('sku', 'like', '%' . substr($searchTerm, -5))
                            ->orWhere('sku', 'like', '%' . $searchTerm . '-%');
                    })
                    ->get();
            }

            // 3️⃣ If still not found, fallback to name or partial SKU search
            if (!$product && $products->isEmpty()) {
                $products = Product::select('id', 'name', 'sku')
                    ->where('status', 1)
                    ->whereIn('product_type', [1, 3])
                    ->where(function ($query) use ($searchTerm) {
                        $query->where('name', 'like', "%{$searchTerm}%")
                            ->orWhere('sku', 'like', "%{$searchTerm}%");
                    })
                    ->get();
            }

            // 4️⃣ Format response
            if ($product) {
                return [[
                    'value'       => $product->name,
                    'data'        => $product->id,
                    'total_item'  => 1,
                ]];
            }

            if ($products->isNotEmpty()) {
                $total = $products->count();
                return $products->map(function ($p) use ($total) {
                    return [
                        'value'      => "{$p->sku} - {$p->name}",
                        'data'       => $p->id,
                        'total_item' => $total,
                    ];
                })->toArray();
            }

            // 5️⃣ Nothing found
            return [[
                'value'       => 'Product Not Found!',
                'data'        => 0,
                'total_item'  => 0,
            ]];
        });

        return response()->json($results);
    }
}
