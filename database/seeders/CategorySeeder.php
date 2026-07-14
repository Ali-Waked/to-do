<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $categoryNames = [
            'Work', 'Personal', 'Health & Fitness', 'Finance', 'Learning',
            'Side Project', 'Home', 'Travel', 'Reading', 'Social',
            'Design', 'Development', 'Marketing', 'Research', 'Planning',
        ];

        Model::withoutEvents(function () use ($users, $categoryNames) {
            foreach ($users as $user) {
                $count = fake()->numberBetween(3, 8);
                $selectedNames = fake()->randomElements($categoryNames, $count);

                foreach ($selectedNames as $name) {
                    Category::create([
                        'uuid' => Str::uuid(),
                        'user_id' => $user->id,
                        'name' => $name,
                        'description' => fake()->sentence(4),
                        'color' => fake()->randomElement(['#00685f', '#4648d4', '#924628', '#f43f5e', '#8b5cf6', '#f59e0b', '#10b981']),
                        'icon' => fake()->randomElement(['work', 'school', 'fitness_center', 'shopping_bag', 'lightbulb', 'rocket_launch', 'code', 'palette']),
                    ]);
                }
            }
        });
    }
}
