<?php

namespace App\Mail;

use App\Models\TechnologyAuditRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AuditRequestAcknowledgement extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public TechnologyAuditRequest $auditRequest)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [config('nexteck.contact_email')],
            subject: 'Your Free Technology Audit Request — Nexteck Consulting',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.audit-acknowledgement',
        );
    }
}
