<?php

namespace Database\Factories;

use App\Models\Subtask;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class SubtaskFactory extends Factory
{
    protected $model = Subtask::class;

    public function definition(): array
    {
        $titles = [
            'Research requirements', 'Create wireframes', 'Write user stories',
            'Set up project structure', 'Implement backend logic', 'Create API endpoints',
            'Build frontend components', 'Write unit tests', 'Set up database migrations',
            'Configure authentication', 'Add validation rules', 'Write documentation',
            'Set up CI/CD pipeline', 'Deploy to staging', 'Perform code review',
            'Fix reported bugs', 'Optimize performance', 'Add error handling',
            'Implement caching', 'Set up monitoring', 'Create admin dashboard',
            'Add search functionality', 'Implement notifications', 'Write integration tests',
            'Set up logging', 'Add rate limiting', 'Implement file uploads',
            'Create export feature', 'Add pagination', 'Set up backup system',
        ];

        return [
            'uuid' => Str::uuid(),
            'task_id' => Task::factory(),
            'title' => fake()->randomElement($titles),
            'is_completed' => fake()->boolean(30),
        ];
    }
}
