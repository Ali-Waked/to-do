<?php

namespace App\Notifications;

use App\Models\Team;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TeamMemberAddedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Team $team,
        public User $inviter,
        public string $role,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("You've Been Added to a Team")
            ->greeting("Hello {$notifiable->name},")
            ->line("You have been added to the **{$this->team->name}** team in **" . config('app.name') . "**.")
            ->line("**Invited by:** {$this->inviter->name}")
            ->line("**Assigned Role:** " . ucfirst($this->role))
            ->line('You can now access the team by logging into your account.')
            ->action('Open Application', url('/dashboard'))
            ->line('If you believe this was a mistake, please contact your administrator.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'team_id' => $this->team->id,
            'team_name' => $this->team->name,
            'inviter_id' => $this->inviter->id,
            'inviter_name' => $this->inviter->name,
            'role' => $this->role,
            'message' => "{$this->inviter->name} added you to the {$this->team->name} team as " . ucfirst($this->role),
        ];
    }
}
