<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductBacklogRequest;
use App\Models\ProductBacklog;
use App\Models\Project;
use Illuminate\Http\JsonResponse;

class ProductBacklogController extends Controller
{
    public function store(StoreProductBacklogRequest $request, Project $project): JsonResponse
    {
        $this->authorizeProject($project);

        $maxPosition = $project->backlogs()->max('position') ?? 0;

        $backlog = ProductBacklog::create([
            'project_id' => $project->id,
            'user_story_id' => $request->input('user_story_id'),
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'priority' => $request->input('priority', 'medium'),
            'position' => $request->input('position', $maxPosition + 1),
            'status' => $request->input('status', 'backlog'),
        ]);

        return response()->json([
            'success' => true,
            'data' => $backlog,
            'message' => 'Backlog item created successfully.',
        ], 201);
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
