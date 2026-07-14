<?php

namespace App\Mail;

use App\Models\Team;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TeamInvitationEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $invitee,
        public Team $team,
        public User $inviter,
        public string $role,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->inviter->name.' invited you to join '.$this->team->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.team-invitation',
            with: [
                'invitee' => $this->invitee,
                'team' => $this->team,
                'inviter' => $this->inviter,
                'role' => $this->role,
                'acceptUrl' => config('email.brand.website_url').'/teams/'.$this->team->id,
            ],
        );
    }
}
