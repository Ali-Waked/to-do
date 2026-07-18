<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSprintRequest;
use App\Models\ProductBacklog;
use App\Models\Project;
use App\Models\Sprint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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

    public function attachItem(Request $request, Project $project, Sprint $sprint): JsonResponse
    {
        $this->authorizeProject($project);

        $backlogId = $request->input('backlog_id') ?? $request->json('backlog_id');

        if (! $backlogId) {
            return response()->json([
                'success' => false,
                'message' => 'backlog_id is required.',
                'received' => $request->all(),
            ], 422);
        }

        $backlogItem = ProductBacklog::find($backlogId);

        if (! $backlogItem) {
            return response()->json([
                'success' => false,
                'message' => 'Backlog item not found.',
            ], 404);
        }

        if ($sprint->backlogItems()->where('product_backlog_id', $backlogId)->exists()) {
            return response()->json([
                'success' => true,
                'data' => $sprint->load('backlogItems.userStory'),
                'message' => 'Item is already in this sprint.',
            ]);
        }

        $maxPosition = $sprint->backlogItems()->max('sprint_tasks.position') ?? -1;

        $sprint->backlogItems()->attach($backlogId, ['position' => $maxPosition + 1]);

        return response()->json([
            'success' => true,
            'data' => $sprint->load('backlogItems.userStory'),
            'message' => 'Item added to sprint.',
        ]);
    }

    public function detachItem(Request $request, Project $project, Sprint $sprint): JsonResponse
    {
        $this->authorizeProject($project);

        $request->validate([
            'backlog_id' => 'required|exists:product_backlogs,id',
        ]);

        $sprint->backlogItems()->detach($request->input('backlog_id'));

        return response()->json([
            'success' => true,
            'message' => 'Item removed from sprint.',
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
