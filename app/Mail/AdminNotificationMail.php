<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $userEmail,
        public array $data,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->data['subject'],
            replyTo: [new Address($this->userEmail)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.admin-notification');
    }
}