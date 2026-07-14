<?php

namespace App\Models;

use App\Models\Scopes\TestimonialScope;
use App\Observers\TestimonialObserver;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'uuid', 'author_name', 'author_role', 'author_company', 'content', 'rating', 'is_featured'])]
class Testimonial extends Model
{
    protected static function booted(): void
    {
        static::addGlobalScope(new TestimonialScope);
        static::observe(TestimonialObserver::class);
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
