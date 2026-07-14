<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Sprint;
use Illuminate\Database\Eloquent\Factories\Factory;

class SprintFactory extends Factory
{
    protected $model = Sprint::class;

    public function definition(): array
    {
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

        $startDate = fake()->dateTimeBetween('-3 months', '+1 month');
        $endDate = (clone $startDate)->modify('+2 weeks');

        return [
            'project_id' => Project::factory(),
            'name' => fake()->randomElement(['Sprint 1', 'Sprint 2', 'Sprint 3', 'Sprint 4', 'Sprint 5', 'Sprint 6', 'Sprint 7', 'Sprint 8']),
            'goal' => fake()->randomElement($goals),
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'status' => fake()->randomElement(['planned', 'active', 'completed']),
        ];
    }
}
