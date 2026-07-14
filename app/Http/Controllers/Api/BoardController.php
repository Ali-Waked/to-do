<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class BoardController extends Controller
{
    public function show(Project $project): JsonResponse
    {
        abort_unless(
            $project->members()->where('user_id', auth()->id())->exists(),
            403,
            'You are not a member of this project.'
        );

        $sprintedBacklogIds = DB::table('sprint_tasks')
            ->pluck('product_backlog_id')
            ->toArray();

        return response()->json([
            'success' => true,
            'data' => [
                'project' => $project->load('team', 'creator'),
                'backlog' => $project->backlogs()
                    ->whereNotIn('id', $sprintedBacklogIds)
                    ->with('userStory')
                    ->orderBy('position')
                    ->get(),
                'sprints' => $project->sprints()
                    ->with(['backlogItems' => function ($query) {
                        $query->with('userStory');
                    }])
                    ->get(),
                'members' => $project->members,
            ],
        ]);
    }
}
