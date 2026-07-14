<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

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
            'The Kanban board view is perfect for our agile workflow. Highly recommended.',
            'Real-time collaboration has made our remote team much more connected.',
            'The API integration capabilities are outstanding. We connected it with all our tools.',
            'Security features are top-notch. We feel confident storing sensitive project data here.',
            'The reporting feature helps us track progress and identify bottlenecks quickly.',
        ];

        Model::withoutEvents(function () use ($users, $contents) {
            foreach ($users->random(15) as $user) {
                $count = fake()->numberBetween(1, 2);
                $selectedContents = fake()->randomElements($contents, min($count, count($contents)));

                foreach ($selectedContents as $content) {
                    Testimonial::create([
                        'uuid' => Str::uuid(),
                        'user_id' => $user->id,
                        'author_name' => fake()->name(),
                        'author_role' => fake()->randomElement(['Developer', 'Designer', 'Product Manager', 'CEO', 'Team Lead', 'Freelancer']),
                        'author_company' => fake()->randomElement(['Tech Corp', 'Design Studio', 'StartupXYZ', 'InnovateLab', 'Digital Agency', 'CloudFirst']),
                        'content' => $content,
                        'rating' => fake()->randomElement([4, 5, 5, 5]),
                        'is_featured' => fake()->boolean(30),
                    ]);
                }
            }
        });
    }
}
