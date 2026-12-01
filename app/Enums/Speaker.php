<?php

namespace App\Enums;

enum Speaker: string
{
    case Bot = 'bot';
    case Customer = 'customer';
    case System = 'system';

    public function label(): string
    {
        return match ($this) {
            self::Bot => 'Bot',
            self::Customer => 'Cliente',
            self::System => 'Sistema',
        };
    }
}
