<?php

namespace App\Constants;

class WareHouseType
{
    public const ONLINE_SALES = 1;
    public const AZAN_WHOLESALE = 2;
    public const EURASIA_SUPPLIES_WHOLESALE = 3;
    public const DNCC_EURASIA = 4;
    public const EURASIA_SUPPLIES = 5;
    public const SH_DISTRIBUTION = 6;


    public static function values(): array
    {
        return [
            self::ONLINE_SALES,
            self::AZAN_WHOLESALE,
            self::EURASIA_SUPPLIES_WHOLESALE,
            self::DNCC_EURASIA,
            self::EURASIA_SUPPLIES,
            self::SH_DISTRIBUTION
        ];
    }
}
