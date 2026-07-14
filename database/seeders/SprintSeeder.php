<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Sprint;
use Illuminate\Database\Seeder;

class SprintSeeder extends Seeder
{
    public function run(): void
    {
        $projects = Project::all();

        $goals = [
            'Complete authentication module', 'Build core dashboard features',
            'Implement payment processing', 'Launch MVP features',
            'Fix critical bugs and improve stability', 'Add notification system',
            'Optimize performance', 'Complete API integration',
            'Build admin panel', 'Implement search and filtering',
            'Add export functionality', 'Complete testing coverage',
            'Deploy to production', 'Implement real-time features',
            'Build mobile responsive design', 'Add internationalization support',
        ];

        foreach ($projects as $project) {
            $count = fake()->numberBetween(1, 4);

            for ($i = 0; $i < $count; $i++) {
                $startDate = fake()->dateTimeBetween('-3 months', '+1 month');
                $endDate = (clone $startDate)->modify('+2 weeks');

                Sprint::create([
                    'project_id' => $project->id,
                    'name' => 'Sprint '.($i + 1),
                    'goal' => fake()->randomElement($goals),
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d'),
                    'status' => fake()->randomElement(['planned', 'active', 'completed']),
                ]);
            }
        }
    }
}
