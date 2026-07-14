<?php

namespace Database\Factories;

use App\Models\AiGeneratedTask;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AiGeneratedTaskFactory extends Factory
{
    protected $model = AiGeneratedTask::class;

    public function definition(): array
    {
        $sourceType = fake()->randomElement(['breakdown', 'backlog']);
        $idea = fake()->sentence(4);

        return [
            'user_id' => User::factory(),
            'source_type' => $sourceType,
            'prompt' => $idea,
            'generated_content' => $this->generateContent($sourceType),
        ];
    }

    protected function generateContent(string $sourceType): array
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
