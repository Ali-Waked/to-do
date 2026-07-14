<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['sprint_id', 'product_backlog_id', 'position'])]
class SprintTask extends Model
{
    protected $table = 'sprint_tasks';
}
