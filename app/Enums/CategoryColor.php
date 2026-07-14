<?php

namespace App\Enums;

enum CategoryColor: string
{
    case TEAL = '#00685f';
    case INDIGO = '#4648d4';
    case BROWN = '#924628';
    case ROSE = '#f43f5e';
    case VIOLET = '#8b5cf6';
    case AMBER = '#f59e0b';
    case EMERALD = '#10b981';

    public function label(): string
    {
        return match ($this) {
            self::TEAL => 'Teal',
            self::INDIGO => 'Indigo',
            self::BROWN => 'Brown',
            self::ROSE => 'Rose',
            self::VIOLET => 'Violet',
            self::AMBER => 'Amber',
            self::EMERALD => 'Emerald',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $color) => [
                $color->value => $color->label(),
            ])
            ->toArray();
    }
}
