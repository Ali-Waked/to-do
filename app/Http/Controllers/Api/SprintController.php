<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSprintRequest;
use App\Models\Project;
use App\Models\Sprint;
use Illuminate\Http\JsonResponse;

class SprintController extends Controller
{
    public function store(StoreSprintRequest $request, Project $project): JsonResponse
    {
        $this->authorizeProject($project);

        $sprint = $project->sprints()->create([
            'name' => $request->input('name'),
            'goal' => $request->input('goal'),
            'start_date' => $request->input('start_date'),
            'end_date' => $request->input('end_date'),
            'status' => $request->input('status', 'planned'),
        ]);

        if ($request->has('backlog_ids')) {
            foreach ($request->input('backlog_ids') as $index => $backlogId) {
                $sprint->backlogItems()->attach($backlogId, ['position' => $index]);
            }
        }

        return response()->json([
            'success' => true,
            'data' => $sprint->load('backlogItems'),
            'message' => 'Sprint created successfully.',
        ], 201);
    }

    public function show(Project $project, Sprint $sprint): JsonResponse
    {
        $this->authorizeProject($project);

        return response()->json([
            'success' => true,
            'data' => $sprint->load('backlogItems'),
        ]);
    }

    protected function authorizeProject(Project $project): void
    {
        abort_unless(
            $project->members()->where('user_id', auth()->id())->exists(),
            403,
            'You are not a member of this project.'
        );
    }
}
