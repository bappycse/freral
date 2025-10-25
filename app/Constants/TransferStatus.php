<?php

namespace App\Constants;

enum TransferStatus: string
{
    case PENDING = 'pending';
    case COMPLETE = 'complete';
    case CANCELLED = 'cancelled';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
