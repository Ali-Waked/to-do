<?php

namespace Database\Seeders;

use App\Models\Subtask;
use App\Models\Task;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SubtaskSeeder extends Seeder
{
    public function run(): void
    {
        $tasks = Task::all();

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

        Model::withoutEvents(function () use ($tasks, $titles) {
            foreach ($tasks as $task) {
                $count = fake()->numberBetween(1, 4);
                $selectedTitles = fake()->randomElements($titles, min($count, count($titles)));

                foreach ($selectedTitles as $title) {
                    Subtask::create([
                        'uuid' => Str::uuid(),
                        'task_id' => $task->id,
                        'title' => $title,
                        'is_completed' => fake()->boolean(30),
                    ]);
                }
            }
        });
    }
}
