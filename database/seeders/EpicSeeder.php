<?php

namespace Database\Seeders;

use App\Models\Epic;
use App\Models\Project;
use Illuminate\Database\Seeder;

class EpicSeeder extends Seeder
{
    public function run(): void
    {
        $projects = Project::all();

        $epicTitles = [
            'Authentication & Authorization', 'User Management', 'Dashboard & Analytics',
            'Payment Processing', 'Notification System', 'Search & Filtering',
            'File Management', 'Reporting & Exports', 'Admin Panel',
            'API Integration', 'Real-time Features', 'Mobile Optimization',
            'Security & Compliance', 'Performance Optimization', 'Internationalization',
            'Social Features', 'Content Management', 'Workflow Automation',
            'Data Visualization', 'Audit & Logging', 'Multi-tenancy',
            'Accessibility', 'Testing Infrastructure', 'Deployment Pipeline',
        ];

        foreach ($projects as $project) {
            $count = fake()->numberBetween(2, 5);
            $selectedTitles = fake()->randomElements($epicTitles, min($count, count($epicTitles)));

            foreach ($selectedTitles as $title) {
                Epic::create([
                    'project_id' => $project->id,
                    'title' => $title,
                    'description' => fake()->paragraph(2),
                    'priority' => fake()->randomElement(['low', 'medium', 'high']),
                    'status' => fake()->randomElement(['planning', 'in_progress', 'completed']),
                ]);
            }
        }
    }
}
