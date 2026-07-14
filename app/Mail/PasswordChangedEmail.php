<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordChangedEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your password has been changed',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.password-changed',
            with: [
                'user' => $this->user,
                'supportUrl' => 'mailto:'.config('email.brand.support_email'),
            ],
        );
    }
}
