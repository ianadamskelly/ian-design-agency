<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class DueFollowUpDigest extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Collection $leads)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'CRM follow-ups due today',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.admin.due-follow-up-digest',
        );
    }
}
