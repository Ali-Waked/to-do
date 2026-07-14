<?php

namespace App\Observers;

use App\Models\Subtask;
use App\Services\TaskStatusService;
use Illuminate\Support\Str;

class SubtaskObserver
{
    public function __construct(
        private TaskStatusService $statusService
    ) {}

    public function creating(Subtask $subtask): void
    {
        $subtask->uuid = Str::uuid();
    }

    public function created(Subtask $subtask): void
    {
        $this->statusService->syncParentStatus($subtask->task);
    }

    public function updated(Subtask $subtask): void
    {
        if ($subtask->isDirty('is_completed')) {
            $this->statusService->syncParentStatus($subtask->task);
        }
    }

    public function deleted(Subtask $subtask): void
    {
        $this->statusService->syncParentStatus($subtask->task);
    }

    public function restored(Subtask $subtask): void
    {
        $this->statusService->syncParentStatus($subtask->task);
    }
}
