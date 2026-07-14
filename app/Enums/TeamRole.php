<?php

namespace App\Enums;

enum TeamRole: string
{
    case OWNER = 'owner';
    case ADMIN = 'admin';
    case DEVELOPER = 'developer';
    case DESIGNER = 'designer';
    case TESTER = 'tester';
    case VIEWER = 'viewer';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
