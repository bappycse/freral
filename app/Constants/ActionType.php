<?php

namespace App\Constants;

class ActionType
{
    public const STORE   = 'store';
    public const UPDATE = 'update';
    public const RETURN    = 'return';
    public const CANCEL    = 'cancel';
    public const ADJUSTMENT    = 'adjustment';

    public const DELETE    = 'delete';

    public const Departure    = 'departure';
    public const ENTRANCE    = 'entrance';

    public static function values(): array
    {
        return [
            self::STORE,
            self::UPDATE,
            self::CANCEL,
            self::RETURN,
            self::ADJUSTMENT,
            self::DELETE,
        ];
    }
}
