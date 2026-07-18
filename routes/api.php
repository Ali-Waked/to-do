<?php

use App\Http\Controllers\Api\AiTaskController;
use App\Http\Controllers\Api\BoardController;
use App\Http\Controllers\Api\EpicController;
use App\Http\Controllers\Api\ProductBacklogController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\SprintController;
use App\Http\Controllers\Api\TeamController;
use App\Http\Controllers\Api\UserStoryController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'throttle:30,1'])->group(function () {
    // AI Routes
    Route::post('/ai/tasks/generate', [AiTaskController::class, 'generateTasks']);
    Route::post('/ai/backlog/generate', [AiTaskController::class, 'generateBacklog']);
    Route::post('/ai/tasks/save', [AiTaskController::class, 'saveTasks']);
    Route::post('/ai/backlog/save', [AiTaskController::class, 'saveBacklog']);
    Route::post('/ai/backlog/save-as-project', [AiTaskController::class, 'saveBacklogAsNewProject']);

    // Teams
    Route::prefix('teams')->group(function () {
        Route::get('/', [TeamController::class, 'index'])->name('api.teams.index');
        Route::post('/', [TeamController::class, 'store'])->name('api.teams.store');
        Route::get('/{team}', [TeamController::class, 'show'])->name('api.teams.show');
        Route::put('/{team}', [TeamController::class, 'update'])->name('api.teams.update');
        Route::delete('/{team}', [TeamController::class, 'destroy'])->name('api.teams.destroy');
        Route::post('/{team}/members', [TeamController::class, 'addMember'])->name('api.teams.members.store');
        Route::delete('/{team}/members/{user}', [TeamController::class, 'removeMember'])->name('api.teams.members.destroy');
    });

    // Projects
    Route::prefix('projects')->group(function () {
        Route::get('/', [ProjectController::class, 'index'])->name('api.projects.index');
        Route::post('/', [ProjectController::class, 'store'])->name('api.projects.store');
        Route::get('/{project}', [ProjectController::class, 'show'])->name('api.projects.show');
        Route::post('/{project}/members', [ProjectController::class, 'addMember'])->name('api.projects.members.store');
    });

    // Epics
    Route::post('/projects/{project}/epics', [EpicController::class, 'store']);
    Route::get('/projects/{project}/epics/{epic}', [EpicController::class, 'show']);

    // User Stories
    Route::post('/projects/{project}/stories', [UserStoryController::class, 'store']);
    Route::get('/projects/{project}/stories/{userStory}', [UserStoryController::class, 'show']);

    // Product Backlog
    Route::post('/projects/{project}/backlog', [ProductBacklogController::class, 'store']);

    // Sprints
    Route::post('/projects/{project}/sprints', [SprintController::class, 'store']);
    Route::get('/projects/{project}/sprints/{sprint}', [SprintController::class, 'show']);
    Route::post('/projects/{project}/sprints/{sprint}/items', [SprintController::class, 'attachItem']);
    Route::delete('/projects/{project}/sprints/{sprint}/items', [SprintController::class, 'detachItem']);

    // Board
    Route::get('/projects/{project}/board', [BoardController::class, 'show']);
});
