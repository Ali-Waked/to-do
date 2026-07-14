<?php

namespace Database\Seeders;

use App\Models\ProductBacklog;
use App\Models\Project;
use App\Models\UserStory;
use Illuminate\Database\Seeder;

class ProductBacklogSeeder extends Seeder
{
    public function run(): void
    {
        $projects = Project::all();
        $userStories = UserStory::all();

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

        $position = 0;

        foreach ($projects as $project) {
            $count = fake()->numberBetween(3, 6);
            $selectedTitles = fake()->randomElements($titles, min($count, count($titles)));

            foreach ($selectedTitles as $title) {
                $hasStory = fake()->boolean(50);
                $storyId = null;

                if ($hasStory) {
                    $story = $userStories->random();
                    $storyId = $story->id;
                }

                ProductBacklog::create([
                    'project_id' => $project->id,
                    'user_story_id' => $storyId,
                    'title' => $title,
                    'description' => fake()->paragraph(1),
                    'priority' => fake()->randomElement(['low', 'medium', 'high']),
                    'position' => $position++,
                    'status' => fake()->randomElement(['backlog', 'todo', 'in_progress', 'completed']),
                ]);
            }
        }
    }
}
