<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Enums\TaskStatus;
use App\Observers\TaskObserver;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
#[Fillable(['user_id','uuid', 'title', 'description', 'status','category_id'])]
class Task extends Model
{
    protected function casts():array {
        return [
            'status' => TaskStatus::class,
        ];
    }
    protected static function booted():void {
        static::observe(TaskObserver::class);
    }
}
