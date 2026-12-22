<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactMessage extends Mailable
{
    public function __construct(public array $data, public string $referrer = '')
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->data['form_email'], $this->data['form_name'])],
            subject: $this->data['form_subject'] ?? null ?: 'New Message | Contact Form',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contact');
    }
}
