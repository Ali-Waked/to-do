<?php

namespace App\Enums;

enum CategoryIcon: string
{
    case WORK = 'work';
    case SCHOOL = 'school';
    case FITNESS_CENTER = 'fitness_center';
    case SHOPPING_BAG = 'shopping_bag';
    case LIGHTBULB = 'lightbulb';
    case ROCKET_LAUNCH = 'rocket_launch';
    case CODE = 'code';
    case PALETTE = 'palette';

    public function label(): string
    {
        return match ($this) {
            self::WORK => 'Work',
            self::SCHOOL => 'School',
            self::FITNESS_CENTER => 'Fitness',
            self::SHOPPING_BAG => 'Shopping',
            self::LIGHTBULB => 'Ideas',
            self::ROCKET_LAUNCH => 'Projects',
            self::CODE => 'Development',
            self::PALETTE => 'Design',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $icon) => [
                $icon->value => $icon->label(),
            ])
            ->toArray();
    }
}
