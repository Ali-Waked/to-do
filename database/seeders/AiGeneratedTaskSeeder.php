<?php

namespace Database\Seeders;

use App\Models\AiGeneratedTask;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class AiGeneratedTaskSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        $ideas = [
            'Create a food delivery application with real-time tracking',
            'Build an e-commerce platform with inventory management',
            'Develop a project management tool for remote teams',
            'Create a social media dashboard for analytics',
            'Build a healthcare appointment booking system',
            'Develop a learning management system for schools',
            'Create a real estate listing platform',
            'Build a customer relationship management tool',
            'Develop an event management and ticketing platform',
            'Create a freelance marketplace for designers',
            'Build a restaurant reservation system',
            'Develop a fitness tracking mobile app',
            'Create a task automation workflow builder',
            'Build a multi-vendor marketplace platform',
            'Develop a video conferencing application',
            'Create a blog and content management system',
            'Build a fleet management dashboard',
            'Develop a survey and feedback collection tool',
            'Create a job board and recruitment platform',
            'Build a personal finance management app',
        ];

        Model::withoutEvents(function () use ($users, $ideas) {
            foreach ($users->random(10) as $user) {
                $count = fake()->numberBetween(1, 3);
                $selectedIdeas = fake()->randomElements($ideas, min($count, count($ideas)));

                foreach ($selectedIdeas as $idea) {
                    $sourceType = fake()->randomElement(['breakdown', 'backlog']);

                    AiGeneratedTask::create([
                        'user_id' => $user->id,
                        'source_type' => $sourceType,
                        'prompt' => $idea,
                        'generated_content' => $this->generateContent($sourceType, $idea),
                    ]);
                }
            }
        });
    }

    protected function generateContent(string $sourceType, string $idea): array
    {
        if ($sourceType === 'breakdown') {
            return [
                'title' => fake()->words(3, true),
                'categories' => [
                    ['name' => 'Frontend', 'description' => 'User interface components'],
                    ['name' => 'Backend', 'description' => 'Server-side logic'],
                    ['name' => 'Database', 'description' => 'Data storage and retrieval'],
                ],
                'tasks' => [
                    [
                        'title' => fake()->sentence(4),
                        'description' => fake()->paragraph(1),
                        'priority' => fake()->randomElement(['low', 'medium', 'high']),
                        'estimated_time' => fake()->randomElement(['1 day', '2 days', '3 days', '1 week']),
                        'category' => 'Frontend',
                        'subtasks' => [fake()->sentence(3), fake()->sentence(3)],
                    ],
                ],
            ];
        }

        return [
            'epics' => [
                [
                    'name' => 'Authentication',
                    'description' => 'User authentication and authorization',
                    'user_stories' => [
                        [
                            'story' => 'As a user, I want to register so that I can access the platform',
                            'tasks' => ['Create registration form', 'Implement validation', 'Send verification email'],
                            'acceptance_criteria' => ['User can register with email', 'Email is verified before login'],
                            'priority' => 'high',
                        ],
                    ],
                ],
            ],
            'backlog' => [
                ['user_story' => 'User registration', 'priority' => 'high', 'story_points' => 5],
                ['user_story' => 'User login', 'priority' => 'high', 'story_points' => 3],
            ],
            'sprints' => [
                ['name' => 'Sprint 1', 'goal' => 'Authentication system', 'duration' => '2 weeks', 'tasks' => ['Registration', 'Login']],
            ],
        ];
    }
}
