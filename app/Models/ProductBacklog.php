<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['project_id', 'user_story_id', 'title', 'description', 'priority', 'position', 'status'])]
class ProductBacklog extends Model
{
    protected $table = 'product_backlogs';

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function userStory(): BelongsTo
    {
        return $this->belongsTo(UserStory::class);
    }
}
