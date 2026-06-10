<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Http\Requests\AddTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Contracts\View\View;
use App\Models\Category;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index():View
    {
        return view('tasks.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create():View
    {
        $categories=Category::all();
        return view('tasks.create',['categories'=>$categories]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AddTaskRequest $request):RedirectResponse
    {
        $task = Task::create($request->validated());
        return to_route('tasks.index')->with('success','Task has been added !');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task):View
    {
        return view('tasks.edit',compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task):View
    {
        return view('tasks.edit',compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request,Task $task)
    {
        $task->update($request->validated());
        return to_route('tasks.index')->with('success','Task has been updated !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task):RedirectResponse
    {
        $task->delete();
        return to_route('tasks.index')->with('success','Task has been deleted !');
    }
}
