<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\View;
use App\Models\Category;
use App\Http\Requests\AddCategoryRequest;
use App\Http\Requests\EditCategoryRequest;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */ 
    public function index():View
    {
        $categories =  Category::query()
                        ->select('categories.*')
                        ->withCount([
                            'tasks',
                            'tasks as completed_tasks_count' => function ($query) {
                                $query->where('status', 'completed');
                            }
                        ])
                        ->get();    
        return view('categories.index',compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create():View
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AddCategoryRequest $request):RedirectResponse
    {
        $data = $request->validated();
        Category::create($data);
        return redirect()->route('categories.index')->with('success', 'Category created successfully');
    }

    /**
     * Display the specified resource.
     */
   public function show(Category $category):View
    {
        $category->load([
            'tasks' => function ($query) {
                $query->latest();
            }
        ]);

        $tasks = $category->tasks;

        $totalTasks = $tasks->count();
        $completedTasks = $tasks->where('status', \App\Enums\TaskStatus::COMPLETED)->count();
        $highPriority = $tasks->where('priority', \App\Enums\TaskPriority::HIGH)->count();
        $overdue = $tasks->where('due_date', '<', now())
                        ->where('status', '!=', \App\Enums\TaskStatus::COMPLETED)
                        ->count();

        $stats = [
            'progress' => $totalTasks > 0
                ? round(($completedTasks / $totalTasks) * 100)
                : 0,
            'active' => $totalTasks - $completedTasks,
            'high' => $highPriority,
            'overdue' => $overdue,
        ];

        return view('categories.show', [
            'category' => $category,
            'tasks' => $tasks,
            'stats' => $stats,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category):View
    {
        return view('categories.edit',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EditCategoryRequest $request, Category $category):RedirectResponse
    {
        $data = $request->validated();
        $category->update($data);
        return redirect()->route('categories.index')->with('success', 'Category updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category):RedirectResponse
    {
        $category->delete();
        return redirect()->route('category.index')->with('success', 'Category deleted successfully');
    }
}
