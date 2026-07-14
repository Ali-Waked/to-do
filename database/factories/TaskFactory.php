<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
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

        return [
            'uuid' => Str::uuid(),
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => fake()->randomElement($titles),
            'description' => fake()->paragraph(2),
            'status' => fake()->randomElement(['todo', 'in_progress', 'completed']),
            'priority' => fake()->randomElement(['low', 'medium', 'high']),
            'due_date' => fake()->dateTimeBetween('-1 month', '+2 months'),
            'reminder_time' => fake()->optional(0.3)->time('H:i'),
        ];
    }
}
