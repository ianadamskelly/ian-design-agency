<?php

namespace App\Mail;

use App\Models\FreeResource;
use App\Models\Lead;
use App\Models\ResourceDownload;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ResourceDownloadRequested extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public FreeResource $resource,
        public Lead $lead,
        public ResourceDownload $download,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Your resource request: {$this->resource->title}",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.customer.resource-download-requested',
        );
    }
}
