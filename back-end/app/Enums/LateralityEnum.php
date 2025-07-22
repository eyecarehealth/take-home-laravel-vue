<?php

namespace App\Enums;

enum LateralityEnum: int
{
    case OD = 1;
    case OE = 2;
    case AO = 3;

    public function label(): string
    {
        return match ($this) {
            self::OD => 'OD',
            self::OE => 'OE',
            self::AO => 'AO',
        };
    }
}
