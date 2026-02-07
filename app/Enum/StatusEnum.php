<?php

namespace App\Enum;

use Filament\Support\Contracts\HasLabel;

enum StatusEnum: string implements HasLabel
{
    case ACTIVE = '1';
    case INACTIVE = '0';

    public function getLabel(): ?string
    {

        return match ($this) {
            self::ACTIVE => 'active',
            self::INACTIVE => 'inactive',
        };
    }
}
