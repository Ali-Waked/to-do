<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectMemberSeeder extends Seeder
{
    public function run(): void
    {
        $projects = Project::all();
        $roles = ['product_owner', 'developer', 'designer', 'tester', 'scrum_master'];

        foreach ($projects as $project) {
            $team = Team::find($project->team_id);
            $teamMembers = $team->members()->pluck('users.id')->toArray();

            // Creator is always product_owner
            $project->members()->attach($project->created_by, ['role' => 'product_owner']);

            // Add 2-4 random team members
            $availableMembers = array_filter($teamMembers, fn ($id) => $id !== $project->created_by);
            $memberCount = fake()->numberBetween(2, 4);
            $selectedMembers = fake()->randomElements($availableMembers, min($memberCount, count($availableMembers)));

            foreach ($selectedMembers as $memberId) {
                $role = fake()->randomElement(array_filter($roles, fn ($r) => $r !== 'product_owner'));
                $project->members()->attach($memberId, ['role' => $role]);
            }
        }
    }
}
