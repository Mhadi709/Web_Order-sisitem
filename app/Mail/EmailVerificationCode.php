<?php

namespace App\Mail;

use DateTimeInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class EmailVerificationCode extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $recipientName,
        public readonly string $recipientEmail,
        public readonly int $recipientUserId,
        public readonly DateTimeInterface $expiresAt,
        public readonly string $code,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address((string) config('mail.from.address'), 'Lapis & Seduh'),
            subject: 'Verifikasi email Lapis & Seduh',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.email-verification',
            with: [
                'recipientName' => $this->recipientName,
                'recipientEmail' => $this->recipientEmail,
                'code' => $this->code,
                'verificationUrl' => URL::temporarySignedRoute(
                    'email.verification.show',
                    $this->expiresAt,
                    ['user' => $this->recipientUserId],
                ),
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
