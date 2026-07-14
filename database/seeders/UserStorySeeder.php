<?php

namespace Database\Seeders;

use App\Models\Epic;
use App\Models\UserStory;
use Illuminate\Database\Seeder;

class UserStorySeeder extends Seeder
{
    public function run(): void
    {
        $epics = Epic::all();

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
            'As a user, I want to search content so that I can find information quickly',
            'As a user, I want to upload files so that I can share documents',
            'As a user, I want to comment on items so that I can provide feedback',
            'As an admin, I want to view analytics so that I can make data-driven decisions',
            'As a user, I want to receive email alerts so that I stay informed',
        ];

        foreach ($epics as $epic) {
            $count = fake()->numberBetween(2, 4);
            $selectedStories = fake()->randomElements($stories, min($count, count($stories)));

            foreach ($selectedStories as $story) {
                UserStory::create([
                    'epic_id' => $epic->id,
                    'title' => $story,
                    'description' => fake()->paragraph(2),
                    'acceptance_criteria' => [
                        fake()->sentence(6),
                        fake()->sentence(8),
                        fake()->sentence(5),
                    ],
                    'priority' => fake()->randomElement(['low', 'medium', 'high']),
                    'story_points' => fake()->randomElement([1, 2, 3, 5, 8, 13]),
                    'status' => fake()->randomElement(['backlog', 'todo', 'in_progress', 'completed']),
                ]);
            }
        }
    }
}
