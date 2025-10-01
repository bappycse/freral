<?php

namespace App\Services;

use App\Models\Common\StockHistory;

class LogHistoryService
{
    public static function buildHistoryLog($action, array $data): void
    {
        $data['action'] = $action;
        StockHistory::create($data);
    }
}
