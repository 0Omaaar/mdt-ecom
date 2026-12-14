<?php

namespace App\Mail;

use App\Models\ContactSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class NotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $subject;
    public $receiver;
    public $content;
    public ?ContactSubmission $contact;

    /**
     * Create a new message instance.
     */
    public function __construct($subject, $receiver, $content, ?ContactSubmission $contact = null)
    {
        $this->subject = $subject;
        $this->receiver = $receiver;
        $this->content = $content;
        $this->contact = $contact;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $mailSubject = $this->contact
            ? 'Nouveau message client : ' . Str::squish((string) $this->contact->subject) . ' - MOBIDIGITECH'
            : 'Notification - MOBIDIGITECH';

        return new Envelope(
            subject: $mailSubject,
            replyTo: $this->contact ? [new Address($this->contact->email, Str::squish($this->contact->name))] : [],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.notification',
            with: [
                'subject' => $this->subject,
                'receiver' => $this->receiver,
                'content' => $this->content,
                'contact' => $this->contact,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
