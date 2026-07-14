<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        $teams = Team::all();
        $users = User::all();
        $roles = ['owner', 'admin', 'developer', 'designer', 'tester', 'viewer'];

        foreach ($teams as $team) {
            // Owner is already the team owner, add them as member
            $team->members()->attach($team->owner_id, ['role' => 'owner']);

            // Add 2-5 random members
            $memberCount = fake()->numberBetween(2, 5);
            $availableUsers = $users->where('id', '!=', $team->owner_id);
            $selectedUsers = $availableUsers->random(min($memberCount, $availableUsers->count()));

            foreach ($selectedUsers as $user) {
                $role = fake()->randomElement(array_filter($roles, fn ($r) => $r !== 'owner'));
                $team->members()->attach($user->id, ['role' => $role]);
            }
        }
    }
}
