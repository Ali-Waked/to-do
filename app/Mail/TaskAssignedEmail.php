<?php

namespace App\Mail;

use App\Models\Task;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TaskAssignedEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Task $task,
        public User $assignee,
        public User $assigner,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New task assigned: '.$this->task->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.task-assigned',
            with: [
                'task' => $this->task,
                'assignee' => $this->assignee,
                'assigner' => $this->assigner,
                'taskUrl' => config('email.brand.website_url').'/tasks/'.$this->task->uuid,
            ],
        );
    }
}
