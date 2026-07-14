<?php

namespace App\Mail;

use App\Models\Task;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TaskCompletedEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Task $task,
        public User $completedBy,
        public User $notifyUser,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Task completed: '.$this->task->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.task-completed',
            with: [
                'task' => $this->task,
                'completedBy' => $this->completedBy,
                'notifyUser' => $this->notifyUser,
                'taskUrl' => config('email.brand.website_url').'/tasks/'.$this->task->uuid,
            ],
        );
    }
}
