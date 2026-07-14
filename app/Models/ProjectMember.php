<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['project_id', 'user_id', 'role'])]
class ProjectMember extends Model
{
    protected $table = 'project_members';
}
