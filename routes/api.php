<?php

use App\Http\Controllers\Api\AiTaskController;
use App\Http\Controllers\Api\BoardController;
use App\Http\Controllers\Api\EpicController;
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

    // Teams
    Route::apiResource('teams', TeamController::class);
    Route::post('/teams/{team}/members', [TeamController::class, 'addMember']);
    Route::delete('/teams/{team}/members/{user}', [TeamController::class, 'removeMember']);

    // Projects
    Route::apiResource('projects', ProjectController::class)->only(['index', 'store', 'show']);
    Route::post('/projects/{project}/members', [ProjectController::class, 'addMember']);

    // Epics
    Route::post('/projects/{project}/epics', [EpicController::class, 'store']);
    Route::get('/projects/{project}/epics/{epic}', [EpicController::class, 'show']);

    // User Stories
    Route::post('/projects/{project}/stories', [UserStoryController::class, 'store']);
    Route::get('/projects/{project}/stories/{userStory}', [UserStoryController::class, 'show']);

    // Product Backlog
    Route::post('/projects/{project}/backlog', [App\Http\Controllers\Api\ProductBacklogController::class, 'store']);

    // Sprints
    Route::post('/projects/{project}/sprints', [SprintController::class, 'store']);
    Route::get('/projects/{project}/sprints/{sprint}', [SprintController::class, 'show']);

    // Board
    Route::get('/projects/{project}/board', [BoardController::class, 'show']);
});
