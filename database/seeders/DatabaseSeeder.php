<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // Users first
            UserSeeder::class,

            // Personal tasks module
            CategorySeeder::class,
            TaskSeeder::class,
            SubtaskSeeder::class,

            // AI generated tasks
            AiGeneratedTaskSeeder::class,

            // Testimonials
            TestimonialSeeder::class,

            // Teams & collaboration
            TeamSeeder::class,
            TeamMemberSeeder::class,

            // Projects
            ProjectSeeder::class,
            ProjectMemberSeeder::class,

            // Agile module
            EpicSeeder::class,
            UserStorySeeder::class,
            ProductBacklogSeeder::class,
            SprintSeeder::class,
            SprintTaskSeeder::class,
        ]);
    }
}
