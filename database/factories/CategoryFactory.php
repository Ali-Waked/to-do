<?php

namespace Database\Factories;

use App\Enums\CategoryColor;
use App\Enums\CategoryIcon;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $names = [
            'Work', 'Personal', 'Health & Fitness', 'Finance', 'Learning',
            'Side Project', 'Home', 'Travel', 'Reading', 'Social',
            'Design', 'Development', 'Marketing', 'Research', 'Planning',
        ];

        return [
            'uuid' => Str::uuid(),
            'user_id' => User::factory(),
            'name' => fake()->unique()->randomElement($names),
            'description' => fake()->sentence(6),
            'color' => fake()->randomElement(CategoryColor::cases())->value,
            'icon' => fake()->randomElement(CategoryIcon::cases())->value,
        ];
    }
}
