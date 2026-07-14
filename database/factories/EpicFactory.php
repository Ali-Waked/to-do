<?php

namespace Database\Factories;

use App\Models\Epic;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

class EpicFactory extends Factory
{
    protected $model = Epic::class;

    public function definition(): array
    {
        $titles = [
            'Authentication & Authorization', 'User Management', 'Dashboard & Analytics',
            'Payment Processing', 'Notification System', 'Search & Filtering',
            'File Management', 'Reporting & Exports', 'Admin Panel',
            'API Integration', 'Real-time Features', 'Mobile Optimization',
            'Security & Compliance', 'Performance Optimization', 'Internationalization',
            'Social Features', 'Content Management', 'Workflow Automation',
            'Data Visualization', 'Audit & Logging', 'Multi-tenancy',
            'Accessibility', 'Testing Infrastructure', 'Deployment Pipeline',
        ];

        return [
            'project_id' => Project::factory(),
            'title' => fake()->unique()->randomElement($titles),
            'description' => fake()->paragraph(2),
            'priority' => fake()->randomElement(['low', 'medium', 'high']),
            'status' => fake()->randomElement(['planning', 'in_progress', 'completed']),
        ];
    }
}
