<?php

namespace App\Constants;

class HistoryLogReference
{
    public const PURCHASE   = 'purchase';
    public const SALE = 'sale';
    public const TRANSFER    = 'transfer';

    public static function values(): array
    {
        return [
            self::PURCHASE,
            self::SALE,
            self::TRANSFER,
        ];
    }
}
