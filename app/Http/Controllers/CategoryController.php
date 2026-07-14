<?php

namespace App\Http\Controllers;

use App\Enums\CategoryColor;
use App\Enums\CategoryIcon;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Http\Requests\AddCategoryRequest;
use App\Http\Requests\EditCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $perPage = 12;

        $query = Category::query()
            ->select('categories.*')
            ->where('user_id', $userId)
            ->withCount([
                'tasks',
                'tasks as completed_tasks_count' => function ($query) {
                    $query->where('status', 'completed');
                },
            ]);

        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('description', 'like', '%'.$request->search.'%');
            });
        }

        $categories = $query->orderBy('name')->paginate($perPage)->withQueryString();

        $allCategories = Category::where('user_id', $userId)
            ->withCount([
                'tasks',
                'tasks as completed_tasks_count' => function ($query) {
                    $query->where('status', 'completed');
                },
            ])
            ->get();

        $totalCategories = $allCategories->count();
        $mostUsedCategory = $allCategories->sortByDesc('tasks_count')->first();
        $tasksInCategories = $allCategories->sum('tasks_count');

        $stats = [
            'total' => $totalCategories,
            'mostUsed' => $mostUsedCategory?->name ?? 'N/A',
            'tasksInCategories' => $tasksInCategories,
        ];

        return Inertia::render('Categories/Index', [
            'categories' => $categories,
            'stats' => $stats,
            'filters' => $request->only(['search']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Categories/Create', [
            'colors' => collect(CategoryColor::cases())->map(fn ($c) => ['value' => $c->value, 'label' => $c->label()])->values()->toArray(),
            'icons' => collect(CategoryIcon::cases())->map(fn ($i) => ['value' => $i->value, 'label' => $i->label()])->values()->toArray(),
        ]);
    }

    public function store(AddCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        Category::create($data);

        return redirect()->route('categories.index')->with('success', 'Category created successfully');
    }

    public function show(Category $category)
    {
        $category->load([
            'tasks' => function ($query) {
                $query->latest();
            },
        ]);

        $tasks = $category->tasks;

        $totalTasks = $tasks->count();
        $completedTasks = $tasks->where('status', TaskStatus::COMPLETED)->count();
        $highPriority = $tasks->where('priority', TaskPriority::HIGH)->count();
        $overdue = $tasks->where('due_date', '<', now())
            ->where('status', '!=', TaskStatus::COMPLETED)
            ->count();

        $stats = [
            'progress' => $totalTasks > 0
                ? round(($completedTasks / $totalTasks) * 100)
                : 0,
            'active' => $totalTasks - $completedTasks,
            'high' => $highPriority,
            'overdue' => $overdue,
        ];

        return Inertia::render('Categories/Show', [
            'category' => $category,
            'tasks' => $tasks->values(),
            'stats' => $stats,
        ]);
    }

    public function edit(Category $category)
    {
        return Inertia::render('Categories/Edit', [
            'category' => $category,
            'colors' => collect(CategoryColor::cases())->map(fn ($c) => ['value' => $c->value, 'label' => $c->label()])->values()->toArray(),
            'icons' => collect(CategoryIcon::cases())->map(fn ($i) => ['value' => $i->value, 'label' => $i->label()])->values()->toArray(),
        ]);
    }

    public function update(EditCategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();
        $category->update($data);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Category deleted successfully');
    }
}
