<?php

namespace App\Enums;

enum TaskPriority: string
{
    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';

    public function label(): string
    {
        return ucfirst($this->value);
    }

    public function colorClass(): string
    {
        return match ($this) {
            self::LOW => 'text-green-600 border-green-600 bg-green-100',
            self::MEDIUM => 'text-yellow-600 border-yellow-600 bg-yellow-100',
            self::HIGH => 'text-red-600 border-red-600 bg-red-100',
        };
    }

    public function checkedClass(): string
    {
        return match ($this) {
            self::LOW => 'peer-checked:border-green-600 peer-checked:bg-green-100 peer-checked:text-green-700',
            self::MEDIUM => 'peer-checked:border-yellow-600 peer-checked:bg-yellow-100 peer-checked:text-yellow-700',
            self::HIGH => 'peer-checked:border-red-600 peer-checked:bg-red-100 peer-checked:text-red-700',
        };
    }

    public static function options(): array
    {
        return [
            self::LOW->value => self::LOW->label(),
            self::MEDIUM->value => self::MEDIUM->label(),
            self::HIGH->value => self::HIGH->label(),
        ];
    }
}
