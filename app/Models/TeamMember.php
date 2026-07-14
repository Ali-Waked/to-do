<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['team_id', 'user_id', 'role'])]
class TeamMember extends Model
{
    protected $table = 'team_members';
}
