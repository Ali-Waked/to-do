<?php

namespace Database\Factories;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeamFactory extends Factory
{
    protected $model = Team::class;

    public function definition(): array
    {
        $names = [
            'Frontend Team', 'Backend Team', 'DevOps Team', 'Design Team',
            'QA Team', 'Product Team', 'Mobile Team', 'Data Team',
            'Security Team', 'Platform Team', 'Growth Team', 'Infrastructure Team',
        ];

        return [
            'owner_id' => User::factory(),
            'name' => fake()->unique()->randomElement($names),
            'description' => fake()->sentence(8),
        ];
    }
}
