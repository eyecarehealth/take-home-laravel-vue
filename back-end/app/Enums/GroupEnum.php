<?php

namespace App\Enums;

enum GroupEnum: int
{
    case individual = 0;
    case grupo1 = 1;
    case grupo2 = 2;
    case grupo3 = 3;
    case grupo4 = 4;
    case grupo5 = 5;

    public function label(): string
    {
        return match ($this) {
            self::individual => 'Individual',
            self::grupo1 => 'Grupo 1',
            self::grupo2 => 'Grupo 2',
            self::grupo3 => 'Grupo 3',
            self::grupo4 => 'Grupo 4',
            self::grupo5 => 'Grupo 5',
        };
    }
}
