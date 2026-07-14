<?php

namespace App\Services;

use App\Enums\TaskStatus;
use App\Models\Task;

class TaskStatusService
{
    /**
     * Recalculate and update the parent task status based on its subtasks.
     */
    public function syncParentStatus(Task $task): void
    {
        if ($task->subtasks()->count() === 0) {
            return;
        }

        $newStatus = $this->calculateStatus($task);

        if ($task->status !== $newStatus) {
            $task->updateQuietly(['status' => $newStatus]);
        }
    }

    /**
     * Calculate the correct task status based on subtask completion.
     */
    public function calculateStatus(Task $task): TaskStatus
    {
        $total = $task->subtasks()->count();

        if ($total === 0) {
            return $task->status;
        }

        $completed = $task->subtasks()->where('is_completed', true)->count();

        return match (true) {
            $completed === 0 => TaskStatus::TODO,
            $completed === $total => TaskStatus::COMPLETED,
            default => TaskStatus::IN_PROGRESS,
        };
    }
}
