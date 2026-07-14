<?php

namespace App\Models;

use App\Enums\CategoryColor;
use App\Enums\CategoryIcon;
use App\Enums\TaskStatus;
use App\Models\Scopes\CategoryScope;
use App\Observers\CategoryObserver;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

#[Fillable(['uuid', 'name', 'description', 'user_id', 'color', 'icon'])]
class Category extends Model
{
    protected static function booted(): void
    {
        static::addGlobalScope(new CategoryScope);
        static::observe(CategoryObserver::class);
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    #[Override]
    public function uniqueIds()
    {
        return ['uuid'];
    }

    protected function casts(): array
    {
        return [
            'color' => CategoryColor::class,
            'icon' => CategoryIcon::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    protected function progress(): Attribute
    {
        return Attribute::make(get: function () {
            $total = $this->tasks()->count();
            $completed = $this->tasks()->where('status', TaskStatus::COMPLETED->value)->count();

            return $total > 0
                ? round(($completed / $total) * 100)
                : 0;
        });
    }
}
