<?php

namespace App\Enums;

enum ProjectRole: string
{
    case PRODUCT_OWNER = 'product_owner';
    case DEVELOPER = 'developer';
    case DESIGNER = 'designer';
    case TESTER = 'tester';
    case SCRUM_MASTER = 'scrum_master';

    public function label(): string
    {
        return match ($this) {
            self::PRODUCT_OWNER => 'Product Owner',
            self::SCRUM_MASTER => 'Scrum Master',
            default => ucfirst($this->value),
        };
    }
}
