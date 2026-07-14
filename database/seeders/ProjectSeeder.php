<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $teams = Team::all();
        $users = User::all();

        $projectNames = [
            'E-Commerce Platform', 'Hospital Management System', 'Food Delivery App',
            'Social Media Dashboard', 'Inventory Management', 'CRM System',
            'Booking Platform', 'Learning Management System', 'HR Portal',
            'Customer Support Tool', 'Analytics Dashboard', 'Project Management Suite',
            'Payment Gateway', 'Real Estate Platform', 'Travel Booking App',
            'Healthcare Portal', 'Education Platform', 'Fleet Management',
            'Event Management', 'Task Automation Tool', 'Blog Platform',
            'Chat Application', 'Video Streaming Service', 'Music Player App',
            'Weather Dashboard', 'Fitness Tracker', 'Recipe Sharing Platform',
            'Job Board', 'Portfolio Website', 'Survey Builder',
        ];

        $usedNames = [];

        foreach ($teams as $team) {
            $count = fake()->numberBetween(1, 3);

            for ($i = 0; $i < $count; $i++) {
                do {
                    $name = fake()->randomElement($projectNames);
                } while (in_array($name, $usedNames));

                $usedNames[] = $name;

                Project::create([
                    'team_id' => $team->id,
                    'created_by' => $team->owner_id,
                    'name' => $name,
                    'description' => fake()->paragraph(2),
                    'status' => fake()->randomElement(['planning', 'active', 'completed', 'archived']),
                ]);
            }
        }
    }
}
