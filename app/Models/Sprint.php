<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['project_id', 'name', 'goal', 'start_date', 'end_date', 'status'])]
class Sprint extends Model
{
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function backlogItems(): BelongsToMany
    {
        return $this->belongsToMany(ProductBacklog::class, 'sprint_tasks')
            ->withPivot('position')
            ->withTimestamps();
    }
}
