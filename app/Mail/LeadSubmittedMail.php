<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LeadSubmittedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $category,
        public readonly array $payload,
    ) {}

    public function envelope(): Envelope
    {
        $replyEmail = $this->payload['E-Posta'] ?? null;
        $replyTo = (is_string($replyEmail) && filter_var($replyEmail, FILTER_VALIDATE_EMAIL))
            ? [new Address($replyEmail, (string) ($this->payload['Ad Soyad'] ?? ''))]
            : [];

        return new Envelope(
            replyTo: $replyTo,
            subject: 'ATIA Web | Yeni ' . $this->category,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.lead-submitted',
        );
    }
}
