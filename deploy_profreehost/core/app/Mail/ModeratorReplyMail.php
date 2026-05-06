<?php

namespace App\Mail;

use App\Models\MoodEntry;
use App\Models\MoodEntryMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ModeratorReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public MoodEntry $moodEntry,
        public MoodEntryMessage $replyMessage
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: 'no-reply@moodjournal.com',
            subject: 'New Moderator Reply in Your Mood Entry',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.moderator_reply',
        );
    }
}
