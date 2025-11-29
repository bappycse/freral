<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Services\Sales\NewOrderUpdateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;

class UpdateSaleCacheRemove extends Controller
{
    public function __invoke($id)
    {
        $userId = Auth::id();
        $key = $this->ordersKey($userId, $id ?? null);

        Redis::expire($key, 0);

        return back()->with('info', 'Session Clear Successfully!');
    }

    protected function ordersKey(int $userId, $orderId = null): string
    {
        return "invoice:{$userId}" . ($orderId ? ":{$orderId}" : "");
    }
}
