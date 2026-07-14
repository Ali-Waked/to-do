<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        $names = [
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

        return [
            'team_id' => Team::factory(),
            'created_by' => User::factory(),
            'name' => fake()->unique()->randomElement($names),
            'description' => fake()->paragraph(2),
            'status' => fake()->randomElement(['planning', 'active', 'completed', 'archived']),
        ];
    }
}
