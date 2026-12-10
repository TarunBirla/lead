<?php

namespace App\Mail;

use App\Models\TechnologyAuditRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AuditRequestNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public TechnologyAuditRequest $auditRequest)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [$this->auditRequest->email],
            subject: 'New Free Technology Audit Request: ' . $this->auditRequest->company_name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.audit-notification',
        );
    }
}
