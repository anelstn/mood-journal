<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DemoEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $senderName,
        public string $senderEmail,
        public string $receiverEmail,
        public string $subjectText,
        public string $bodyText
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [
                new Address($this->senderEmail, $this->senderName),
            ],
            subject: $this->subjectText
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.demo_markdown',
            with: [
                'senderName' => $this->senderName,
                'senderEmail' => $this->senderEmail,
                'receiverEmail' => $this->receiverEmail,
                'subjectText' => $this->subjectText,
                'bodyText' => $this->bodyText,
            ]
        );
    }

    public function attachments(): array
    {
        $attachment = public_path('uploads/web.jpg');

        if (!file_exists($attachment)) {
            return [];
        }

        return [
            \Illuminate\Mail\Mailables\Attachment::fromPath($attachment)
                ->as('web.jpg')
                ->withMime('image/jpeg'),
        ];
    }
}
