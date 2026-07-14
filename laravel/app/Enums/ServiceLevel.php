<?php

namespace App\Enums;

enum ServiceLevel: string
{
    case MASTER = '1';
    case TOP_MASTER = '2';

    public function label(): string
    {
        return match ($this) {
            self::MASTER => 'Мастер',
            self::TOP_MASTER => 'Топ-мастер',
        };
    }
}
