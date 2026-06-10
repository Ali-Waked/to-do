<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard',DashboardController::class)->name('dashboard');
    Route::resource('tasks', TaskController::class)->names('tasks');
    Route::resource('categories', CategoryController::class)->names('categories');
});