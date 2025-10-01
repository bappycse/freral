<?php

namespace App\Constants;

class ActionType
{
    public const STORE   = 'store';
    public const UPDATE = 'update';
    public const RETURN    = 'return';
    public const ADJUSTMENT    = 'adjustment';

    public const DELETE    = 'transfer';

    public static function values(): array
    {
        return [
            self::STORE,
            self::UPDATE,
            self::RETURN,
            self::ADJUSTMENT,
            self::DELETE,
        ];
    }
}
