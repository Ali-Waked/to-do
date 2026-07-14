<?php

namespace App\Notifications;

use App\Mail\TaskAssignedEmail;
use App\Models\Task;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TaskAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Task $task,
        public User $assigner,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New task assigned: '.$this->task->title)
            ->greeting('Hi '.$notifiable->name.'!')
            ->line($this->assigner->name.' has assigned you a new task.')
            ->line('**Task:** '.$this->task->title)
            ->line('**Priority:** '.ucfirst($this->task->priority))
            ->action('View Task', config('email.brand.website_url').'/tasks/'.$this->task->uuid)
            ->line('Thanks for using '.config('email.brand.name', config('app.name')).'!');
    }
}
