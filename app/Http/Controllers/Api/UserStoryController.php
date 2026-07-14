<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserStoryRequest;
use App\Models\Project;
use App\Models\UserStory;
use Illuminate\Http\JsonResponse;

class UserStoryController extends Controller
{
    public function store(StoreUserStoryRequest $request, Project $project): JsonResponse
    {
        $this->authorizeProject($project);

        $story = UserStory::create([
            'epic_id' => $request->input('epic_id'),
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'acceptance_criteria' => $request->input('acceptance_criteria'),
            'priority' => $request->input('priority', 'medium'),
            'story_points' => $request->input('story_points'),
            'status' => $request->input('status', 'backlog'),
        ]);

        return response()->json([
            'success' => true,
            'data' => $story,
            'message' => 'User story created successfully.',
        ], 201);
    }

    public function show(Project $project, UserStory $userStory): JsonResponse
    {
        $this->authorizeProject($project);

        return response()->json([
            'success' => true,
            'data' => $userStory->load('epic'),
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
