<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddProjectMemberRequest;
use App\Http\Requests\StoreProjectRequest;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProjectController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $userId = $request->user()->id;
        $projects = Project::where(function ($query) use ($userId) {
            $query->whereHas('team', function ($q) use ($userId) {
                $q->where('owner_id', $userId);
            })->orWhereHas('team.members', function ($q) use ($userId) {
                $q->where('users.id', $userId);
            });
        })->with('team', 'creator', 'members')->get();

        return response()->json([
            'success' => true,
            'data' => $projects,
        ]);
    }

    public function store(StoreProjectRequest $request): JsonResponse
    {
        $project = Project::create([
            'team_id' => $request->input('team_id'),
            'created_by' => $request->user()->id,
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'status' => $request->input('status', 'planning'),
        ]);

        $project->members()->attach($request->user()->id, ['role' => 'product_owner']);

        session()->flash('success', 'Project "'.$project->name.'" created successfully.');

        return response()->json([
            'success' => true,
            'data' => $project->load('team'),
        ]);
    }

    public function show(Project $project)
    {
        $this->authorizeProject($project);

        return Inertia::render('Projects/ProjectBoard', [
            'project' => $project->load('team', 'creator', 'members', 'epics.userStories', 'backlogs', 'sprints'),
        ]);
    }

    public function addMember(AddProjectMemberRequest $request, Project $project)
    {
        $this->authorizeProject($project);

        if ($project->members()->where('user_id', $request->input('user_id'))->exists()) {
            return back()->withErrors(['user_id' => 'User is already a member of this project.']);
        }

        $project->members()->attach($request->input('user_id'), ['role' => $request->input('role')]);

        return back();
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
