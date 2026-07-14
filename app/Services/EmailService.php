<?php

namespace App\Services;

use App\Mail\PasswordChangedEmail;
use App\Mail\TaskAssignedEmail;
use App\Mail\TaskCompletedEmail;
use App\Mail\TeamInvitationEmail;
use App\Mail\WelcomeEmail;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class EmailService
{
    public function sendWelcome(User $user): void
    {
        Mail::to($user->email)->send(new WelcomeEmail($user));
    }

    public function sendTeamInvitation(User $invitee, Team $team, User $inviter, string $role): void
    {
        Mail::to($invitee->email)->send(new TeamInvitationEmail($invitee, $team, $inviter, $role));
    }

    public function sendTaskAssigned(Task $task, User $assignee, User $assigner): void
    {
        Mail::to($assignee->email)->send(new TaskAssignedEmail($task, $assignee, $assigner));
    }

    public function sendTaskCompleted(Task $task, User $completedBy, User $notifyUser): void
    {
        Mail::to($notifyUser->email)->send(new TaskCompletedEmail($task, $completedBy, $notifyUser));
    }

    public function sendPasswordChanged(User $user): void
    {
        Mail::to($user->email)->send(new PasswordChangedEmail($user));
    }
}
