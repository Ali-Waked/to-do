<?php

namespace App\Http\Controllers;

use App\Enums\TaskStatus;
use App\Http\Requests\AddTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Category;
use App\Models\Subtask;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        $perPage = 15;

        $query = Task::with(['category', 'subtasks'])
            ->where('user_id', $userId)
            ->latest();

        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->has('search') && $request->search) {
            $query->where('title', 'like', '%'.$request->search.'%');
        }

        $tasks = $query->paginate($perPage)->withQueryString();

        return Inertia::render('Tasks/Index', [
            'tasks' => $tasks,
            'categories' => Category::where('user_id', $userId)->get(),
            'filters' => $request->only(['status', 'search']),
        ]);
    }

    public function create(Request $request)
    {
        return Inertia::render('Tasks/Create', [
            'categories' => Category::where('user_id', $request->user()->id)->get(),
        ]);
    }

    public function store(AddTaskRequest $request): RedirectResponse
    {
        $task = Task::create($request->validated());

        $this->syncSubtasks($task, $request->input('subtasks', []));

        return to_route('tasks.index')->with('success', 'Task has been added !');
    }

    public function show(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 403);

        return Inertia::render('Tasks/Edit', [
            'task' => $task->load(['category', 'subtasks']),
            'categories' => Category::where('user_id', $request->user()->id)->get(),
        ]);
    }

    public function edit(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 403);

        return Inertia::render('Tasks/Edit', [
            'task' => $task->load(['category', 'subtasks']),
            'categories' => Category::where('user_id', $request->user()->id)->get(),
        ]);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 403);

        $data = $request->validated();

        if ($task->subtasks()->exists() && isset($data['status'])) {
            unset($data['status']);
        }

        $task->update($data);

        $this->syncSubtasks($task, $request->input('subtasks', []));

        return to_route('tasks.index')->with('success', 'Task has been updated !');
    }

    public function destroy(Request $request, Task $task): RedirectResponse
    {
        abort_unless($task->user_id === $request->user()->id, 403);

        $task->delete();

        return to_route('tasks.index')->with('success', 'Task has been deleted !');
    }

    public function toggleStatus(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 403);

        if ($task->subtasks()->exists()) {
            return back()->with('error', 'Task status is automatically managed by subtasks.');
        }

        if ($request->has('status')) {
            $newStatus = $request->status;
        } else {
            $newStatus = match ($task->status) {
                TaskStatus::TODO => TaskStatus::IN_PROGRESS,
                TaskStatus::IN_PROGRESS => TaskStatus::COMPLETED,
                TaskStatus::COMPLETED => TaskStatus::TODO,
            };
        }

        $task->update(['status' => $newStatus]);

        return back()->with('success', 'Task status updated');
    }

    public function toggleSubtask(Request $request, Subtask $subtask)
    {
        abort_unless($subtask->task->user_id === $request->user()->id, 403);

        $subtask->update(['is_completed' => ! $subtask->is_completed]);

        return back()->with('success', 'Subtask updated');
    }

    private function syncSubtasks(Task $task, array $subtasks): void
    {
        $existingIds = $task->subtasks()->pluck('id')->toArray();
        $incomingIds = [];

        foreach ($subtasks as $subtaskData) {
            $title = trim($subtaskData['title'] ?? '');

            if ($title === '') {
                continue;
            }

            $existing = $task->subtasks()
                ->where('title', $title)
                ->first();

            if ($existing) {
                $existing->update(['is_completed' => $subtaskData['is_completed'] ?? false]);
                $incomingIds[] = $existing->id;
            } else {
                $new = $task->subtasks()->create([
                    'title' => $title,
                    'is_completed' => $subtaskData['is_completed'] ?? false,
                ]);
                $incomingIds[] = $new->id;
            }
        }

        $toDelete = array_diff($existingIds, $incomingIds);

        if (! empty($toDelete)) {
            Subtask::whereIn('id', $toDelete)->delete();
        }
    }
}
