<?php

namespace App\Http\Controllers;

use App\Enums\TaskStatus;
use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $totalTasks = Task::where('user_id', $user->id)->count();
        $completedTasks = Task::where('user_id', $user->id)->where('status', TaskStatus::COMPLETED)->count();
        $pendingTasks = Task::where('user_id', $user->id)->whereIn('status', [TaskStatus::TODO, TaskStatus::IN_PROGRESS])->count();
        $overdueTasks = Task::where('user_id', $user->id)
            ->where('due_date', '<', now())
            ->where('status', '!=', TaskStatus::COMPLETED)
            ->count();
        $completionRate = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

        return Inertia::render('Dashboard', [
            'stats' => [
                'totalTasks' => $totalTasks,
                'completedTasks' => $completedTasks,
                'pendingTasks' => $pendingTasks,
                'overdueTasks' => $overdueTasks,
                'completionRate' => $completionRate,
            ],
            'recentTasks' => Task::with('category')
                ->where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get(),
            'categories' => Category::withCount('tasks')
                ->where('user_id', $user->id)
                ->get(),
        ]);
    }
}
