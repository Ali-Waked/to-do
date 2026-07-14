<?php

namespace Database\Seeders;

use App\Models\ProductBacklog;
use App\Models\Sprint;
use Illuminate\Database\Seeder;

class SprintTaskSeeder extends Seeder
{
    public function run(): void
    {
        $sprints = Sprint::all();

        foreach ($sprints as $sprint) {
            $backlogs = ProductBacklog::where('project_id', $sprint->project_id)
                ->inRandomOrder()
                ->take(fake()->numberBetween(2, 5))
                ->get();

            $position = 0;

            foreach ($backlogs as $backlog) {
                $sprint->backlogItems()->attach($backlog->id, ['position' => $position++]);
            }
        }
    }
}
