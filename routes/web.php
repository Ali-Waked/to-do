<?php

use App\Http\Controllers\Api\TeamController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TestimonialController;
use App\Models\Category;
use App\Models\Project;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', LandingPageController::class)->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('tasks', TaskController::class)->names('tasks');
    Route::patch('/tasks/{task}/toggle-status', [TaskController::class, 'toggleStatus'])->name('tasks.toggle-status');
    Route::patch('/subtasks/{subtask}/toggle', [TaskController::class, 'toggleSubtask'])->name('subtasks.toggle');
    Route::resource('categories', CategoryController::class)->names('categories');
    Route::resource('testimonials', TestimonialController::class)->names('testimonials');

    Route::get('/ai/generator', function () {
        $categories = Category::orderBy('name')->get(['id', 'name']);

        return Inertia::render('Ai/Generator', ['categories' => $categories]);
    })->name('ai.generator');

    Route::get('/ai/backlog', function () {
        return Inertia::render('Ai/Backlog');
    })->name('ai.backlog');

    // Teams
    Route::get('/teams', function (Request $request) {
        $teams = $request->user()->teams()->with('owner', 'members')->get();

        return Inertia::render('Teams/TeamList', ['teams' => $teams]);
    })->name('teams.index');

    Route::get('/teams/create', function () {
        return Inertia::render('Teams/TeamCreate');
    })->name('teams.create');

    Route::post('/teams', [TeamController::class, 'store'])->name('teams.store');

    Route::get('/teams/{team}', function ($teamId) {
        $team = Team::findOrFail($teamId);

        return Inertia::render('Teams/TeamDetails', [
            'team' => $team->load('owner', 'members', 'projects'),
        ]);
    })->name('teams.show');

    // Projects
    Route::get('/projects', function (Request $request) {
        $userId = $request->user()->id;
        $projects = Project::where(function ($query) use ($userId) {
            $query->whereHas('team', function ($q) use ($userId) {
                $q->where('owner_id', $userId);
            })->orWhereHas('team.members', function ($q) use ($userId) {
                $q->where('users.id', $userId);
            });
        })->with('team', 'creator', 'members', 'epics', 'sprints')->get();

        return Inertia::render('Projects/ProjectList', ['projects' => $projects]);
    })->name('projects.index');

    Route::get('/projects/create', function (Request $request) {
        $teams = $request->user()->teams()->get();

        return Inertia::render('Projects/ProjectCreate', ['teams' => $teams]);
    })->name('projects.create');

    Route::get('/projects/{project}', function ($projectId) {
        $project = Project::findOrFail($projectId);

        return Inertia::render('Projects/ProjectBoard', [
            'project' => $project->load('team', 'creator', 'members', 'epics.userStories', 'backlogs.userStory', 'sprints.backlogItems.userStory'),
        ]);
    })->name('projects.show');
});
