<?php

namespace Database\Factories;

use App\Models\ProductBacklog;
use App\Models\Project;
use App\Models\UserStory;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductBacklogFactory extends Factory
{
    protected $model = ProductBacklog::class;

    public function definition(): array
    {
        $titles = [
            'Implement user registration flow', 'Build login page', 'Create dashboard layout',
            'Add task creation form', 'Implement search functionality', 'Build notification system',
            'Create user profile page', 'Add data export feature', 'Implement file upload',
            'Build admin dashboard', 'Add reporting module', 'Create settings page',
            'Implement email notifications', 'Build API endpoints', 'Add authentication middleware',
            'Create onboarding flow', 'Implement dark mode', 'Add pagination',
            'Build chart components', 'Create audit log viewer', 'Implement caching layer',
            'Add rate limiting', 'Build webhook system', 'Create import feature',
            'Implement real-time updates', 'Build mobile responsive layout', 'Add keyboard shortcuts',
            'Create batch operations', 'Implement drag-and-drop', 'Build comment system',
        ];

        return [
            'project_id' => Project::factory(),
            'user_story_id' => fake()->optional(0.6)->unique()->ref(UserStory::class),
            'title' => fake()->unique()->randomElement($titles),
            'description' => fake()->paragraph(1),
            'priority' => fake()->randomElement(['low', 'medium', 'high']),
            'position' => fake()->numberBetween(0, 50),
            'status' => fake()->randomElement(['backlog', 'todo', 'in_progress', 'completed']),
        ];
    }
}
