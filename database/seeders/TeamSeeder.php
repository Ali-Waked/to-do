<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $owner = $users->first();

        $teamNames = [
            'Frontend Team', 'Backend Team', 'DevOps Team', 'Design Team',
            'QA Team', 'Product Team', 'Mobile Team', 'Data Team',
            'Security Team', 'Platform Team', 'Growth Team', 'Infrastructure Team',
            'Innovation Lab', 'Core Engineering', 'Experience Design',
        ];

        foreach ($teamNames as $index => $name) {
            $teamOwner = $index < $users->count() ? $users[$index] : $owner;

            Team::create([
                'owner_id' => $teamOwner->id,
                'name' => $name,
                'description' => fake()->sentence(8),
            ]);
        }
    }
}
