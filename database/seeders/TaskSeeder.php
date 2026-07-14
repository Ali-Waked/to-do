<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::withoutGlobalScopes()->get();

        $titles = [
            'Review pull request', 'Update documentation', 'Fix login bug',
            'Design new dashboard', 'Write unit tests', 'Deploy to staging',
            'Set up CI/CD pipeline', 'Refactor authentication module',
            'Add email notifications', 'Create API endpoints', 'Optimize database queries',
            'Implement search feature', 'Add dark mode support', 'Fix responsive layout',
            'Write integration tests', 'Set up monitoring', 'Update dependencies',
            'Create user onboarding flow', 'Add export functionality', 'Implement caching',
            'Review security audit', 'Set up logging', 'Create admin panel',
            'Add file upload support', 'Implement rate limiting', 'Write API documentation',
            'Set up backup system', 'Create analytics dashboard', 'Add two-factor auth',
            'Implement webhooks', 'Fix memory leak', 'Add pagination',
            'Create notification system', 'Implement lazy loading', 'Add search filters',
            'Write end-to-end tests', 'Set up error tracking', 'Create role-based access',
            'Add data validation', 'Implement real-time updates', 'Fix cross-browser issues',
            'Add internationalization', 'Create mobile responsive design', 'Implement caching layer',
            'Add performance monitoring', 'Write security tests', 'Create deployment scripts',
            'Add feature flags', 'Implement A/B testing', 'Fix accessibility issues',
        ];

        Model::withoutEvents(function () use ($categories, $titles) {
            foreach ($categories as $category) {
                $count = fake()->numberBetween(2, 5);
                $selectedTitles = fake()->randomElements($titles, min($count, count($titles)));

                foreach ($selectedTitles as $title) {
                    Task::create([
                        'uuid' => Str::uuid(),
                        'user_id' => $category->user_id,
                        'category_id' => $category->id,
                        'title' => $title,
                        'description' => fake()->paragraph(2),
                        'status' => fake()->randomElement(['todo', 'in_progress', 'completed']),
                        'priority' => fake()->randomElement(['low', 'medium', 'high']),
                        'due_date' => fake()->dateTimeBetween('-1 month', '+2 months'),
                        'reminder_time' => fake()->optional(0.3)->time('H:i'),
                    ]);
                }
            }
        });
    }
}
