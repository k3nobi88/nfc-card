<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NfcActivationInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $activationUrl,
        public string $cardLabel
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Activate Your NFC Connect Card'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.nfc-activation-invitation'
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
