<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEpicRequest;
use App\Models\Epic;
use App\Models\Project;
use Illuminate\Http\JsonResponse;

class EpicController extends Controller
{
    public function store(StoreEpicRequest $request, Project $project): JsonResponse
    {
        $this->authorizeProject($project);

        $epic = $project->epics()->create([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'priority' => $request->input('priority', 'medium'),
            'status' => $request->input('status', 'planning'),
        ]);

        return response()->json([
            'success' => true,
            'data' => $epic,
            'message' => 'Epic created successfully.',
        ], 201);
    }

    public function show(Project $project, Epic $epic): JsonResponse
    {
        $this->authorizeProject($project);

        return response()->json([
            'success' => true,
            'data' => $epic->load('userStories'),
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
