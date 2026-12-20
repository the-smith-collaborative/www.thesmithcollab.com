<?php

namespace App\Mail;

use App\Models\InternInterest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InternInterestSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public InternInterest $interest)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New internship interest from '.$this->interest->name,
            replyTo: [new Address($this->interest->email, $this->interest->name)],
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.intern-interest-submitted');
    }
}
