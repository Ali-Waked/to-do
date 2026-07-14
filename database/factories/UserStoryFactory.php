<?php

namespace Database\Factories;

use App\Models\Epic;
use App\Models\UserStory;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserStoryFactory extends Factory
{
    protected $model = UserStory::class;

    public function definition(): array
    {
        $stories = [
            'As a user, I want to register so that I can access the platform',
            'As a user, I want to log in securely so that my data is protected',
            'As an admin, I want to manage users so that I can control access',
            'As a user, I want to view my dashboard so that I can see my progress',
            'As a user, I want to create tasks so that I can organize my work',
            'As a user, I want to filter tasks so that I can find what I need',
            'As a user, I want to receive notifications so that I stay updated',
            'As a user, I want to export data so that I can analyze it externally',
            'As an admin, I want to generate reports so that I can track performance',
            'As a user, I want to collaborate with teammates so that we can work together',
            'As a user, I want to set reminders so that I never miss deadlines',
            'As a user, I want to customize my theme so that the app feels personal',
            'As a manager, I want to assign tasks so that work is distributed',
            'As a user, I want to track time so that I can measure productivity',
            'As an admin, I want to configure settings so that the app meets our needs',
        ];

        return [
            'epic_id' => Epic::factory(),
            'title' => fake()->unique()->randomElement($stories),
            'description' => fake()->paragraph(2),
            'acceptance_criteria' => [
                fake()->sentence(6),
                fake()->sentence(8),
                fake()->sentence(5),
            ],
            'priority' => fake()->randomElement(['low', 'medium', 'high']),
            'story_points' => fake()->randomElement([1, 2, 3, 5, 8, 13]),
            'status' => fake()->randomElement(['backlog', 'todo', 'in_progress', 'completed']),
        ];
    }
}
