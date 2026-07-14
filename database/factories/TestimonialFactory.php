<?php

namespace Database\Factories;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TestimonialFactory extends Factory
{
    protected $model = Testimonial::class;

    public function definition(): array
    {
        $contents = [
            'This application has completely transformed how I manage my daily tasks. The intuitive interface makes it a pleasure to use.',
            'I love the categorization feature. It helps me keep my work and personal tasks separate and organized.',
            'The AI task generator is a game-changer. It saves me hours of planning every week.',
            'Best project management tool I have ever used. The sprint planning feature is incredibly useful.',
            'Simple yet powerful. Exactly what I needed for my team projects.',
            'The dark mode is beautiful and easy on the eyes. Great attention to detail.',
            'I have tried many task managers, but this one stands out with its clean design and smart features.',
            'The collaborative features have improved our team productivity by at least 30%.',
            'Love how the backlog planning works with the AI suggestions. It is like having a personal project manager.',
            'The mobile experience is fantastic. I can manage my tasks on the go without any issues.',
            'Highly recommend this to anyone looking for a clean, efficient task management solution.',
            'The analytics dashboard gives me great insights into my productivity patterns.',
            'Integration with our existing workflow was seamless. The team loves it.',
            'The subtask feature helps me break down complex tasks into manageable pieces.',
            'Excellent customer support and regular updates. This team really cares about their product.',
        ];

        return [
            'uuid' => Str::uuid(),
            'user_id' => User::factory(),
            'author_name' => fake()->name(),
            'author_role' => fake()->randomElement(['Developer', 'Designer', 'Product Manager', 'CEO', 'Team Lead', 'Freelancer']),
            'author_company' => fake()->randomElement(['Tech Corp', 'Design Studio', 'StartupXYZ', 'InnovateLab', 'Digital Agency', 'CloudFirst']),
            'content' => fake()->randomElement($contents),
            'rating' => fake()->randomElement([4, 5, 5, 5]),
            'is_featured' => fake()->boolean(30),
        ];
    }
}
