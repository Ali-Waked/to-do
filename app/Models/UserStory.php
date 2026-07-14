<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['epic_id', 'title', 'description', 'acceptance_criteria', 'priority', 'story_points', 'status'])]
class UserStory extends Model
{
    protected function casts(): array
    {
        return [
            'acceptance_criteria' => 'array',
            'story_points' => 'integer',
        ];
    }

    public function epic(): BelongsTo
    {
        return $this->belongsTo(Epic::class);
    }
}
